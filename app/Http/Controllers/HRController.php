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

class HrController extends Controller
{
    use KPISharedHelpers;

    // =========================================================================
    // HR - DASHBOARD & AI INSIGHTS
    // =========================================================================
    public function dashboard(Request $request)
    {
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

        $kpiSetting   = KpiSetting::first();
        $tasksWeight  = (float) ($kpiSetting->tasks_weightage ?? 40);
        $attWeight    = (float) ($kpiSetting->attendance_weightage ?? 20);
        $leaderWeight = (float) ($kpiSetting->leader_weightage ?? 40);

        $rawOverloaded = User::whereIn(DB::raw('UPPER(TRIM(role))'), ['STAFF', 'WORKER'])
            ->where('kpi_score', '<', 75)
            ->orderBy('kpi_score', 'asc')
            ->get()
            ->map(function ($u) use ($deptNamesById, $unfinishedTasksByWorker, $tasksWeight, $attWeight, $leaderWeight) {
                $raw = $u->profile_photo;
                $photoUrl = null;
                if (!empty($raw)) {
                    $clean = ltrim($raw, '/');
                    $photoUrl = (str_starts_with($raw, 'http://') || str_starts_with($raw, 'https://') || str_starts_with($raw, '/'))
                        ? $raw
                        : (str_starts_with($clean, 'uploads/') || str_starts_with($clean, 'storage/')
                            ? asset($clean)
                            : asset('storage/' . $clean));
                }

                $deptName  = strtoupper(trim($deptNamesById[$u->department_id] ?? 'GENERAL'));
                $pending   = (int) ($unfinishedTasksByWorker[$u->worker_id] ?? 0);

                $latestEval = DB::table('monthly_evaluations')
                    ->where('worker_id', $u->worker_id)
                    ->orderByDesc('evaluation_year')
                    ->orderByDesc('evaluation_month')
                    ->first();

                $issueTag = 'KPI Below 75%';
                if ($pending >= 3 || ($latestEval && ((float) $latestEval->tasks_score / max(1, $tasksWeight)) < 0.70)) {
                    $issueTag = 'Low Task Completion';
                } elseif ($latestEval && ((float) $latestEval->attendance_score / max(1, $attWeight)) < 0.85) {
                    $issueTag = 'Attendance Deduction';
                } elseif ($latestEval && (float) $latestEval->leader_score > 0 && ((float) $latestEval->leader_score / max(1, $leaderWeight)) < 0.70) {
                    $issueTag = 'Low Leader Rating';
                }

                return [
                    'worker_id'        => $u->worker_id,
                    'full_name'        => $u->full_name,
                    'department'       => $deptName,
                    'kpi_score'        => round((float) ($u->kpi_score ?? 0), 1),
                    'unfinished_tasks' => $pending,
                    'issue_tag'        => $issueTag,
                    'profile_photo'    => $photoUrl,
                ];
            });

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

        $evalYear       = (int) date('Y');
        $evalMonth      = (int) date('n');
        $qNum           = (int) ceil($evalMonth / 3);
        $currentQuarter = 'Q' . $qNum;
        $prevQuarter    = 'Q' . ($qNum === 1 ? 4 : $qNum - 1);
        $quarterMonths  = [
            1 => [1, 2, 3],
            2 => [4, 5, 6],
            3 => [7, 8, 9],
            4 => [10, 11, 12],
        ][$qNum];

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
                ->get();

            $quarterEvals = DB::table('monthly_evaluations')
                ->whereIn('worker_id', $workerIds)
                ->where('evaluation_year', $evalYear)
                ->whereIn('evaluation_month', $quarterMonths)
                ->where('evaluation_status', '!=', 'PENDING')
                ->whereNotNull('submitted_by_leader')
                ->get();

            $currentMonthEvals = $quarterEvals->where('evaluation_month', $evalMonth);
            $hasCurrentSub     = $deptSubmissions->where('evaluation_month', $evalMonth)->isNotEmpty();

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

            $deptLeaderId = User::whereIn('department_id', $allDeptIdsWithSameName)
                ->whereRaw('UPPER(role) = ?', ['LEADER'])
                ->value('worker_id');

            $lowestStaffId = (clone $staffQuery)
                ->orderBy('kpi_score', 'asc')
                ->value('worker_id');

            $targetWorkerId = !$isComplete
                ? ($deptLeaderId ?? $lowestStaffId)
                : ($lowestStaffId ?? $deptLeaderId);

            return (object) [
                'department_name'   => $dept->department_name,
                'avg_kpi'           => round($avgKpi, 1),
                'total_staff'       => $staffCount,
                'submitted'         => $submittedCount,
                'total_submissions' => $staffCount,
                'status'            => $isComplete ? 'COMPLETE' : 'PENDING',
                'gold_badges'       => $goldCount,
                'silver_badges'     => $silverCount,
                'target_worker_id'  => $targetWorkerId,
            ];
        });

        $selectedDeptName = $request->get('dept_filter', 'WEBTECH');
        $matchingDeptIds = Department::where('department_name', 'LIKE', '%' . $selectedDeptName . '%')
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
            'badgeRankings',
            'selectedDeptName',
            'kpiTrend',
            'aiInsights',
            'aiSource'
        ));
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
    // HR - KPI MANAGEMENT
    // =========================================================================
    public function kpiManagement(Request $request)
    {
        $selectedQuarter = $request->get('quarter', 'Q' . (int) ceil(date('n') / 3));

        $masterDepartments = [
            'WebTech',
            'Production Team',
            'Creative Media',
            'Marketing',
            'Business Development',
            'Management',
        ];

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

        return view('hr-kpi_management', compact('departments', 'setting', 'selectedQuarter', 'components'));
    }

    public function updateFormula(Request $request)
    {
        $weights = $request->input('weights', []);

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

            KpiSetting::where('setting_id', 1)->update([
                'tasks_weightage'      => $coreMap['TASKS'] ?? 40,
                'attendance_weightage' => $coreMap['ATTENDANCE'] ?? 20,
                'leader_weightage'     => $coreMap['LEADER'] ?? 40,
                'updated_by'           => Auth::user()->worker_id ?? 'ILM1001',
            ]);
        } else {
            KpiSetting::where('setting_id', 1)->update([
                'tasks_weightage'      => $request->input('tasks_weightage'),
                'attendance_weightage' => $request->input('attendance_weightage'),
                'leader_weightage'     => $request->input('leader_weightage'),
            ]);
        }

        return back()->with('success', 'Weightage Formula & Evaluation Components updated successfully!');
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
        $deptName        = $request->input('department_name');
        $selectedQuarter = $request->input('quarter', 'Q' . (int) ceil(date('n') / 3));
        $targets         = $request->input('targets');
        $newScore        = $targets[$deptName] ?? null;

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

        return back()->with('success', 'Target score updated successfully!');
    }

    // =========================================================================
    // HR - REPORT ARCHIVE & GENERATION
    // =========================================================================
    public function report()
    {
        $rows = DB::table('reports_archive')
            ->orderByDesc('report_id')
            ->get();

        $typeReverseMap = [
            'DEPT_SUMMARY'      => ['type' => 'dept_summary',      'label' => 'Quarterly Department Performance Summary'],
            'EOM_WINNERS'       => ['type' => 'individual_audit',  'label' => 'Employee Individual KPI Evaluation Audit'],
            'LEAVE_AUDIT'       => ['type' => 'attendance_impact', 'label' => 'Emergency Leave & Attendance Impact'],
            'EXECUTIVE_SUMMARY' => ['type' => 'workload_health',   'label' => 'Overload & Workload Health Analysis'],
        ];

        $archives = $rows->map(function ($row) use ($typeReverseMap) {
            $metaPath = storage_path('app/reports/' . $row->report_title . '.json');
            $meta = file_exists($metaPath) ? json_decode(file_get_contents($metaPath), true) : [];
            $mapped = $typeReverseMap[$row->report_type] ?? ['type' => 'dept_summary', 'label' => $row->report_type];
            $extFormat = strtoupper(pathinfo($row->report_title, PATHINFO_EXTENSION) ?: $row->file_format);

            return [
                'id'        => (int) $row->report_id,
                'title'     => $row->report_title,
                'type'      => $meta['type'] ?? $mapped['type'],
                'typeName'  => $meta['typeName'] ?? $mapped['label'],
                'createdAt' => Carbon::parse($row->generated_at)->toIso8601String(),
                'format'    => $extFormat,
                'bytes'     => (int) ($meta['bytes'] ?? 1572864),
                'dept'      => $meta['dept'] ?? 'ALL',
                'deptLabel' => $meta['deptLabel'] ?? 'ALL DEPARTMENTS',
                'quarter'   => $meta['quarter'] ?? 'Q3 2026',
                'snapshot'  => $meta['snapshot'] ?? [
                    'headers' => ['Report Title', 'Type', 'Format', 'Generated By', 'Generated At'],
                    'rows'    => [[$row->report_title, $row->report_type, $row->file_format, $row->generated_by, $row->generated_at]],
                ],
            ];
        })->values()->all();

        $totalGenerated  = count($archives);
        $storageBytes    = collect($archives)->sum('bytes');
        $lastGeneratedAt = !empty($archives) ? $archives[0]['createdAt'] : null;

        return view('hr-report', compact(
            'archives',
            'totalGenerated',
            'storageBytes',
            'lastGeneratedAt'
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
            'WEBTECH' => 'WebTech',
            'RND'     => 'R&D',
            'VIDEO'   => 'Video Production',
            'GRAPHIC' => 'Graphic Design',
        ];

        $typeLabels = [
            'dept_summary'      => 'Quarterly Department Performance Summary',
            'individual_audit'  => 'Employee Individual KPI Evaluation Audit',
            'attendance_impact' => 'Emergency Leave & Attendance Impact',
            'workload_health'   => 'Overload & Workload Health Analysis',
        ];

        $deptLabels = [
            'ALL'     => 'ALL DEPARTMENTS',
            'WEBTECH' => 'Webtech',
            'RND'     => 'R&D',
            'VIDEO'   => 'Video Production',
            'GRAPHIC' => 'Graphic Design',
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

        if ($type === 'individual_audit') {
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
                $qEvals   = DB::table('monthly_evaluations')
                    ->where('worker_id', $u->worker_id)
                    ->where('evaluation_year', $reportYear)
                    ->whereIn('evaluation_month', $qMonths)
                    ->where('evaluation_status', '!=', 'PENDING')
                    ->get();

                $evalMonthsCount = $qEvals->pluck('evaluation_month')->unique()->count();
                $score  = $qEvals->isNotEmpty()
                    ? round((float) $qEvals->avg('total_score'), 1)
                    : (float) ($u->kpi_score ?? 0);
                $status = $score >= 85 ? 'PASSED' : ($score >= 70 ? 'GOOD' : 'WATCH');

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
            $headers = ['Employee', 'Department', 'Leave / Reason', 'KPI Impact', 'Status'];

            if (Schema::hasTable('emergency_leaves')) {
                $leaves = DB::table('emergency_leaves')
                    ->whereRaw('YEAR(COALESCE(leave_date, created_at)) = ?', [$reportYear])
                    ->whereRaw('MONTH(COALESCE(leave_date, created_at)) IN (' . implode(',', $qMonths) . ')')
                    ->get();
                foreach ($leaves as $lv) {
                    $u = User::where('worker_id', $lv->worker_id ?? '')->first();
                    $deptObj = $u ? Department::where('department_id', $u->department_id)->first() : null;
                    $deptName = $deptObj->department_name ?? 'General';

                    if ($deptCode !== 'ALL' && isset($deptMap[$deptCode]) && stripos($deptName, $deptMap[$deptCode]) === false) {
                        continue;
                    }

                    $st = strtoupper($lv->status ?? 'PENDING');
                    $rows[] = [
                        $u->full_name ?? ($lv->worker_id ?? 'Staff'),
                        $deptName,
                        $lv->reason ?? 'Emergency Leave',
                        $st === 'APPROVED' ? 'No deduction' : '-5%',
                        $st === 'APPROVED' ? 'APPROVED' : ($st === 'REJECTED' ? 'DEDUCTED' : 'WATCH')
                    ];
                }
            }

            if (empty($rows)) {
                $userQuery = User::where('role', '!=', 'HR');
                if ($deptCode !== 'ALL' && isset($deptMap[$deptCode])) {
                    $matchingIds = Department::where('department_name', 'LIKE', '%' . $deptMap[$deptCode] . '%')
                        ->pluck('department_id');
                    $userQuery->whereIn('department_id', $matchingIds);
                }

                foreach ($userQuery->get() as $u) {
                    $deptObj = Department::where('department_id', $u->department_id)->first();
                    $qAtt = DB::table('monthly_evaluations')
                        ->where('worker_id', $u->worker_id)
                        ->where('evaluation_year', $reportYear)
                        ->whereIn('evaluation_month', $qMonths)
                        ->avg('attendance_score');
                    $attScore = $qAtt !== null ? round((float) $qAtt, 1) : 20.0;
                    $rows[] = [
                        $u->full_name,
                        $deptObj->department_name ?? 'General',
                        'Quarter Attendance (' . $attScore . '/20)',
                        $attScore >= 18 ? 'No deduction' : '-5%',
                        $attScore >= 18 ? 'APPROVED' : 'WATCH'
                    ];
                }
            }
        } elseif ($type === 'workload_health') {
            $headers = ['Department', 'Total Staff', 'Quarter Tasks', 'Overloaded Staff', 'Status'];

            foreach ($departments->unique('department_name') as $d) {
                $allIds = Department::where('department_name', $d->department_name)->pluck('department_id');
                $staffQuery = User::whereIn('department_id', $allIds)->whereIn(DB::raw('UPPER(role)'), ['STAFF', 'WORKER']);
                $staffCount = (clone $staffQuery)->count();
                $overloaded = (clone $staffQuery)->where('kpi_score', '<', 75)->count();
                $workerIds  = (clone $staffQuery)->pluck('worker_id');
                $activeTasks = DB::table('tasks_etracker')
                    ->whereIn('worker_id', $workerIds)
                    ->whereRaw('YEAR(COALESCE(completion_date, synced_at)) = ?', [$reportYear])
                    ->whereRaw('MONTH(COALESCE(completion_date, synced_at)) IN (' . implode(',', $qMonths) . ')')
                    ->count();

                $status = $overloaded >= 2 ? 'RISK' : ($overloaded === 1 ? 'WATCH' : 'NORMAL');
                $rows[] = [
                    $d->department_name,
                    $staffCount . ' Staff',
                    $activeTasks . ' Tasks',
                    (string) $overloaded,
                    $status
                ];
            }
        } else {
            $headers = ['Department', 'Target', 'Quarter Avg', 'Monthly Reports (HR)', 'Status'];

            foreach ($departments->unique('department_name') as $d) {
                $allIds = Department::where('department_name', $d->department_name)->pluck('department_id');
                $staffQuery = User::whereIn('department_id', $allIds)->whereIn(DB::raw('UPPER(role)'), ['STAFF', 'WORKER']);
                $workerIds  = (clone $staffQuery)->pluck('worker_id');
                $target     = (float) ($d->target_score ?? 80);

                $subs = DB::table('hr_submissions')
                    ->where(DB::raw('UPPER(department_name)'), strtoupper(trim($d->department_name)))
                    ->where('evaluation_year', $reportYear)
                    ->whereIn('evaluation_month', $qMonths)
                    ->orderBy('evaluation_month')
                    ->get();

                $qEvals = DB::table('monthly_evaluations')
                    ->whereIn('worker_id', $workerIds)
                    ->where('evaluation_year', $reportYear)
                    ->whereIn('evaluation_month', $qMonths)
                    ->where('evaluation_status', '!=', 'PENDING')
                    ->get();

                if ($subs->isNotEmpty()) {
                    $avgKpi = round((float) $subs->avg('dept_avg_score'), 1);
                } elseif ($qEvals->isNotEmpty()) {
                    $avgKpi = round((float) $qEvals->avg('total_score'), 1);
                } else {
                    $avgKpi = round((clone $staffQuery)->avg('kpi_score') ?? 0, 1);
                }

                $subMonthsLabels = $subs->pluck('evaluation_month')
                    ->unique()
                    ->map(fn($m) => $monthNames[(int) $m] ?? $m)
                    ->implode(', ');
                $subSummary = $subs->count() . '/3 Months' . ($subMonthsLabels ? " ({$subMonthsLabels})" : ' (Pending)');

                $status = $avgKpi >= $target ? 'PASSED' : ($avgKpi >= ($target - 5) ? 'GOOD' : 'WATCH');
                $rows[] = [
                    $d->department_name,
                    $target . '%',
                    number_format($avgKpi, 1) . '%',
                    $subSummary,
                    $status
                ];
            }
        }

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
            'snapshot'  => [
                'headers' => $headers,
                'rows'    => $rows,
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

    // =========================================================================
    // HR - EMERGENCY LEAVE MODULE
    // =========================================================================
    public function getNotifications()
    {
        $meta      = $this->getEmergencyLeaveMeta();
        $pk        = $meta['pk'];
        $dateCol   = $meta['dateCol'];
        $statusCol = $meta['statusCol'];
        $notesCol  = $meta['notesCol'];

        $items = [];
        $pendingRows = DB::table('emergency_leaves')
            ->whereRaw("UPPER(TRIM(COALESCE(`{$statusCol}`, 'PENDING'))) = ?", ['PENDING'])
            ->orderByDesc($pk)
            ->get();

        foreach ($pendingRows as $lv) {
            $user = User::where('worker_id', $lv->worker_id ?? '')->first();
            $dept = $user ? Department::where('department_id', $user->department_id)->first() : null;

            $rawDate   = ($dateCol && !empty($lv->$dateCol)) ? $lv->$dateCol : date('Y-m-d');
            $isoDate   = substr((string) $rawDate, 0, 10);
            $fmtDate   = Carbon::parse($isoDate)->format('d/m/Y');
            $createdAt = !empty($lv->created_at)
                ? Carbon::parse($lv->created_at)->diffForHumans()
                : 'Just now';

            $items[] = [
                'id'         => (int) ($lv->$pk ?? 0),
                'worker_id'  => $lv->worker_id ?? '',
                'staff'      => $user->full_name ?? ($lv->staff_name ?? $lv->worker_id ?? 'Staff'),
                'department' => $dept->department_name ?? ($lv->department ?? 'General'),
                'leaveDate'  => $isoDate,
                'leaveLabel' => $fmtDate,
                'reason'     => $lv->reason ?? 'Emergency Leave',
                'notes'      => $notesCol ? ($lv->$notesCol ?? '') : '',
                'timeAgo'    => $createdAt,
            ];
        }

        return response()->json([
            'status' => 'success',
            'count'  => count($items),
            'items'  => $items,
        ]);
    }

    public function emerLeave()
    {
        $meta      = $this->getEmergencyLeaveMeta();
        $pk        = $meta['pk'];
        $dateCol   = $meta['dateCol'];
        $statusCol = $meta['statusCol'];
        $notesCol  = $meta['notesCol'];

        $staffList = User::where('role', '!=', 'HR')
            ->orderBy('full_name', 'asc')
            ->get()
            ->map(function ($u) {
                $dept = Department::where('department_id', $u->department_id)->first();
                return (object) [
                    'worker_id'       => $u->worker_id,
                    'full_name'       => $u->full_name,
                    'department_name' => $dept->department_name ?? 'General',
                ];
            });

        $pendingRequests = [];
        $auditLogs       = [];

        $leaves = DB::table('emergency_leaves')->orderBy($pk, 'desc')->get();

        foreach ($leaves as $index => $lv) {
            $user = User::where('worker_id', $lv->worker_id ?? '')->first();
            $dept = $user ? Department::where('department_id', $user->department_id)->first() : null;

            $rawDate       = ($dateCol && !empty($lv->$dateCol)) ? $lv->$dateCol : date('Y-m-d');
            $formattedDate = substr((string) $rawDate, 0, 10);
            $rawStatus     = trim((string) ($lv->$statusCol ?? ''));
            $statusLower   = $rawStatus === '' ? 'pending' : strtolower($rawStatus);

            $entry = [
                'id'          => (int) ($lv->$pk ?? ($index + 1)),
                'worker_id'   => $lv->worker_id ?? '',
                'staff'       => $user->full_name ?? ($lv->staff_name ?? $lv->worker_id ?? 'Staff'),
                'department'  => $dept->department_name ?? ($lv->department ?? 'General'),
                'leaveDate'   => $formattedDate,
                'reason'      => $lv->reason ?? 'Emergency Leave',
                'notes'       => $notesCol ? ($lv->$notesCol ?? '') : '',
                'status'      => $statusLower,
                'submittedAt' => !empty($lv->created_at)
                    ? Carbon::parse($lv->created_at)->diffForHumans()
                    : 'Recently',
            ];

            if ($statusLower === 'pending') {
                $pendingRequests[] = $entry;
            } else {
                $auditLogs[] = $entry;
            }
        }

        return view('hr-emergency_leave', compact('staffList', 'auditLogs', 'pendingRequests'));
    }

    public function storeEmerLeave(Request $request)
    {
        $validated = $request->validate([
            'leave_id'  => 'nullable|integer',
            'worker_id' => 'required|string',
            'leaveDate' => 'required|date',
            'reason'    => 'required|string|max:100',
            'notes'     => 'nullable|string|max:200',
            'status'    => 'required|in:approved,rejected',
        ]);

        $meta      = $this->getEmergencyLeaveMeta();
        $columns   = $meta['columns'];
        $pk        = $meta['pk'];
        $dateCol   = $meta['dateCol'];
        $statusCol = $meta['statusCol'];
        $notesCol  = $meta['notesCol'];
        $impactCol = $meta['impactCol'];

        $user        = User::where('worker_id', $validated['worker_id'])->first();
        $dept        = $user ? DB::table('departments')->where('department_id', $user->department_id)->first() : null;
        $statusLower = strtolower($validated['status']);
        $impactText  = $statusLower === 'approved' ? 'No Deduct' : '-5% Deducted';

        $pendingRow = null;
        if (!empty($validated['leave_id'])) {
            $pendingRow = DB::table('emergency_leaves')
                ->where($pk, $validated['leave_id'])
                ->whereRaw("UPPER(TRIM(COALESCE(`{$statusCol}`, 'PENDING'))) = ?", ['PENDING'])
                ->first();
        }
        if (!$pendingRow && $dateCol) {
            $pendingRow = DB::table('emergency_leaves')
                ->where('worker_id', $validated['worker_id'])
                ->where($dateCol, $validated['leaveDate'])
                ->whereRaw("UPPER(TRIM(COALESCE(`{$statusCol}`, 'PENDING'))) = ?", ['PENDING'])
                ->first();
        }

        if (!$pendingRow && $dateCol) {
            $finalizedExists = DB::table('emergency_leaves')
                ->where('worker_id', $validated['worker_id'])
                ->where($dateCol, $validated['leaveDate'])
                ->whereRaw("UPPER(TRIM(COALESCE(`{$statusCol}`, ''))) != ?", ['PENDING'])
                ->exists();

            if ($finalizedExists) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'This staff member already has a finalized emergency leave record on the selected date.'
                ], 422);
            }
        }

        $payload = [];
        if (in_array('worker_id', $columns))  $payload['worker_id']  = $validated['worker_id'];
        if ($dateCol)                         $payload[$dateCol]     = $validated['leaveDate'];
        if (in_array('reason', $columns))     $payload['reason']     = $validated['reason'];
        if ($notesCol)                        $payload[$notesCol]    = $validated['notes'] ?? '';
        $payload[$statusCol] = strtoupper($statusLower);
        if ($impactCol)                       $payload[$impactCol]   = $impactText;
        if (in_array('updated_at', $columns)) $payload['updated_at'] = now();

        if ($pendingRow) {
            DB::table('emergency_leaves')
                ->where($pk, $pendingRow->$pk)
                ->update($payload);
            $recordId = (int) $pendingRow->$pk;
        } else {
            if (in_array('created_at', $columns)) $payload['created_at'] = now();
            $recordId = (int) DB::table('emergency_leaves')->insertGetId($payload);
        }

        if ($statusLower === 'rejected' && $user) {
            $setting   = KpiSetting::first();
            $attWeight = (float) ($setting->attendance_weightage ?? 20);
            $deduction = round(5 * ($attWeight / 100), 2);

            $evalYear  = (int) date('Y');
            $evalMonth = (int) date('n');

            $evalRow = DB::table('monthly_evaluations')
                ->where('worker_id', $user->worker_id)
                ->where('evaluation_month', $evalMonth)
                ->where('evaluation_year', $evalYear)
                ->first();

            if ($evalRow) {
                $newEvalAtt = max(0, round(((float) $evalRow->attendance_score) - $deduction, 2));
                $newTotal   = round(((float) $evalRow->tasks_score) + $newEvalAtt + ((float) $evalRow->leader_score), 2);

                DB::table('monthly_evaluations')
                    ->where('evaluation_id', $evalRow->evaluation_id)
                    ->update([
                        'attendance_score' => $newEvalAtt,
                        'total_score'      => $newTotal,
                    ]);
            } else {
                $tasksScore = $this->calculateMonthlyTaskScore($user->worker_id, $evalYear, $evalMonth);
                $newEvalAtt = max(0, round($attWeight - $deduction, 2));

                DB::table('monthly_evaluations')->insert([
                    'worker_id'         => $user->worker_id,
                    'evaluation_month'  => $evalMonth,
                    'evaluation_year'   => $evalYear,
                    'tasks_score'       => $tasksScore,
                    'attendance_score'  => $newEvalAtt,
                    'leader_score'      => 0.00,
                    'total_score'       => round($tasksScore + $newEvalAtt, 2),
                    'eom_badge'         => 'NONE',
                    'evaluation_status' => 'PENDING',
                ]);
            }

            $userCols = Schema::getColumnListing('users');
            if (in_array('attendance_score', $userCols)) {
                $newAtt = max(0, ((float) ($user->attendance_score ?? 100)) - 5);
                DB::table('users')->where('worker_id', $user->worker_id)->update(['attendance_score' => $newAtt]);
            } elseif (in_array('kpi_score', $userCols) && $user->kpi_score !== null) {
                $newKpi = max(0, round(((float) $user->kpi_score) - $deduction, 1));
                DB::table('users')->where('worker_id', $user->worker_id)->update(['kpi_score' => $newKpi]);
            }
        }

        $remainingPending = DB::table('emergency_leaves')
            ->whereRaw("UPPER(TRIM(COALESCE(`{$statusCol}`, 'PENDING'))) = ?", ['PENDING'])
            ->count();

        return response()->json([
            'status'       => 'success',
            'pendingCount' => $remainingPending,
            'record'       => [
                'id'         => $recordId,
                'worker_id'  => $validated['worker_id'],
                'staff'      => $user->full_name ?? $validated['worker_id'],
                'department' => $dept->department_name ?? 'General',
                'leaveDate'  => $validated['leaveDate'],
                'reason'     => $validated['reason'],
                'notes'      => $validated['notes'] ?? '',
                'status'     => $statusLower,
            ],
        ]);
    }
}