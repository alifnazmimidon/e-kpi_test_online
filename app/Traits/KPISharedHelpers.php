<?php

namespace App\Traits;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

trait KPISharedHelpers
{
    /**
     * Ambil wajaran KPI aktif, ambang lencana, dan penanda aras beban kerja bulanan.
     */
    protected function getActiveKpiWeights(): array
    {
        $settings = DB::table('kpi_settings')->first();

        return [
            'tasks'          => (float) ($settings->tasks_weightage ?? 40.0),
            'attendance'     => (float) ($settings->attendance_weightage ?? 20.0),
            'leader'         => (float) ($settings->leader_weightage ?? 40.0),
            'gold'           => (float) ($settings->gold_threshold ?? 85.0),
            'silver'         => (float) ($settings->silver_threshold ?? 75.0),
            'bronze'         => (float) ($settings->bronze_threshold ?? 65.0),
            'cutoffDay'      => (int) ($settings->cutoff_day ?? 28),
            'taskBenchmark'  => max(1, (int) ($settings->monthly_task_benchmark ?? 8)),
        ];
    }

    /**
     * Pastikan lajur kunci & buka kunci wujud dalam jadual hr_submissions.
     */
    protected function ensureSubmissionLockColumns(): void
    {
        if (!Schema::hasTable('hr_submissions')) {
            return;
        }

        if (!Schema::hasColumn('hr_submissions', 'lock_status')) {
            Schema::table('hr_submissions', function ($table) {
                $table->string('lock_status', 30)->default('LOCKED');
            });
        }
        if (!Schema::hasColumn('hr_submissions', 'unlock_reason')) {
            Schema::table('hr_submissions', function ($table) {
                $table->text('unlock_reason')->nullable();
            });
        }
        if (!Schema::hasColumn('hr_submissions', 'unlock_requested_at')) {
            Schema::table('hr_submissions', function ($table) {
                $table->timestamp('unlock_requested_at')->nullable();
            });
        }
        if (!Schema::hasColumn('hr_submissions', 'unlock_reviewed_by')) {
            Schema::table('hr_submissions', function ($table) {
                $table->string('unlock_reviewed_by', 50)->nullable();
            });
        }
        if (!Schema::hasColumn('hr_submissions', 'unlock_reviewed_at')) {
            Schema::table('hr_submissions', function ($table) {
                $table->timestamp('unlock_reviewed_at')->nullable();
            });
        }
    }

    /**
     * Pastikan jadual quarter_deadlines wujud dan pulangkan tarikh akhir bagi Q1..Q4.
     */
    protected function getQuarterDeadlines(?int $year = null): array
    {
        $year = $year ?? (int) date('Y');

        if (!Schema::hasTable('quarter_deadlines')) {
            Schema::create('quarter_deadlines', function ($table) {
                $table->id();
                $table->integer('eval_year');
                $table->string('quarter', 5);
                $table->date('due_date');
                $table->string('updated_by', 100)->nullable();
                $table->timestamps();
            });
        }

        $defaults = [
            'Q1' => Carbon::create($year, 3, 28)->format('Y-m-d'),
            'Q2' => Carbon::create($year, 6, 28)->format('Y-m-d'),
            'Q3' => Carbon::create($year, 9, 28)->format('Y-m-d'),
            'Q4' => Carbon::create($year, 12, 28)->format('Y-m-d'),
        ];

        $rows = DB::table('quarter_deadlines')
            ->where('eval_year', $year)
            ->get()
            ->keyBy(fn($r) => strtoupper(trim($r->quarter)));

        $result = [];
        foreach (['Q1', 'Q2', 'Q3', 'Q4'] as $q) {
            if (isset($rows[$q]) && !empty($rows[$q]->due_date)) {
                $result[$q] = Carbon::parse($rows[$q]->due_date)->format('Y-m-d');
            } else {
                $result[$q] = $defaults[$q];
            }
        }

        return $result;
    }

    /**
     * Dapatkan maklumat suku tahun dan tarikh akhir aktif bagi bulan/tahun tertentu.
     */
    protected function getQuarterMetaForDate(?int $year = null, ?int $month = null): array
    {
        $year    = $year ?? (int) date('Y');
        $month   = $month ?? (int) date('n');
        $qNum    = (int) ceil($month / 3);
        $quarter = 'Q' . $qNum;

        $quarterMonths = match ($qNum) {
            1 => [1, 2, 3],
            2 => [4, 5, 6],
            3 => [7, 8, 9],
            default => [10, 11, 12],
        };

        $deadlines  = $this->getQuarterDeadlines($year);
        $dueDateStr = $deadlines[$quarter];
        $dueCarbon  = Carbon::parse($dueDateStr)->endOfDay();
        $now        = Carbon::now();
        $daysLeft   = (int) $now->copy()->startOfDay()->diffInDays($dueCarbon->copy()->startOfDay(), false);

        return [
            'quarter'       => $quarter,
            'quarterMonths' => $quarterMonths,
            'isFinalMonth'  => $month === end($quarterMonths),
            'dueDate'       => $dueDateStr,
            'dueDateLabel'  => $dueCarbon->format('d M Y'),
            'daysLeft'      => $daysLeft,
            'isOverdue'     => $daysLeft < 0,
        ];
    }

    /**
     * Semak status kunci penyerahan HR bagi sesuatu jabatan dan tempoh.
     */
    protected function getDepartmentSubmissionLockState(string $deptName, int $evalYear, int $evalMonth): array
    {
        $this->ensureSubmissionLockColumns();

        $qMeta = $this->getQuarterMetaForDate($evalYear, $evalMonth);

        // Cari rekod penyerahan pada bulan semasa ATAU dalam suku tahun yang sama
        $sub = DB::table('hr_submissions')
            ->where(DB::raw('UPPER(department_name)'), strtoupper(trim($deptName)))
            ->where('evaluation_year', $evalYear)
            ->whereIn('evaluation_month', $qMeta['quarterMonths'])
            ->orderByDesc('submitted_at')
            ->first();

        if (!$sub) {
            return [
                'isSubmitted'    => false,
                'isLocked'       => false,
                'lockStatus'     => 'OPEN',
                'unlockReason'   => null,
                'submittedAt'    => null,
                'submissionId'   => null,
                'quarter'        => $qMeta['quarter'],
            ];
        }

        $lockStatus = strtoupper(trim((string) ($sub->lock_status ?? 'LOCKED')));
        $isLocked   = in_array($lockStatus, ['LOCKED', 'REQUESTED'], true);

        return [
            'isSubmitted'    => true,
            'isLocked'       => $isLocked,
            'lockStatus'     => $lockStatus, // LOCKED | REQUESTED | UNLOCKED
            'unlockReason'   => $sub->unlock_reason ?? null,
            'submittedAt'    => $sub->submitted_at ?? null,
            'submissionId'   => $sub->submission_id ?? $sub->id ?? null,
            'quarter'        => $qMeta['quarter'],
        ];
    }

    /**
     * Segerakkan butiran 4 kriteria penilaian dan catatan (remarks) ketua pasukan.
     */
    protected function syncLeaderRatingDetails(int $evaluationId, array $criteria, ?string $remark): void
    {
        if (!Schema::hasTable('leader_rating_details')) {
            return;
        }

        DB::table('leader_rating_details')->updateOrInsert(
            ['evaluation_id' => $evaluationId],
            [
                'work_quality'          => (int) round((float) ($criteria['q1'] ?? 0)),
                'problem_solving'       => (int) round((float) ($criteria['q2'] ?? 0)),
                'teamwork'              => (int) round((float) ($criteria['q3'] ?? 0)),
                'initiative_discipline' => (int) round((float) ($criteria['q4'] ?? 0)),
                'remarks'               => $remark,
                'updated_at'            => now(),
            ]
        );
    }

    /**
     * Pecahan terperinci tugasan Easy & Hard (Siap vs Tinggal) dan kiraan mata berwajaran.
     */
    protected function getWorkerMonthlyTaskBreakdown(string $workerId, int $evalYear, int $evalMonth): array
    {
        $weights   = $this->getActiveKpiWeights();
        $benchmark = $weights['taskBenchmark'];

        $completedTasks = DB::table('tasks_etracker')
            ->where('worker_id', $workerId)
            ->whereRaw('UPPER(TRIM(status)) = ?', ['COMPLETED'])
            ->whereRaw('YEAR(COALESCE(completion_date, synced_at)) = ?', [$evalYear])
            ->whereRaw('MONTH(COALESCE(completion_date, synced_at)) = ?', [$evalMonth])
            ->get(['difficulty']);

        $pendingTasks = DB::table('tasks_etracker')
            ->where('worker_id', $workerId)
            ->whereRaw('UPPER(TRIM(status)) != ?', ['COMPLETED'])
            ->where(function ($q) use ($evalYear, $evalMonth) {
                $q->whereRaw('YEAR(COALESCE(synced_at, completion_date, NOW())) < ?', [$evalYear])
                  ->orWhere(function ($q2) use ($evalYear, $evalMonth) {
                      $q2->whereRaw('YEAR(COALESCE(synced_at, completion_date, NOW())) = ?', [$evalYear])
                         ->whereRaw('MONTH(COALESCE(synced_at, completion_date, NOW())) <= ?', [$evalMonth]);
                  });
            })
            ->get(['difficulty']);

        $easyDone    = $completedTasks->filter(fn ($t) => strtoupper(trim($t->difficulty ?? 'EASY')) !== 'HARD')->count();
        $hardDone    = $completedTasks->filter(fn ($t) => strtoupper(trim($t->difficulty ?? 'EASY')) === 'HARD')->count();
        $easyPending = $pendingTasks->filter(fn ($t) => strtoupper(trim($t->difficulty ?? 'EASY')) !== 'HARD')->count();
        $hardPending = $pendingTasks->filter(fn ($t) => strtoupper(trim($t->difficulty ?? 'EASY')) === 'HARD')->count();

        $donePoints     = ($easyDone * 1) + ($hardDone * 2);
        $assignedPoints = $donePoints + ($easyPending * 1) + ($hardPending * 2);

        $denominator    = max($assignedPoints, $benchmark);
        $baseWeight     = $weights['tasks'] * 0.875;
        $bonusWeight    = $weights['tasks'] * 0.125;

        $baseScore      = $denominator > 0 ? min(1.0, $donePoints / $denominator) * $baseWeight : 0.0;
        $overloadPoints = max(0, $donePoints - $benchmark);
        $bonusScore     = ($overloadPoints > 0 && $assignedPoints > $benchmark)
            ? min(1.0, $overloadPoints / max(1, ($assignedPoints - $benchmark))) * $bonusWeight
            : 0.0;

        if ($donePoints >= $benchmark && $easyPending === 0 && $hardPending === 0) {
            $bonusScore = $bonusWeight;
        }

        $totalTaskScore = min($weights['tasks'], round($baseScore + $bonusScore, 2));
        $isOverloaded   = $assignedPoints > $benchmark;

        return [
            'easy_done'       => $easyDone,
            'easy_pending'    => $easyPending,
            'hard_done'       => $hardDone,
            'hard_pending'    => $hardPending,
            'done_points'     => $donePoints,
            'assigned_points' => $assignedPoints,
            'benchmark'       => $benchmark,
            'is_overloaded'   => $isOverloaded,
            'overload_bonus'  => round($bonusScore, 2),
            'score'           => $totalTaskScore,
        ];
    }

    protected function calculateMonthlyTaskScore(string $workerId, int $evalYear, int $evalMonth): float
    {
        return $this->getWorkerMonthlyTaskBreakdown($workerId, $evalYear, $evalMonth)['score'];
    }

   protected function syncWorkerMonthlyTasks(
        string $workerId,
        int $evalYear,
        int $evalMonth,
        int $easyDone,
        int $easyPending,
        int $hardDone,
        int $hardPending
    ): array {
        $evalDate = sprintf('%04d-%02d-15', $evalYear, $evalMonth);
        $now      = now();

        DB::transaction(function () use ($workerId, $evalYear, $evalMonth, $easyDone, $easyPending, $hardDone, $hardPending, $evalDate, $now) {
            // 1. Padam semua rekod COMPLETED untuk bulan semasa sahaja
            DB::table('tasks_etracker')
                ->where('worker_id', $workerId)
                ->whereRaw('UPPER(TRIM(status)) = ?', ['COMPLETED'])
                ->whereRaw('YEAR(COALESCE(completion_date, synced_at)) = ?', [$evalYear])
                ->whereRaw('MONTH(COALESCE(completion_date, synced_at)) = ?', [$evalMonth])
                ->delete();

            // 2. Padam semua rekod PENDING sehingga bulan semasa (<=) supaya tak berganda bila di-insert semula
            DB::table('tasks_etracker')
                ->where('worker_id', $workerId)
                ->whereRaw('UPPER(TRIM(status)) != ?', ['COMPLETED'])
                ->where(function ($q) use ($evalYear, $evalMonth) {
                    $q->whereRaw('YEAR(COALESCE(synced_at, completion_date, NOW())) < ?', [$evalYear])
                      ->orWhere(function ($q2) use ($evalYear, $evalMonth) {
                          $q2->whereRaw('YEAR(COALESCE(synced_at, completion_date, NOW())) = ?', [$evalYear])
                             ->whereRaw('MONTH(COALESCE(synced_at, completion_date, NOW())) <= ?', [$evalMonth]);
                      });
                })
                ->delete();

            // 3. Insert semula ikut angka terkini dari kotak input
            $rows = [];
            for ($i = 1; $i <= $easyDone; $i++) {
                $rows[] = [
                    'worker_id'       => $workerId,
                    'project_name'    => "Easy Task #{$i} ({$evalMonth}/{$evalYear})",
                    'difficulty'      => 'EASY',
                    'completion_date' => $evalDate,
                    'status'          => 'COMPLETED',
                    'synced_at'       => $now,
                ];
            }
            for ($i = 1; $i <= $hardDone; $i++) {
                $rows[] = [
                    'worker_id'       => $workerId,
                    'project_name'    => "Hard Task #{$i} ({$evalMonth}/{$evalYear})",
                    'difficulty'      => 'HARD',
                    'completion_date' => $evalDate,
                    'status'          => 'COMPLETED',
                    'synced_at'       => $now,
                ];
            }
            for ($i = 1; $i <= $easyPending; $i++) {
                $rows[] = [
                    'worker_id'       => $workerId,
                    'project_name'    => "Remaining Easy Task #{$i} ({$evalMonth}/{$evalYear})",
                    'difficulty'      => 'EASY',
                    'completion_date' => null,
                    'status'          => 'PENDING',
                    'synced_at'       => $evalDate . ' 09:00:00',
                ];
            }
            for ($i = 1; $i <= $hardPending; $i++) {
                $rows[] = [
                    'worker_id'       => $workerId,
                    'project_name'    => "Remaining Hard Task #{$i} ({$evalMonth}/{$evalYear})",
                    'difficulty'      => 'HARD',
                    'completion_date' => null,
                    'status'          => 'PENDING',
                    'synced_at'       => $evalDate . ' 09:00:00',
                ];
            }

            if (!empty($rows)) {
                DB::table('tasks_etracker')->insert($rows);
            }
        });

        $breakdown = $this->getWorkerMonthlyTaskBreakdown($workerId, $evalYear, $evalMonth);
        $weights   = $this->getActiveKpiWeights();

        $eval = DB::table('monthly_evaluations')
            ->where('worker_id', $workerId)
            ->where('evaluation_year', $evalYear)
            ->where('evaluation_month', $evalMonth)
            ->first();

        if ($eval) {
            $newTotal = round($breakdown['score'] + (float) $eval->attendance_score + (float) $eval->leader_score, 2);
            $badge    = $newTotal >= $weights['gold'] ? 'GOLD'
                : ($newTotal >= $weights['silver'] ? 'SILVER'
                : ($newTotal >= $weights['bronze'] ? 'BRONZE' : 'NONE'));
            $status   = $newTotal >= $weights['gold'] ? 'EXCELLENCE'
                : ($newTotal >= $weights['silver'] ? 'GOOD' : 'ATTENTION');

            DB::table('monthly_evaluations')
                ->where('evaluation_id', $eval->evaluation_id)
                ->update([
                    'tasks_score'       => $breakdown['score'],
                    'total_score'       => $newTotal,
                    'eom_badge'         => $badge,
                    'evaluation_status' => $status,
                ]);

            DB::table('users')
                ->where('worker_id', $workerId)
                ->update(['kpi_score' => $newTotal]);
        }

        return $breakdown;
    }

    /**
     * Metadata dinamik untuk jadual emergency_leaves (Archived).
     */
    protected function getEmergencyLeaveMeta(): array
    {
        if (!Schema::hasTable('emergency_leaves')) {
            Schema::create('emergency_leaves', function ($table) {
                $table->id();
                $table->string('worker_id');
                $table->date('leave_date');
                $table->string('reason');
                $table->text('notes')->nullable();
                $table->string('status', 30)->default('PENDING');
                $table->string('impact', 50)->nullable();
                $table->timestamps();
            });
        }

        $columns   = Schema::getColumnListing('emergency_leaves');
        $pk        = in_array('id', $columns) ? 'id' : (in_array('leave_id', $columns) ? 'leave_id' : $columns[0]);
        $dateCol   = in_array('leave_date', $columns) ? 'leave_date' : (in_array('date', $columns) ? 'date' : null);

        $notesCol = null;
        foreach (['notes', 'remarks', 'other_reason', 'description', 'details', 'explanation'] as $candidate) {
            if (in_array($candidate, $columns)) {
                $notesCol = $candidate;
                break;
            }
        }

        if (!$notesCol) {
            Schema::table('emergency_leaves', function ($table) {
                $table->text('notes')->nullable();
            });
            $notesCol  = 'notes';
            $columns[] = 'notes';
        }

        $impactCol = in_array('impact', $columns) ? 'impact' : (in_array('attendance_impact', $columns) ? 'attendance_impact' : null);

        $statusCol = null;
        foreach (['status', 'leave_status', 'approval_status', 'adjustment_status'] as $candidate) {
            if (in_array($candidate, $columns)) {
                $statusCol = $candidate;
                break;
            }
        }

        if (!$statusCol) {
            Schema::table('emergency_leaves', function ($table) {
                $table->string('status', 30)->default('PENDING');
            });
            $statusCol = 'status';
            $columns[] = 'status';
        }

        return compact('columns', 'pk', 'dateCol', 'statusCol', 'notesCol', 'impactCol');
    }
}