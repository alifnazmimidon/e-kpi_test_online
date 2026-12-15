<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Traits\KPISharedHelpers;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class NotificationController extends Controller
{
    use KPISharedHelpers;

    public function getGlobalNotifications(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['status' => 'unauthenticated', 'items' => []], 401);
        }

        $role = strtoupper(trim($user->role ?? 'STAFF'));
        $items = [];

        if (Schema::hasTable('notifications')) {
            $dbNotifs = DB::table('notifications')
                ->where('user_id', $user->worker_id ?? $user->id)
                ->orderByDesc('created_at')
                ->limit(15)
                ->get();

            foreach ($dbNotifs as $n) {
                $items[] = [
                    'id'      => 'db_' . ($n->notification_id ?? $n->id),
                    'db_id'   => $n->notification_id ?? $n->id,
                    'title'   => $n->title ?? 'System Notification',
                    'meta'    => $n->message ?? '',
                    'timeAgo' => !empty($n->created_at) ? Carbon::parse($n->created_at)->diffForHumans() : 'Just now',
                    'url'     => $n->action_url ?? '#',
                    'unread'  => empty($n->is_read),
                ];
            }
        }

        if ($role === 'HR') {
            $this->ensureSubmissionLockColumns();

            if (Schema::hasTable('hr_submissions')) {
                $unlockRequests = DB::table('hr_submissions')
                    ->whereRaw("UPPER(TRIM(COALESCE(lock_status, ''))) = ?", ['REQUESTED'])
                    ->orderByDesc('unlock_requested_at')
                    ->limit(10)
                    ->get();

                foreach ($unlockRequests as $req) {
                    $subId = $req->submission_id ?? $req->id ?? 0;
                    $periodLabel = Carbon::createFromDate($req->evaluation_year, $req->evaluation_month, 1)->format('F Y');
                    $items[] = [
                        'id'      => 'unlock_' . $subId,
                        'title'   => 'Unlock Request: ' . strtoupper($req->department_name),
                        'meta'    => $periodLabel . ' • ' . ($req->unlock_reason ?? 'Leader requested edit access'),
                        'timeAgo' => !empty($req->unlock_requested_at) ? Carbon::parse($req->unlock_requested_at)->diffForHumans() : 'Just now',
                        'url'     => route('hr.dashboard') . '?unlock_id=' . $subId,
                        'unread'  => true,
                    ];
                }
            }

            if (config('app.features.emergency_leave') && Schema::hasTable('emergency_leaves')) {
                $elRequests = DB::table('emergency_leaves as el')
                    ->leftJoin('users as u', 'el.worker_id', '=', 'u.worker_id')
                    ->leftJoin('departments as d', 'u.department_id', '=', 'd.department_id')
                    ->whereRaw("UPPER(TRIM(COALESCE(el.status, 'PENDING'))) = ?", ['PENDING'])
                    ->orderByDesc('el.created_at')
                    ->limit(10)
                    ->select('el.*', 'u.full_name', 'd.department_name')
                    ->get();

                foreach ($elRequests as $el) {
                    $items[] = [
                        'id'      => 'el_' . ($el->leave_id ?? $el->id ?? 0),
                        'title'   => 'Emergency Leave: ' . ($el->full_name ?? $el->worker_id),
                        'meta'    => ($el->department_name ?? 'Staff') . ' • ' . ($el->reason ?? 'Pending review'),
                        'timeAgo' => !empty($el->created_at) ? Carbon::parse($el->created_at)->diffForHumans() : 'Recently',
                        'url'     => route('hr.emergency_leave') . '?review_id=' . ($el->leave_id ?? $el->id ?? 0),
                        'unread'  => true,
                    ];
                }
            }
        } elseif ($role === 'LEADER') {
            $matchingDeptIds = [];
            $deptName = 'WebTech';

            if (!empty($user->department_id)) {
                $matchingDeptIds[] = (int) $user->department_id;
                $dept = DB::table('departments')->where('department_id', $user->department_id)->first();
                if ($dept && !empty($dept->department_name)) {
                    $deptName = $dept->department_name;
                    $sameNameIds = DB::table('departments')
                        ->where('department_name', 'LIKE', '%' . trim($deptName) . '%')
                        ->pluck('department_id')
                        ->map(fn($id) => (int) $id)
                        ->toArray();
                    $matchingDeptIds = array_values(array_unique(array_merge($matchingDeptIds, $sameNameIds)));
                }
            }

            $evalYear  = (int) date('Y');
            $evalMonth = (int) date('n');
            $qMeta     = $this->getQuarterMetaForDate($evalYear, $evalMonth);

            $staffRows = User::whereIn('department_id', $matchingDeptIds)
                ->whereIn(DB::raw('UPPER(role)'), ['STAFF', 'WORKER'])
                ->where('worker_id', '!=', $user->worker_id)
                ->orderBy('full_name')
                ->get();

            $pendingNames = [];
            foreach ($staffRows as $staff) {
                $eval = DB::table('monthly_evaluations')
                    ->where('worker_id', $staff->worker_id)
                    ->where('evaluation_month', $evalMonth)
                    ->where('evaluation_year', $evalYear)
                    ->first();

                $isPending = !$eval || (strtoupper((string) $eval->evaluation_status) === 'PENDING' && empty($eval->submitted_by_leader));
                if ($isPending) {
                    $pendingNames[] = $staff->full_name;
                }
            }

            if (count($pendingNames) > 0) {
                $names = implode(', ', array_slice($pendingNames, 0, 3));
                $items[] = [
                    'id'      => 'ldr_pending_' . strtoupper($deptName),
                    'title'   => "{$qMeta['quarter']} Due {$qMeta['dueDateLabel']} (" . count($pendingNames) . ' Pending)',
                    'meta'    => 'Awaiting rating & justification for ' . $names . (count($pendingNames) > 3 ? '...' : ''),
                    'timeAgo' => $qMeta['daysLeft'] >= 0 ? "{$qMeta['daysLeft']} days left" : 'Overdue',
                    'url'     => route('leader.input_rating'),
                    'unread'  => true,
                ];
            }
        }

        return response()->json([
            'status' => 'success',
            'items'  => $items,
        ]);
    }

    public function markGlobalNotificationsRead(Request $request)
    {
        $user = Auth::user();
        if ($user && Schema::hasTable('notifications')) {
            DB::table('notifications')
                ->where('user_id', $user->worker_id ?? $user->id)
                ->update(['is_read' => 1]);
        }

        return response()->json(['status' => 'success']);
    }
}