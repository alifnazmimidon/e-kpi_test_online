<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Traits\KPISharedHelpers;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LeaderController extends Controller
{
    use KPISharedHelpers;

    private function resolveLeaderDepartment($user): array
    {
        $matchingDeptIds = [];
        $deptName = 'WebTech';

        if (!empty($user->department_id)) {
            $matchingDeptIds[] = (int) $user->department_id;
            $dept = DB::table('departments')
                ->where('department_id', $user->department_id)
                ->first();

            if ($dept && !empty($dept->department_name)) {
                $deptName = $dept->department_name;
                $sameNameIds = DB::table('departments')
                    ->where('department_name', 'LIKE', '%' . trim($deptName) . '%')
                    ->pluck('department_id')
                    ->map(fn($id) => (int) $id)
                    ->toArray();
                $matchingDeptIds = array_values(array_unique(array_merge($matchingDeptIds, $sameNameIds)));
            }
        } else {
            $dept = DB::table('departments')->orderBy('department_id')->first();
            if ($dept) {
                $deptName = $dept->department_name;
                $matchingDeptIds = DB::table('departments')
                    ->where('department_name', 'LIKE', '%' . trim($deptName) . '%')
                    ->pluck('department_id')
                    ->map(fn($id) => (int) $id)
                    ->toArray();
            }
        }

        return [$matchingDeptIds, $deptName];
    }

    private function resolveLeaderPhoto($user): string
    {
        if (empty($user->profile_photo)) {
            return '';
        }

        $clean = ltrim($user->profile_photo, '/');
        if (str_starts_with($user->profile_photo, 'http://') || str_starts_with($user->profile_photo, 'https://') || str_starts_with($user->profile_photo, '/')) {
            return $user->profile_photo;
        }

        return (str_starts_with($clean, 'uploads/') || str_starts_with($clean, 'storage/'))
            ? asset($clean)
            : asset('storage/' . $clean);
    }

    private function getActiveLeaderCriteria(): array
    {
        $defaults = [
            ['key' => 'q1', 'label' => 'Work Quality & Output Accuracy', 'description' => '', 'weightage' => 0, 'is_custom' => false],
            ['key' => 'q2', 'label' => 'Problem Solving & Technical Skill', 'description' => '', 'weightage' => 0, 'is_custom' => false],
            ['key' => 'q3', 'label' => 'Teamwork & Communication', 'description' => '', 'weightage' => 0, 'is_custom' => false],
            ['key' => 'q4', 'label' => 'Initiative & Discipline', 'description' => '', 'weightage' => 0, 'is_custom' => false],
        ];

        if (!Schema::hasTable('kpi_components')) {
            return $defaults;
        }

        $customRows = DB::table('kpi_components')
            ->where('is_active', true)
            ->where('is_system', false)
            ->orderBy('component_id')
            ->get();

        $criteria = $defaults;
        foreach ($customRows as $row) {
            $criteria[] = [
                'key'         => 'c_' . $row->component_id,
                'label'       => $row->component_name,
                'description' => $row->description ?? '',
                'weightage'   => (float) ($row->weightage ?? 0),
                'is_custom'   => true,
            ];
        }

        return $criteria;
    }

    private function getTotalLeaderWeightage(array $weights): float
    {
        $customWeight = 0.0;
        if (Schema::hasTable('kpi_components')) {
            $customWeight = (float) DB::table('kpi_components')
                ->where('is_active', true)
                ->where('is_system', false)
                ->sum('weightage');
        }

        return round((float) ($weights['leader'] ?? 40) + $customWeight, 2);
    }

    // =========================================================================
    // LEADER MODULE - DASHBOARD
    // =========================================================================
    private function buildDashboardPayload(): array
    {
        $user = Auth::user();
        [$matchingDeptIds, $deptName] = $this->resolveLeaderDepartment($user);

        $evalYear       = (int) date('Y');
        $evalMonth      = (int) date('n');
        $weights        = $this->getActiveKpiWeights();
        $totalLeaderMax = $this->getTotalLeaderWeightage($weights);
        $qMeta          = $this->getQuarterMetaForDate($evalYear, $evalMonth);
        $lockState      = $this->getDepartmentSubmissionLockState($deptName, $evalYear, $evalMonth);

        $staffRows = User::whereIn('department_id', $matchingDeptIds)
            ->whereIn(DB::raw('UPPER(role)'), ['STAFF', 'WORKER'])
            ->where('worker_id', '!=', $user->worker_id)
            ->orderBy('full_name')
            ->get();

        $staffList = $staffRows->map(function ($staff) use ($evalMonth, $evalYear, $weights) {
            $eval = DB::table('monthly_evaluations')
                ->where('worker_id', $staff->worker_id)
                ->where('evaluation_month', $evalMonth)
                ->where('evaluation_year', $evalYear)
                ->first();

            if ($eval) {
                $taskScore = round((float) $eval->tasks_score, 1);
                $attScore  = round((float) $eval->attendance_score, 1);
            } else {
                $taskScore = round($this->calculateMonthlyTaskScore($staff->worker_id, $evalYear, $evalMonth), 1);
                $attScore  = round($weights['attendance'], 1);
            }

            $isPending = !$eval || (strtoupper((string) $eval->evaluation_status) === 'PENDING' && empty($eval->submitted_by_leader));

            $remarkText = $eval->remark ?? '';
            if (empty($remarkText) && $eval && Schema::hasTable('leader_rating_details')) {
                $remarkText = (string) (DB::table('leader_rating_details')
                    ->where('evaluation_id', $eval->evaluation_id)
                    ->value('remarks') ?? '');
            }

            return [
                'id'          => $staff->worker_id,
                'name'        => $staff->full_name,
                'designation' => $staff->designation ?? 'Staff',
                'photo'       => $this->resolveLeaderPhoto($staff),
                'kpi'         => $taskScore,
                'attendance'  => $attScore,
                'rating'      => $isPending ? null : round((float) $eval->leader_score, 1),
                'remark'      => $remarkText,
            ];
        })->values()->all();

        $prevAvg = DB::table('monthly_evaluations as me')
            ->join('users as u', 'u.worker_id', '=', 'me.worker_id')
            ->whereIn('u.department_id', $matchingDeptIds)
            ->whereIn(DB::raw('UPPER(u.role)'), ['STAFF', 'WORKER'])
            ->where(function ($q) use ($evalYear, $evalMonth) {
                $q->where('me.evaluation_year', '<', $evalYear)
                  ->orWhere(function ($q2) use ($evalYear, $evalMonth) {
                      $q2->where('me.evaluation_year', $evalYear)
                         ->where('me.evaluation_month', '<', $evalMonth);
                  });
            })
            ->where('me.evaluation_status', '!=', 'PENDING')
            ->avg('me.total_score');

        return [
            'deptName'        => strtoupper($deptName),
            'deptLabel'       => $deptName,
            'evalMonth'       => $evalMonth,
            'evalYear'        => $evalYear,
            'quarterMeta'     => $qMeta,
            'hrLockState'     => $lockState,
            'cutoffDay'       => (int) Carbon::parse($qMeta['dueDate'])->day,
            'goldThreshold'   => $weights['gold'],
            'silverThreshold' => $weights['silver'],
            'bronzeThreshold' => $weights['bronze'],
            'weights'         => [
                'tasks'      => $weights['tasks'],
                'attendance' => $weights['attendance'],
                'leader'     => $totalLeaderMax,
            ],
            'lastQuarterAvg'  => $prevAvg ? round((float) $prevAvg, 1) : 85.9,
            'staffList'       => $staffList,
            'leader'          => [
                'id'    => $user->worker_id,
                'name'  => $user->full_name,
                'title' => $user->designation ?: ($deptName . ' Team Lead'),
                'photo' => $this->resolveLeaderPhoto($user),
            ],
        ];
    }

    public function dashboard()
    {
        $seedData = $this->buildDashboardPayload();
        return view('leader-dashboard', compact('seedData'));
    }

    public function dashboardData()
    {
        return response()->json($this->buildDashboardPayload());
    }

    public function saveRating(Request $request)
    {
        $validated = $request->validate([
            'worker_id' => 'required|string|exists:users,worker_id',
            'eval'      => 'required|array',
            'eval.q1'   => 'required|numeric|min:0|max:10',
            'eval.q2'   => 'required|numeric|min:0|max:10',
            'eval.q3'   => 'required|numeric|min:0|max:10',
            'eval.q4'   => 'required|numeric|min:0|max:10',
            'remark'    => 'required|string|min:15|max:1000',
        ], [
            'remark.required' => 'Please provide a clear justification for this rating.',
            'remark.min'      => 'Justification must be at least 15 characters long.',
        ]);

        $leader   = Auth::user();
        $evalYear = (int) date('Y');
        $evalMonth = (int) date('n');
        [, $deptName] = $this->resolveLeaderDepartment($leader);
        $lockState = $this->getDepartmentSubmissionLockState($deptName, $evalYear, $evalMonth);

        if ($lockState['isLocked']) {
            return response()->json([
                'status'  => 'error',
                'message' => "Laporan {$lockState['quarter']} telah dihantar kepada HR dan dikunci. Sila mohon buka kunci daripada HR untuk menyunting.",
            ], 423);
        }

        $workerId       = $validated['worker_id'];
        $remark         = trim($validated['remark']);
        $weights        = $this->getActiveKpiWeights();
        $totalLeaderMax = $this->getTotalLeaderWeightage($weights);

        $existing = DB::table('monthly_evaluations')
            ->where('worker_id', $workerId)
            ->where('evaluation_month', $evalMonth)
            ->where('evaluation_year', $evalYear)
            ->first();

        if ($existing && strtoupper((string) $existing->evaluation_status) !== 'PENDING' && (float) $existing->leader_score > 0) {
            return response()->json([
                'status'  => 'error',
                'message' => 'This staff evaluation is already submitted. Please use the Revise button to edit on the Input Rating page.',
            ], 422);
        }

        if ($existing) {
            $tasksScore = (float) $existing->tasks_score;
            $attScore   = (float) $existing->attendance_score;
        } else {
            $tasksScore = $this->calculateMonthlyTaskScore($workerId, $evalYear, $evalMonth);
            $attScore   = round($weights['attendance'], 2);
        }

        $criteria = [
            'q1' => round((float) $validated['eval']['q1'], 1),
            'q2' => round((float) $validated['eval']['q2'], 1),
            'q3' => round((float) $validated['eval']['q3'], 1),
            'q4' => round((float) $validated['eval']['q4'], 1),
        ];

        $rawLeaderSum = array_sum($criteria);
        $rating       = round(($rawLeaderSum / 40.0) * $totalLeaderMax, 2);
        $totalScore   = round($tasksScore + $attScore + $rating, 2);
        $status       = $totalScore >= $weights['gold'] ? 'EXCELLENCE' : ($totalScore >= $weights['silver'] ? 'GOOD' : 'ATTENTION');
        $submittedAt  = now();

        $payload = [
            'leader_score'        => $rating,
            'total_score'         => $totalScore,
            'evaluation_status'   => $status,
            'submitted_by_leader' => $leader->worker_id,
            'submitted_at'        => $submittedAt,
        ];

        if (Schema::hasColumn('monthly_evaluations', 'criteria_scores')) {
            $payload['criteria_scores'] = json_encode($criteria);
        }
        if (Schema::hasColumn('monthly_evaluations', 'remark')) {
            $payload['remark'] = $remark;
        }

        if ($existing) {
            DB::table('monthly_evaluations')
                ->where('evaluation_id', $existing->evaluation_id)
                ->update($payload);
            $evaluationId = (int) $existing->evaluation_id;
        } else {
            $evaluationId = (int) DB::table('monthly_evaluations')->insertGetId(array_merge([
                'worker_id'        => $workerId,
                'evaluation_month' => $evalMonth,
                'evaluation_year'  => $evalYear,
                'tasks_score'      => $tasksScore,
                'attendance_score' => $attScore,
                'eom_badge'        => 'NONE',
            ], $payload));
        }

        $this->syncLeaderRatingDetails($evaluationId, $criteria, $remark);
        User::where('worker_id', $workerId)->update(['kpi_score' => $totalScore]);

        $staffUser = User::where('worker_id', $workerId)->first();
        $assignedBadge = 'NONE';
        if ($staffUser && $staffUser->department_id) {
            $dept = DB::table('departments')
                ->where('department_id', $staffUser->department_id)
                ->first();
            $deptIds = $dept
                ? DB::table('departments')->where('department_name', $dept->department_name)->pluck('department_id')->toArray()
                : [$staffUser->department_id];

            $qualify   = $weights['silver'];
            $deptStaff = User::whereIn('department_id', $deptIds)->whereIn(DB::raw('UPPER(role)'), ['STAFF', 'WORKER'])->pluck('worker_id')->toArray();

            DB::table('monthly_evaluations')
                ->whereIn('worker_id', $deptStaff)
                ->where('evaluation_month', $evalMonth)
                ->where('evaluation_year', $evalYear)
                ->update(['eom_badge' => 'NONE']);

            $topRanked = DB::table('monthly_evaluations')
                ->whereIn('worker_id', $deptStaff)
                ->where('evaluation_month', $evalMonth)
                ->where('evaluation_year', $evalYear)
                ->where('evaluation_status', '!=', 'PENDING')
                ->where('total_score', '>=', $qualify)
                ->orderByDesc('total_score')
                ->orderByDesc('leader_score')
                ->limit(2)
                ->get();

            if (isset($topRanked[0])) {
                DB::table('monthly_evaluations')
                    ->where('evaluation_id', $topRanked[0]->evaluation_id)
                    ->update(['eom_badge' => 'GOLD']);
            }
            if (isset($topRanked[1])) {
                DB::table('monthly_evaluations')
                    ->where('evaluation_id', $topRanked[1]->evaluation_id)
                    ->update(['eom_badge' => 'SILVER']);
            }

            $assignedBadge = (string) (DB::table('monthly_evaluations')
                ->where('evaluation_id', $evaluationId)
                ->value('eom_badge') ?? 'NONE');
        }

        return response()->json([
            'status'  => 'success',
            'receipt' => [
                'evaluationId'    => $evaluationId,
                'workerId'        => $workerId,
                'staffName'       => $staffUser->full_name ?? $workerId,
                'designation'     => $staffUser->designation ?? 'Staff',
                'period'          => date('F Y', mktime(0, 0, 0, $evalMonth, 1, $evalYear)),
                'criteria'        => $criteria,
                'rawLeaderSum'    => round($rawLeaderSum, 1),
                'maxRawSum'       => 40,
                'tasksScore'      => round($tasksScore, 1),
                'attendanceScore' => round($attScore, 1),
                'leaderScore'     => round($rating, 1),
                'totalScore'      => round($totalScore, 1),
                'weights'         => [
                    'tasks'      => $weights['tasks'],
                    'attendance' => $weights['attendance'],
                    'leader'     => $totalLeaderMax,
                ],
                'status'          => $status,
                'badge'           => $assignedBadge,
                'remark'          => $remark,
                'evaluatedBy'     => $leader->full_name,
                'submittedAt'     => $submittedAt->format('d M Y, h:i A'),
            ],
            'payload' => $this->buildDashboardPayload(),
        ]);
    }

    public function sendReminder(Request $request)
    {
        $payload = $this->buildDashboardPayload();
        $pending = collect($payload['staffList'])->whereNull('rating')->pluck('name')->values()->all();

        return response()->json([
            'status'  => 'success',
            'pending' => $pending,
        ]);
    }

    // =========================================================================
    // LEADER MODULE - INPUT RATING (DYNAMIC CRITERIA FROM HR + HR LOCK GUARD)
    // =========================================================================
    private function buildInputRatingPayload(): array
    {
        $user = Auth::user();

        if (!Schema::hasColumn('monthly_evaluations', 'criteria_scores')) {
            Schema::table('monthly_evaluations', function ($table) {
                $table->text('criteria_scores')->nullable();
            });
        }

        [$matchingDeptIds, $deptName] = $this->resolveLeaderDepartment($user);

        $evalYear       = (int) date('Y');
        $evalMonth      = (int) date('n');
        $weights        = $this->getActiveKpiWeights();
        $criteriaList   = $this->getActiveLeaderCriteria();
        $totalLeaderMax = $this->getTotalLeaderWeightage($weights);
        $qMeta          = $this->getQuarterMetaForDate($evalYear, $evalMonth);
        $lockState      = $this->getDepartmentSubmissionLockState($deptName, $evalYear, $evalMonth);

        $thresholds = [
            'gold'   => $weights['gold'],
            'silver' => $weights['silver'],
            'bronze' => $weights['bronze'],
        ];

        $staffRows = User::whereIn('department_id', $matchingDeptIds)
            ->whereIn(DB::raw('UPPER(role)'), ['STAFF', 'WORKER'])
            ->where('worker_id', '!=', $user->worker_id)
            ->orderBy('full_name', 'asc')
            ->get();

        $members = $staffRows->map(function ($staff) use ($evalMonth, $evalYear, $weights, $criteriaList, $totalLeaderMax) {
            $eval = DB::table('monthly_evaluations')
                ->where('worker_id', $staff->worker_id)
                ->where('evaluation_month', $evalMonth)
                ->where('evaluation_year', $evalYear)
                ->first();

            $taskBreakdown = $this->getWorkerMonthlyTaskBreakdown($staff->worker_id, $evalYear, $evalMonth);

            if ($eval) {
                $taskScore = round((float) $eval->tasks_score, 1);
                $attScore  = round((float) $eval->attendance_score, 1);
            } else {
                $taskScore = round($taskBreakdown['score'], 1);
                $attScore  = round($weights['attendance'], 1);
            }

            $uiStatus = 'PENDING';
            if ($eval) {
                $rawStatus = strtoupper($eval->evaluation_status ?? 'PENDING');
                if ($rawStatus === 'DRAFT') {
                    $uiStatus = 'DRAFT';
                } elseif ($rawStatus !== 'PENDING' && !empty($eval->submitted_by_leader)) {
                    $uiStatus = 'SUBMITTED';
                } elseif ($rawStatus === 'PENDING' && (!empty($eval->criteria_scores) || (float) $eval->leader_score > 0 || !empty($eval->remark))) {
                    $uiStatus = 'DRAFT';
                }
            }

            $criteria = [];
            foreach ($criteriaList as $c) {
                $criteria[$c['key']] = null;
            }

            if ($eval && !empty($eval->criteria_scores)) {
                $decoded = json_decode($eval->criteria_scores, true);
                if (is_array($decoded)) {
                    foreach ($criteriaList as $c) {
                        $k = $c['key'];
                        $criteria[$k] = isset($decoded[$k]) && $decoded[$k] !== null ? (float) $decoded[$k] : null;
                    }
                }
            } elseif ($eval && (float) $eval->leader_score > 0 && $uiStatus !== 'PENDING') {
                $count = max(1, count($criteriaList));
                $maxRaw = $count * 10.0;
                $scaledBack = min($maxRaw, ((float) $eval->leader_score / max(1, $totalLeaderMax)) * $maxRaw);
                $base = min(10.0, floor(($scaledBack / $count) * 2) / 2);
                $remSteps = (int) round(($scaledBack - ($base * $count)) / 0.5);
                foreach ($criteriaList as $idx => $c) {
                    $criteria[$c['key']] = min(10.0, $base + ($idx < $remSteps ? 0.5 : 0.0));
                }
            }

            $remarkText = $eval->remark ?? '';
            if (empty($remarkText) && $eval && Schema::hasTable('leader_rating_details')) {
                $remarkText = (string) (DB::table('leader_rating_details')
                    ->where('evaluation_id', $eval->evaluation_id)
                    ->value('remarks') ?? '');
            }

            return [
                'id'              => $staff->worker_id,
                'name'            => $staff->full_name,
                'designation'     => $staff->designation ?? 'Staff',
                'photo'           => $this->resolveLeaderPhoto($staff),
                'taskScore'       => $taskScore,
                'taskBreakdown'   => $taskBreakdown,
                'attendanceScore' => $attScore,
                'leaderScore'     => $eval ? round((float) $eval->leader_score, 1) : 0.0,
                'totalScore'      => $eval ? round((float) $eval->total_score, 1) : round($taskScore + $attScore, 1),
                'eomBadge'        => $eval->eom_badge ?? 'NONE',
                'eval'            => $criteria,
                'remark'          => $remarkText,
                'status'          => $uiStatus,
                'submittedAt'     => ($uiStatus === 'SUBMITTED' && !empty($eval->submitted_at))
                    ? Carbon::parse($eval->submitted_at)->toIso8601String()
                    : null,
            ];
        })->values()->all();

        return [
            'deptName'      => strtoupper($deptName),
            'deptLabel'     => $deptName,
            'evalMonth'     => $evalMonth,
            'evalYear'      => $evalYear,
            'quarterMeta'   => $qMeta,
            'hrLockState'   => $lockState,
            'taskBenchmark' => $weights['taskBenchmark'],
            'criteriaList'  => $criteriaList,
            'weights'       => [
                'tasks'      => $weights['tasks'],
                'attendance' => $weights['attendance'],
                'leader'     => $totalLeaderMax,
            ],
            'thresholds'    => $thresholds,
            'members'       => $members,
            'leader'        => [
                'id'    => $user->worker_id,
                'name'  => $user->full_name,
                'title' => $user->designation ?: ($deptName . ' Team Lead'),
                'photo' => $this->resolveLeaderPhoto($user),
            ],
        ];
    }

    public function inputRating(Request $request)
    {
        $seedData = $this->buildInputRatingPayload();
        $seedData['initialMemberId'] = $request->query('worker_id', '');

        return view('leader-input_rating', compact('seedData'));
    }

    public function inputRatingData()
    {
        return response()->json($this->buildInputRatingPayload());
    }

    public function saveMemberTasks(Request $request)
    {
        $validated = $request->validate([
            'worker_id'    => 'required|string|exists:users,worker_id',
            'easy_done'    => 'required|integer|min:0|max:100',
            'easy_pending' => 'required|integer|min:0|max:100',
            'hard_done'    => 'required|integer|min:0|max:100',
            'hard_pending' => 'required|integer|min:0|max:100',
        ]);

        $leader    = Auth::user();
        $evalYear  = (int) date('Y');
        $evalMonth = (int) date('n');
        [, $deptName] = $this->resolveLeaderDepartment($leader);
        $lockState = $this->getDepartmentSubmissionLockState($deptName, $evalYear, $evalMonth);

        if ($lockState['isLocked']) {
            return response()->json([
                'status'  => 'error',
                'message' => "Rekod tugasan untuk {$lockState['quarter']} telah dikunci selepas penyerahan kepada HR. Mohon buka kunci daripada HR untuk menyunting.",
            ], 423);
        }

        $breakdown = $this->syncWorkerMonthlyTasks(
            $validated['worker_id'],
            $evalYear,
            $evalMonth,
            (int) $validated['easy_done'],
            (int) $validated['easy_pending'],
            (int) $validated['hard_done'],
            (int) $validated['hard_pending']
        );

        return response()->json([
            'status'    => 'success',
            'breakdown' => $breakdown,
            'payload'   => $this->buildInputRatingPayload(),
        ]);
    }

    public function saveInputRating(Request $request)
    {
        $criteriaList = $this->getActiveLeaderCriteria();
        $rules = [
            'worker_id' => 'required|string|exists:users,worker_id',
            'action'    => 'required|in:draft,submit,revise',
            'eval'      => 'required|array',
            'remark'    => 'nullable|string|max:1000',
        ];
        foreach ($criteriaList as $c) {
            $rules['eval.' . $c['key']] = 'nullable|numeric|min:0|max:10';
        }

        $validated = $request->validate($rules);

        $leader    = Auth::user();
        $evalYear  = (int) date('Y');
        $evalMonth = (int) date('n');
        [, $deptName] = $this->resolveLeaderDepartment($leader);
        $lockState = $this->getDepartmentSubmissionLockState($deptName, $evalYear, $evalMonth);

        if ($lockState['isLocked']) {
            return response()->json([
                'status'  => 'error',
                'message' => "Laporan {$lockState['quarter']} telah diserahkan kepada HR dan dikunci ({$lockState['lockStatus']}). Sila mohon kelulusan buka kunci daripada HR terlebih dahulu.",
            ], 423);
        }

        if (!Schema::hasColumn('monthly_evaluations', 'criteria_scores')) {
            Schema::table('monthly_evaluations', function ($table) {
                $table->text('criteria_scores')->nullable();
            });
        }

        $workerId       = $validated['worker_id'];
        $action         = $validated['action'];
        $remark         = trim((string) ($validated['remark'] ?? ''));
        $weights        = $this->getActiveKpiWeights();
        $totalLeaderMax = $this->getTotalLeaderWeightage($weights);

        $evalVals = [];
        foreach ($criteriaList as $c) {
            $k = $c['key'];
            $evalVals[$k] = isset($validated['eval'][$k]) && $validated['eval'][$k] !== ''
                ? round((float) $validated['eval'][$k], 1)
                : null;
        }

        $criteriaCount = max(1, count($criteriaList));
        $maxRawSum     = $criteriaCount * 10.0;

        if ($action === 'submit') {
            foreach ($criteriaList as $c) {
                if ($evalVals[$c['key']] === null) {
                    return response()->json([
                        'status'  => 'error',
                        'message' => "Please fill in all {$criteriaCount} criteria before submitting.",
                    ], 422);
                }
            }
            if (mb_strlen($remark) < 15) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Please provide an evaluation justification (minimum 15 characters) explaining why this rating was given.',
                ], 422);
            }
        }

        $existing = DB::table('monthly_evaluations')
            ->where('worker_id', $workerId)
            ->where('evaluation_month', $evalMonth)
            ->where('evaluation_year', $evalYear)
            ->first();

        if ($existing) {
            $tasksScore = (float) $existing->tasks_score;
            $attScore   = (float) $existing->attendance_score;
        } else {
            $tasksScore = $this->calculateMonthlyTaskScore($workerId, $evalYear, $evalMonth);
            $attScore   = round($weights['attendance'], 2);
        }

        $allNull      = collect($evalVals)->every(fn($v) => $v === null);
        $rawLeaderSum = collect($evalVals)->filter(fn($v) => $v !== null)->sum();
        $leaderScore  = round(($rawLeaderSum / $maxRawSum) * $totalLeaderMax, 2);
        $totalScore   = round($tasksScore + $attScore + $leaderScore, 2);
        $submittedAt  = now();

        if ($action === 'submit') {
            $dbStatus = $totalScore >= $weights['gold'] ? 'EXCELLENCE' : ($totalScore >= $weights['silver'] ? 'GOOD' : 'ATTENTION');
            $payload = [
                'leader_score'        => $leaderScore,
                'total_score'         => $totalScore,
                'criteria_scores'     => json_encode($evalVals),
                'evaluation_status'   => $dbStatus,
                'submitted_by_leader' => $leader->worker_id,
                'submitted_at'        => $submittedAt,
            ];
        } else {
            $payload = [
                'leader_score'        => $leaderScore,
                'total_score'         => $totalScore,
                'criteria_scores'     => $allNull ? null : json_encode($evalVals),
                'eom_badge'           => 'NONE',
                'evaluation_status'   => 'PENDING',
                'submitted_by_leader' => null,
                'submitted_at'        => null,
            ];
        }

        if (Schema::hasColumn('monthly_evaluations', 'remark')) {
            $payload['remark'] = $remark !== '' ? $remark : null;
        }

        if ($existing) {
            DB::table('monthly_evaluations')
                ->where('evaluation_id', $existing->evaluation_id)
                ->update($payload);
            $evaluationId = (int) $existing->evaluation_id;
        } else {
            $evaluationId = (int) DB::table('monthly_evaluations')->insertGetId(array_merge([
                'worker_id'        => $workerId,
                'evaluation_month' => $evalMonth,
                'evaluation_year'  => $evalYear,
                'tasks_score'      => $tasksScore,
                'attendance_score' => $attScore,
                'eom_badge'        => 'NONE',
            ], $payload));
        }

        if ($action === 'submit') {
            $this->syncLeaderRatingDetails($evaluationId, $evalVals, $remark);
            User::where('worker_id', $workerId)->update(['kpi_score' => $totalScore]);

            $staffUser = User::where('worker_id', $workerId)->first();
            $assignedBadge = 'NONE';
            if ($staffUser && $staffUser->department_id) {
                $dept = DB::table('departments')
                    ->where('department_id', $staffUser->department_id)
                    ->first();
                $deptIds = $dept
                    ? DB::table('departments')->where('department_name', $dept->department_name)->pluck('department_id')->toArray()
                    : [$staffUser->department_id];

                $qualify   = $weights['silver'];
                $deptStaff = User::whereIn('department_id', $deptIds)->whereIn(DB::raw('UPPER(role)'), ['STAFF', 'WORKER'])->pluck('worker_id')->toArray();

                DB::table('monthly_evaluations')
                    ->whereIn('worker_id', $deptStaff)
                    ->where('evaluation_month', $evalMonth)
                    ->where('evaluation_year', $evalYear)
                    ->update(['eom_badge' => 'NONE']);

                $topRanked = DB::table('monthly_evaluations')
                    ->whereIn('worker_id', $deptStaff)
                    ->where('evaluation_month', $evalMonth)
                    ->where('evaluation_year', $evalYear)
                    ->where('evaluation_status', '!=', 'PENDING')
                    ->where('total_score', '>=', $qualify)
                    ->orderByDesc('total_score')
                    ->orderByDesc('leader_score')
                    ->limit(2)
                    ->get();

                if (isset($topRanked[0])) {
                    DB::table('monthly_evaluations')
                        ->where('evaluation_id', $topRanked[0]->evaluation_id)
                        ->update(['eom_badge' => 'GOLD']);
                }
                if (isset($topRanked[1])) {
                    DB::table('monthly_evaluations')
                        ->where('evaluation_id', $topRanked[1]->evaluation_id)
                        ->update(['eom_badge' => 'SILVER']);
                }

                $assignedBadge = (string) (DB::table('monthly_evaluations')
                    ->where('evaluation_id', $evaluationId)
                    ->value('eom_badge') ?? 'NONE');
            }

            return response()->json([
                'status'  => 'success',
                'receipt' => [
                    'evaluationId'    => $evaluationId,
                    'workerId'        => $workerId,
                    'staffName'       => $staffUser->full_name ?? $workerId,
                    'designation'     => $staffUser->designation ?? 'Staff',
                    'period'          => date('F Y', mktime(0, 0, 0, $evalMonth, 1, $evalYear)),
                    'criteria'        => $evalVals,
                    'criteriaList'    => $criteriaList,
                    'rawLeaderSum'    => round($rawLeaderSum, 1),
                    'maxRawSum'       => (int) $maxRawSum,
                    'tasksScore'      => round($tasksScore, 1),
                    'attendanceScore' => round($attScore, 1),
                    'leaderScore'     => round($leaderScore, 1),
                    'totalScore'      => round($totalScore, 1),
                    'weights'         => [
                        'tasks'      => $weights['tasks'],
                        'attendance' => $weights['attendance'],
                        'leader'     => $totalLeaderMax,
                    ],
                    'status'          => $dbStatus,
                    'badge'           => $assignedBadge,
                    'remark'          => $remark,
                    'evaluatedBy'     => $leader->full_name,
                    'submittedAt'     => $submittedAt->format('d M Y, h:i A'),
                ],
                'payload' => $this->buildInputRatingPayload(),
            ]);
        }

        return response()->json([
            'status'  => 'success',
            'payload' => $this->buildInputRatingPayload(),
        ]);
    }

    // =========================================================================
    // LEADER MODULE - TEAM STATUS (CALIBRATION, WORKLOAD & 6-MONTH TREND)
    // =========================================================================
    private function buildTeamStatusPayload(): array
    {
        $user = Auth::user();
        [$matchingDeptIds, $deptName] = $this->resolveLeaderDepartment($user);

        $evalYear       = (int) date('Y');
        $evalMonth      = (int) date('n');
        $weights        = $this->getActiveKpiWeights();
        $totalLeaderMax = $this->getTotalLeaderWeightage($weights);

        $thresholds = [
            'gold'   => $weights['gold'],
            'silver' => $weights['silver'],
            'bronze' => $weights['bronze'],
        ];

        $staffRows = User::whereIn('department_id', $matchingDeptIds)
            ->whereIn(DB::raw('UPPER(role)'), ['STAFF', 'WORKER'])
            ->where('worker_id', '!=', $user->worker_id)
            ->orderBy('full_name', 'asc')
            ->get();

        $staffIds = $staffRows->pluck('worker_id')->all();

        // Bina senarai 6 bulan terakhir (tertua -> semasa) untuk graf trend
        $currentDate = Carbon::createFromDate($evalYear, $evalMonth, 1)->startOfMonth();
        $sixMonths = [];
        for ($i = 5; $i >= 0; $i--) {
            $d = $currentDate->copy()->subMonths($i);
            $sixMonths[] = [
                'year'  => (int) $d->year,
                'month' => (int) $d->month,
                'label' => $d->format('M'), // Contoh: Jul, Aug, Sep, Oct, Nov, Dec
                'key'   => sprintf('%04d-%02d', $d->year, $d->month),
            ];
        }
        $earliest = $sixMonths[0];

        // Tarik semua rekod 6 bulan dalam 1 query (elak N+1)
        $evalRowsByWorker = [];
        $evalIds = [];
        if (!empty($staffIds)) {
            $allEvals = DB::table('monthly_evaluations')
                ->whereIn('worker_id', $staffIds)
                ->where(function ($q) use ($earliest) {
                    $q->where('evaluation_year', '>', $earliest['year'])
                      ->orWhere(function ($q2) use ($earliest) {
                          $q2->where('evaluation_year', $earliest['year'])
                             ->where('evaluation_month', '>=', $earliest['month']);
                      });
                })
                ->orderBy('evaluation_year', 'asc')
                ->orderBy('evaluation_month', 'asc')
                ->get();

            foreach ($allEvals as $row) {
                $ym = sprintf('%04d-%02d', (int) $row->evaluation_year, (int) $row->evaluation_month);
                $evalRowsByWorker[$row->worker_id][$ym] = $row;
                $evalIds[] = $row->evaluation_id;
            }
        }

        // Fallback remarks dari leader_rating_details (1 query)
        $fallbackRemarks = [];
        if (!empty($evalIds) && Schema::hasTable('leader_rating_details')) {
            $fallbackRemarks = DB::table('leader_rating_details')
                ->whereIn('evaluation_id', $evalIds)
                ->pluck('remarks', 'evaluation_id')
                ->toArray();
        }

        $currentKey = sprintf('%04d-%02d', $evalYear, $evalMonth);
        $prevDate   = $currentDate->copy()->subMonth();
        $prevKey    = sprintf('%04d-%02d', $prevDate->year, $prevDate->month);

        $members = $staffRows->map(function ($staff) use (
            $evalYear,
            $evalMonth,
            $weights,
            $sixMonths,
            $evalRowsByWorker,
            $fallbackRemarks,
            $currentKey,
            $prevKey
        ) {
            $workerEvals   = $evalRowsByWorker[$staff->worker_id] ?? [];
            $eval          = $workerEvals[$currentKey] ?? null;
            $taskBreakdown = $this->getWorkerMonthlyTaskBreakdown($staff->worker_id, $evalYear, $evalMonth);

            if ($eval) {
                $taskScore = round((float) $eval->tasks_score, 1);
                $attScore  = round((float) $eval->attendance_score, 1);
            } else {
                $taskScore = round((float) ($taskBreakdown['score'] ?? 0), 1);
                $attScore  = round((float) $weights['attendance'], 1);
            }

            $isPending = !$eval || (
                strtoupper((string) ($eval->evaluation_status ?? 'PENDING')) === 'PENDING'
                && empty($eval->submitted_by_leader)
            );

            $leaderScore = $isPending ? null : round((float) $eval->leader_score, 1);
            $currentTotal = $isPending ? null : round($taskScore + $attScore + $leaderScore, 1);

            $remarkText = $eval->remark ?? '';
            if (empty($remarkText) && $eval && isset($fallbackRemarks[$eval->evaluation_id])) {
                $remarkText = (string) $fallbackRemarks[$eval->evaluation_id];
            }

            // Bina array history 6 bulan untuk graf SVG
            $history = [];
            foreach ($sixMonths as $m) {
                $row = $workerEvals[$m['key']] ?? null;
                if (!$row) {
                    continue;
                }
                $rowPending = strtoupper((string) ($row->evaluation_status ?? 'PENDING')) === 'PENDING'
                    && empty($row->submitted_by_leader);
                if ($rowPending) {
                    continue;
                }
                $history[] = [
                    'month' => $m['label'],
                    'score' => round((float) $row->total_score, 1),
                ];
            }

            // Kira delta (beza bulan semasa vs bulan lepas)
            $delta = null;
            if (!$isPending && $currentTotal !== null) {
                $prevEval = $workerEvals[$prevKey] ?? null;
                if ($prevEval) {
                    $prevPending = strtoupper((string) ($prevEval->evaluation_status ?? 'PENDING')) === 'PENDING'
                        && empty($prevEval->submitted_by_leader);
                    if (!$prevPending) {
                        $delta = round($currentTotal - (float) $prevEval->total_score, 1);
                    }
                }
            }

            return [
                'id'            => $staff->worker_id,
                'name'          => strtoupper($staff->full_name),
                'task'          => $taskScore,
                'att'           => $attScore,
                'leader'        => $leaderScore,
                'remark'        => $remarkText,
                'is_overloaded' => (bool) ($taskBreakdown['is_overloaded'] ?? false),
                'taskBreakdown' => $taskBreakdown,
                'delta'         => $delta,
                'history'       => $history,
            ];
        })->values()->all();

        return [
            'deptName'   => strtoupper($deptName),
            'deptLabel'  => $deptName,
            'evalMonth'  => $evalMonth,
            'evalYear'   => $evalYear,
            'weights'    => [
                'tasks'      => $weights['tasks'],
                'attendance' => $weights['attendance'],
                'leader'     => $totalLeaderMax,
            ],
            'thresholds' => $thresholds,
            'members'    => $members,
        ];
    }

    public function teamStatus()
    {
        $seedData = $this->buildTeamStatusPayload();
        return view('leader-team_status', compact('seedData'));
    }

    public function teamStatusData()
    {
        return response()->json($this->buildTeamStatusPayload());
    }

    // =========================================================================
    // LEADER MODULE - REPORTS, QUARTER DEADLINES & HR LOCK/UNLOCK
    // =========================================================================
    private function buildReportsPayload(): array
    {
        $this->ensureSubmissionLockColumns();

        $user = Auth::user();
        [$matchingDeptIds, $deptName] = $this->resolveLeaderDepartment($user);

        $weights        = $this->getActiveKpiWeights();
        $criteriaList   = $this->getActiveLeaderCriteria();
        $totalLeaderMax = $this->getTotalLeaderWeightage($weights);
        $thresholds     = [
            'gold'   => $weights['gold'],
            'silver' => $weights['silver'],
            'bronze' => $weights['bronze'],
        ];

        $staffRows = User::whereIn('department_id', $matchingDeptIds)
            ->whereIn(DB::raw('UPPER(role)'), ['STAFF', 'WORKER'])
            ->where('worker_id', '!=', $user->worker_id)
            ->orderBy('full_name', 'asc')
            ->get();

        $staffWorkerIds = $staffRows->pluck('worker_id')->toArray();

        $periods  = [];
        $cursor   = Carbon::now()->startOfMonth()->subMonths(5);
        $endMonth = Carbon::now()->startOfMonth();

        while ($cursor->lte($endMonth)) {
            $ymKey = sprintf('%04d-%02d', $cursor->year, $cursor->month);
            $periods[$ymKey] = ['year' => (int) $cursor->year, 'month' => (int) $cursor->month];
            $cursor->addMonth();
        }

        if (!empty($staffWorkerIds)) {
            $dbPeriods = DB::table('monthly_evaluations')
                ->whereIn('worker_id', $staffWorkerIds)
                ->select('evaluation_year', 'evaluation_month')
                ->distinct()
                ->get();

            foreach ($dbPeriods as $dp) {
                $y = (int) $dp->evaluation_year;
                $m = (int) $dp->evaluation_month;
                if ($y > 2000 && $m >= 1 && $m <= 12) {
                    $ymKey = sprintf('%04d-%02d', $y, $m);
                    $periods[$ymKey] = ['year' => $y, 'month' => $m];
                }
            }
        }

        ksort($periods);
        $periods = array_slice($periods, -6, 6, true);

        $submissions = DB::table('hr_submissions')
            ->where(DB::raw('UPPER(department_name)'), strtoupper(trim($deptName)))
            ->get();

        $curYear   = (int) date('Y');
        $curMonth  = (int) date('n');
        $monthKeys = [];
        $months    = [];

        foreach ($periods as $p) {
            $y = $p['year'];
            $m = $p['month'];
            $dateObj     = Carbon::createFromDate($y, $m, 1);
            $monthKey    = strtoupper($dateObj->format('F_Y'));
            $monthTitle  = strtoupper($dateObj->format('F Y'));
            $monthKeys[] = $monthKey;

            $qMeta = $this->getQuarterMetaForDate($y, $m);

            $staffList   = [];
            $latestDraft = null;

            foreach ($staffRows as $staff) {
                $eval = DB::table('monthly_evaluations')
                    ->where('worker_id', $staff->worker_id)
                    ->where('evaluation_month', $m)
                    ->where('evaluation_year', $y)
                    ->first();

                $remarkText = '';
                if ($eval) {
                    $taskScore   = round((float) $eval->tasks_score, 1);
                    $attScore    = round((float) $eval->attendance_score, 1);
                    $isPending   = (strtoupper($eval->evaluation_status ?? 'PENDING') === 'PENDING' && empty($eval->submitted_by_leader));
                    $leaderScore = $isPending ? null : round((float) $eval->leader_score, 1);
                    $remarkText  = $eval->remark ?? '';
                    if (empty($remarkText) && Schema::hasTable('leader_rating_details')) {
                        $remarkText = (string) (DB::table('leader_rating_details')
                            ->where('evaluation_id', $eval->evaluation_id)
                            ->value('remarks') ?? '');
                    }

                    if (!empty($eval->submitted_at) && (!$latestDraft || $eval->submitted_at > $latestDraft)) {
                        $latestDraft = $eval->submitted_at;
                    }
                } elseif ($y === $curYear && $m === $curMonth) {
                    $taskScore   = round($this->calculateMonthlyTaskScore($staff->worker_id, $y, $m), 1);
                    $attScore    = round($weights['attendance'], 1);
                    $leaderScore = null;
                } else {
                    $taskScore   = 0.0;
                    $attScore    = round($weights['attendance'], 1);
                    $leaderScore = null;
                }

                $criteriaScores = null;
                if ($eval && !empty($eval->criteria_scores)) {
                    $decoded = json_decode($eval->criteria_scores, true);
                    if (is_array($decoded)) {
                        $criteriaScores = $decoded;
                    }
                }

                $staffList[] = [
                    'id'             => (string) $staff->worker_id,
                    'empId'          => (string) $staff->worker_id,
                    'name'           => strtoupper($staff->full_name),
                    'task'           => $taskScore,
                    'att'            => $attScore,
                    'leader'         => $leaderScore,
                    'criteriaScores' => $criteriaScores,
                    'remark'         => $remarkText,
                ];
            }

            $subRow = $submissions->first(function ($row) use ($y, $m) {
                return (int) $row->evaluation_year === $y && (int) $row->evaluation_month === $m;
            });

            $submittedAt  = null;
            $submittedBy  = $user->full_name;
            $lockStatus   = 'OPEN';
            $unlockReason = null;

            if ($subRow) {
                $submittedAt   = Carbon::parse($subRow->submitted_at)->toIso8601String();
                $lockStatus    = strtoupper(trim((string) ($subRow->lock_status ?? 'LOCKED')));
                $unlockReason  = $subRow->unlock_reason ?? null;
                $submitterUser = User::where('worker_id', $subRow->submitted_by)->first();
                if ($submitterUser) {
                    $submittedBy = $submitterUser->full_name;
                }
            }

            $fallbackEnd = $dateObj->copy()->endOfMonth()->setTime(16, 0)->toIso8601String();

            $months[$monthKey] = [
                'title'        => $monthTitle,
                'quarter'      => $qMeta['quarter'],
                'dueDate'      => $qMeta['dueDate'],
                'dueDateLabel' => $qMeta['dueDateLabel'],
                'daysLeft'     => $qMeta['daysLeft'],
                'isOverdue'    => $qMeta['isOverdue'],
                'submittedAt'  => $submittedAt,
                'submittedBy'  => $submittedBy,
                'lockStatus'   => $lockStatus, // OPEN | LOCKED | REQUESTED | UNLOCKED
                'unlockReason' => $unlockReason,
                'draftAt'      => $latestDraft ? Carbon::parse($latestDraft)->toIso8601String() : $fallbackEnd,
                'syncAt'       => $fallbackEnd,
                'staff'        => $staffList,
            ];
        }

        return [
            'deptName'     => strtoupper($deptName),
            'deptLabel'    => $deptName,
            'leaderName'   => $user->full_name,
            'defaultMonth' => end($monthKeys) ?: '',
            'monthKeys'    => $monthKeys,
            'months'       => $months,
            'weights'      => [
                'tasks'      => $weights['tasks'],
                'attendance' => $weights['attendance'],
                'leader'     => $totalLeaderMax,
            ],
            'criteriaList' => $criteriaList,
            'thresholds'   => $thresholds,
        ];
    }

    public function reports()
    {
        $seedData = $this->buildReportsPayload();
        return view('leader-reports', compact('seedData'));
    }

    public function reportsData()
    {
        return response()->json($this->buildReportsPayload());
    }

    public function submitReportToHr(Request $request)
    {
        $this->ensureSubmissionLockColumns();

        $request->validate([
            'month' => 'required|string|max:30',
        ]);

        $user      = Auth::user();
        $monthKey  = strtoupper(trim($request->input('month')));
        $payload   = $this->buildReportsPayload();
        $monthData = $payload['months'][$monthKey] ?? null;

        if (!$monthData) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid report month.'
            ], 422);
        }

        $staffList  = $monthData['staff'] ?? [];
        $totalStaff = count($staffList);
        $completed  = array_filter($staffList, fn($s) => $s['leader'] !== null);
        $doneCount  = count($completed);

        if ($totalStaff === 0 || $doneCount < $totalStaff) {
            return response()->json([
                'success' => false,
                'message' => 'All team member evaluations must be completed before being submitted to HR.'
            ], 422);
        }

        $sum = 0;
        foreach ($completed as $c) {
            $sum += ((float) $c['task'] + (float) $c['att'] + (float) $c['leader']);
        }
        $deptAvg  = round($sum / $doneCount, 1);
        $deptName = $payload['deptLabel'];

        $parsedDate = Carbon::createFromFormat('F_Y', ucfirst(strtolower($monthKey)))->startOfMonth();
        $evalYear   = (int) $parsedDate->year;
        $evalMonth  = (int) $parsedDate->month;
        $now        = now();

        $existing = DB::table('hr_submissions')
            ->where(DB::raw('UPPER(department_name)'), strtoupper(trim($deptName)))
            ->where('evaluation_year', $evalYear)
            ->where('evaluation_month', $evalMonth)
            ->first();

        if (!$existing) {
            DB::table('hr_submissions')->insert([
                'department_name'  => $deptName,
                'evaluation_month' => $evalMonth,
                'evaluation_year'  => $evalYear,
                'dept_avg_score'   => $deptAvg,
                'total_staff'      => $totalStaff,
                'submitted_by'     => $user->worker_id,
                'submitted_at'     => $now,
                'lock_status'      => 'LOCKED',
            ]);
        } else {
            $pk = property_exists($existing, 'submission_id') ? 'submission_id' : 'id';
            DB::table('hr_submissions')
                ->where($pk, $existing->$pk)
                ->update([
                    'dept_avg_score' => $deptAvg,
                    'total_staff'    => $totalStaff,
                    'submitted_by'   => $user->worker_id,
                    'submitted_at'   => $now,
                    'lock_status'    => 'LOCKED',
                ]);
        }

        // Tetapkan lencana GOLD & SILVER akhir bagi jabatan untuk bulan ini
        [$matchingDeptIds] = $this->resolveLeaderDepartment($user);
        $weights   = $this->getActiveKpiWeights();
        $deptStaff = User::whereIn('department_id', $matchingDeptIds)
            ->whereIn(DB::raw('UPPER(role)'), ['STAFF', 'WORKER'])
            ->pluck('worker_id')
            ->toArray();

        DB::table('monthly_evaluations')
            ->whereIn('worker_id', $deptStaff)
            ->where('evaluation_month', $evalMonth)
            ->where('evaluation_year', $evalYear)
            ->update(['eom_badge' => 'NONE']);

        $topRanked = DB::table('monthly_evaluations')
            ->whereIn('worker_id', $deptStaff)
            ->where('evaluation_month', $evalMonth)
            ->where('evaluation_year', $evalYear)
            ->where('evaluation_status', '!=', 'PENDING')
            ->where('total_score', '>=', $weights['silver'])
            ->orderByDesc('total_score')
            ->orderByDesc('leader_score')
            ->limit(2)
            ->get();

        if (isset($topRanked[0])) {
            DB::table('monthly_evaluations')->where('evaluation_id', $topRanked[0]->evaluation_id)->update(['eom_badge' => 'GOLD']);
        }
        if (isset($topRanked[1])) {
            DB::table('monthly_evaluations')->where('evaluation_id', $topRanked[1]->evaluation_id)->update(['eom_badge' => 'SILVER']);
        }

        // Hantar notifikasi kepada HR jika jadual notifications wujud
        if (Schema::hasTable('notifications')) {
            $hrIds = User::whereIn(DB::raw('UPPER(role)'), ['HR', 'ADMIN'])->pluck('worker_id');
            foreach ($hrIds as $hrId) {
                DB::table('notifications')->insert([
                    'worker_id'  => $hrId,
                    'title'      => 'Department KPI Report Submitted',
                    'message'    => "{$deptName} ({$monthData['title']}) submitted by {$user->full_name} with {$deptAvg}% average.",
                    'is_read'    => false,
                    'created_at' => $now,
                ]);
            }
        }

        return response()->json([
            'success'     => true,
            'submittedAt' => $now->toIso8601String(),
            'submittedBy' => $user->full_name,
            'lockStatus'  => 'LOCKED',
        ]);
    }

    public function requestUnlockReport(Request $request)
    {
        $this->ensureSubmissionLockColumns();

        $validated = $request->validate([
            'month'  => 'required|string|max:30',
            'reason' => 'required|string|min:10|max:500',
        ], [
            'reason.required' => 'Sila nyatakan sebab permohonan buka kunci laporan.',
            'reason.min'      => 'Sebab permohonan mestilah sekurang-kurangnya 10 aksara.',
        ]);

        $user       = Auth::user();
        [, $deptName] = $this->resolveLeaderDepartment($user);
        $monthKey   = strtoupper(trim($validated['month']));
        $parsedDate = Carbon::createFromFormat('F_Y', ucfirst(strtolower($monthKey)))->startOfMonth();
        $evalYear   = (int) $parsedDate->year;
        $evalMonth  = (int) $parsedDate->month;

        $sub = DB::table('hr_submissions')
            ->where(DB::raw('UPPER(department_name)'), strtoupper(trim($deptName)))
            ->where('evaluation_year', $evalYear)
            ->where('evaluation_month', $evalMonth)
            ->first();

        if (!$sub) {
            return response()->json([
                'success' => false,
                'message' => 'Laporan bagi tempoh ini belum diserahkan kepada HR.',
            ], 404);
        }

        $pk = property_exists($sub, 'submission_id') ? 'submission_id' : 'id';
        DB::table('hr_submissions')
            ->where($pk, $sub->$pk)
            ->update([
                'lock_status'         => 'REQUESTED',
                'unlock_reason'       => trim($validated['reason']),
                'unlock_requested_at' => now(),
            ]);

        return response()->json([
            'success'    => true,
            'lockStatus' => 'REQUESTED',
            'message'    => 'Permohonan buka kunci telah dihantar kepada HR untuk kelulusan.',
        ]);
    }

    public function recalculateReportScores(Request $request)
    {
        $request->validate(['month' => 'required|string|max:30']);

        $user = Auth::user();
        [$matchingDeptIds, $deptName] = $this->resolveLeaderDepartment($user);

        $monthKey   = strtoupper(trim($request->input('month')));
        $parsedDate = Carbon::createFromFormat('F_Y', ucfirst(strtolower($monthKey)))->startOfMonth();
        $evalYear   = (int) $parsedDate->year;
        $evalMonth  = (int) $parsedDate->month;

        $lockState = $this->getDepartmentSubmissionLockState($deptName, $evalYear, $evalMonth);
        if ($lockState['isLocked']) {
            return response()->json([
                'success' => false,
                'message' => 'Report is locked by HR. Cannot recalculate scores.',
            ], 423);
        }

        $weights        = $this->getActiveKpiWeights();
        $criteriaList   = $this->getActiveLeaderCriteria();
        $totalLeaderMax = $this->getTotalLeaderWeightage($weights);
        $maxRawSum      = max(1, count($criteriaList)) * 10.0;

        $staffRows = User::whereIn('department_id', $matchingDeptIds)
            ->whereIn(DB::raw('UPPER(role)'), ['STAFF', 'WORKER'])
            ->where('worker_id', '!=', $user->worker_id)
            ->get();

        foreach ($staffRows as $staff) {
            $eval = DB::table('monthly_evaluations')
                ->where('worker_id', $staff->worker_id)
                ->where('evaluation_month', $evalMonth)
                ->where('evaluation_year', $evalYear)
                ->first();

            $newTaskScore = round($this->calculateMonthlyTaskScore($staff->worker_id, $evalYear, $evalMonth), 2);
            $newAttScore  = round($weights['attendance'], 2);

            if ($eval) {
                $newLeaderScore = (float) $eval->leader_score;
                if (!empty($eval->criteria_scores)) {
                    $decoded = json_decode($eval->criteria_scores, true);
                    if (is_array($decoded)) {
                        $rawSum = collect($decoded)->filter(fn($v) => $v !== null)->sum();
                        $newLeaderScore = round(($rawSum / $maxRawSum) * $totalLeaderMax, 2);
                    }
                } elseif ($newLeaderScore > $totalLeaderMax) {
                    $newLeaderScore = round(($newLeaderScore / 40.0) * $totalLeaderMax, 2);
                }

                $isPending = strtoupper((string) $eval->evaluation_status) === 'PENDING' && empty($eval->submitted_by_leader);
                $newTotal  = round($newTaskScore + $newAttScore + ($isPending ? 0 : $newLeaderScore), 2);
                $newStatus = $isPending
                    ? 'PENDING'
                    : ($newTotal >= $weights['gold'] ? 'EXCELLENCE' : ($newTotal >= $weights['silver'] ? 'GOOD' : 'ATTENTION'));

                DB::table('monthly_evaluations')
                    ->where('evaluation_id', $eval->evaluation_id)
                    ->update([
                        'tasks_score'       => $newTaskScore,
                        'attendance_score'  => $newAttScore,
                        'leader_score'      => $isPending ? 0 : $newLeaderScore,
                        'total_score'       => $newTotal,
                        'evaluation_status' => $newStatus,
                    ]);

                if (!$isPending) {
                    User::where('worker_id', $staff->worker_id)->update(['kpi_score' => $newTotal]);
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'All staff KPI scores recalculated using latest weightages.',
        ]);
    }

    public function generateStaffAiInsight(Request $request, \App\Services\AIAnalysisService $ai)
    {
        $validated = $request->validate([
            'staff'   => 'required|array',
            'context' => 'required|array',
        ]);

        $insight = $ai->generateStaffReportInsight($validated['staff'], $validated['context']);

        return response()->json([
            'success' => true,
            'summary' => $insight['summary'],
            'source'  => $insight['source'],
        ]);
    }
}