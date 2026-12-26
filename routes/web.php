<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HRController;
use App\Http\Controllers\LeaderController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StaffController;

// Helper ringkas untuk redirect pengguna ikut role
$redirectByRole = function () {
    return match (strtolower(Auth::user()->role ?? '')) {
        'hr'     => redirect()->route('hr.dashboard'),
        'leader' => redirect()->route('leader.dashboard'),
        'staff'  => redirect()->route('staff.profile'),
        default  => redirect()->route('login'),
    };
};

// =========================================================================
// ROOT & GUEST AUTHENTICATION (DENGAN RATE LIMITING)
// =========================================================================
Route::get('/', function () use ($redirectByRole) {
    return Auth::check() ? $redirectByRole() : redirect()->route('login');
});

Route::get('/login', function () use ($redirectByRole) {
    return Auth::check() ? $redirectByRole() : view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.post');

Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'verifyForgotPassword'])
    ->middleware('throttle:3,1')
    ->name('password.verify');
Route::post('/forgot-password/resend', [AuthController::class, 'resendForgotOtp'])
    ->middleware('throttle:3,1')
    ->name('password.resend');
Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'updateResetPassword'])
    ->middleware('throttle:5,1')
    ->name('password.update');

// =========================================================================
// PROTECTED ROUTES (AUTH REQUIRED)
// =========================================================================
Route::middleware(['auth'])->group(function () {

    // LOGOUT (Hanya pengguna yang sudah login)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // GLOBAL NOTIFICATIONS (Semua Role: HR, Leader, Staff)
    Route::get('/notifications/feed', [NotificationController::class, 'getGlobalNotifications'])->name('notifications.feed');
    Route::post('/notifications/read-all', [NotificationController::class, 'markGlobalNotificationsRead'])->name('notifications.read_all');

    // SHARED PROFILE (Semua Role: HR, Leader, Staff)
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // ---------------------------------------------------------------------
    // PROFIL & DASHBOARD STAF (Boleh diakses oleh Staff, Leader & HR)
    // ---------------------------------------------------------------------
    Route::middleware(['role:staff,leader,hr'])->group(function () {
        Route::get('/staff/profile', [StaffController::class, 'profile'])->name('staff.profile');
        Route::post('/staff/profile/photo', [StaffController::class, 'updateProfilePhoto'])->name('staff.photo.update');
        Route::post('/staff/notifications/mark-read', [StaffController::class, 'markNotificationsRead'])->name('staff.notifications.read');
    });

    // ---------------------------------------------------------------------
    // STAFF MODULE (Hanya STAFF)
    // ---------------------------------------------------------------------
    Route::middleware(['role:staff'])->group(function () {
        if (config('app.features.emergency_leave')) {
            Route::post('/staff/emergency-leave', [StaffController::class, 'submitEmergencyLeave'])->name('staff.emergency_leave.submit');
        }
    });

    // ---------------------------------------------------------------------
    // LEADER MODULE (Hanya LEADER)
    // ---------------------------------------------------------------------
    Route::middleware(['role:leader'])->group(function () {
        Route::get('/leader/dashboard', [LeaderController::class, 'dashboard'])->name('leader.dashboard');
        Route::get('/leader/dashboard/data', [LeaderController::class, 'dashboardData'])->name('leader.dashboard.data');
        Route::post('/leader/dashboard/rate', [LeaderController::class, 'saveRating'])->name('leader.rating.save');
        Route::post('/leader/dashboard/remind', [LeaderController::class, 'sendReminder'])->name('leader.reminder');

        Route::get('/leader/input-rating', [LeaderController::class, 'inputRating'])->name('leader.input_rating');
        Route::get('/leader/input-rating/data', [LeaderController::class, 'inputRatingData'])->name('leader.kpi.data');
        Route::post('/leader/input-rating/save', [LeaderController::class, 'saveInputRating'])->name('leader.kpi.save');
        Route::post('/leader/input-rating/tasks', [LeaderController::class, 'saveMemberTasks'])->name('leader.kpi.tasks');

        Route::get('/leader/team-status', [LeaderController::class, 'teamStatus'])->name('leader.team_status');
        Route::get('/leader/team-status/data', [LeaderController::class, 'teamStatusData'])->name('leader.team_status.data');

<<<<<<< HEAD
      Route::get('/leader/reports', fn () => redirect()->route('leader.team_status'))->name('leader.reports');
      Route::get('/leader/reports/data', [LeaderController::class, 'reportsData'])->name('leader.reports.data');
      Route::post('/leader/reports/submit-hr', [LeaderController::class, 'submitReportToHr'])->name('leader.reports.submit_hr');
      Route::post('/leader/reports/unlock-request', [LeaderController::class, 'requestUnlockReport'])->name('leader.reports.unlock_request');
      Route::post('/leader/reports/recalculate', [LeaderController::class, 'recalculateReportScores'])->name('leader.reports.recalculate');
      Route::post('/leader/reports/ai-insight', [LeaderController::class, 'generateStaffAiInsight'])->name('leader.reports.ai_insight');
=======
        Route::get('/leader/reports', [LeaderController::class, 'reports'])->name('leader.reports');
        Route::get('/leader/reports/data', [LeaderController::class, 'reportsData'])->name('leader.reports.data');
        Route::post('/leader/reports/submit-hr', [LeaderController::class, 'submitReportToHr'])->name('leader.reports.submit');
        Route::post('/leader/reports/unlock-request', [LeaderController::class, 'requestUnlockReport'])->name('leader.reports.unlock_request');
        Route::post('/leader/reports/recalculate', [LeaderController::class, 'recalculateReportScores'])->name('leader.reports.recalculate');
        Route::post('/leader/reports/ai-insight', [LeaderController::class, 'generateStaffAiInsight'])->name('leader.reports.ai_insight');
>>>>>>> 9d3676dfc3d3ef576ecc635a17feddb8c6aed8bd
    });

    // ---------------------------------------------------------------------
    // HR MODULE (Hanya HR)
    // ---------------------------------------------------------------------
    Route::middleware(['role:hr'])->group(function () {
        Route::get('/hr/dashboard', [HRController::class, 'dashboard'])->name('hr.dashboard');
        Route::post('/hr/ai/refresh', [HRController::class, 'refreshAiInsights'])->name('hr.ai.refresh');
        Route::post('/hr/ai/reminder-draft', [HRController::class, 'generateAiReminderDraft'])->name('hr.ai.reminder');
        Route::post('/hr/submission/unlock-decision', [HRController::class, 'decideUnlockRequest'])->name('hr.submission.unlock');

        Route::get('/hr/kpi-management', [HRController::class, 'kpiManagement'])->name('hr.kpi_management');
        Route::post('/hr/kpi-management/formula', [HRController::class, 'updateFormula'])->name('hr.updateFormula');
        Route::post('/hr/kpi-management/component', [HRController::class, 'addKpiComponent'])->name('hr.kpi.component.add');
        Route::delete('/hr/kpi-management/component/{id}', [HRController::class, 'deleteKpiComponent'])->name('hr.kpi.component.delete');
        Route::post('/hr/kpi-management/thresholds', [HRController::class, 'updateThresholds'])->name('hr.updateThresholds');
        Route::post('/hr/kpi-management/target', [HRController::class, 'updateTarget'])->name('hr.updateTarget');
        Route::post('/hr/kpi-management/quarter-deadline', [HRController::class, 'updateQuarterDeadline'])->name('hr.quarter.deadline');
        Route::post('/hr/kpi-management/tasks', [HRController::class, 'updateStaffTasks'])->name('hr.updateStaffTasks');

        Route::get('/hr/report', [HRController::class, 'report'])->name('hr.report');
        Route::post('/hr/report/generate', [HRController::class, 'generateReport'])->name('hr.report.generate');
        Route::delete('/hr/report/{id}', [HRController::class, 'deleteReport'])->name('hr.report.delete');

        // ARCHIVED MODULE: EMERGENCY LEAVE (Hanya aktif jika FEATURE_EMERGENCY_LEAVE=true)
        if (config('app.features.emergency_leave')) {
            Route::get('/hr/emergency-leave', [HRController::class, 'emerLeave'])->name('hr.emergency_leave');
            Route::post('/hr/emergency-leave/store', [HRController::class, 'storeEmerLeave'])->name('hr.emergency_leave.store');
            Route::get('/hr/notifications', [HRController::class, 'getNotifications'])->name('hr.notifications');
        }
    });
});