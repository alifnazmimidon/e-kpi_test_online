<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\KpiSetting;
use App\Models\User;
use App\Traits\KPISharedHelpers;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StaffController extends Controller
{
    use KPISharedHelpers;

    private function ensureWorkerNotificationsTable(): void
    {
        if (!Schema::hasTable('worker_notifications')) {
            Schema::create('worker_notifications', function ($table) {
                $table->id();
                $table->string('worker_id', 50)->index();
                $table->string('category', 30)->default('general');
                $table->string('title', 150);
                $table->text('message');
                $table->string('ref_key', 120)->nullable()->index();
                $table->boolean('is_read')->default(false);
                $table->timestamps();
            });
        }
    }

    private function pushWorkerNotification(
        string $workerId,
        string $category,
        string $title,
        string $message,
        ?string $refKey = null
    ): void {
        if ($workerId === '') return;

        $this->ensureWorkerNotificationsTable();

        if ($refKey !== null) {
            $alreadyExists = DB::table('worker_notifications')
                ->where('worker_id', $workerId)
                ->where('ref_key', $refKey)
                ->exists();

            if ($alreadyExists) {
                return;
            }
        }

        DB::table('worker_notifications')->insert([
            'worker_id'  => $workerId,
            'category'   => $category,
            'title'      => $title,
            'message'    => $message,
            'ref_key'    => $refKey,
            'is_read'    => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function syncWorkerSmartNotifications($user, $jobs, array $emergencyLeaves, float $monthlyScore, float $deptTarget): void
    {
        $workerId = (string) ($user->worker_id ?? '');
        if ($workerId === '') return;

        $this->ensureWorkerNotificationsTable();
        $ymKey = date('Y-m');

        foreach ($emergencyLeaves as $lv) {
            $lvId   = (int) ($lv['id'] ?? 0);
            $status = strtoupper(trim((string) ($lv['status'] ?? 'PENDING')));
            $date   = $lv['leave_date'] ?? '';
            $reason = $lv['reason'] ?? 'Emergency Leave';

            if ($lvId > 0 && $status === 'REJECTED') {
                $this->pushWorkerNotification(
                    $workerId,
                    'leave',
                    'Emergency Leave Rejected (-5%)',
                    "Your {$reason} request for {$date} was rejected by HR (-5% KPI attendance deduction applied).",
                    "leave_status_{$lvId}_rejected"
                );
            } elseif ($lvId > 0 && $status === 'APPROVED') {
                $this->pushWorkerNotification(
                    $workerId,
                    'leave',
                    'Emergency Leave Approved',
                    "Your {$reason} request for {$date} was approved by HR (No KPI deduction).",
                    "leave_status_{$lvId}_approved"
                );
            }
        }

        foreach ($jobs->take(5) as $job) {
            $jobId    = $job->task_id ?? $job->id ?? md5($job->project_name ?? $job->task_name ?? '');
            $jobTitle = $job->project_name ?? $job->task_name ?? $job->title ?? 'Assigned Project';
            $status   = strtoupper(trim((string) ($job->status ?? '')));

            if ($status === 'COMPLETED') {
                $this->pushWorkerNotification(
                    $workerId,
                    'task',
                    'Project Completed',
                    "Task \"{$jobTitle}\" has been marked as Completed and counted toward your KPI.",
                    "task_done_{$jobId}"
                );
            } else {
                $this->pushWorkerNotification(
                    $workerId,
                    'task',
                    'Task Assigned / Active',
                    "You have an active task: \"{$jobTitle}\" ({$job->status}).",
                    "task_active_{$jobId}_{$status}"
                );
            }
        }

        $setting           = KpiSetting::first();
        $goldThreshold     = (float) ($setting->gold_threshold ?? 85);
        $bronzeThreshold   = (float) ($setting->bronze_threshold ?? 65);
        $underKpiThreshold = max(0, $bronzeThreshold - 10);

        $qMeta    = $this->getQuarterMetaForDate((int) date('Y'), (int) date('n'));
        $daysLeft = (int) ($qMeta['daysLeft'] ?? 99);

        if ($monthlyScore >= $goldThreshold) {
            $this->pushWorkerNotification(
                $workerId,
                'kpi',
                'Gold Tier KPI Achieved',
                "Great work! Your current KPI score is {$monthlyScore}% (above the {$goldThreshold}% Gold Tier benchmark).",
                "kpi_gold_{$ymKey}"
            );
        } elseif ($daysLeft >= 0 && $daysLeft <= 7 && $monthlyScore <= $underKpiThreshold) {
            $this->pushWorkerNotification(
                $workerId,
                'kpi',
                "KPI Deadline Reminder ({$daysLeft} days left)",
                "Your current KPI score is {$monthlyScore}% (at-risk: ≤ {$underKpiThreshold}%). Please complete your pending tasks before {$qMeta['dueDateLabel']}.",
                "kpi_deadline_reminder_{$ymKey}_7d"
            );
        } elseif ($monthlyScore <= $underKpiThreshold) {
            $this->pushWorkerNotification(
                $workerId,
                'kpi',
                'Performance Alert: Needs Attention',
                "Your current KPI score is {$monthlyScore}% (below the {$underKpiThreshold}% threshold). Focus on completing pending tasks before the quarter deadline ({$qMeta['dueDateLabel']}).",
                "kpi_at_risk_{$ymKey}"
            );
        } elseif ($monthlyScore < $deptTarget) {
            $this->pushWorkerNotification(
                $workerId,
                'kpi',
                'KPI Below Department Target',
                "Your current KPI score is {$monthlyScore}%, slightly below your department target ({$deptTarget}%).",
                "kpi_low_{$ymKey}"
            );
        }

        if (!empty($user->position)) {
            $posSlug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '_', $user->position));
            $this->pushWorkerNotification(
                $workerId,
                'profile',
                'Current Role Verified',
                "Your active position is listed as {$user->position}.",
                "pos_{$posSlug}"
            );
        }
    }

    public function profile()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $evalYear       = (int) date('Y');
        $evalMonth      = (int) date('n');
        $currentQuarter = 'Q' . (int) ceil($evalMonth / 3);
        $weights        = $this->getActiveKpiWeights();

        $jobs = DB::table('tasks_etracker')
            ->where('worker_id', $user->worker_id)
            ->orderByRaw("CASE WHEN UPPER(TRIM(status)) = 'COMPLETED' THEN 1 ELSE 0 END ASC")
            ->orderByDesc(DB::raw('COALESCE(completion_date, synced_at)'))
            ->get()
            ->map(function ($job) {
                $normalized = strtoupper(str_replace('_', ' ', trim($job->status ?? '')));
                $job->status = match ($normalized) {
                    'COMPLETED'   => 'Completed',
                    'IN PROGRESS' => 'In Progress',
                    'PENDING'     => 'Pending',
                    default       => $job->status,
                };
                return $job;
            });

        $currentEval = DB::table('monthly_evaluations')
            ->where('worker_id', $user->worker_id)
            ->where('evaluation_month', $evalMonth)
            ->where('evaluation_year', $evalYear)
            ->first();

        $calcTaskScore    = round($this->calculateMonthlyTaskScore($user->worker_id, $evalYear, $evalMonth), 1);
        $monthlyUserScore = $currentEval
            ? (float) $currentEval->total_score
            : round($calcTaskScore + $weights['attendance'], 1);

        $deptTarget = Department::where('department_name', $user->department?->department_name ?? '')
            ->where('quarter', $currentQuarter)
            ->value('target_score') ?? ($user->department?->target_score ?? 80);

        $companyAvg = round((float) (User::avg('kpi_score') ?? 0), 1);

        $kpiScores = (object) [
            'user_score'    => $monthlyUserScore,
            'dept_score'    => $deptTarget,
            'company_score' => $companyAvg,
        ];

        $setting = KpiSetting::first();

        $elMeta      = $this->getEmergencyLeaveMeta();
        $elPk        = $elMeta['pk'];
        $elDateCol   = $elMeta['dateCol'];
        $elStatusCol = $elMeta['statusCol'];
        $elNotesCol  = $elMeta['notesCol'];
        $elImpactCol = $elMeta['impactCol'];

        $emergencyLeaves = DB::table('emergency_leaves')
            ->where('worker_id', $user->worker_id)
            ->orderByDesc($elPk)
            ->get()
            ->map(function ($lv) use ($elPk, $elDateCol, $elStatusCol, $elNotesCol, $elImpactCol) {
                $rawDate     = ($elDateCol && !empty($lv->$elDateCol)) ? $lv->$elDateCol : '';
                $statusUpper = strtoupper(trim((string) ($lv->$elStatusCol ?? '')));
                if ($statusUpper === '') {
                    $statusUpper = 'PENDING';
                }

                $rawImpact = strtoupper(trim((string) ($elImpactCol ? ($lv->$elImpactCol ?? '') : '')));

                if ($statusUpper === 'PENDING') {
                    $impactVal = 'Pending HR Review';
                } elseif ($statusUpper === 'REJECTED' || str_contains($rawImpact, '5') || str_contains($rawImpact, 'DEDUCTED')) {
                    $impactVal = '-5% Deducted';
                } elseif ($statusUpper === 'APPROVED' || $rawImpact === 'NO_DEDUCTION' || $rawImpact === 'NO DEDUCT') {
                    $impactVal = 'No Deduction';
                } else {
                    $impactVal = ucwords(strtolower(str_replace('_', ' ', $rawImpact ?: 'Pending HR Review')));
                }

                return [
                    'id'         => (int) ($lv->$elPk ?? 0),
                    'leave_date' => substr((string) $rawDate, 0, 10),
                    'reason'     => $lv->reason ?? 'Emergency Leave',
                    'notes'      => $elNotesCol ? ($lv->$elNotesCol ?? '') : '',
                    'status'     => $statusUpper,
                    'impact'     => $impactVal,
                ];
            })
            ->values()
            ->all();

        $this->syncWorkerSmartNotifications($user, $jobs, $emergencyLeaves, (float) $monthlyUserScore, (float) $deptTarget);

        $workerNotifications = DB::table('worker_notifications')
            ->where('worker_id', $user->worker_id)
            ->orderByDesc('id')
            ->limit(15)
            ->get()
            ->map(function ($n) {
                return [
                    'id'       => (int) $n->id,
                    'category' => $n->category,
                    'title'    => $n->title,
                    'message'  => $n->message,
                    'is_read'  => (bool) $n->is_read,
                    'time_ago' => Carbon::parse($n->created_at)->diffForHumans(),
                ];
            })
            ->values()
            ->all();

        return view('staff-profile', compact(
            'user',
            'kpiScores',
            'jobs',
            'setting',
            'emergencyLeaves',
            'workerNotifications'
        ));
    }

    public function markNotificationsRead(Request $request)
    {
        $user = Auth::user();
        if (!$user || empty($user->worker_id)) {
            return response()->json(['status' => 'error'], 401);
        }

        $this->ensureWorkerNotificationsTable();

        $query = DB::table('worker_notifications')
            ->where('worker_id', $user->worker_id)
            ->where('is_read', false);

        if ($request->filled('id')) {
            $query->where('id', (int) $request->input('id'));
        }

        $query->update([
            'is_read'    => true,
            'updated_at' => now(),
        ]);

        return response()->json(['status' => 'success']);
    }

    public function submitEmergencyLeave(Request $request)
    {
        $request->merge([
            'leave_date' => $request->input('leave_date') ?? $request->input('leaveDate') ?? $request->input('date'),
            'reason'     => trim((string) ($request->input('reason') ?? 'Emergency Leave')),
            'notes'      => trim((string) (
                $request->input('notes')
                ?? $request->input('other_reason')
                ?? $request->input('remarks')
                ?? $request->input('description')
                ?? ''
            )),
        ]);

        $validated = $request->validate([
            'leave_date' => 'required|date',
            'reason'     => 'required|string|max:100',
            'notes'      => 'nullable|string|max:300',
        ]);

        $user = Auth::user();
        if (!$user || empty($user->worker_id)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Worker profile not found.'
            ], 403);
        }

        $meta      = $this->getEmergencyLeaveMeta();
        $columns   = $meta['columns'];
        $pk        = $meta['pk'];
        $dateCol   = $meta['dateCol'];
        $statusCol = $meta['statusCol'];
        $notesCol  = $meta['notesCol'];
        $impactCol = $meta['impactCol'];

        if ($dateCol) {
            $exists = DB::table('emergency_leaves')
                ->where('worker_id', $user->worker_id)
                ->where($dateCol, $validated['leave_date'])
                ->exists();

            if ($exists) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'You have already submitted an emergency leave request for this date.'
                ], 422);
            }
        }

        $payload = [
            'worker_id' => $user->worker_id,
            'reason'    => $validated['reason'],
            $statusCol  => 'PENDING',
        ];
        if ($dateCol)                         $payload[$dateCol]     = $validated['leave_date'];
        if ($notesCol)                        $payload[$notesCol]    = $validated['notes'] ?? '';
        if ($impactCol)                       $payload[$impactCol]   = 'Pending Review';
        if (in_array('created_at', $columns)) $payload['created_at'] = now();
        if (in_array('updated_at', $columns)) $payload['updated_at'] = now();

        $newId = (int) DB::table('emergency_leaves')->insertGetId($payload);

        $record = [
            'id'         => $newId,
            'leave_date' => $validated['leave_date'],
            'leaveDate'  => $validated['leave_date'],
            'reason'     => $validated['reason'],
            'notes'      => $validated['notes'] ?? '',
            'status'     => 'PENDING',
            'impact'     => 'Pending HR Review',
        ];

        $allLeaves = DB::table('emergency_leaves')
            ->where('worker_id', $user->worker_id)
            ->orderByDesc($pk)
            ->get()
            ->map(function ($lv) use ($pk, $dateCol, $statusCol, $notesCol, $impactCol) {
                $rawDate     = ($dateCol && !empty($lv->$dateCol)) ? $lv->$dateCol : '';
                $statusUpper = strtoupper(trim((string) ($lv->$statusCol ?? '')));
                if ($statusUpper === '') {
                    $statusUpper = 'PENDING';
                }

                $rawImpact = strtoupper(trim((string) ($impactCol ? ($lv->$impactCol ?? '') : '')));
                if ($statusUpper === 'PENDING') {
                    $impactVal = 'Pending HR Review';
                } elseif ($statusUpper === 'REJECTED' || str_contains($rawImpact, '5') || str_contains($rawImpact, 'DEDUCTED')) {
                    $impactVal = '-5% Deducted';
                } else {
                    $impactVal = 'No Deduction';
                }

                return [
                    'id'         => (int) ($lv->$pk ?? 0),
                    'leave_date' => substr((string) $rawDate, 0, 10),
                    'reason'     => $lv->reason ?? 'Emergency Leave',
                    'notes'      => $notesCol ? ($lv->$notesCol ?? '') : '',
                    'status'     => $statusUpper,
                    'impact'     => $impactVal,
                ];
            })
            ->values()
            ->all();

        return response()->json([
            'status'  => 'success',
            'message' => 'Emergency leave request submitted to HR.',
            'record'  => $record,
            'leave'   => $record,
            'leaves'  => $allLeaves,
        ]);
    }

    public function updateProfilePhoto(Request $request)
    {
        $field = $request->hasFile('profile_photo') ? 'profile_photo' : 'photo';

        $request->validate([
            $field => 'required|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        $user = Auth::user();
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }

        if (
            $user->profile_photo &&
            !str_starts_with($user->profile_photo, 'data:') &&
            file_exists(public_path($user->profile_photo))
        ) {
            @unlink(public_path($user->profile_photo));
        }

        $file    = $request->file($field);
        $mime    = $file->getMimeType();
        $base64  = base64_encode(file_get_contents($file->getRealPath()));
        $dataUri = "data:{$mime};base64,{$base64}";

        User::where('worker_id', $user->worker_id)->update([
            'profile_photo' => $dataUri,
        ]);

        return response()->json([
            'status'    => 'success',
            'photo_url' => $dataUri,
        ]);
    }
   public function printReport($worker_id)
    {
        $user = User::with('department')->findOrFail($worker_id);

        $evalYear  = (int) date('Y');
        $evalMonth = (int) date('n');
        $weights   = $this->getActiveKpiWeights();
        $setting   = KpiSetting::first();

        $goldThreshold   = (float) ($setting->gold_threshold ?? 85);
        $silverThreshold = (float) ($setting->silver_threshold ?? 75);
        $bronzeThreshold = (float) ($setting->bronze_threshold ?? 65);

        // Ambil penilaian bulan semasa (jika tiada, fallback ke penilaian terkini yang pernah ada)
        $eval = DB::table('monthly_evaluations')
            ->where('worker_id', $user->worker_id)
            ->orderByDesc('evaluation_year')
            ->orderByDesc('evaluation_month')
            ->first();

        if ($eval) {
            $evalYear    = (int) $eval->evaluation_year;
            $evalMonth   = (int) $eval->evaluation_month;
            $taskScore   = round((float) $eval->tasks_score, 1);
            $attScore    = round((float) $eval->attendance_score, 1);
            $leaderScore = round((float) $eval->leader_score, 1);
            $totalScore  = round((float) $eval->total_score, 1);
            $remark      = (string) ($eval->remark ?? '');

            if ($remark === '' && Schema::hasTable('leader_rating_details')) {
                $remark = (string) (DB::table('leader_rating_details')
                    ->where('evaluation_id', $eval->evaluation_id)
                    ->value('remarks') ?? '');
            }

            $leaderName = !empty($eval->submitted_by_leader)
                ? (User::where('worker_id', $eval->submitted_by_leader)->value('full_name') ?? 'Team Leader')
                : 'Team Leader';
        } else {
            $taskScore   = round($this->calculateMonthlyTaskScore($user->worker_id, $evalYear, $evalMonth), 1);
            $attScore    = round((float) ($weights['attendance'] ?? 20), 1);
            $leaderScore = 0.0;
            $totalScore  = round($taskScore + $attScore, 1);
            $remark      = 'Tiada catatan penilaian lagi bagi tempoh ini.';
            $leaderName  = $user->department_id
                ? (User::where('department_id', $user->department_id)
                    ->whereRaw('UPPER(TRIM(role)) = ?', ['LEADER'])
                    ->value('full_name') ?? 'Team Leader')
                : 'Team Leader';
        }

        if ($totalScore >= $goldThreshold) {
            $tierLabel = 'GOLD QUALIFIER';
        } elseif ($totalScore >= $silverThreshold) {
            $tierLabel = 'SILVER QUALIFIER';
        } elseif ($totalScore >= $bronzeThreshold) {
            $tierLabel = 'BRONZE QUALIFIER';
        } else {
            $tierLabel = 'NEEDS ATTENTION';
        }

        $tasks = Schema::hasTable('tasks_etracker')
            ? DB::table('tasks_etracker')
                ->where('worker_id', $user->worker_id)
                ->orderByDesc(DB::raw('COALESCE(completion_date, synced_at)'))
                ->get()
            : collect();

        $period = strtoupper(Carbon::createFromDate($evalYear, $evalMonth, 1)->format('F Y'));

        return view('reports.user-report-print', [
            'user'        => $user,
            'period'      => $period,
            'weights'     => [
                'tasks'      => $weights['tasks'] ?? 40,
                'attendance' => $weights['attendance'] ?? 20,
                'leader'     => $weights['leader'] ?? 40,
            ],
            'taskScore'   => $taskScore,
            'attScore'    => $attScore,
            'leaderScore' => $leaderScore,
            'totalScore'  => $totalScore,
            'tierLabel'   => $tierLabel,
            'remark'      => $remark !== '' ? $remark : 'No evaluation remarks provided.',
            'leaderName'  => $leaderName,
            'tasks'       => $tasks,
        ]);
    }
}