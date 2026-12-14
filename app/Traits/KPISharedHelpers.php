<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

trait KpiSharedHelpers
{
    /**
     * Ambil wajaran KPI aktif dan tetapan ambang lencana dari pangkalan data.
     */
    protected function getActiveKpiWeights(): array
    {
        $settings = DB::table('kpi_settings')->first();

        return [
            'tasks'      => (float) ($settings->tasks_weightage ?? 40.0),
            'attendance' => (float) ($settings->attendance_weightage ?? 20.0),
            'leader'     => (float) ($settings->leader_weightage ?? 40.0),
            'gold'       => (float) ($settings->gold_threshold ?? 85.0),
            'silver'     => (float) ($settings->silver_threshold ?? 75.0),
            'bronze'     => (float) ($settings->bronze_threshold ?? 65.0),
            'cutoffDay'  => (int) ($settings->cutoff_day ?? 28),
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
     * Pengiraan skor tugasan bulanan (termasuk carry-over tugasan PENDING / IN_PROGRESS).
     */
    protected function calculateMonthlyTaskScore(string $workerId, int $evalYear, int $evalMonth): float
    {
        $weights = $this->getActiveKpiWeights();

        // 1. Tugasan yang berjaya disiapkan dalam bulan penilaian semasa
        $doneTasks = DB::table('tasks_etracker')
            ->where('worker_id', $workerId)
            ->whereRaw('UPPER(TRIM(status)) = ?', ['COMPLETED'])
            ->whereRaw('YEAR(COALESCE(completion_date, synced_at)) = ?', [$evalYear])
            ->whereRaw('MONTH(COALESCE(completion_date, synced_at)) = ?', [$evalMonth])
            ->count();

        // 2. Tugasan belum siap (PENDING / IN_PROGRESS) dari bulan semasa atau bulan sebelumnya
        $carryOverTasks = DB::table('tasks_etracker')
            ->where('worker_id', $workerId)
            ->whereRaw('UPPER(TRIM(status)) != ?', ['COMPLETED'])
            ->where(function ($q) use ($evalYear, $evalMonth) {
                $q->whereRaw('YEAR(COALESCE(synced_at, completion_date, NOW())) < ?', [$evalYear])
                  ->orWhere(function ($q2) use ($evalYear, $evalMonth) {
                      $q2->whereRaw('YEAR(COALESCE(synced_at, completion_date, NOW())) = ?', [$evalYear])
                         ->whereRaw('MONTH(COALESCE(synced_at, completion_date, NOW())) <= ?', [$evalMonth]);
                  });
            })
            ->count();

        $totalTasks = $doneTasks + $carryOverTasks;

        return $totalTasks > 0 ? round(($doneTasks / $totalTasks) * $weights['tasks'], 2) : 0.00;
    }

    /**
     * Metadata dinamik untuk jadual emergency_leaves.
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

            if ($impactCol) {
                DB::table('emergency_leaves')
                    ->whereNotNull($impactCol)
                    ->where($impactCol, '!=', '')
                    ->where($impactCol, '!=', 'Pending Review')
                    ->update([
                        'status' => DB::raw("CASE WHEN {$impactCol} LIKE '%Deducted%' OR {$impactCol} LIKE '%-5%' THEN 'REJECTED' ELSE 'APPROVED' END")
                    ]);
            }
        }

        return compact('columns', 'pk', 'dateCol', 'statusCol', 'notesCol', 'impactCol');
    }
}