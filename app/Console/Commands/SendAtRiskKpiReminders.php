<?php

namespace App\Console\Commands;

use App\Models\KpiSetting;
use App\Models\User;
use App\Traits\KPISharedHelpers;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendAtRiskKpiReminders extends Command
{
    use KPISharedHelpers;

    protected $signature = 'kpi:send-at-risk-reminders {--force : Send reminders regardless of the 7-day deadline window (for testing)}';
    protected $description = 'Send automated email reminders to At-Risk staff 7 days before the KPI evaluation deadline.';

    public function handle(): int
    {
        $evalYear  = (int) date('Y');
        $evalMonth = (int) date('n');
        $qMeta     = $this->getQuarterMetaForDate($evalYear, $evalMonth);
        $daysLeft  = (int) ($qMeta['daysLeft'] ?? 99);

        // Only send emails when the deadline is between 0 and 7 days away
        // (Use --force when testing manually via terminal)
        if (!$this->option('force') && ($daysLeft < 0 || $daysLeft > 7)) {
            $this->info("No emails sent. Days remaining until deadline ({$qMeta['dueDateLabel']}): {$daysLeft} day(s).");
            return self::SUCCESS;
        }

        $setting           = KpiSetting::first();
        $bronzeThreshold   = (float) ($setting->bronze_threshold ?? 65);
        $underKpiThreshold = max(0, $bronzeThreshold - 10);

        $atRiskStaff = User::whereIn(DB::raw('UPPER(TRIM(role))'), ['STAFF', 'WORKER'])
            ->where('kpi_score', '<=', $underKpiThreshold)
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->get();

        if ($atRiskStaff->isEmpty()) {
            $this->info('No At-Risk staff found.');
            return self::SUCCESS;
        }

        $sentCount = 0;

        foreach ($atRiskStaff as $staff) {
            // Prevent duplicate emails to the same staff within the current quarter
            $cacheKey = "kpi_at_risk_email_{$staff->worker_id}_{$evalYear}_{$qMeta['quarter']}";
            if (!$this->option('force') && Cache::has($cacheKey)) {
                continue;
            }

            $score = round((float) ($staff->kpi_score ?? 0), 1);
            $body  = "Hello {$staff->full_name},\n\n"
                   . "This is an automated reminder from the Infinite Loop Media E-KPI System.\n\n"
                   . "Your current KPI score is {$score}%, which is currently below the minimum target threshold ({$underKpiThreshold}%).\n"
                   . "The evaluation deadline for {$qMeta['quarter']} ({$evalYear}) is on {$qMeta['dueDateLabel']} ({$daysLeft} day(s) remaining).\n\n"
                   . "Please review your pending tasks and coordinate with your Team Leader before the deadline.\n\n"
                   . "Regards,\n"
                   . "Infinite Loop Media - E-KPI System";

            try {
                Mail::raw($body, function ($message) use ($staff, $qMeta, $daysLeft) {
                    $message->to($staff->email)
                            ->subject("E-KPI Reminder: {$daysLeft} Days Left Until {$qMeta['quarter']} Deadline");
                });

                // Cache for 30 days to prevent repeated emails
                Cache::put($cacheKey, true, now()->addDays(30));
                if (\Illuminate\Support\Facades\Schema::hasTable('notifications')) {
                DB::table('notifications')->insert([
                    'user_id'    => $staff->worker_id,
                    'title'      => "KPI Reminder: {$daysLeft} Days Left",
                    'message'    => "Your current KPI score is {$score}% (below {$underKpiThreshold}%). Deadline: {$qMeta['dueDateLabel']}.",
                    'action_url' => url('/'), // atau route dashboard staf
                    'is_read'    => 0,
                    'created_at' => now(),
                ]);
            }
                $sentCount++;
            } catch (\Throwable $e) {
                Log::error("Failed to send At-Risk reminder email to {$staff->email}: " . $e->getMessage());
            }
        }

        $this->info("Completed! {$sentCount} reminder email(s) sent to At-Risk staff.");
        return self::SUCCESS;
    }
}