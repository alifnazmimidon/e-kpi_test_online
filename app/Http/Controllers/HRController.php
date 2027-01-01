<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\KpiSetting;
use App\Models\User;
use App\Services\AIAnalysisService;
use App\Traits\KPISharedHelpers;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HRController extends Controller
{
    use KPISharedHelpers;

    // =========================================================================
    // HR - DASHBOARD, AI INSIGHTS & UNLOCK APPROVAL
    // =========================================================================
    public function dashboard(Request $request)
    {
        $this->ensureSubmissionLockColumns();

        $avgKpiScore = round(User::avg('kpi_score') ?? 0, 1);

        $allDepts = Department::all();
        $deptNamesById = $allDepts->pluck('department_name', 'department_id');

        $unfinishedTasksByWorker = Schema::hasTable('tasks_etracker')
            ? DB::table('tasks_etracker')
                ->whereRaw('UPPER(TRIM(status)) != ?', ['COMPLETED'])
                ->select('worker_id', DB::raw('COUNT(*) as total'))
                ->groupBy('worker_id')
                ->pluck('total', 'worker_id')
            : collect();

        $kpiSetting        = KpiSetting::first();
        $tasksWeight       = (float) ($kpiSetting->tasks_weightage ?? 40);
        $attWeight         = (float) ($kpiSetting->attendance_weightage ?? 20);
        $leaderWeight      = (float) ($kpiSetting->leader_weightage ?? 40);
        $bronzeThreshold   = (float) ($kpiSetting->bronze_threshold ?? 65);
        $underKpiThreshold = max(0, $bronzeThreshold - 10);

        $evalYear  = (int) date('Y');
        $evalMonth = (int) date('n');
        $qMeta     = $this->getQuarterMetaForDate($evalYear, $evalMonth);

        $qNum = (int) ceil($evalMonth / 3);
        $quarterMonths = [
            1 => [1, 2, 3],
            2 => [4, 5, 6],
            3 => [7, 8, 9],
            4 => [10, 11, 12],
        ][$qNum];

        // Ambil purata skor KPI bagi suku tahun semasa sahaja
        $currentQuarterEvals = DB::table('monthly_evaluations')
            ->where('evaluation_year', $evalYear)
            ->whereIn('evaluation_month', $quarterMonths)
            ->where('evaluation_status', '!=', 'PENDING')
            ->select('worker_id', DB::raw('AVG(total_score) as q_avg_score'))
            ->groupBy('worker_id')
            ->pluck('q_avg_score', 'worker_id');

        $allStaff = User::whereIn(DB::raw('UPPER(TRIM(role))'), ['STAFF', 'WORKER'])
            ->get();

        $rawOverloaded = $allStaff->map(function ($u) use ($deptNamesById, $unfinishedTasksByWorker, $tasksWeight, $attWeight, $leaderWeight, $underKpiThreshold, $evalYear, $quarterMonths, $currentQuarterEvals) {
            // Jika staf belum ada penilaian pada suku tahun semasa, jangan kira sebagai At-Risk
            if (!$currentQuarterEvals->has($u->worker_id)) {
                return null;
            }

            $kpiScore = (float) $currentQuarterEvals->get($u->worker_id);
            $isLowKpi = $kpiScore <= $underKpiThreshold;

            // Hanya ambil staf yang skor KPI <= (Bronze - 10), contoh: <= 55%
            if (!$isLowKpi) {
                return null;
            }

            $raw = $u->profile_photo;
            $photoUrl = null;
            if (!empty($raw)) {
                $clean = ltrim($raw, '/');
                $photoUrl = (
                    str_starts_with($raw, 'http://') ||
                    str_starts_with($raw, 'https://') ||
                    str_starts_with($raw, '/') ||
                    str_starts_with($raw, 'data:image/')
                )
                    ? $raw
                    : (str_starts_with($clean, 'uploads/') || str_starts_with($clean, 'storage/')
                        ? asset($clean)
                        : asset('storage/' . $clean));
            }

            $deptName = strtoupper(trim($deptNamesById[$u->department_id] ?? 'GENERAL'));
            $pending  = (int) ($unfinishedTasksByWorker[$u->worker_id] ?? 0);

            $latestEval = DB::table('monthly_evaluations')
                ->where('worker_id', $u->worker_id)
                ->where('evaluation_year', $evalYear)
                ->whereIn('evaluation_month', $quarterMonths)
                ->where('evaluation_status', '!=', 'PENDING')
                ->orderByDesc('evaluation_month')
                ->first();

            if ($pending >= 3 || ($latestEval && ((float) $latestEval->tasks_score / max(1, $tasksWeight)) < 0.70)) {
                $issueTag = "Needs Attention: Low Task Completion ({$pending} pending)";
            } elseif ($latestEval && ((float) $latestEval->attendance_score / max(1, $attWeight)) < 0.85) {
                $issueTag = 'Needs Attention: Attendance Shortfall';
            } elseif ($latestEval && (float) $latestEval->leader_score > 0 && ((float) $latestEval->leader_score / max(1, $leaderWeight)) < 0.70) {
                $issueTag = 'Needs Attention: Low Leader Rating';
            } else {
                $issueTag = "At-Risk: KPI ≤ {$underKpiThreshold}%";
            }

            return [
                'worker_id'        => $u->worker_id,
                'full_name'        => $u->full_name,
                'department'       => $deptName,
                'kpi_score'        => round($kpiScore, 1),
                'unfinished_tasks' => $pending,
                'issue_tag'        => $issueTag,
                'profile_photo'    => $photoUrl,
            ];
        })->filter()->sortBy('kpi_score')->values();

        $unhealthyStaffCount = $rawOverloaded->count();

        $overloadedDepartments = $rawOverloaded->groupBy('department')->map(function ($staffGroup, $deptName) use ($allDepts) {
            $matchingDeptIds = $allDepts
                ->filter(fn($d) => strtoupper(trim($d->department_name)) === $deptName)
                ->pluck('department_id')
                ->all();

            $leader = User::whereIn('department_id', $matchingDeptIds)
                ->whereRaw('UPPER(TRIM(role)) = ?', ['LEADER'])
                ->first();

            return [
                'department'   => $deptName,
                'leader_id'    => $leader->worker_id ?? '',
                'leader_name'  => $leader->full_name ?? 'No Leader Assigned',
                'leader_email' => $leader->email ?? '',
                'staff_count'  => $staffGroup->count(),
                'staff'        => $staffGroup->values()->all(),
            ];
        })->values()->all();

        $currentQuarter = 'Q' . $qNum;
        $prevQuarter    = 'Q' . ($qNum === 1 ? 4 : $qNum - 1);

        $targetAchievement = round(Department::where('quarter', $currentQuarter)->avg('target_score') ?? 0, 1);

        $prevQAvg = Department::where('quarter', $prevQuarter)->avg('target_score') ?? 0;
        $kpiTrendDiff = round($targetAchievement - $prevQAvg, 1);

        $departmentsPerformance = Department::where('quarter', $currentQuarter)->get()->map(function ($dept) use ($evalMonth, $evalYear, $quarterMonths) {
            $allDeptIdsWithSameName = Department::where('department_name', $dept->department_name)
                ->pluck('department_id');

            $staffQuery = User::whereIn('department_id', $allDeptIdsWithSameName)
                ->whereIn(DB::raw('UPPER(role)'), ['STAFF', 'WORKER']);

            $staffCount = (clone $staffQuery)->count();
            $workerIds  = (clone $staffQuery)->pluck('worker_id');

            $deptSubmissions = DB::table('hr_submissions')
                ->where(DB::raw('UPPER(department_name)'), strtoupper(trim($dept->department_name)))
                ->where('evaluation_year', $evalYear)
                ->whereIn('evaluation_month', $quarterMonths)
                ->orderByDesc('submitted_at')
                ->get();

            $quarterEvals = DB::table('monthly_evaluations')
                ->whereIn('worker_id', $workerIds)
                ->where('evaluation_year', $evalYear)
                ->whereIn('evaluation_month', $quarterMonths)
                ->where('evaluation_status', '!=', 'PENDING')
                ->whereNotNull('submitted_by_leader')
                ->get();

            $currentMonthEvals = $quarterEvals->where('evaluation_month', $evalMonth);
            $latestSub         = $deptSubmissions->first();
            $hasCurrentSub     = $deptSubmissions->isNotEmpty();

            $submittedCount = $hasCurrentSub
                ? $staffCount
                : $currentMonthEvals->pluck('worker_id')->unique()->count();
            $isComplete     = ($staffCount === 0) || ($submittedCount >= $staffCount);

            if ($deptSubmissions->isNotEmpty()) {
                $avgKpi = $deptSubmissions->avg('dept_avg_score');
            } elseif ($quarterEvals->isNotEmpty()) {
                $avgKpi = $quarterEvals->avg('total_score');
            } else {
                $avgKpi = (clone $staffQuery)->avg('kpi_score') ?? $dept->target_score;
            }

            $goldCount   = $quarterEvals->where('eom_badge', 'GOLD')->count();
            $silverCount = $quarterEvals->where('eom_badge', 'SILVER')->count();

            $deptLeader = User::whereIn('department_id', $allDeptIdsWithSameName)
                ->whereRaw('UPPER(role) = ?', ['LEADER'])
                ->first();

            $deptLeaderId = $deptLeader->worker_id ?? null;

            $lowestStaffId = (clone $staffQuery)
                ->orderBy('kpi_score', 'asc')
                ->value('worker_id');

            $targetWorkerId = !$isComplete
                ? ($deptLeaderId ?? $lowestStaffId)
                : ($lowestStaffId ?? $deptLeaderId);

            $lockStatus    = $latestSub ? strtoupper(trim((string) ($latestSub->lock_status ?? 'LOCKED'))) : 'OPEN';
            $submissionId  = $latestSub ? ($latestSub->submission_id ?? $latestSub->id ?? null) : null;
            $unlockReason  = $latestSub->unlock_reason ?? null;
            $subPeriod     = $latestSub
                ? Carbon::createFromDate($latestSub->evaluation_year, $latestSub->evaluation_month, 1)->format('F Y')
                : '';

            return (object) [
                'department_name'   => $dept->department_name,
                'avg_kpi'           => round($avgKpi, 1),
                'total_staff'       => $staffCount,
                'submitted'         => $submittedCount,
                'total_submissions' => $staffCount,
                'status'            => $isComplete ? 'COMPLETE' : 'PENDING',
                'lock_status'       => $lockStatus,
                'submission_id'     => $submissionId,
                'unlock_reason'     => $unlockReason,
                'submission_period' => $subPeriod,
                'leader_name'       => $deptLeader->full_name ?? 'Team Leader',
                'gold_badges'       => $goldCount,
                'silver_badges'     => $silverCount,
                'target_worker_id'  => $targetWorkerId,
            ];
        });

        $pendingUnlockCount = $departmentsPerformance->where('lock_status', 'REQUESTED')->count();

        $defaultDeptName  = Department::orderBy('department_name')->value('department_name') ?? '';
        $selectedDeptName = $request->get('dept_filter', $defaultDeptName);
        $matchingDeptIds  = Department::where('department_name', 'LIKE', '%' . $selectedDeptName . '%')
            ->pluck('department_id');

        $badgeRankings = User::whereIn('department_id', $matchingDeptIds)
            ->whereIn('role', ['STAFF', 'LEADER'])
            ->orderBy('kpi_score', 'desc')
            ->take(5)
            ->get()
            ->map(function ($user) {
                $raw = $user->profile_photo;
                $photoUrl = null;
                if (!empty($raw)) {
                    $clean = ltrim($raw, '/');
                    $photoUrl = (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://') || str_starts_with($raw, '/'))
                        ? $raw
                        : (str_starts_with($clean, 'uploads/') || str_starts_with($clean, 'storage/')
                            ? asset($clean)
                            : asset('storage/' . $clean));
                }

                return (object) [
                    'name'          => $user->full_name,
                    'kpi_score'     => $user->kpi_score ?? 0,
                    'profile_photo' => $photoUrl,
                ];
            });

        $quarters = ['Q1', 'Q2', 'Q3', 'Q4'];
        $kpiTrend = [];
        foreach ($quarters as $q) {
            $kpiTrend[] = round(Department::where('quarter', $q)->avg('target_score') ?? 0, 1);
        }

        $topWorker = User::orderBy('kpi_score', 'desc')->first();

        $aiPayload = Cache::remember('hr_ai_overview_insights', now()->addHours(6), function () {
            return app(AIAnalysisService::class)->analyzeHrOverview();
        });

        $aiSource = $aiPayload['source'] ?? 'fallback';

        $aiInsights = collect($aiPayload['insights'] ?? [])->map(function ($item) {
            return [
                'tag'   => $item['tag'] ?? 'AI Insight',
                'title' => $item['title'] ?? 'Performance Update',
                'desc'  => $item['summary'] ?? ($item['desc'] ?? ''),
                'stat'  => !empty($item['recommendation'])
                    ? 'Action: ' . $item['recommendation']
                    : ($item['stat'] ?? ''),
            ];
        })->values()->all();

        if (empty($aiInsights)) {
            $aiInsights = [
                [
                    'tag'   => 'AI Recommendation',
                    'title' => ($topWorker->full_name ?? 'Staff') . ' (' . ($selectedDeptName) . ')',
                    'desc'  => 'Recommended for the Excellence Award based on the highest KPI score in the database.',
                    'stat'  => ($topWorker->kpi_score ?? 0) . '% Efficiency Rating',
                ],
            ];
        }

        return view('hr-dashboard', compact(
            'avgKpiScore',
            'unhealthyStaffCount',
            'overloadedDepartments',
            'targetAchievement',
            'kpiTrendDiff',
            'departmentsPerformance',
            'pendingUnlockCount',
            'qMeta',
            'badgeRankings',
            'selectedDeptName',
            'kpiTrend',
            'aiInsights',
            'aiSource'
        ));
    }

    public function decideUnlockRequest(Request $request)
    {
        $this->ensureSubmissionLockColumns();

        $validated = $request->validate([
            'submission_id' => 'required|integer',
            'decision'      => 'required|in:approve,reject',
        ]);

        $pkCol = Schema::hasColumn('hr_submissions', 'submission_id') ? 'submission_id' : 'id';
        $sub   = DB::table('hr_submissions')->where($pkCol, (int) $validated['submission_id'])->first();

        if (!$sub) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Rekod penyerahan tidak dijumpai.',
            ], 404);
        }

        $newStatus = $validated['decision'] === 'approve' ? 'UNLOCKED' : 'LOCKED';
        $hrUser    = Auth::user();

        DB::table('hr_submissions')
            ->where($pkCol, (int) $validated['submission_id'])
            ->update([
                'lock_status'        => $newStatus,
                'unlock_reviewed_by' => $hrUser->worker_id ?? 'HR',
                'unlock_reviewed_at' => now(),
            ]);

        // Hantar notifikasi kepada Leader jabatan tersebut jika jadual notifications wujud
        if (Schema::hasTable('notifications') && !empty($sub->submitted_by)) {
            $periodLabel = Carbon::createFromDate($sub->evaluation_year, $sub->evaluation_month, 1)->format('F Y');
            DB::table('notifications')->insert([
                'user_id'    => $sub->submitted_by,
                'title'      => $validated['decision'] === 'approve'
                    ? "Unlock Approved: {$sub->department_name}"
                    : "Unlock Request Declined: {$sub->department_name}",
                'message'    => $validated['decision'] === 'approve'
                    ? "HR approved your request to edit {$periodLabel} KPI records. Remember to re-submit once updated."
                    : "HR declined your unlock request for {$periodLabel}. The report remains locked.",
                'action_url' => route('leader.input_rating'),
                'is_read'    => 0,
                'created_at' => now(),
            ]);
        }

        return response()->json([
            'status'     => 'success',
            'lockStatus' => $newStatus,
            'message'    => $validated['decision'] === 'approve'
                ? "Laporan {$sub->department_name} telah dibuka kunci (UNLOCKED) untuk suntingan Leader."
                : "Permohonan buka kunci {$sub->department_name} telah ditolak. Laporan kekal dikunci.",
        ]);
    }

    public function refreshAiInsights(Request $request, AIAnalysisService $aiService)
    {
        $variation = (int) $request->input('variation', 0);
        if ($variation <= 0) {
            $variation = ((int) session('hr_ai_variation', 1)) + 1;
        }
        session(['hr_ai_variation' => $variation]);

        Cache::forget('hr_ai_overview_insights');

        $aiPayload = $aiService->analyzeHrOverview($variation);
        $ttl = ($aiPayload['source'] ?? '') === 'gemini-ai' ? now()->addHours(6) : now()->addSeconds(30);
        Cache::put('hr_ai_overview_insights', $aiPayload, $ttl);

        $aiSource = $aiPayload['source'] ?? 'fallback';

        $aiInsights = collect($aiPayload['insights'] ?? [])->map(function ($item) {
            return [
                'tag'     => $item['tag'] ?? 'AI Insight',
                'title'   => $item['title'] ?? 'Performance Update',
                'desc'    => $item['summary'] ?? ($item['desc'] ?? ''),
                'details' => $item['details'] ?? ($item['summary'] ?? ($item['desc'] ?? '')),
                'stat'    => !empty($item['recommendation'])
                    ? 'Action: ' . $item['recommendation']
                    : ($item['stat'] ?? ''),
            ];
        })->values()->all();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'status'     => 'success',
                'aiSource'   => $aiSource,
                'aiInsights' => $aiInsights,
            ]);
        }

        $sourceLabel = $aiSource === 'gemini-ai' ? 'Gemini AI Live' : 'Smart Fallback';

        return back()->with('success', "AI Insights updated ({$sourceLabel}).");
    }

    public function generateAiReminderDraft(Request $request, AIAnalysisService $aiService)
    {
        $mode      = (string) $request->input('mode', 'default');
        $variation = (int) $request->input('variation', 1);

        if ($mode === 'department_overload') {
            $request->validate([
                'department' => 'required|string',
                'variation'  => 'nullable|integer|min:1|max:20',
            ]);

            $draft = $aiService->generateDepartmentOverloadDraft(
                $request->input('department'),
                $variation
            );

            return response()->json([
                'status' => 'success',
                'draft'  => $draft,
            ]);
        }

        $request->validate([
            'worker_id' => 'required|string',
            'variation' => 'nullable|integer|min:1|max:20',
        ]);

        $draft = $aiService->generateReminderDraft(
            $request->worker_id,
            $variation
        );

        return response()->json([
            'status' => 'success',
            'draft'  => $draft,
        ]);
    }

    // =========================================================================
    // HR - KPI MANAGEMENT, QUARTER DEADLINES & MANUAL STAFF TASK ENTRY
    // =========================================================================
    public function kpiManagement(Request $request)
    {
        $evalYear        = (int) date('Y');
        $selectedQuarter = $request->get('quarter', 'Q' . (int) ceil(date('n') / 3));
        $quarterDeadlines = $this->getQuarterDeadlines($evalYear);

       $masterDepartments = Department::select('department_name')
    ->whereNotNull('department_name')
    ->distinct()
    ->orderBy('department_name')
    ->pluck('department_name')
    ->values()
    ->all();

        $existingRecords = Department::where('quarter', $selectedQuarter)
                            ->get()
                            ->keyBy('department_name');

        $departments = collect($masterDepartments)->map(function ($deptName) use ($existingRecords, $selectedQuarter) {
            if ($existingRecords->has($deptName)) {
                return $existingRecords->get($deptName);
            }

            return (object) [
                'department_id'   => null,
                'department_name' => $deptName,
                'target_score'    => 80,
                'assigned_by'     => 'HR Manager',
                'status'          => 'Pending',
                'quarter'         => $selectedQuarter
            ];
        });

        $setting = KpiSetting::first();

        $components = Schema::hasTable('kpi_components')
            ? DB::table('kpi_components')
                ->where('is_active', true)
                ->orderByDesc('is_system')
                ->orderBy('component_id')
                ->get()
            : collect();

        $evalMonth = (int) date('n');
        $deptNamesById = Department::pluck('department_name', 'department_id');

        $staffTaskList = User::whereIn(DB::raw('UPPER(TRIM(role))'), ['STAFF', 'WORKER'])
            ->orderBy('full_name')
            ->get()
            ->map(function ($u) use ($deptNamesById, $evalYear, $evalMonth) {
                $breakdown = $this->getWorkerMonthlyTaskBreakdown($u->worker_id, $evalYear, $evalMonth);
                return [
                    'worker_id'       => $u->worker_id,
                    'full_name'       => $u->full_name,
                    'department'      => $deptNamesById[$u->department_id] ?? 'General',
                    'easy_done'       => $breakdown['easy_done'],
                    'easy_pending'    => $breakdown['easy_pending'],
                    'hard_done'       => $breakdown['hard_done'],
                    'hard_pending'    => $breakdown['hard_pending'],
                    'done_points'     => $breakdown['done_points'],
                    'assigned_points' => $breakdown['assigned_points'],
                    'is_overloaded'   => $breakdown['is_overloaded'],
                    'overload_bonus'  => $breakdown['overload_bonus'],
                    'score'           => $breakdown['score'],
                ];
            })->values()->all();

        return view('hr-kpi_management', compact(
            'departments',
            'setting',
            'selectedQuarter',
            'quarterDeadlines',
            'evalYear',
            'components',
            'staffTaskList'
        ));
    }

    public function updateQuarterDeadline(Request $request)
    {
        $validated = $request->validate([
            'quarter'  => 'required|in:Q1,Q2,Q3,Q4',
            'due_date' => 'required|date',
        ]);

        $year    = (int) date('Y');
        $quarter = strtoupper($validated['quarter']);
        $dueDate = Carbon::parse($validated['due_date'])->format('Y-m-d');

        // Pastikan jadual wujud sebelum simpan
        $this->getQuarterDeadlines($year);

        DB::table('quarter_deadlines')->updateOrInsert(
            [
                'eval_year' => $year,
                'quarter'   => $quarter,
            ],
            [
                'due_date'   => $dueDate,
                'updated_by' => Auth::user()->worker_id ?? 'HR',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        // Segerakkan cutoff_day bagi suku tahun semasa supaya semua servis lama terus selari
        $curQuarter = 'Q' . (int) ceil(date('n') / 3);
        if ($quarter === $curQuarter) {
            KpiSetting::where('setting_id', 1)->update([
                'cutoff_day' => (int) Carbon::parse($dueDate)->day,
            ]);
        }

        $formatted = Carbon::parse($dueDate)->format('d M Y');

return back()->with('success', "The report submission deadline for {$quarter} ({$year}) has been set to {$formatted}.");
    }

    public function updateStaffTasks(Request $request)
    {
        $validated = $request->validate([
            'worker_id'    => 'required|string|exists:users,worker_id',
            'easy_done'    => 'required|integer|min:0|max:100',
            'easy_pending' => 'required|integer|min:0|max:100',
            'hard_done'    => 'required|integer|min:0|max:100',
            'hard_pending' => 'required|integer|min:0|max:100',
        ]);

        $evalYear  = (int) date('Y');
        $evalMonth = (int) date('n');

        $breakdown = $this->syncWorkerMonthlyTasks(
            $validated['worker_id'],
            $evalYear,
            $evalMonth,
            (int) $validated['easy_done'],
            (int) $validated['easy_pending'],
            (int) $validated['hard_done'],
            (int) $validated['hard_pending']
        );

        $staff = User::where('worker_id', $validated['worker_id'])->first();
        $name  = $staff->full_name ?? $validated['worker_id'];

        return back()->with('success', "Task workload updated for {$name}: {$breakdown['score']}% Task Score ({$breakdown['done_points']}/{$breakdown['assigned_points']} pts).");
    }

    public function updateFormula(Request $request)
    {
        $weights   = $request->input('weights', []);
        $benchmark = max(1, min(100, (int) $request->input('monthly_task_benchmark', 8)));

        $extraUpdate = [];
        if (Schema::hasColumn('kpi_settings', 'monthly_task_benchmark')) {
            $extraUpdate['monthly_task_benchmark'] = $benchmark;
        }

        if (!empty($weights) && Schema::hasTable('kpi_components')) {
            $total = round(collect($weights)->sum(fn ($v) => (float) $v), 2);
            if ($total !== 100.00) {
                return back()->withErrors(['weights' => "Total weightage must be exactly 100% (currently {$total}%)."]);
            }

            foreach ($weights as $compId => $val) {
                DB::table('kpi_components')
                    ->where('component_id', (int) $compId)
                    ->update([
                        'weightage'  => round((float) $val, 2),
                        'updated_at' => now(),
                    ]);
            }

            $coreMap = DB::table('kpi_components')
                ->whereIn('component_code', ['TASKS', 'ATTENDANCE', 'LEADER'])
                ->pluck('weightage', 'component_code');

            KpiSetting::where('setting_id', 1)->update(array_merge([
                'tasks_weightage'      => $coreMap['TASKS'] ?? 40,
                'attendance_weightage' => $coreMap['ATTENDANCE'] ?? 20,
                'leader_weightage'     => $coreMap['LEADER'] ?? 40,
                'updated_by'           => Auth::user()->worker_id ?? 'ILM1001',
            ], $extraUpdate));
        } else {
            KpiSetting::where('setting_id', 1)->update(array_merge([
                'tasks_weightage'      => $request->input('tasks_weightage'),
                'attendance_weightage' => $request->input('attendance_weightage'),
                'leader_weightage'     => $request->input('leader_weightage'),
            ], $extraUpdate));
        }

        return back()->with('success', 'Weightage Formula & Workload Benchmark updated successfully!');
    }

    public function addKpiComponent(Request $request)
    {
        $validated = $request->validate([
            'component_name' => 'required|string|max:100',
            'description'    => 'nullable|string|max:255',
            'weightage'      => 'nullable|numeric|min:0|max:100',
        ]);

        $slug = 'CUSTOM_' . strtoupper(preg_replace('/[^a-zA-Z0-9]+/', '_', trim($validated['component_name']))) . '_' . time();

        DB::table('kpi_components')->insert([
            'component_code' => substr($slug, 0, 50),
            'component_name' => trim($validated['component_name']),
            'weightage'      => round((float) ($validated['weightage'] ?? 0), 2),
            'description'    => $validated['description'] ?? 'Custom HR evaluation component',
            'is_system'      => false,
            'is_active'      => true,
            'created_by'     => Auth::user()->worker_id ?? 'ILM1001',
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return back()->with('success', "Evaluation component \"{$validated['component_name']}\" added! Adjust sliders to balance total to 100% and click Save Formula Rules.");
    }

    public function deleteKpiComponent($id)
    {
        $comp = DB::table('kpi_components')->where('component_id', (int) $id)->first();

        if (!$comp) {
            return back()->withErrors(['component' => 'Component not found.']);
        }

        if ($comp->is_system) {
            return back()->withErrors(['component' => 'Core system weightage components cannot be deleted.']);
        }

        DB::table('kpi_components')->where('component_id', (int) $id)->delete();

        return back()->with('success', "Custom component \"{$comp->component_name}\" removed. Remember to rebalance your total weightage to 100%.");
    }

    public function updateThresholds(Request $request)
    {
        KpiSetting::where('setting_id', 1)->update([
            'gold_threshold'   => $request->input('gold_threshold'),
            'silver_threshold' => $request->input('silver_threshold'),
            'bronze_threshold' => $request->input('bronze_threshold'),
        ]);

        return back()->with('success', 'Badge thresholds updated successfully!');
    }

    public function updateTarget(Request $request)
    {
        $selectedQuarter = $request->input('quarter', 'Q' . (int) ceil(date('n') / 3));
        $targets         = $request->input('targets', []);

        if (is_array($targets) && !empty($targets)) {
            foreach ($targets as $deptName => $newScore) {
                if ($deptName && $newScore !== null) {
                    Department::updateOrCreate(
                        [
                            'department_name' => $deptName,
                            'quarter'         => $selectedQuarter
                        ],
                        [
                            'target_score' => $newScore,
                            'assigned_by'  => 'HR Manager',
                            'status'       => 'Assigned'
                        ]
                    );
                }
            }
        }

        return back()->with('success', "All target scores for {$selectedQuarter} updated successfully!");
    }

    // =========================================================================
    // HR - REPORT ARCHIVE & GENERATION
    // =========================================================================

    // Helper baru untuk bina data jabatan + perbandingan quarter lepas
   private function buildDeptSummaryData(string $quarter = 'Q1', ?int $year = null, string $deptCode = 'ALL'): array
    {
    $year = $year ?? (int) date('Y');
        $quarterMap = [
            'Q1' => [1, 2, 3],
            'Q2' => [4, 5, 6],
            'Q3' => [7, 8, 9],
            'Q4' => [10, 11, 12],
        ];
        $prevMap = ['Q1' => 'Q4', 'Q2' => 'Q1', 'Q3' => 'Q2', 'Q4' => 'Q3'];

        $qMonths     = $quarterMap[$quarter] ?? [7, 8, 9];
        $prevQuarter = $prevMap[$quarter] ?? 'Q2';
        $prevYear    = $quarter === 'Q1' ? $year - 1 : $year;
        $prevMonths  = $quarterMap[$prevQuarter];
        $monthNames  = [1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'May',6=>'Jun',7=>'Jul',8=>'Aug',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dec'];

       $allDbDepts = Department::select('department_name')
        ->whereNotNull('department_name')
        ->distinct()
        ->orderBy('department_name')
        ->pluck('department_name')
        ->values()
        ->all();

    $deptMap = [];
    foreach ($allDbDepts as $name) {
        $deptMap[strtoupper(trim($name))] = $name;
    }

    $masterDepts = ($deptCode !== 'ALL' && isset($deptMap[strtoupper(trim($deptCode))]))
        ? [$deptMap[strtoupper(trim($deptCode))]]
        : $allDbDepts;

        $headers = ['Department', 'Target', "{$quarter} Avg", "{$prevQuarter} Avg", 'Trend', 'Monthly Reports (HR)', 'Status'];
        $rows = [];
        $details = [];

        foreach ($masterDepts as $deptName) {
            $allIds = Department::where('department_name', 'LIKE', '%' . $deptName . '%')->pluck('department_id');
            $deptRec = Department::where('department_name', 'LIKE', '%' . $deptName . '%')
                ->where('quarter', $quarter)->first();
            $target = (float) ($deptRec->target_score ?? 80);

            $staffQuery = User::whereIn('department_id', $allIds)
                ->whereIn(DB::raw('UPPER(TRIM(role))'), ['STAFF', 'WORKER']);
            $staffList = (clone $staffQuery)->orderBy('kpi_score', 'desc')->get();
            $workerIds = $staffList->pluck('worker_id');

            // Prestasi Quarter Semasa
            $subs = DB::table('hr_submissions')
                ->where(DB::raw('UPPER(department_name)'), strtoupper(trim($deptName)))
                ->where('evaluation_year', $year)
                ->whereIn('evaluation_month', $qMonths)
                ->orderBy('evaluation_month')
                ->get();

            $qEvals = DB::table('monthly_evaluations')
                ->whereIn('worker_id', $workerIds)
                ->where('evaluation_year', $year)
                ->whereIn('evaluation_month', $qMonths)
                ->where('evaluation_status', '!=', 'PENDING')
                ->get();

            $avgKpi = $subs->isNotEmpty()
                ? round((float) $subs->avg('dept_avg_score'), 1)
                : ($qEvals->isNotEmpty()
                    ? round((float) $qEvals->avg('total_score'), 1)
                    : round((clone $staffQuery)->avg('kpi_score') ?? 0, 1));

            // Prestasi Quarter Lepas (untuk perbandingan)
            $prevSubs = DB::table('hr_submissions')
                ->where(DB::raw('UPPER(department_name)'), strtoupper(trim($deptName)))
                ->where('evaluation_year', $prevYear)
                ->whereIn('evaluation_month', $prevMonths)
                ->get();

            $prevEvals = DB::table('monthly_evaluations')
                ->whereIn('worker_id', $workerIds)
                ->where('evaluation_year', $prevYear)
                ->whereIn('evaluation_month', $prevMonths)
                ->where('evaluation_status', '!=', 'PENDING')
                ->get();

            $prevAvg = $prevSubs->isNotEmpty()
                ? round((float) $prevSubs->avg('dept_avg_score'), 1)
                : ($prevEvals->isNotEmpty()
                    ? round((float) $prevEvals->avg('total_score'), 1)
                    : round((float) (Department::where('department_name', 'LIKE', '%' . $deptName . '%')->where('quarter', $prevQuarter)->value('target_score') ?? $avgKpi), 1));

            $diff = round($avgKpi - $prevAvg, 1);
            $trendStr = ($diff > 0 ? "+{$diff}%" : ($diff < 0 ? "{$diff}%" : '0.0%'));

            $subMonthsLabels = $subs->pluck('evaluation_month')->unique()
                ->map(fn($m) => $monthNames[(int) $m] ?? $m)->implode(', ');
            $subSummary = $subs->count() . '/3 Months' . ($subMonthsLabels ? " ({$subMonthsLabels})" : ' (Pending)');

            $status = $avgKpi >= $target ? 'PASSED' : ($avgKpi >= ($target - 5) ? 'GOOD' : 'WATCH');

            $rows[] = [
                $deptName,
                number_format($target, 1) . '%',
                number_format($avgKpi, 1) . '%',
                number_format($prevAvg, 1) . '%',
                $trendStr,
                $subSummary,
                $status,
            ];

            // Feedback automatik / AI summary per jabatan
            $topStaff = $staffList->first();
            $lowStaff = $staffList->last();
            $feedback = "{$deptName} achieved {$avgKpi}% in {$quarter} {$year} (vs {$prevAvg}% in {$prevQuarter} {$prevYear}, {$trendStr}). ";
            if ($avgKpi >= $target) {
                $feedback .= "Department successfully exceeded its {$target}% target. ";
            } else {
                $feedback .= "Department is " . round($target - $avgKpi, 1) . "% below its {$target}% target and requires focused follow-up. ";
            }
            if ($topStaff) {
                $feedback .= "Top performer: {$topStaff->full_name} (" . round((float) $topStaff->kpi_score, 1) . "%).";
            }

            $details[] = [
                'department'   => $deptName,
                'target'       => $target,
                'avgKpi'       => $avgKpi,
                'prevAvg'      => $prevAvg,
                'prevQuarter'  => "{$prevQuarter} {$prevYear}",
                'diff'         => $diff,
                'trendStr'     => $trendStr,
                'staffCount'   => $staffList->count(),
                'subSummary'   => $subSummary,
                'status'       => $status,
                'feedback'     => $feedback,
                'staff'        => $staffList->map(fn($u) => [
                    'name'  => $u->full_name,
                    'role'  => $u->role,
                    'score' => round((float) ($u->kpi_score ?? 0), 1),
                ])->values()->all(),
            ];
        }

        return [
            'headers' => $headers,
            'rows'    => $rows,
            'details' => $details,
        ];
    }

    public function report()
    {
        $rows = DB::table('reports_archive')
            ->orderByDesc('report_id')
            ->get();

        $typeReverseMap = [
            'DEPT_SUMMARY'      => ['type' => 'dept_summary',      'label' => 'Quarterly Department Performance Summary'],
            'EOM_WINNERS'       => ['type' => 'individual_audit',  'label' => 'Employee Individual KPI Evaluation Audit'],
            'LEAVE_AUDIT'       => ['type' => 'attendance_impact', 'label' => 'Attendance Performance Impact'],
            'EXECUTIVE_SUMMARY' => ['type' => 'workload_health',   'label' => 'At-Risk & Workload Health Analysis'],
        ];

        $currentQuarter = 'Q' . (int) ceil(date('n') / 3);
        $currentYear    = (int) date('Y');

        $archives = $rows->map(function ($row) use ($typeReverseMap, $currentQuarter, $currentYear) {
            $metaPath  = storage_path('app/reports/' . $row->report_title . '.json');
            $meta      = file_exists($metaPath) ? json_decode(file_get_contents($metaPath), true) : [];
            $mapped    = $typeReverseMap[$row->report_type] ?? ['type' => 'dept_summary', 'label' => $row->report_type];
            $extFormat = strtoupper(pathinfo($row->report_title, PATHINFO_EXTENSION) ?: $row->file_format);

            $qLabel  = $meta['quarter'] ?? ($currentQuarter . ' ' . $currentYear);
            $qParts  = explode(' ', $qLabel);
            $qCode   = $qParts[0] ?? $currentQuarter;
            $qYear   = (int) ($qParts[1] ?? $currentYear);
            $deptKey = $meta['dept'] ?? 'ALL';

            $reportType = $meta['type'] ?? $mapped['type'];
            $snapshot   = $meta['snapshot'] ?? null;

            if ($reportType === 'dept_summary' && (!$snapshot || !isset($snapshot['details']))) {
                $snapshot = $this->buildDeptSummaryData($qCode, $qYear, $deptKey);
            } elseif (!$snapshot) {
                $snapshot = ['headers' => [], 'rows' => []];
            }

            return [
                'id'        => (int) $row->report_id,
                'title'     => $row->report_title,
                'type'      => $reportType,
                'typeName'  => $meta['typeName'] ?? $mapped['label'],
                'createdAt' => Carbon::parse($row->generated_at)->toIso8601String(),
                'format'    => $extFormat,
                'bytes'     => (int) ($meta['bytes'] ?? 1572864),
                'dept'      => $deptKey,
                'deptLabel' => $meta['deptLabel'] ?? 'ALL DEPARTMENTS',
                'quarter'   => $qLabel,
                'snapshot'  => $snapshot,
            ];
        })->values()->all();

        $totalGenerated  = count($archives);
        $storageBytes    = collect($archives)->sum('bytes');
        $lastGeneratedAt = !empty($archives) ? $archives[0]['createdAt'] : null;

        $departments = Department::select('department_name')
            ->whereNotNull('department_name')
            ->distinct()
            ->orderBy('department_name')
            ->pluck('department_name')
            ->values()
            ->all();

        return view('hr-report', compact(
            'archives',
            'totalGenerated',
            'storageBytes',
            'lastGeneratedAt',
            'departments'
        ));
    }

    public function generateReport(Request $request)
    {
        $defaultQuarterKey = 'Q' . (int) ceil(date('n') / 3) . '-' . date('Y');
        $type       = $request->input('reportType', 'dept_summary');
        $quarterKey = $request->input('quarter', $defaultQuarterKey);
        $deptCode   = $request->input('dept', 'ALL');
        $format     = strtolower($request->input('format', 'pdf'));

        $parts       = explode('-', $quarterKey);
        $quarter     = $parts[0] ?? ('Q' . (int) ceil(date('n') / 3));
        $reportYear  = (int) ($parts[1] ?? date('Y'));
        $quarterMap  = [
            'Q1' => [1, 2, 3],
            'Q2' => [4, 5, 6],
            'Q3' => [7, 8, 9],
            'Q4' => [10, 11, 12],
        ];
        $qMonths     = $quarterMap[$quarter] ?? [10, 11, 12];
        $monthNames  = [1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'May',6=>'Jun',7=>'Jul',8=>'Aug',9=>'Sep',10=>'Oct',11=>'Nov',12=>'Dec'];

       $deptMap = [
            'WEBTECH'              => 'WebTech',
            'PRODUCTION TEAM'      => 'Production Team',
            'CREATIVE MEDIA'       => 'Creative Media',
            'MARKETING'            => 'Marketing',
            'BUSINESS DEVELOPMENT' => 'Business Development',
            'MANAGEMENT'           => 'Management',
            'RND'                  => 'R&D',
            'VIDEO'                => 'Video Production',
            'GRAPHIC'              => 'Graphic Design',
        ];

        $typeLabels = [
            'dept_summary'      => 'Quarterly Department Performance Summary',
            'individual_audit'  => 'Employee Individual KPI Evaluation Audit',
            'attendance_impact' => 'Attendance Performance Impact',
            'workload_health'   => 'At-Risk & Workload Health Analysis',
        ];

        $deptLabels = [
            'ALL'                  => 'ALL DEPARTMENTS',
            'WEBTECH'              => 'WebTech',
            'PRODUCTION TEAM'      => 'Production Team',
            'CREATIVE MEDIA'       => 'Creative Media',
            'MARKETING'            => 'Marketing',
            'BUSINESS DEVELOPMENT' => 'Business Development',
            'MANAGEMENT'           => 'Management',
            'RND'                  => 'R&D',
            'VIDEO'                => 'Video Production',
            'GRAPHIC'              => 'Graphic Design',
        ];
        $deptQuery = Department::where('quarter', $quarter);
        if ($deptCode !== 'ALL' && isset($deptMap[$deptCode])) {
            $deptQuery->where('department_name', 'LIKE', '%' . $deptMap[$deptCode] . '%');
        }
        $departments = $deptQuery->get();

        if ($departments->isEmpty()) {
            $fallbackQuery = Department::query();
            if ($deptCode !== 'ALL' && isset($deptMap[$deptCode])) {
                $fallbackQuery->where('department_name', 'LIKE', '%' . $deptMap[$deptCode] . '%');
            }
            $departments = $fallbackQuery->get()->unique('department_name');
        }

        $headers = [];
        $rows = [];

        $kpiSetting          = KpiSetting::first();
        $goldThreshold       = (float) ($kpiSetting->gold_threshold ?? 90);
        $silverThreshold     = (float) ($kpiSetting->silver_threshold ?? 75);
        $bronzeThreshold     = (float) ($kpiSetting->bronze_threshold ?? 65);
        $underKpiThreshold   = max(0, $bronzeThreshold - 10);
        $attWeight           = (float) ($kpiSetting->attendance_weightage ?? 20);
        $attOptimalThreshold = round($attWeight * 0.90, 1); // Kekalkan nisbah 90% (asal: 18/20)
        $taskBenchmark       = (int) ($kpiSetting->monthly_task_benchmark ?? 8);
        $quarterTaskLimit    = $taskBenchmark * 3;

        $statusLegend = [];

        if ($type === 'individual_audit') {

            $statusLegend = [
                ['badge' => 'PASSED', 'tier' => 'Gold',    'rule' => "≥ {$goldThreshold}%",   'desc' => 'Exceeds Gold target',            'bg' => '#dcfce7', 'color' => '#166534'],
                ['badge' => 'GOOD',   'tier' => 'Silver',  'rule' => "≥ {$silverThreshold}%", 'desc' => 'Meets Silver benchmark',         'bg' => '#dbeafe', 'color' => '#1d4ed8'],
                ['badge' => 'BRONZE', 'tier' => 'Bronze',  'rule' => "≥ {$bronzeThreshold}%", 'desc' => 'Meets minimum baseline',         'bg' => '#fef3c7', 'color' => '#92400e'],
                ['badge' => 'WATCH',  'tier' => 'At-Risk', 'rule' => "< {$bronzeThreshold}%", 'desc' => 'Below baseline; review needed',  'bg' => '#ffe4e6', 'color' => '#9f1239'],
            ];

            $headers = ['Employee', 'Department', 'Role', 'Quarter Avg KPI', 'Months Evaluated', 'Status'];

            $userQuery = User::where('role', '!=', 'HR');
            if ($deptCode !== 'ALL' && isset($deptMap[$deptCode])) {
                $matchingIds = Department::where('department_name', 'LIKE', '%' . $deptMap[$deptCode] . '%')
                    ->pluck('department_id');
                $userQuery->whereIn('department_id', $matchingIds);
            }

            $users = $userQuery->orderBy('full_name', 'asc')->get();
            foreach ($users as $u) {
                $deptObj = Department::where('department_id', $u->department_id)->first();
                $qEvals  = DB::table('monthly_evaluations')
                    ->where('worker_id', $u->worker_id)
                    ->where('evaluation_year', $reportYear)
                    ->whereIn('evaluation_month', $qMonths)
                    ->where('evaluation_status', '!=', 'PENDING')
                    ->get();

                $evalMonthsCount = $qEvals->pluck('evaluation_month')->unique()->count();
                $score = $qEvals->isNotEmpty()
                    ? round((float) $qEvals->avg('total_score'), 1)
                    : (float) ($u->kpi_score ?? 0);

                $status = $score >= $goldThreshold
                    ? 'PASSED'
                    : ($score >= $silverThreshold
                        ? 'GOOD'
                        : ($score >= $bronzeThreshold ? 'BRONZE' : 'WATCH'));

                $rows[] = [
                    $u->full_name,
                    $deptObj->department_name ?? 'General',
                    $u->role,
                    number_format($score, 1) . '%',
                    $evalMonthsCount . '/3 Months',
                    $status
                ];
            }
        } elseif ($type === 'attendance_impact') {

            $statusLegend = [
                ['badge' => 'OPTIMAL', 'tier' => 'Full Score',   'rule' => "≥ {$attOptimalThreshold}/{$attWeight}", 'desc' => '90% or above attendance target', 'bg' => '#dcfce7', 'color' => '#166534'],
                ['badge' => 'WATCH',   'tier' => 'Below Target', 'rule' => "< {$attOptimalThreshold}/{$attWeight}", 'desc' => 'Attendance shortfall; HR review', 'bg' => '#ffe4e6', 'color' => '#9f1239'],
            ];

            $headers = ['Employee', 'Department', "Quarter Attendance (/{$attWeight})", 'KPI Impact', 'Status'];

            $userQuery = User::where('role', '!=', 'HR');
            if ($deptCode !== 'ALL' && isset($deptMap[$deptCode])) {
                $matchingIds = Department::where('department_name', 'LIKE', '%' . $deptMap[$deptCode] . '%')
                    ->pluck('department_id');
                $userQuery->whereIn('department_id', $matchingIds);
            }

            foreach ($userQuery->orderBy('full_name', 'asc')->get() as $u) {
                $deptObj = Department::where('department_id', $u->department_id)->first();
                $qAtt = DB::table('monthly_evaluations')
                    ->where('worker_id', $u->worker_id)
                    ->where('evaluation_year', $reportYear)
                    ->whereIn('evaluation_month', $qMonths)
                    ->avg('attendance_score');

                $attScore  = $qAtt !== null ? round((float) $qAtt, 1) : $attWeight;
                $isOptimal = $attScore >= $attOptimalThreshold;

                $rows[] = [
                    $u->full_name,
                    $deptObj->department_name ?? 'General',
                    "{$attScore} / {$attWeight}",
                    $isOptimal ? 'Full Score' : 'Below Target',
                    $isOptimal ? 'OPTIMAL' : 'WATCH'
                ];
            }
        } elseif ($type === 'workload_health') {
            $kpiSetting        = KpiSetting::first();
            $bronzeThreshold   = (float) ($kpiSetting->bronze_threshold ?? 65);
            $underKpiThreshold = max(0, $bronzeThreshold - 10);
            $taskBenchmark     = (int) ($kpiSetting->monthly_task_benchmark ?? 8);
            $quarterTaskLimit  = $taskBenchmark * 3;

        if ($deptCode !== 'ALL') {
            // MOD DRILL-DOWN: 1 Jabatan dipilih -> Papar setiap staf!
            $headers = ['Staff Name', 'Role', 'Easy Tasks', 'Hard Tasks', 'Total Tasks', 'KPI Score', 'Status'];

            $d = $departments->first();
            if ($d) {
                $allIds    = Department::where('department_name', $d->department_name)->pluck('department_id');
                $staffList = User::whereIn('department_id', $allIds)
                    ->whereIn(DB::raw('UPPER(TRIM(role))'), ['STAFF', 'WORKER'])
                    ->orderBy('full_name', 'asc')
                    ->get();

                foreach ($staffList as $u) {
                    $baseTaskQuery = DB::table('tasks_etracker')
                        ->where('worker_id', $u->worker_id)
                        ->whereRaw('YEAR(COALESCE(completion_date, synced_at)) = ?', [$reportYear])
                        ->whereRaw('MONTH(COALESCE(completion_date, synced_at)) IN (' . implode(',', $qMonths) . ')');

                    $easyTasks  = (clone $baseTaskQuery)->whereRaw('UPPER(TRIM(difficulty)) = ?', ['EASY'])->count();
                    $hardTasks  = (clone $baseTaskQuery)->whereRaw('UPPER(TRIM(difficulty)) = ?', ['HARD'])->count();
                    $totalTasks = (clone $baseTaskQuery)->count();
                    $score      = round((float) ($u->kpi_score ?? 0), 1);
                    $status = $score <= $underKpiThreshold
                    ? 'RISK'
                    : ($totalTasks >= $quarterTaskLimit ? 'WATCH' : 'NORMAL');

                    $rows[] = [
                        $u->full_name,
                        $u->role,
                        (string) $easyTasks,
                        (string) $hardTasks,
                        $totalTasks . ' Tasks',
                        number_format($score, 1) . '%',
                        $status
                    ];
                }
            }
        } else {
            // MOD OVERVIEW: ALL DEPARTMENTS -> Papar ringkasan jabatan
            $headers = ['Department', 'Total Staff', 'Easy Tasks', 'Hard Tasks', 'Total Tasks', 'At-Risk Staff', 'Status'];

            foreach ($departments->unique('department_name') as $d) {
                $allIds      = Department::where('department_name', $d->department_name)->pluck('department_id');
                $staffQuery  = User::whereIn('department_id', $allIds)->whereIn(DB::raw('UPPER(TRIM(role))'), ['STAFF', 'WORKER']);
                $staffCount  = (clone $staffQuery)->count();
                $atRiskCount = (clone $staffQuery)->where('kpi_score', '<=', $underKpiThreshold)->count();
                $workerIds   = (clone $staffQuery)->pluck('worker_id');

                $baseTaskQuery = DB::table('tasks_etracker')
                    ->whereIn('worker_id', $workerIds)
                    ->whereRaw('YEAR(COALESCE(completion_date, synced_at)) = ?', [$reportYear])
                    ->whereRaw('MONTH(COALESCE(completion_date, synced_at)) IN (' . implode(',', $qMonths) . ')');

                $easyTasks  = (clone $baseTaskQuery)->whereRaw('UPPER(TRIM(difficulty)) = ?', ['EASY'])->count();
                $hardTasks  = (clone $baseTaskQuery)->whereRaw('UPPER(TRIM(difficulty)) = ?', ['HARD'])->count();
                $totalTasks = (clone $baseTaskQuery)->count();

                $status = $atRiskCount >= 2 ? 'RISK' : ($atRiskCount === 1 ? 'WATCH' : 'NORMAL');
                $rows[] = [
                        $d->department_name,
                        $staffCount . ' Staff',
                        (string) $easyTasks,
                        (string) $hardTasks,
                        $totalTasks . ' Tasks',
                        (string) $atRiskCount,
                        $status
                    ];
                }
            }
        } else {
            $deptData = $this->buildDeptSummaryData($quarter, $reportYear, $deptCode);
            $headers  = $deptData['headers'];
            $rows     = $deptData['rows'];
            $details  = $deptData['details'];
        }

        $baseName = str_replace('-', '_', $quarterKey) . "_{$deptCode}_{$type}";

        $baseName = str_replace('-', '_', $quarterKey) . "_{$deptCode}_{$type}";
        $fileName = "{$baseName}.{$format}";
        $version  = 2;
        while (DB::table('reports_archive')->where('report_title', $fileName)->exists()) {
            $fileName = "{$baseName}_v{$version}.{$format}";
            $version++;
        }

        $MB        = 1048576;
        $baseBytes = $format === 'pdf' ? 1.2 * $MB : ($format === 'xlsx' ? 420 * 1024 : 120 * 1024);
        $bytes     = (int) round($baseBytes * ($deptCode === 'ALL' ? 1.25 : 0.8));

        $dbReportTypeMap = [
            'dept_summary'      => 'DEPT_SUMMARY',
            'individual_audit'  => 'EOM_WINNERS',
            'attendance_impact' => 'LEAVE_AUDIT',
            'workload_health'   => 'EXECUTIVE_SUMMARY',
        ];
        $dbReportType = $dbReportTypeMap[$type] ?? 'DEPT_SUMMARY';
        $dbFileFormat = in_array(strtoupper($format), ['PDF', 'XLSX', 'ZIP']) ? strtoupper($format) : 'XLSX';
        $generatedBy  = Auth::user()->worker_id ?? DB::table('users')->value('worker_id') ?? 'ILM1001';
        $relativePath = 'storage/app/reports/' . $fileName;
        $now          = now();

        $reportId = DB::table('reports_archive')->insertGetId([
            'report_title' => $fileName,
            'report_type'  => $dbReportType,
            'file_format'  => $dbFileFormat,
            'file_path'    => $relativePath,
            'generated_by' => $generatedBy,
            'generated_at' => $now,
        ]);

        $record = [
            'id'        => (int) $reportId,
            'title'     => $fileName,
            'type'      => $type,
            'typeName'  => $typeLabels[$type] ?? 'Quarterly Department Performance Summary',
            'createdAt' => $now->toIso8601String(),
            'format'    => strtoupper($format),
            'bytes'     => $bytes,
            'dept'      => $deptCode,
            'deptLabel' => $deptLabels[$deptCode] ?? $deptCode,
            'quarter'   => str_replace('-', ' ', $quarterKey),
            'snapshot' => [
                'headers' => $headers,
                'rows'    => $rows,
                'details' => $details ?? null,
                'legend'  => $statusLegend,
            ],
        ];

        $dir = storage_path('app/reports');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents($dir . '/' . $fileName . '.json', json_encode($record));

        $totalGenerated = DB::table('reports_archive')->count();
        $totalBytes     = collect(glob($dir . '/*.json'))->sum(function ($f) {
            $d = json_decode(file_get_contents($f), true);
            return (int) ($d['bytes'] ?? 0);
        });

        return response()->json([
            'status'         => 'success',
            'record'         => $record,
            'totalGenerated' => $totalGenerated,
            'storageBytes'   => $totalBytes ?: $bytes,
        ]);
    }

    public function deleteReport($id)
    {
        $row = DB::table('reports_archive')->where('report_id', $id)->first();
        if ($row) {
            $metaPath = storage_path('app/reports/' . $row->report_title . '.json');
            if (file_exists($metaPath)) {
                @unlink($metaPath);
            }
            DB::table('reports_archive')->where('report_id', $id)->delete();
        }

        $dir = storage_path('app/reports');
        $totalBytes = is_dir($dir) ? collect(glob($dir . '/*.json'))->sum(function ($f) {
            $d = json_decode(file_get_contents($f), true);
            return (int) ($d['bytes'] ?? 0);
        }) : 0;

        return response()->json([
            'status'       => 'success',
            'storageBytes' => $totalBytes,
        ]);
    }
}