<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FypController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect()->route('login');
});

// =========================================================================
// AUTHENTICATION & PASSWORD RESET
// =========================================================================
Route::get('/login', fn() => view('login'))->name('login');
Route::post('/login', [FypController::class, 'login'])->name('login.post');
Route::post('/logout', [FypController::class, 'logout'])->name('logout');

Route::get('/forgot-password', [FypController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [FypController::class, 'verifyForgotPassword'])->name('password.verify');
Route::post('/forgot-password/resend', [FypController::class, 'resendForgotOtp'])->name('password.resend');
Route::get('/reset-password', [FypController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [FypController::class, 'updateResetPassword'])->name('password.update');

// =========================================================================
// PROTECTED ROUTES (AUTH REQUIRED)
// =========================================================================
Route::middleware(['auth'])->group(function () {

    // GLOBAL NOTIFICATIONS (Semua Role: HR, Leader, Staff)
    Route::get('/notifications/feed', [FypController::class, 'getGlobalNotifications'])->name('notifications.feed');
    Route::post('/notifications/read-all', [FypController::class, 'markGlobalNotificationsRead'])->name('notifications.read_all');

    // SHARED PROFILE
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    // ---------------------------------------------------------------------
    // STAFF MODULE (Dulu Worker)
    // ---------------------------------------------------------------------
    Route::get('/staff/profile', [FypController::class, 'workerProfile'])->name('staff.profile');
    Route::post('/staff/profile/photo', [FypController::class, 'updateProfilePhoto'])->name('staff.photo.update');
    Route::post('/staff/notifications/mark-read', [FypController::class, 'markWorkerNotificationsRead'])->name('staff.notifications.read');

    if (config('app.features.emergency_leave')) {
        Route::post('/staff/emergency-leave', [FypController::class, 'submitWorkerEmergencyLeave'])->name('staff.emergency_leave.submit');
    }

    // ---------------------------------------------------------------------
    // LEADER MODULE
    // ---------------------------------------------------------------------
    Route::get('/leader/dashboard', [FypController::class, 'leaderDashboard'])->name('leader.dashboard');
    Route::get('/leader/dashboard/data', [FypController::class, 'leaderDashboardData'])->name('leader.dashboard.data');
    Route::post('/leader/dashboard/rate', [FypController::class, 'saveLeaderRating'])->name('leader.rating.save');
    Route::post('/leader/dashboard/remind', [FypController::class, 'sendLeaderReminder'])->name('leader.reminder');

    Route::get('/leader/input-rating', [FypController::class, 'leaderInputRating'])->name('leader.input_rating');
    Route::get('/leader/input-rating/data', [FypController::class, 'leaderInputRatingData'])->name('leader.kpi.data');
    Route::post('/leader/input-rating/save', [FypController::class, 'saveLeaderInputRating'])->name('leader.kpi.save');

    Route::get('/leader/team-status', [FypController::class, 'leaderTeamStatus'])->name('leader.team_status');
    Route::get('/leader/team-status/data', [FypController::class, 'leaderTeamStatusData'])->name('leader.team_status.data');

    Route::get('/leader/reports', [FypController::class, 'leaderReports'])->name('leader.reports');
    Route::get('/leader/reports/data', [FypController::class, 'leaderReportsData'])->name('leader.reports.data');
    Route::post('/leader/reports/submit-hr', [FypController::class, 'submitLeaderReportToHr'])->name('leader.reports.submit');

    // ---------------------------------------------------------------------
    // HR MODULE
    // ---------------------------------------------------------------------
    Route::get('/hr/dashboard', [FypController::class, 'hrDashboard'])->name('hr.dashboard');
    Route::post('/hr/ai/refresh', [FypController::class, 'refreshAiInsights'])->name('hr.ai.refresh');
    Route::post('/hr/ai/reminder-draft', [FypController::class, 'generateAiReminderDraft'])->name('hr.ai.reminder');

    Route::get('/hr/kpi-management', [FypController::class, 'kpiManagement'])->name('hr.kpi_management');
    Route::post('/hr/kpi-management/formula', [FypController::class, 'updateFormula'])->name('hr.updateFormula');
    Route::post('/hr/kpi-management/component', [FypController::class, 'addKpiComponent'])->name('hr.kpi.component.add');
    Route::delete('/hr/kpi-management/component/{id}', [FypController::class, 'deleteKpiComponent'])->name('hr.kpi.component.delete');
    Route::post('/hr/kpi-management/thresholds', [FypController::class, 'updateThresholds'])->name('hr.updateThresholds');
    Route::post('/hr/kpi-management/target', [FypController::class, 'updateTarget'])->name('hr.updateTarget');

    Route::get('/hr/report', [FypController::class, 'hrReport'])->name('hr.report');
    Route::post('/hr/report/generate', [FypController::class, 'generateReport'])->name('hr.report.generate');
    Route::delete('/hr/report/{id}', [FypController::class, 'deleteReport'])->name('hr.report.delete');

    // ARCHIVED MODULE: EMERGENCY LEAVE (Hanya aktif jika FEATURE_EMERGENCY_LEAVE=true)
    if (config('app.features.emergency_leave')) {
        Route::get('/hr/emergency-leave', [FypController::class, 'emerLeave'])->name('hr.emergency_leave');
        Route::post('/hr/emergency-leave/store', [FypController::class, 'storeEmerLeave'])->name('hr.emergency_leave.store');
        Route::get('/hr/notifications', [FypController::class, 'getHrNotifications'])->name('hr.notifications');
    }
});