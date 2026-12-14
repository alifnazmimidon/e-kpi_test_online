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

    /**
     * Dapatkan maklumat jabatan & senarai ID jabatan yang sepadan dengan ketua pasukan.
     */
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

    // =========================================================================
    // LEADER MODULE - DASHBOARD
    // =========================================================================
    private function buildDashboardPayload(): array
    {
        $user = Auth::user();
        [$matchingDeptIds, $deptName] = $this->resolveLeaderDepartment($user);

        $evalYear  = (int) date('Y');
        $evalMonth = (int) date('n');
        $weights   = $this->getActiveKpiWeights();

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
                'id'         => $staff->worker_id,
                'name'       => $staff->full_name,
                'kpi'        => $taskScore,
                'attendance' => $attScore,
                'rating'     => $isPending ? null : round((float) $eval->leader_score, 1),
                'remark'     => $remarkText,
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
            'cutoffDay'       => $weights['cutoffDay'],
            'goldThreshold'   => $weights['gold'],
            'silverThreshold' => $weights['silver'],
            'bronzeThreshold' => $weights['bronze'],
            'weights'         => [
                'tasks'      => $weights['tasks'],
                'attendance' => $weights['attendance'],
                'leader'     => $weights['leader'],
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
        $workerId = $validated['worker_id'];
        $remark   = trim($validated['remark']);
        $weights  = $this->getActiveKpiWeights();

        $evalYear  = (int) date('Y');
        $evalMonth = (int) date('n');

        $existing = DB::table('monthly_evaluations')
            ->where('worker_id', $workerId)
            ->where('evaluation_month', $evalMonth)
            ->where('evaluation_year', $evalYear)
            ->first();

        if ($existing && strtoupper((string) $existing->evaluation_status) !== 'PENDING' && (float) $existing->leader_score > 0) {
            return response()->json([
                'status'  => 'error',
                'message' => 'This staff evaluation is already submitted. Please use the Revise button to edit on the KPI Management page.',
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
        $rating       = round(($rawLeaderSum / 40.0) * $weights['leader'], 2);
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
                'tasksScore'      => round($tasksScore, 1),
                'attendanceScore' => round($attScore, 1),
                'leaderScore'     => round($rating, 1),
                'totalScore'      => round($totalScore, 1),
                'weights'         => [
                    'tasks'      => $weights['tasks'],
                    'attendance' => $weights['attendance'],
                    'leader'     => $weights['leader'],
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
    // LEADER MODULE - INPUT RATING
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

        $evalYear  = (int) date('Y');
        $evalMonth = (int) date('n');
        $weights   = $this->getActiveKpiWeights();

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

        $members = $staffRows->map(function ($staff) use ($evalMonth, $evalYear, $weights) {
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

            $criteria = ['q1' => null, 'q2' => null, 'q3' => null, 'q4' => null];
            if ($eval && !empty($eval->criteria_scores)) {
                $decoded = json_decode($eval->criteria_scores, true);
                if (is_array($decoded)) {
                    foreach (['q1', 'q2', 'q3', 'q4'] as $k) {
                        $criteria[$k] = isset($decoded[$k]) && $decoded[$k] !== null ? (float) $decoded[$k] : null;
                    }
                }
            } elseif ($eval && (float) $eval->leader_score > 0 && $uiStatus !== 'PENDING') {
                $scaledBack = min(40.0, ((float) $eval->leader_score / max(1, $weights['leader'])) * 40.0);
                $base = min(10.0, floor(($scaledBack / 4) * 2) / 2);
                $remSteps = (int) round(($scaledBack - ($base * 4)) / 0.5);
                foreach (['q1', 'q2', 'q3', 'q4'] as $idx => $k) {
                    $criteria[$k] = min(10.0, $base + ($idx < $remSteps ? 0.5 : 0.0));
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
                'taskScore'       => $taskScore,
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
            'deptName'   => strtoupper($deptName),
            'deptLabel'  => $deptName,
            'evalMonth'  => $evalMonth,
            'evalYear'   => $evalYear,
            'weights'    => [
                'tasks'      => $weights['tasks'],
                'attendance' => $weights['attendance'],
                'leader'     => $weights['leader'],
            ],
            'thresholds' => $thresholds,
            'members'    => $members,
            'leader'     => [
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

    public function saveInputRating(Request $request)
    {
        $validated = $request->validate([
            'worker_id' => 'required|string|exists:users,worker_id',
            'action'    => 'required|in:draft,submit,revise',
            'eval'      => 'required|array',
            'eval.q1'   => 'nullable|numeric|min:0|max:10',
            'eval.q2'   => 'nullable|numeric|min:0|max:10',
            'eval.q3'   => 'nullable|numeric|min:0|max:10',
            'eval.q4'   => 'nullable|numeric|min:0|max:10',
            'remark'    => 'nullable|string|max:1000',
        ]);

        if (!Schema::hasColumn('monthly_evaluations', 'criteria_scores')) {
            Schema::table('monthly_evaluations', function ($table) {
                $table->text('criteria_scores')->nullable();
            });
        }

        $leader   = Auth::user();
        $workerId = $validated['worker_id'];
        $action   = $validated['action'];
        $remark   = trim((string) ($validated['remark'] ?? ''));
        $weights  = $this->getActiveKpiWeights();

        $evalVals = [
            'q1' => isset($validated['eval']['q1']) ? round((float) $validated['eval']['q1'], 1) : null,
            'q2' => isset($validated['eval']['q2']) ? round((float) $validated['eval']['q2'], 1) : null,
            'q3' => isset($validated['eval']['q3']) ? round((float) $validated['eval']['q3'], 1) : null,
            'q4' => isset($validated['eval']['q4']) ? round((float) $validated['eval']['q4'], 1) : null,
        ];

        if ($action === 'submit') {
            foreach (['q1', 'q2', 'q3', 'q4'] as $k) {
                if ($evalVals[$k] === null) {
                    return response()->json(['status' => 'error', 'message' => 'Please fill in all 4 criteria before submitting.'], 422);
                }
            }
            if (mb_strlen($remark) < 15) {
                return response()->json(['status' => 'error', 'message' => 'Please provide an evaluation justification (minimum 15 characters) explaining why this rating was given.'], 422);
            }
        }

        $evalYear  = (int) date('Y');
        $evalMonth = (int) date('n');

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
        $leaderScore  = round(($rawLeaderSum / 40.0) * $weights['leader'], 2);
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
                    'rawLeaderSum'    => round($rawLeaderSum, 1),
                    'tasksScore'      => round($tasksScore, 1),
                    'attendanceScore' => round($attScore, 1),
                    'leaderScore'     => round($leaderScore, 1),
                    'totalScore'      => round($totalScore, 1),
                    'weights'         => [
                        'tasks'      => $weights['tasks'],
                        'attendance' => $weights['attendance'],
                        'leader'     => $weights['leader'],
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
    // LEADER MODULE - TEAM STATUS
    // =========================================================================
    private function buildTeamStatusPayload(): array
    {
        $user = Auth::user();
        [$matchingDeptIds, $deptName] = $this->resolveLeaderDepartment($user);

        $evalYear  = (int) date('Y');
        $evalMonth = (int) date('n');
        $weights   = $this->getActiveKpiWeights();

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

        $members = $staffRows->map(function ($staff) use ($evalMonth, $evalYear, $weights) {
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

            $isPending = !$eval || (strtoupper($eval->evaluation_status ?? 'PENDING') === 'PENDING' && empty($eval->submitted_by_leader));

            $remarkText = $eval->remark ?? '';
            if (empty($remarkText) && $eval && Schema::hasTable('leader_rating_details')) {
                $remarkText = (string) (DB::table('leader_rating_details')
                    ->where('evaluation_id', $eval->evaluation_id)
                    ->value('remarks') ?? '');
            }

            return [
                'id'     => $staff->worker_id,
                'name'   => strtoupper($staff->full_name),
                'task'   => $taskScore,
                'att'    => $attScore,
                'leader' => $isPending ? null : round((float) $eval->leader_score, 1),
                'remark' => $remarkText,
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
                'leader'     => $weights['leader'],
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
    // LEADER MODULE - REPORTS & PERFORMANCE SLIPS
    // =========================================================================
    private function buildReportsPayload(): array
    {
        $user = Auth::user();
        [$matchingDeptIds, $deptName] = $this->resolveLeaderDepartment($user);

        $weights = $this->getActiveKpiWeights();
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

                $staffList[] = [
                    'id'     => (string) $staff->worker_id,
                    'empId'  => (string) $staff->worker_id,
                    'name'   => strtoupper($staff->full_name),
                    'task'   => $taskScore,
                    'att'    => $attScore,
                    'leader' => $leaderScore,
                    'remark' => $remarkText,
                ];
            }

            $subRow = $submissions->first(function ($row) use ($y, $m) {
                return (int) $row->evaluation_year === $y && (int) $row->evaluation_month === $m;
            });

            $submittedAt = null;
            $submittedBy = $user->full_name;
            if ($subRow) {
                $submittedAt   = Carbon::parse($subRow->submitted_at)->toIso8601String();
                $submitterUser = User::where('worker_id', $subRow->submitted_by)->first();
                if ($submitterUser) {
                    $submittedBy = $submitterUser->full_name;
                }
            }

            $fallbackEnd = $dateObj->copy()->endOfMonth()->setTime(16, 0)->toIso8601String();

            $months[$monthKey] = [
                'title'       => $monthTitle,
                'submittedAt' => $submittedAt,
                'submittedBy' => $submittedBy,
                'draftAt'     => $latestDraft ? Carbon::parse($latestDraft)->toIso8601String() : $fallbackEnd,
                'syncAt'      => $fallbackEnd,
                'staff'       => $staffList,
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
                'leader'     => $weights['leader'],
            ],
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
            ]);
        } else {
            $now = Carbon::parse($existing->submitted_at);
        }

        return response()->json([
            'success'     => true,
            'submittedAt' => $now->toIso8601String(),
            'submittedBy' => $user->full_name,
        ]);
    }
}