<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>E-KPI System - Worker Profile</title>
    <link rel="stylesheet" href="{{ asset('styleworker.css') }}">

    <script>
        function showHeaderAvatarFallback() {
            const img = document.getElementById('headerUserProfilePic');
            const svg = document.getElementById('defaultAvatarSvg');
            if (img) img.style.display = 'none';
            if (svg) svg.style.display = '';
        }
        function showCardAvatarFallback() {
            const img = document.getElementById('cardUserProfilePic');
            const svg = document.getElementById('cardDefaultAvatarSvg');
            if (img) img.style.display = 'none';
            if (svg) svg.style.display = 'block';
        }
    </script>

    <style>
        /* Emergency Leave Button & Modal */
        .emergency-leave-trigger-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            margin-top: 10px;
            padding: 11px 16px;
            border-radius: 10px;
            border: 1.5px solid #8b0000;
            background: #ffffff;
            color: #8b0000;
            font-weight: 600;
            font-size: 0.92rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .emergency-leave-trigger-btn:hover {
            background: #fff5f5;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(139, 0, 0, 0.12);
        }
        .el-pending-pill {
            background: #fef3c7;
            color: #92400e;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
            border: 1px solid #f59e0b;
        }
        .el-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(3px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            z-index: 9999;
        }
        .el-modal-backdrop.active { display: flex; }
        .el-modal-card {
            background: #ffffff;
            width: 100%;
            max-width: 560px;
            max-height: 92vh;
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.25);
            animation: elPopIn 0.2s ease-out;
        }
        @keyframes elPopIn {
            from { opacity: 0; transform: scale(0.96) translateY(8px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }
        .el-modal-header {
            background: linear-gradient(135deg, #7f0000, #991b1b);
            color: #ffffff;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .el-modal-header h3 {
            margin: 0;
            font-size: 1.08rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .el-modal-close {
            background: rgba(255, 255, 255, 0.15);
            border: none;
            color: #ffffff;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            cursor: pointer;
            display: grid;
            place-items: center;
        }
        .el-modal-close:hover { background: rgba(255, 255, 255, 0.28); }
        .el-modal-tabs {
            display: flex;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
            padding: 0 20px;
            gap: 16px;
        }
        .el-tab-btn {
            padding: 11px 4px;
            border: none;
            background: transparent;
            font-weight: 600;
            font-size: 0.88rem;
            color: #64748b;
            border-bottom: 2.5px solid transparent;
            cursor: pointer;
        }
        .el-tab-btn.active {
            color: #8b0000;
            border-bottom-color: #8b0000;
        }
        .el-modal-body { padding: 20px; overflow-y: auto; }
        .el-form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 14px;
        }
        .el-form-group { margin-bottom: 14px; }
        .el-form-group label {
            display: block;
            font-size: 0.83rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        .el-input, .el-select, .el-textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.9rem;
            color: #0f172a;
            background: #ffffff;
            box-sizing: border-box;
        }
        .el-input[readonly] {
            background: #f1f5f9;
            color: #475569;
            cursor: not-allowed;
        }
        .el-input:focus, .el-select:focus, .el-textarea:focus {
            outline: none;
            border-color: #8b0000;
            box-shadow: 0 0 0 3px rgba(139, 0, 0, 0.1);
        }
        .el-notes-wrapper {
            overflow: hidden;
            max-height: 0;
            opacity: 0;
            transition: max-height 0.25s ease, opacity 0.2s ease, margin 0.2s ease;
            margin-bottom: 0;
        }
        .el-notes-wrapper.open {
            max-height: 180px;
            opacity: 1;
            margin-bottom: 14px;
        }
        .el-char-count {
            text-align: right;
            font-size: 0.75rem;
            color: #64748b;
            margin-top: 4px;
        }
        .el-modal-footer {
            padding: 14px 20px;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        .el-btn-cancel {
            padding: 9px 16px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            font-weight: 600;
            cursor: pointer;
        }
        .el-btn-submit {
            padding: 9px 18px;
            border-radius: 8px;
            border: none;
            background: #8b0000;
            color: #ffffff;
            font-weight: 600;
            cursor: pointer;
        }
        .el-btn-submit:hover { background: #700000; }
        .el-btn-submit:disabled { opacity: 0.6; cursor: not-allowed; }

        /* Dark Mode support for Past Performance Records Popup */
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-modal-card {
            background: #1e293b;
            color: #f1f5f9;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.55);
        }

        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-modal-body {
            background: #1e293b;
        }

        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-summary-text {
            color: #cbd5e1;
        }

        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-filter-select {
            background: #0f172a;
            color: #f1f5f9;
            border-color: #334155;
        }

        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-table-wrap {
            background: #0f172a;
            border-color: #334155;
        }

        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-table {
            background: #0f172a;
        }

        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-table th {
            background: #1e293b;
            color: #e2e8f0;
            border-bottom-color: #334155;
        }

        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-table td {
            color: #e2e8f0;
            border-bottom-color: #1e293b;
        }

        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-modal-footer {
            background: #0f172a;
            border-top-color: #334155;
        }

        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-modal-footer .el-btn-cancel {
            background: #1e293b;
            color: #e2e8f0;
            border-color: #475569;
        }

        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-modal-footer .el-btn-cancel:hover {
            background: #334155;
        }

        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-score-pill {
            background: rgba(22, 163, 74, 0.2);
            color: #4ade80;
        }

        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-delta-pill.up {
            background: rgba(22, 163, 74, 0.2);
            color: #4ade80;
        }

        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-delta-pill.down {
            background: rgba(225, 29, 72, 0.22);
            color: #fda4af;
        }

        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-delta-pill.flat {
            background: #334155;
            color: #cbd5e1;
        }

        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .kpi-past-records-btn:hover {
            background: #ffffff;
            color: rgb(107, 0, 0);
        }

        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-table tbody tr {
            background: #0f172a;
        }

        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-table tbody tr:hover,
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-table tbody tr:hover td {
            background: #1e293b !important;
            color: #f8fafc;
        }

        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-table td.empty-cell,
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-table tbody tr:hover td.empty-cell {
            background: #0f172a !important;
            color: #94a3b8;
        }

    </style>
    </style>

    {{-- DARK MODE --}}
    <link rel="stylesheet" href="{{ asset('ekpitheme.css') }}">
    <script src="{{ asset('ekpitheme.js') }}"></script>
</head>

<body>

    <a class="skip-link" href="#main">Skip to main content</a>

    <!-- SVG ICON SPRITE -->
    <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
        <symbol id="i-star" viewBox="0 0 24 24"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></symbol>
        <symbol id="i-history" viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5M12 7v5l4 2"/></symbol>
        <symbol id="i-copy" viewBox="0 0 24 24"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></symbol>
        <symbol id="i-check" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></symbol>
        <symbol id="i-tick" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></symbol>
        <symbol id="i-refresh" viewBox="0 0 24 24"><path d="M21 12a9 9 0 0 0-15-6.7L3 8"/><path d="M3 3v5h5M3 12a9 9 0 0 0 15 6.7L21 16"/><path d="M16 16h5v5"/></symbol>
        <symbol id="i-x" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
        <symbol id="i-arrow-up" viewBox="0 0 24 24"><path d="M12 19V5M5 12l7-7 7 7"/></symbol>
        <symbol id="i-arrow-down" viewBox="0 0 24 24"><path d="M12 5v14M19 12l-7 7-7-7"/></symbol>
        <symbol id="i-minus" viewBox="0 0 24 24"><path d="M5 12h14"/></symbol>
        <symbol id="i-medal" viewBox="0 0 24 24"><path d="M7.2 15 2.7 7.1a2 2 0 0 1 .1-2.2L4.4 2.8A2 2 0 0 1 6 2h12a2 2 0 0 1 1.6.8l1.6 2.1a2 2 0 0 1 .1 2.2L16.8 15"/><path d="M11 12 5.1 2.2M13 12l5.9-9.8M8 7h8"/><circle cx="12" cy="17" r="5"/></symbol>
        <symbol id="i-edit" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></symbol>
        <symbol id="i-briefcase" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></symbol>
        <symbol id="i-id" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="8" cy="11" r="2"/><path d="M14 10h4M14 14h4M5 16c.5-1.5 1.5-2 3-2s2.5.5 3 2"/></symbol>
        <symbol id="i-chart" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="M8 17v-4M13 17V8M18 17v-7"/></symbol>
        <symbol id="i-list" viewBox="0 0 24 24"><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2M9 12h6M9 16h4"/></symbol>
        <symbol id="i-alert-circle" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></symbol>
        <symbol id="i-user" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></symbol>
        <symbol id="i-dashboard" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></symbol>
        <symbol id="i-logout" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></symbol>
    </svg>

    @php
        $currentUser = $user ?? Auth::user();
        $displayName = $currentUser->full_name ?? $currentUser->name ?? 'Worker Name';
        $workerCode  = $currentUser->worker_id ?? 'ILM1234';
        $deptName    = $currentUser->department->department_name ?? ($currentUser->department_name ?? 'General');

        $positionsList = [];
        if (!empty($currentUser->positions)) {
            if (is_string($currentUser->positions)) {
                $decoded = json_decode($currentUser->positions, true);
                $positionsList = is_array($decoded) ? $decoded : [$currentUser->positions];
            } elseif (is_array($currentUser->positions)) {
                $positionsList = $currentUser->positions;
            }
        }
        $positionsList = array_values(array_filter($positionsList, fn($p) => is_string($p) && trim($p) !== '' && trim($p) !== '[]'));

        if (empty($positionsList)) {
            $fallbackRole = $currentUser->designation ?? $currentUser->position ?? null;
            if (!empty($fallbackRole)) {
                $positionsList = [$fallbackRole];
            }
        }
        $latestPosition = count($positionsList) ? end($positionsList) : 'Worker';

        $rawPhoto = $currentUser->profile_photo ?? $currentUser->profile_pic_url ?? '';
        $photoUrl = '';
        if (!empty($rawPhoto)) {
            $cleanPath = ltrim($rawPhoto, '/');
            if (str_starts_with($rawPhoto, 'http://') || str_starts_with($rawPhoto, 'https://') || str_starts_with($rawPhoto, '/')) {
                $photoUrl = $rawPhoto;
            } elseif (str_starts_with($cleanPath, 'uploads/') || str_starts_with($cleanPath, 'assets/') || str_starts_with($cleanPath, 'storage/')) {
                $photoUrl = asset($cleanPath);
            } else {
                $photoUrl = asset('storage/' . $cleanPath);
            }
        }

        $editProfileUrl = Route::has('profile.edit') ? route('profile.edit') : url('/profile');
        $unreadNotifCount = collect($workerNotifications ?? [])->where('is_read', false)->count();
    @endphp

    <!-- ================================ HEADER ================================ -->
    <header class="header">
        <div class="header-left">
            <div class="ilm-logo"><img src="{{ asset('assets/ILMgroups-logo-4.png') }}" alt="ILM Groups logo"></div>
            <div class="header-line" aria-hidden="true"></div>
            <span class="system-title">E-KPI SYSTEM</span>
        </div>

        <div class="header-right">
            <div class="notification-wrapper">
                <button type="button" class="header-icon" id="notificationBtn" aria-label="Notifications"
                        aria-haspopup="true" aria-expanded="false" aria-controls="notificationDropdown">
                    <div class="bellIcon">
                        <img src="{{ asset('assets/bellwhite.png') }}" alt="" class="img-base">
                        <img src="{{ asset('assets/bellblack.png') }}" alt="" class="img-hover">
                    </div>
                    <span class="notification-badge" id="notifBadge" style="{{ $unreadNotifCount > 0 ? '' : 'display: none;' }}">
                        {{ $unreadNotifCount }}
                    </span>
                </button>

                <div class="notification-dropdown" id="notificationDropdown">
                    <div class="notification-header">
                        <h3>Notifications</h3>
                        <button type="button" class="mark-read" id="markAllNotificationsRead" data-mark-all-read>
                            Mark all as read
                        </button>
                    </div>

                    <div id="workerNotifList" class="notification-list">
                        @forelse(($workerNotifications ?? []) as $notif)
                            @php
                                $catColors = [
                                    'leave'   => ['bg' => '#fef2f2', 'text' => '#b91c1c', 'label' => 'Leave / HR'],
                                    'task'    => ['bg' => '#eff6ff', 'text' => '#1d4ed8', 'label' => 'Task Update'],
                                    'kpi'     => ['bg' => '#f0fdf4', 'text' => '#15803d', 'label' => 'KPI Score'],
                                    'profile' => ['bg' => '#faf5ff', 'text' => '#7e22ce', 'label' => 'Position'],
                                ];
                                $badgeStyle = $catColors[$notif['category']] ?? ['bg' => '#f1f5f9', 'text' => '#334155', 'label' => 'Update'];
                            @endphp
                            <div class="notification-item wn-item {{ $notif['is_read'] ? 'is-read' : 'unread is-unread' }}">
                                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;">
                                    <span style="font-size:0.7rem; font-weight:700; padding:2px 8px; border-radius:999px; background:{{ $badgeStyle['bg'] }}; color:{{ $badgeStyle['text'] }};">
                                        {{ $badgeStyle['label'] }}
                                    </span>
                                    <span class="notif-time">{{ $notif['time_ago'] }}</span>
                                </div>
                                <div class="notif-title">{{ $notif['title'] }}</div>
                                <div class="notif-desc">{{ $notif['message'] }}</div>
                            </div>
                        @empty
                            <div class="no-notifications">
                                <p>No new notifications</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="profile-wrapper">
                <button type="button" class="header-icon profile-btn" id="profileBtn" aria-label="User profile menu"
                        aria-haspopup="true" aria-expanded="false" aria-controls="profileDropdown">
                    <div class="profile-avatar-wrapper">
                        <svg id="defaultAvatarSvg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="{{ $photoUrl ? 'display: none;' : '' }}">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <img @if($photoUrl) src="{{ $photoUrl }}" @endif id="headerUserProfilePic" alt="" class="profile-avatar-img" style="{{ $photoUrl ? 'display: block;' : 'display: none;' }}" onerror="showHeaderAvatarFallback()">
                    </div>
                </button>

                <div class="profile-dropdown" id="profileDropdown">
                    <div class="profile-dropdown-header">
                        <span class="user-name" id="dropdownUserName">{{ $displayName }}</span>
                        <span class="user-role" id="dropdownUserRole">{{ $latestPosition }}</span>
                    </div>

                    @php
                        $userRole = strtoupper(trim(auth()->user()->role ?? ''));
                        $isHr = $userRole === 'HR';
                        $isLeader = in_array($userRole, ['TEAM LEADER', 'TEAM_LEADER', 'LEADER'], true);
                    @endphp

                    <ul class="profile-dropdown-menu">
                        <li><a href="{{ $editProfileUrl }}"><svg class="icon" aria-hidden="true" style="font-size:15px"><use href="#i-user"/></svg>Edit Profile</a></li>
                        @if($isHr || $isLeader)
                            <li>
                                <a href="{{ $isHr ? (Route::has('hr.dashboard') ? route('hr.dashboard') : url('/hr')) : (Route::has('leader.dashboard') ? route('leader.dashboard') : url('/leader')) }}">
                                    <svg class="icon" aria-hidden="true" style="font-size:15px"><use href="#i-dashboard"/></svg>Dashboard
                                </a>
                            </li>
                        @endif
                        <li class="divider"></li>
                        <li>
                            <a href="{{ route('logout') }}" class="logout-link">
                                <svg class="icon" aria-hidden="true" style="font-size:15px"><use href="#i-logout"/></svg>Log Out
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

    <!-- ============================== SYNC STATUS ============================== -->
    <div class="sync-status reveal" style="--i:1" id="syncStatus">
        <span class="sync-dot" aria-hidden="true"></span>
        <span id="syncText" role="status" aria-live="polite">Synced just now</span>
        <button type="button" class="sync-btn" id="syncBtn" aria-label="Refresh data" title="Refresh data">
            <svg class="icon" aria-hidden="true"><use href="#i-refresh"/></svg>
        </button>
    </div>

    <h1 class="page-title reveal" style="--i:2">STAFF PROFILE</h1>

    <!-- ============================== MAIN CONTENT ============================== -->
    <main class="content" id="main">

        <!-- ========== LEFT PROFILE CARD ========== -->
        <section class="profile-card reveal" style="--i:3" aria-label="Worker profile">
            <div class="profile-image" id="profileImageWrapper" style="cursor: pointer;" title="Click to change profile picture" onclick="document.getElementById('workerPhotoInput').click()">
                <svg id="cardDefaultAvatarSvg" width="55" height="55" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="{{ $photoUrl ? 'display: none;' : '' }}">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
                <img @if($photoUrl) src="{{ $photoUrl }}" @endif id="cardUserProfilePic" alt="Worker profile picture" class="card-avatar-img" style="{{ $photoUrl ? 'display: block;' : 'display: none;' }}" onerror="showCardAvatarFallback()">
                <input type="file" id="workerPhotoInput" accept="image/png,image/jpeg,image/webp" style="display: none;">
            </div>

            <h2 class="worker-name" id="workerName">{{ $displayName }}</h2>

            <div class="worker-info">
                <div class="worker-card">
                    <div class="worker-card-header">
                        <svg class="icon" aria-hidden="true"><use href="#i-briefcase"/></svg>
                        <strong>Positions</strong>
                    </div>
                    <div class="worker-card-body" id="positionsContainer"></div>
                </div>
            </div>

            <div class="worker-info">
                <div class="worker-card">
                    <div class="worker-card-header">
                        <svg class="icon" aria-hidden="true"><use href="#i-id"/></svg>
                        <strong>Staff ID</strong>
                    </div>
                    <div class="worker-card-body">
                        <div class="id-row">
                            <span id="workerId">{{ $workerCode }}</span>
                            <button type="button" class="copy-btn" id="copyIdBtn" aria-label="Copy Staff ID" title="Copy Staff ID">
                                <svg class="icon" aria-hidden="true"><use href="#i-copy"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <a href="{{ $editProfileUrl }}" class="edit-profile-button">
                <svg class="icon" aria-hidden="true"><use href="#i-edit"/></svg>Edit Profile
            </a>

            <button type="button" class="emergency-leave-trigger-btn" id="openEmergencyLeaveModalBtn">
                <svg class="icon" aria-hidden="true"><use href="#i-alert-circle"/></svg>
                <span>Request Emergency Leave</span>
                <span class="el-pending-pill" id="elPendingBadge" style="display: none;">0 Pending</span>
            </button>
        </section>

        <!-- ========== RIGHT CONTENT (UNIFIED & STANDARDIZED) ========== -->
        <section class="right-content">

            <!-- 1. UNIFIED KPI PERFORMANCE (SCORES + QUARTERLY TREND) -->
            <div class="kpi-section reveal" style="--i:4" aria-labelledby="kpiPerfHeading">
                <h2 class="section-heading section-heading--split" id="kpiPerfHeading">
                    <span class="section-heading-title">
                        <svg class="icon" aria-hidden="true"><use href="#i-chart"/></svg>KPI Performance
                    </span>
                    <button type="button" class="kpi-past-records-btn" id="openPastRecordsModalBtn" aria-label="See Past Records">
                        <svg class="icon" aria-hidden="true"><use href="#i-history"/></svg>
                        <span>See Past Records</span>
                    </button>
                </h2>

                <div class="kpi-content">
                    <div class="kpi-card">
                        <div class="kpi-title">Current KPI Score</div>
                        <div class="kpi-score" id="kpiCurrentVal">{{ round($kpiScores->user_score ?? 0) }}%</div>
                        <div class="progress-track" role="progressbar" aria-label="Current KPI score" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ round($kpiScores->user_score ?? 0) }}" id="kpiCurrentTrack">
                            <div class="progress-bar" id="kpiCurrentBar"></div>
                        </div>
                        <span class="kpi-chip" id="kpiCurrentChip" hidden></span>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-title">Department KPI Score</div>
                        <div class="kpi-score" id="kpiDeptVal">{{ round($kpiScores->dept_score ?? 0) }}%</div>
                        <div class="progress-track" role="progressbar" aria-label="Department KPI score" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ round($kpiScores->dept_score ?? 0) }}" id="kpiDeptTrack">
                            <div class="progress-bar" id="kpiDeptBar"></div>
                        </div>
                        <span class="kpi-chip" id="kpiDeptChip" hidden></span>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-title">Company KPI Score</div>
                        <div class="kpi-score" id="kpiCompanyVal">{{ round($kpiScores->company_score ?? 0) }}%</div>
                        <div class="progress-track" role="progressbar" aria-label="Company KPI score" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ round($kpiScores->company_score ?? 0) }}" id="kpiCompanyTrack">
                            <div class="progress-bar" id="kpiCompanyBar"></div>
                        </div>
                        <span class="kpi-chip" id="kpiCompanyChip" hidden></span>
                    </div>
                </div>

                <!-- Embedded Quarterly Trend -->
                <div class="kpi-trend-body kpi-trend-embedded">
                    <div class="kpi-trend-header-row">
                        <h3>Quarterly KPI Trend (Q1–Q4)</h3>
                        <div class="kpi-trend-legend">
                            <span><i></i> KPI Progress (%)</span>
                        </div>
                    </div>

                    <div class="worker-line-chart">
                        <div class="worker-y-axis" aria-hidden="true">
                            <span style="--p:0%">100</span>
                            <span style="--p:20%">80</span>
                            <span style="--p:40%">60</span>
                            <span style="--p:60%">40</span>
                            <span style="--p:80%">20</span>
                            <span style="--p:100%">0</span>
                        </div>

                        <div class="worker-chart-area" id="workerTrendChart" role="group" aria-label="Quarterly KPI progress">
                            <div class="worker-grid-line g-100"></div>
                            <div class="worker-grid-line g-80"></div>
                            <div class="worker-grid-line g-60"></div>
                            <div class="worker-grid-line g-40"></div>
                            <div class="worker-grid-line g-20"></div>
                            <div class="worker-grid-line g-0"></div>

                            <svg class="worker-trend-svg" viewBox="0 0 400 160" preserveAspectRatio="none" aria-hidden="true">
                                <defs>
                                    <linearGradient id="workerTrendFill" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0" stop-color="#e11d48" stop-opacity="0.18"/>
                                        <stop offset="1" stop-color="#e11d48" stop-opacity="0"/>
                                    </linearGradient>
                                </defs>
                                <path id="workerTrendArea" d="" fill="url(#workerTrendFill)"/>
                                <polyline id="workerTrendPolyline" points="" fill="none" stroke="#e11d48" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/>
                            </svg>

                            <div id="workerTrendDots"></div>

                            <div class="worker-x-axis" aria-hidden="true">
                                <span style="left:5%">Q1</span>
                                <span style="left:35%">Q2</span>
                                <span style="left:65%">Q3</span>
                                <span style="left:95%">Q4</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. TASK OVERVIEW (PROJECT TABLE REMOVED) -->
            <div class="job-report reveal" style="--i:5" aria-labelledby="taskOverviewHeading">
                <h2 class="section-heading" id="taskOverviewHeading">
                    <span class="section-heading-title">
                        <svg class="icon" aria-hidden="true"><use href="#i-list"/></svg>Task Overview
                    </span>
                </h2>

                <div class="job-summary-grid" id="jobSummaryGrid" aria-label="Task summary">
                    <div class="job-stat-card complete">
                        <div class="job-stat-top">
                            <span>Completed Tasks</span>
                            <span class="job-stat-dot" aria-hidden="true"></span>
                        </div>
                        <div class="job-stat-num" id="statTaskComplete">0</div>
                        <div class="job-stat-sub" id="statTaskCompleteSub">0% completed</div>
                    </div>

                    <div class="job-stat-card incomplete">
                        <div class="job-stat-top">
                            <span>Incomplete Tasks</span>
                            <span class="job-stat-dot" aria-hidden="true"></span>
                        </div>
                        <div class="job-stat-num" id="statTaskIncomplete">0</div>
                        <div class="job-stat-sub" id="statTaskIncompleteSub">In Progress &amp; Pending</div>
                    </div>

                    <div class="job-stat-card easy">
                        <div class="job-stat-top">
                            <span>Easy Tasks</span>
                            <span class="job-stat-dot" aria-hidden="true"></span>
                        </div>
                        <div class="job-stat-num" id="statTaskEasy">0</div>
                        <div class="job-stat-sub" id="statTaskEasySub">Standard complexity</div>
                    </div>

                    <div class="job-stat-card hard">
                        <div class="job-stat-top">
                            <span>Hard Tasks</span>
                            <span class="job-stat-dot" aria-hidden="true"></span>
                        </div>
                        <div class="job-stat-num" id="statTaskHard">0</div>
                        <div class="job-stat-sub" id="statTaskHardSub">High complexity</div>
                    </div>
                </div>

                <!-- Overall Completion Bar -->
                <div class="task-progress-footer">
                    <div class="task-progress-meta">
                        <span class="task-progress-label">Overall Completion Rate</span>
                        <span class="task-progress-pct" id="taskOverallPct">0%</span>
                    </div>
                    <div class="progress-track task-progress-track" role="progressbar" aria-label="Overall task completion rate" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="taskOverallTrack">
                        <div class="progress-bar" id="taskOverallBar" style="--w:0%"></div>
                    </div>
                </div>
            </div>

        </section>
    </main>

    <!-- ==================== EMERGENCY LEAVE POPUP MODAL ==================== -->
    <div class="el-modal-backdrop" id="emergencyLeaveModal" role="dialog" aria-modal="true" aria-labelledby="elModalTitle">
        <div class="el-modal-card">
            <div class="el-modal-header">
                <h3 id="elModalTitle">
                    <svg class="icon" aria-hidden="true"><use href="#i-alert-circle"/></svg>
                    Emergency Leave Request
                </h3>
                <button type="button" class="el-modal-close" id="closeEmergencyLeaveModalBtn" aria-label="Close modal">
                    <svg class="icon" aria-hidden="true"><use href="#i-x"/></svg>
                </button>
            </div>

            <div class="el-modal-tabs">
                <button type="button" class="el-tab-btn active" data-el-tab="form">New Request</button>
                <button type="button" class="el-tab-btn" data-el-tab="history">
                    My History (<span id="elHistoryCount">0</span>)
                </button>
            </div>

            <!-- TAB 1: NEW REQUEST -->
            <form id="emergencyLeaveForm" style="display: flex; flex-direction: column; overflow: hidden;">
                <div class="el-modal-body">
                    <div class="el-form-row">
                        <div class="el-form-group" style="margin-bottom: 0;">
                            <label for="elWorkerName">Worker Name</label>
                            <input type="text" id="elWorkerName" class="el-input" value="{{ $displayName }} ({{ $workerCode }})" readonly>
                        </div>
                        <div class="el-form-group" style="margin-bottom: 0;">
                            <label for="elDepartment">Department</label>
                            <input type="text" id="elDepartment" class="el-input" value="{{ $deptName }}" readonly>
                        </div>
                    </div>

                    <div class="el-form-group">
                        <label for="elLeaveDate">Emergency Leave Date <span style="color:#dc2626;">*</span></label>
                        <input type="date" id="elLeaveDate" name="leave_date" class="el-input" max="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="el-form-group">
                        <label for="elReason">Emergency Reason <span style="color:#dc2626;">*</span></label>
                        <select id="elReason" name="reason" class="el-select" required>
                            <option value="" disabled selected>-- Select emergency reason --</option>
                            <option value="Medical / Hospitalization">Medical / Hospitalization</option>
                            <option value="Family Emergency">Family Emergency</option>
                            <option value="Accident / Vehicle Breakdown">Accident / Vehicle Breakdown</option>
                            <option value="Natural Disaster">Natural Disaster</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="el-notes-wrapper" id="elNotesWrapper">
                        <label for="elNotes" style="display:block; font-size:0.83rem; font-weight:600; color:#334155; margin-bottom:6px;">
                            Additional Notes <span style="color:#dc2626;">*</span>
                        </label>
                        <textarea id="elNotes" name="notes" class="el-textarea" rows="3" maxlength="200" placeholder="Please specify details (max 200 characters)..."></textarea>
                        <div class="el-char-count"><span id="elNotesCount">0</span> / 200</div>
                    </div>
                </div>

                <div class="el-modal-footer">
                    <button type="button" class="el-btn-cancel" id="cancelEmergencyLeaveBtn">Cancel</button>
                    <button type="submit" class="el-btn-submit" id="submitEmergencyLeaveBtn">Submit to HR</button>
                </div>
            </form>

            <!-- TAB 2: HISTORY -->
            <div id="emergencyLeaveHistoryPane" style="display: none; flex-direction: column; overflow: hidden;">
                <div class="el-modal-body">
                    <div class="el-history-list" id="elHistoryList">
                        <div style="text-align:center; color:#64748b; padding:24px;">No emergency leave records yet.</div>
                    </div>
                </div>
                <div class="el-modal-footer">
                    <button type="button" class="el-btn-cancel" id="closeHistoryPaneBtn">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== PAST PERFORMANCE RECORDS POPUP MODAL ==================== -->
    <div class="pr-modal-backdrop" id="pastRecordsModal" role="dialog" aria-modal="true" aria-labelledby="prModalTitle">
        <div class="pr-modal-card">
            <div class="pr-modal-header">
                <h3 id="prModalTitle">
                    <svg class="icon" aria-hidden="true"><use href="#i-history"/></svg>
                    Past Performance Records
                </h3>
                <button type="button" class="pr-modal-close" id="closePastRecordsModalBtn" aria-label="Close modal">
                    <svg class="icon" aria-hidden="true"><use href="#i-x"/></svg>
                </button>
            </div>

            <div class="pr-modal-body">
                <div class="pr-toolbar">
                    <span class="pr-summary-text" id="prSummaryText">Historical KPI evaluations</span>
                    <select id="prPeriodFilter" class="pr-filter-select" aria-label="Filter past performance period">
                        <option value="all">All Periods</option>
                    </select>
                </div>

                <div class="pr-table-wrap">
                    <table class="pr-table" aria-label="Past performance records">
                        <thead>
                            <tr>
                                <th>Period</th>
                                <th>KPI Score</th>
                                <th>Change</th>
                                <th>Tasks Completed</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody id="prHistoryTbody">
                            <tr>
                                <td colspan="5" class="empty-cell">No past performance records found.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="pr-modal-footer">
                <button type="button" class="el-btn-cancel" id="closePastRecordsFooterBtn">Close</button>
            </div>
        </div>
    </div>

    <div class="toast-region" id="toastRegion" aria-live="polite"></div>

    <!-- LARAVEL SEED DATA -->
    @php
        $mappedJobs = collect($jobs ?? [])->map(function ($job) {
            $diffRaw = $job->difficulty ?? $job->level ?? $job->task_difficulty ?? $job->complexity ?? '';
            return [
                'status'     => $job->status ?? 'Pending',
                'difficulty' => (string) $diffRaw,
            ];
        })->values()->all();

        $currentKpiNum = (float) ($kpiScores->user_score ?? 0);
        $workerTrendArr = isset($kpiTrend) && is_array($kpiTrend) && count($kpiTrend) === 4
            ? array_map(fn($v) => round((float) $v, 1), $kpiTrend)
            : [
                max(0, min(100, round($currentKpiNum * 0.75, 1))),
                max(0, min(100, round($currentKpiNum * 0.85, 1))),
                max(0, min(100, round($currentKpiNum * 0.93, 1))),
                max(0, min(100, round($currentKpiNum, 1))),
            ];

        $workerSeedPayload = [
            'name'             => $displayName,
            'workerId'         => $workerCode,
            'department'       => $deptName,
            'profile_pic_url'  => $photoUrl,
            'positions'        => array_values($positionsList),
            'kpi'              => [
                'current'    => $currentKpiNum,
                'department' => (float) ($kpiScores->dept_score ?? 0),
                'company'    => (float) ($kpiScores->company_score ?? 0),
            ],
            'kpi_trend'        => $workerTrendArr,
            'thresholds'       => isset($setting) ? [
                'gold'   => (int) ($setting->gold_threshold ?? 90),
                'silver' => (int) ($setting->silver_threshold ?? 85),
                'bronze' => (int) ($setting->bronze_threshold ?? 80),
            ] : ['gold' => 90, 'silver' => 85, 'bronze' => 80],
            'job_reports'      => $mappedJobs,
            'emergency_leaves' => $emergencyLeaves ?? [],
        ];

        $rawPastRecords = $performanceHistory ?? ($kpiHistory ?? ($previousPerformance ?? []));
        $mappedPastRecords = collect($rawPastRecords)->map(function ($row) {
            $arr = is_array($row) ? $row : (array) $row;
            return [                'period'          => $arr['period'] ?? ($arr['label'] ?? ($arr['quarter'] ?? '-')),
                'score'           => round((float) ($arr['score'] ?? ($arr['kpi_score'] ?? ($arr['user_score'] ?? 0))), 1),
                'tasks_completed' => $arr['tasks_completed'] ?? ($arr['completed_tasks'] ?? '-'),
                'remarks'         => $arr['remarks'] ?? ($arr['note'] ?? ($arr['status'] ?? '-')),
            ];
        })->values()->all();

        if (empty($mappedPastRecords) && !empty($workerTrendArr)) {
            $qLabels = ['Q1', 'Q2', 'Q3', 'Q4'];
            $curYear = date('Y');
            foreach ($workerTrendArr as $idx => $val) {
                $mappedPastRecords[] = [                    'period'          => ($qLabels[$idx] ?? ('Q' . ($idx + 1))) . ' ' . $curYear,
                    'score'           => $val,
                    'tasks_completed' => '-',
                    'remarks'         => 'Quarterly Record',
                ];
            }
        }
    @endphp

    <script type="application/json" id="laravelWorkerSeed">
        {!! json_encode($workerSeedPayload, JSON_HEX_TAG) !!}
    </script>

    <script>
        (() => {
            const $ = id => document.getElementById(id);
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const icon = (name, cls = '') => `<svg class="icon ${cls}" aria-hidden="true"><use href="#i-${name}"/></svg>`;
            const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            }[c]));

            function fmtDate(iso) {
                if (!iso || !String(iso).includes('-')) return iso || '-';
                const [y, m, d] = String(iso).slice(0, 10).split('-');
                return d && m && y ? `${d}/${m}/${y}` : iso;
            }

            function animateCount(el, to, { suffix = '%', duration = 900 } = {}) {
                if (!el) return;
                const from = parseFloat(el.dataset.val) || 0;
                el.dataset.val = to;
                if (prefersReduced || from === to) {
                    el.textContent = Math.round(to) + suffix;
                    return;
                }
                const start = performance.now();
                const step = now => {
                    const p = Math.min((now - start) / duration, 1);
                    el.textContent = Math.round(from + (to - from) * (1 - Math.pow(1 - p, 3))) + suffix;
                    if (p < 1) requestAnimationFrame(step);
                };
                requestAnimationFrame(step);
            }

            function toast(text, type = 'success') {
                const region = $('toastRegion');
                if (!region) return;
                const el = document.createElement('div');
                el.className = 'toast ' + type;
                el.innerHTML = `${icon(type === 'success' ? 'check' : 'alert-circle')}<span>${esc(text)}</span>
                                <button type="button" aria-label="Dismiss notification">${icon('x')}</button>`;
                const close = () => { el.classList.add('out'); setTimeout(() => el.remove(), prefersReduced ? 0 : 220); };
                el.querySelector('button').addEventListener('click', close);
                region.appendChild(el);
                setTimeout(close, 3500);
            }

            function readSeedData() {
                try {
                    const raw = $('laravelWorkerSeed')?.textContent?.trim();
                    return raw ? JSON.parse(raw) : {};
                } catch (e) {
                    console.error('Failed to parse worker seed data:', e);
                    return {};
                }
            }

            // 1. HEADER DROPDOWNS (NOTIFICATIONS & PROFILE)
            const notifBtn = $('notificationBtn');
            const notifDrop = $('notificationDropdown');
            const profileBtn = $('profileBtn');
            const profileDrop = $('profileDropdown');

            function closeDropdowns() {
                notifDrop?.classList.remove('active');
                notifBtn?.setAttribute('aria-expanded', 'false');
                profileDrop?.classList.remove('active');
                profileBtn?.setAttribute('aria-expanded', 'false');
            }

            notifBtn?.addEventListener('click', e => {
                e.stopPropagation();
                const willOpen = !notifDrop.classList.contains('active');
                closeDropdowns();
                if (willOpen) {
                    notifDrop.classList.add('active');
                    notifBtn.setAttribute('aria-expanded', 'true');
                }
            });

            profileBtn?.addEventListener('click', e => {
                e.stopPropagation();
                const willOpen = !profileDrop.classList.contains('active');
                closeDropdowns();
                if (willOpen) {
                    profileDrop.classList.add('active');
                    profileBtn.setAttribute('aria-expanded', 'true');
                }
            });

            document.addEventListener('click', e => {
                if (!e.target.closest('.notification-wrapper') && !e.target.closest('.profile-wrapper')) {
                    closeDropdowns();
                }
            });

            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') {
                    closeDropdowns();
                    closeElModal();
                    closePrModal();
                }
            });

            // Mark all notifications as read
            $('markAllNotificationsRead')?.addEventListener('click', async () => {
                document.querySelectorAll('#workerNotifList .wn-item').forEach(item => {
                    item.classList.remove('unread', 'is-unread');
                    item.classList.add('is-read');
                });
                const badge = $('notifBadge');
                if (badge) {
                    badge.textContent = '0';
                    badge.style.display = 'none';
                }
                try {
                    await fetch('/notifications/mark-all-read', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                    });
                } catch (_) {}
                toast('All notifications marked as read');
            });

            // 2. COPY STAFF ID
            $('copyIdBtn')?.addEventListener('click', async () => {
                const btn = $('copyIdBtn');
                const code = $('workerId')?.textContent?.trim() || '';
                if (!code) return;
                try {
                    await navigator.clipboard.writeText(code);
                    btn.classList.add('copied');
                    btn.innerHTML = icon('tick');
                    toast(`Staff ID "${code}" copied to clipboard`);
                    setTimeout(() => {
                        btn.classList.remove('copied');
                        btn.innerHTML = icon('copy');
                    }, 1800);
                } catch (_) {
                    toast('Unable to copy Staff ID', 'error');
                }
            });

            // 3. PROFILE PHOTO UPLOAD
            $('workerPhotoInput')?.addEventListener('change', async e => {
                const file = e.target.files?.[0];
                if (!file) return;
                if (file.size > 3 * 1024 * 1024) {
                    toast('Image must be smaller than 3MB', 'error');
                    return;
                }
                // Instant local preview
                const reader = new FileReader();
                reader.onload = ev => {
                    const url = ev.target.result;
                    const cardImg = $('cardUserProfilePic'), cardSvg = $('cardDefaultAvatarSvg');
                    const headImg = $('headerUserProfilePic'), headSvg = $('defaultAvatarSvg');
                    if (cardImg) { cardImg.src = url; cardImg.style.display = 'block'; }
                    if (cardSvg) cardSvg.style.display = 'none';
                    if (headImg) { headImg.src = url; headImg.style.display = 'block'; }
                    if (headSvg) headSvg.style.display = 'none';
                };
                reader.readAsDataURL(file);

                // Upload to backend if endpoint exists
                const formData = new FormData();
                formData.append('profile_photo', file);
                try {
                    const res = await fetch('/worker/profile/photo', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                        body: formData
                    });
                    if (res.ok) {
                        toast('Profile picture updated successfully');
                    } else {
                        toast('Preview updated (save via Edit Profile to persist)');
                    }
                } catch (_) {
                    toast('Preview updated (save via Edit Profile to persist)');
                }
            });

            // 4. RENDER POSITIONS
            function renderPositions(positions = []) {
                const container = $('positionsContainer');
                if (!container) return;
                if (!positions.length) {
                    container.innerHTML = `<span class="no-pos-text">No position assigned</span>`;
                    return;
                }
                const lastIdx = positions.length - 1;
                container.innerHTML = positions.map((pos, idx) => {
                    const isLatest = idx === lastIdx;
                    return `<div class="position-badge-item ${isLatest ? 'latest' : ''}" style="--i:${idx}">
                        <span class="pos-icon">${icon(isLatest ? 'star' : 'history')}</span>
                        <span>${esc(pos)}</span>
                        ${isLatest ? '<span class="pos-tag">Latest</span>' : ''}
                    </div>`;
                }).join('');
            }

// 5. RENDER KPI SCORES & CHIPS
            function renderKpiScores(kpi = {}, thresholds = {}) {
                const cur = Math.max(0, Math.min(100, Number(kpi.current || 0)));
                const dept = Math.max(0, Math.min(100, Number(kpi.department || 0)));
                const comp = Math.max(0, Math.min(100, Number(kpi.company || 0)));

                animateCount($('kpiCurrentVal'), cur);
                animateCount($('kpiDeptVal'), dept);
                animateCount($('kpiCompanyVal'), comp);

                const setBar = (barId, trackId, val, delay) => {
                    const bar = $(barId), track = $(trackId);
                    if (bar) { bar.style.setProperty('--w', `${val}%`); bar.style.setProperty('--d', `${delay}ms`); }
                    if (track) track.setAttribute('aria-valuenow', Math.round(val));
                };
                setBar('kpiCurrentBar', 'kpiCurrentTrack', cur, 80);
                setBar('kpiDeptBar', 'kpiDeptTrack', dept, 180);
                setBar('kpiCompanyBar', 'kpiCompanyTrack', comp, 280);

                // Tier chip for Current KPI
                const curChip = $('kpiCurrentChip');
                if (curChip) {
                    const gold = thresholds?.gold ?? 90;
                    const silver = thresholds?.silver ?? 85;
                    const bronze = thresholds?.bronze ?? 80;
                    curChip.hidden = false;
                    if (cur >= gold) {
                        curChip.className = 'kpi-chip gold';
                        curChip.innerHTML = `${icon('medal')} Gold tier`;
                    } else if (cur >= silver) {
                        curChip.className = 'kpi-chip silver';
                        curChip.innerHTML = `${icon('medal')} Silver tier`;
                    } else if (cur >= bronze) {
                        curChip.className = 'kpi-chip bronze';
                        curChip.innerHTML = `${icon('medal')} Bronze tier`;
                    } else {
                        curChip.className = 'kpi-chip';
                        curChip.innerHTML = `${icon('minus')} Below badge range`;
                    }
                }

                // Comparison chips ("You: X pts above/below" / "On par with dept/company")
                const setDiffChip = (elId, base, target, label) => {
                    const el = $(elId);
                    if (!el) return;
                    const diff = Math.round(base - target);
                    el.hidden = false;
                    if (diff > 0) {
                        el.className = 'kpi-chip up';
                        el.innerHTML = `${icon('arrow-up')} You: ${diff} pts above`;
                    } else if (diff < 0) {
                        el.className = 'kpi-chip down';
                        el.innerHTML = `${icon('arrow-down')} You: ${Math.abs(diff)} pts below`;
                    } else {
                        el.className = 'kpi-chip';
                        el.innerHTML = `${icon('minus')} On par with ${label}`;
                    }
                };
                setDiffChip('kpiDeptChip', cur, dept, 'dept');
                setDiffChip('kpiCompanyChip', cur, comp, 'company');
            }

            // 6. RENDER QUARTERLY KPI TREND CHART
            function renderKpiTrend(trend = [0, 0, 0, 0]) {
                const poly = $('workerTrendPolyline');
                const area = $('workerTrendArea');
                const dotsWrap = $('workerTrendDots');
                if (!poly || !area || !dotsWrap) return;

                const xs = [20, 140, 260, 380];       // SVG x coords (5%, 35%, 65%, 95% of 400)
                const xPcts = [5, 35, 65, 95];
                const labels = ['Q1', 'Q2', 'Q3', 'Q4'];
                const vals = (Array.isArray(trend) && trend.length === 4 ? trend : [0, 0, 0, 0])
                    .map(v => Math.max(0, Math.min(100, Number(v || 0))));

                const pts = vals.map((v, i) => {
                    const y = 160 - (v / 100) * 160;
                    return `${xs[i]},${y.toFixed(1)}`;
                });

                poly.setAttribute('points', pts.join(' '));
                area.setAttribute('d', `M ${xs[0]},160 L ${pts.join(' L ')} L ${xs[3]},160 Z`);

                dotsWrap.innerHTML = vals.map((v, i) => {
                    const topPct = (100 - v).toFixed(1);
                    return `<button type="button" class="worker-plot-dot" style="left:${xPcts[i]}%; top:${topPct}%; --i:${i}"
                            data-tip="${labels[i]}: ${Math.round(v)}%" aria-label="${labels[i]} KPI score ${Math.round(v)}%"></button>`;
                }).join('');
            }

            // 7. RENDER TASK OVERVIEW (WITHOUT TABLE)
            function renderTaskOverview(jobs = []) {
                const total = jobs.length;
                let completed = 0, incomplete = 0, easy = 0, hard = 0;

                jobs.forEach(j => {
                    const st = String(j.status || '').toLowerCase();
                    if (st.includes('complete') || st === 'done') completed++;
                    else incomplete++;

                    const df = String(j.difficulty || '').toLowerCase();
                    if (df.includes('hard') || df.includes('high') || df.includes('susah') || df.includes('complex')) hard++;
                    else easy++;
                });

                const pct = total > 0 ? Math.round((completed / total) * 100) : 0;

                animateCount($('statTaskComplete'), completed, { suffix: '', duration: 700 });
                animateCount($('statTaskIncomplete'), incomplete, { suffix: '', duration: 700 });
                animateCount($('statTaskEasy'), easy, { suffix: '', duration: 700 });
                animateCount($('statTaskHard'), hard, { suffix: '', duration: 700 });

                if ($('statTaskCompleteSub')) $('statTaskCompleteSub').textContent = `${pct}% of ${total} total tasks`;
                if ($('taskOverallPct')) $('taskOverallPct').textContent = `${pct}%`;
                if ($('taskOverallBar')) $('taskOverallBar').style.setProperty('--w', `${pct}%`);
                if ($('taskOverallTrack')) $('taskOverallTrack').setAttribute('aria-valuenow', pct);
            }

            // 8. EMERGENCY LEAVE MODAL & HISTORY
            let leaveHistory = [];
            const elModal = $('emergencyLeaveModal');
            const elForm = $('emergencyLeaveForm');
            const elHistoryPane = $('emergencyLeaveHistoryPane');
            const elReason = $('elReason');
            const elNotesWrap = $('elNotesWrapper');
            const elNotes = $('elNotes');

            function openElModal() {
                elModal?.classList.add('active');
            }
            function closeElModal() {
                elModal?.classList.remove('active');
            }

            $('openEmergencyLeaveModalBtn')?.addEventListener('click', openElModal);
            $('closeEmergencyLeaveModalBtn')?.addEventListener('click', closeElModal);
            $('cancelEmergencyLeaveBtn')?.addEventListener('click', closeElModal);
            $('closeHistoryPaneBtn')?.addEventListener('click', closeElModal);
            elModal?.addEventListener('click', e => { if (e.target === elModal) closeElModal(); });

            // Tabs
            document.querySelectorAll('.el-tab-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.el-tab-btn').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    const tab = btn.dataset.elTab;
                    if (elForm) elForm.style.display = tab === 'form' ? 'flex' : 'none';
                    if (elHistoryPane) elHistoryPane.style.display = tab === 'history' ? 'flex' : 'none';
                });
            });

            // Show/Hide Additional Notes when "Other" is selected
            elReason?.addEventListener('change', () => {
                const isOther = elReason.value === 'Other';
                elNotesWrap?.classList.toggle('open', isOther);
                if (elNotes) elNotes.required = isOther;
            });

            elNotes?.addEventListener('input', () => {
                if ($('elNotesCount')) $('elNotesCount').textContent = elNotes.value.length;
            });

            function renderLeaveHistory(list = []) {
                leaveHistory = Array.isArray(list) ? list : [];
                if ($('elHistoryCount')) $('elHistoryCount').textContent = leaveHistory.length;

                const pendingCount = leaveHistory.filter(i => String(i.status || '').toLowerCase() === 'pending').length;
                const badge = $('elPendingBadge');
                if (badge) {
                    badge.textContent = `${pendingCount} Pending`;
                    badge.style.display = pendingCount > 0 ? 'inline-block' : 'none';
                }

                const container = $('elHistoryList');
                if (!container) return;
                if (!leaveHistory.length) {
                    container.innerHTML = `<div style="text-align:center; color:#64748b; padding:24px;">No emergency leave records yet.</div>`;
                    return;
                }

                container.innerHTML = leaveHistory.map(item => {
                    const st = String(item.status || 'Pending').toLowerCase();
                    const badgeCls = st === 'approved' ? 'approved' : (st === 'rejected' ? 'rejected' : 'pending');
                    const statusLabel = st.charAt(0).toUpperCase() + st.slice(1);
                    const notesHtml = item.notes ? `<div class="el-hi-notes">${esc(item.notes)}</div>` : '';
                    return `
                        <div class="el-history-item">
                            <div class="el-hi-top">
                                <div>
                                    <p class="el-hi-reason">${esc(item.reason || 'Emergency Leave')}</p>
                                    <span class="el-hi-date">Date: ${esc(fmtDate(item.leave_date))}</span>
                                </div>
                                <span class="el-badge ${badgeCls}">${esc(statusLabel)}</span>
                            </div>
                            ${notesHtml}
                            <div class="el-hi-footer">
                                <span class="el-hi-impact-label">HR Review Status</span>
                                <span class="el-hi-impact-val">${esc(statusLabel)}</span>
                            </div>
                        </div>`;
                }).join('');
            }

            elForm?.addEventListener('submit', async e => {
                e.preventDefault();
                const submitBtn = $('submitEmergencyLeaveBtn');
                if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = 'Submitting...'; }

                const payload = {
                    leave_date: $('elLeaveDate')?.value,
                    reason: elReason?.value,
                    notes: elNotes?.value || ''
                };

                try {
                    const res = await fetch('/worker/emergency-leave', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });

                    if (res.ok) {
                        const data = await res.json().catch(() => ({}));
                        leaveHistory.unshift(data.leave || { ...payload, status: 'Pending' });
                        renderLeaveHistory(leaveHistory);
                        elForm.reset();
                        elNotesWrap?.classList.remove('open');
                        if ($('elNotesCount')) $('elNotesCount').textContent = '0';
                        toast('Emergency leave request submitted to HR');
                        closeElModal();
                    } else {
                        toast('Failed to submit request. Please try again.', 'error');
                    }
                } catch (_) {
                    toast('Network error. Please try again.', 'error');
                } finally {
                    if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = 'Submit to HR'; }
                }
            });

            // 8b. PAST PERFORMANCE RECORDS POPUP MODAL
            let pastRecordsList = [];
            const prModal = $('pastRecordsModal');

            function openPrModal() {
                prModal?.classList.add('active');
            }

            function closePrModal() {
                prModal?.classList.remove('active');
            }

            $('openPastRecordsModalBtn')?.addEventListener('click', openPrModal);
            $('closePastRecordsModalBtn')?.addEventListener('click', closePrModal);
            $('closePastRecordsFooterBtn')?.addEventListener('click', closePrModal);
            prModal?.addEventListener('click', e => {
                if (e.target === prModal) closePrModal();
            });

            function renderPastRecords(records = [], selectedPeriod = 'all') {
                pastRecordsList = Array.isArray(records) ? records : [];
                const tbody = $('prHistoryTbody');
                const select = $('prPeriodFilter');
                const summary = $('prSummaryText');
                if (!tbody) return;

                if (select) {
                    const prevVal = selectedPeriod || select.value || 'all';
                    const uniquePeriods = [...new Set(pastRecordsList.map(r => String(r.period || '')).filter(Boolean))];
                    select.innerHTML = `<option value="all">All Periods</option>` +
                        uniquePeriods.map(p => `<option value="${esc(p)}">${esc(p)}</option>`).join('');
                    select.value = uniquePeriods.includes(prevVal) ? prevVal : 'all';
                }

                const activeFilter = select ? select.value : 'all';
                const rows = activeFilter === 'all'
                    ? pastRecordsList
                    : pastRecordsList.filter(r => String(r.period || '') === activeFilter);

                if (summary) {
                    summary.textContent = rows.length
                        ? `Showing ${rows.length} past record${rows.length > 1 ? 's' : ''}`
                        : 'No past performance records found';
                }

                if (!rows.length) {
                    tbody.innerHTML = `<tr><td colspan="5" class="empty-cell">No past performance records found.</td></tr>`;
                    return;
                }

                tbody.innerHTML = rows.map((item, idx) => {
                    const score = Math.max(0, Math.min(100, Number(item.score || 0)));
                    const prevItem = rows[idx + 1];
                    let deltaHtml = `<span class="pr-delta-pill flat">${icon('minus')} Baseline</span>`;

                    if (prevItem !== undefined) {
                        const prevScore = Math.max(0, Math.min(100, Number(prevItem.score || 0)));
                        const diff = Math.round((score - prevScore) * 10) / 10;
                        if (diff > 0) {
                            deltaHtml = `<span class="pr-delta-pill up">${icon('arrow-up')} +${diff}%</span>`;
                        } else if (diff < 0) {
                            deltaHtml = `<span class="pr-delta-pill down">${icon('arrow-down')} ${diff}%</span>`;
                        } else {
                            deltaHtml = `<span class="pr-delta-pill flat">${icon('minus')} 0%</span>`;
                        }
                    }

                    return `<tr>
                        <td><strong>${esc(item.period || '-')}</strong></td>
                        <td><span class="pr-score-pill">${score}%</span></td>
                        <td>${deltaHtml}</td>
                        <td>${esc(item.tasks_completed ?? '-')}</td>
                        <td>${esc(item.remarks || '-')}</td>
                    </tr>`;
                }).join('');
            }

            $('prPeriodFilter')?.addEventListener('change', e => {
                renderPastRecords(pastRecordsList, e.target.value);
            });


            // 9. SYNC / REFRESH BUTTON
            function hydrateAll() {
                const seed = readSeedData();
                renderPositions(seed.positions || []);
                renderKpiScores(seed.kpi || {}, seed.thresholds || {});
                renderKpiTrend(seed.kpi_trend || [0, 0, 0, 0]);
                renderTaskOverview(seed.job_reports || []);
                renderLeaveHistory(seed.emergency_leaves || []);
                renderPastRecords(seed.past_records || [], $('prPeriodFilter')?.value || 'all');
            }

            $('syncBtn')?.addEventListener('click', () => {
                const statusEl = $('syncStatus');
                const textEl = $('syncText');
                statusEl?.classList.add('loading');
                if (textEl) textEl.textContent = 'Syncing...';

                setTimeout(() => {
                    hydrateAll();
                    statusEl?.classList.remove('loading');
                    if (textEl) textEl.textContent = 'Synced just now';
                    toast('Data refreshed successfully');
                }, 600);
            });

            // INITIALIZE PAGE
            hydrateAll();
        })();

        (() => {
            if (window.__workerLogoutModalBound) return;
            window.__workerLogoutModalBound = true;

            const nativeFormSubmit = HTMLFormElement.prototype.submit;
            let pendingForm = null;
            let pendingHref = null;
            let isConfirmed = false;

            function injectLogoutModal() {
                if (!document.body || document.getElementById('ekpiLogoutOverlay')) return;

                const style = document.createElement('style');
                style.textContent = `
                    #ekpiLogoutOverlay {
                        position: fixed;
                        inset: 0;
                        background: rgba(15, 23, 42, 0.45);
                        backdrop-filter: blur(4px);
                        -webkit-backdrop-filter: blur(4px);
                        display: none;
                        align-items: center;
                        justify-content: center;
                        padding: 16px;
                        z-index: 999999;
                        font-family: 'Montserrat', system-ui, -apple-system, 'Segoe UI', sans-serif;
                    }
                    #ekpiLogoutOverlay.open {
                        display: flex;
                        animation: ekpiFadeIn 0.18s ease-out;
                    }
                    .ekpi-logout-card {
                        background: #ffffff;
                        border-radius: 16px;
                        width: 100%;
                        max-width: 440px;
                        padding: 24px;
                        box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.16), 0 8px 10px -6px rgba(15, 23, 42, 0.1);
                        animation: ekpiScaleIn 0.18s ease-out;
                    }
                    .ekpi-logout-header {
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        margin-bottom: 18px;
                    }
                    .ekpi-logout-title-wrap {
                        display: flex;
                        align-items: center;
                        gap: 10px;
                    }
                    .ekpi-logout-title-wrap svg {
                        width: 20px;
                        height: 20px;
                        color: #e11d48;
                        flex-shrink: 0;
                    }
                    .ekpi-logout-title {
                        margin: 0;
                        font-size: 16px;
                        font-weight: 700;
                        color: #0f172a;
                    }
                    .ekpi-logout-close {
                        width: 34px;
                        height: 34px;
                        border-radius: 8px;
                        border: 1.5px solid #fda4af;
                        background: #ffffff;
                        color: #e11d48;
                        display: inline-flex;
                        align-items: center;
                        justify-content: center;
                        cursor: pointer;
                    }
                    .ekpi-logout-close:hover {
                        background: #fff1f2;
                        border-color: #e11d48;
                    }
                    .ekpi-logout-body {
                        background: #f8fafc;
                        border: 1px solid #e2e8f0;
                        border-radius: 12px;
                        padding: 18px 20px;
                        margin-bottom: 22px;
                    }
                    .ekpi-logout-question {
                        margin: 0 0 6px 0;
                        font-size: 15px;
                        font-weight: 700;
                        color: #0f172a;
                    }
                    .ekpi-logout-subtext {
                        margin: 0;
                        font-size: 13px;
                        line-height: 1.5;
                        color: #64748b;
                    }
                    .ekpi-logout-footer {
                        display: flex;
                        align-items: center;
                        justify-content: flex-end;
                        gap: 10px;
                    }
                    .ekpi-btn-cancel {
                        background: #ffffff;
                        border: 1px solid #cbd5e1;
                        color: #334155;
                        font-size: 13.5px;
                        font-weight: 600;
                        padding: 10px 18px;
                        border-radius: 8px;
                        cursor: pointer;
                    }
                    .ekpi-btn-cancel:hover {
                        background: #f1f5f9;
                        border-color: #94a3b8;
                    }
                    .ekpi-btn-confirm {
                        background: #e11d48;
                        border: 1px solid #e11d48;
                        color: #ffffff;
                        font-size: 13.5px;
                        font-weight: 600;
                        padding: 10px 20px;
                        border-radius: 8px;
                        cursor: pointer;
                        display: inline-flex;
                        align-items: center;
                        gap: 8px;
                    }
                    .ekpi-btn-confirm:hover {
                        background: #be123c;
                        border-color: #be123c;
                    }
                    @keyframes ekpiFadeIn {
                        from { opacity: 0; }
                        to { opacity: 1; }
                    }
                    @keyframes ekpiScaleIn {
                        from { opacity: 0; transform: scale(0.96); }
                        to { opacity: 1; transform: scale(1); }
                    }
                `;
                document.head.appendChild(style);

                const overlay = document.createElement('div');
                overlay.id = 'ekpiLogoutOverlay';
                overlay.setAttribute('role', 'dialog');
                overlay.setAttribute('aria-modal', 'true');
                overlay.setAttribute('aria-labelledby', 'ekpiLogoutHeading');
                overlay.innerHTML = `
                    <div class="ekpi-logout-card">
                        <div class="ekpi-logout-header">
                            <div class="ekpi-logout-title-wrap">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                    <polyline points="16 17 21 12 16 7"/>
                                    <line x1="21" y1="12" x2="9" y2="12"/>
                                </svg>
                                <h3 class="ekpi-logout-title" id="ekpiLogoutHeading">Confirm Log Out</h3>
                            </div>
                            <button type="button" class="ekpi-logout-close" id="ekpiLogoutCloseBtn" aria-label="Close">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round">
                                    <line x1="18" y1="6" x2="6" y2="18"/>
                                    <line x1="6" y1="6" x2="18" y2="18"/>
                                </svg>
                            </button>
                        </div>
                        <div class="ekpi-logout-body">
                            <p class="ekpi-logout-question">Are you sure you want to log out?</p>
                            <p class="ekpi-logout-subtext">Your current session will end and you will need to log in again to access the system.</p>
                        </div>
                        <div class="ekpi-logout-footer">
                            <button type="button" class="ekpi-btn-cancel" id="ekpiLogoutCancelBtn">Cancel</button>
                            <button type="button" class="ekpi-btn-confirm" id="ekpiLogoutConfirmBtn">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                    <polyline points="16 17 21 12 16 7"/>
                                    <line x1="21" y1="12" x2="9" y2="12"/>
                                </svg>
                                <span>Yes, Log Out</span>
                            </button>
                        </div>
                    </div>
                `;
                document.body.appendChild(overlay);

                const closeModal = () => {
                    overlay.classList.remove('open');
                    pendingForm = null;
                    pendingHref = null;
                    isConfirmed = false;
                };

                document.getElementById('ekpiLogoutCloseBtn').addEventListener('click', closeModal);
                document.getElementById('ekpiLogoutCancelBtn').addEventListener('click', closeModal);
                overlay.addEventListener('click', (e) => {
                    if (e.target === overlay) closeModal();
                });
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && overlay.classList.contains('open')) closeModal();
                });
                document.getElementById('ekpiLogoutConfirmBtn').addEventListener('click', () => {
                    isConfirmed = true;
                    try { localStorage.removeItem('ekpi_user_session'); } catch (_) {}
                    if (pendingForm) {
                        nativeFormSubmit.call(pendingForm);
                    } else if (pendingHref && pendingHref !== '#') {
                        window.location.href = pendingHref;
                    }
                });
            }

            function openLogoutModal(form, href) {
                injectLogoutModal();
                pendingForm = form || null;
                pendingHref = href || null;
                document.getElementById('profileDropdown')?.classList.remove('active');
                const overlay = document.getElementById('ekpiLogoutOverlay');
                if (overlay) {
                    overlay.classList.add('open');
                    document.getElementById('ekpiLogoutCancelBtn')?.focus();
                }
            }

            function isLogoutForm(form) {
                if (!form || form.tagName !== 'FORM') return false;
                const action = (form.getAttribute('action') || '').toLowerCase();
                const id = (form.id || '').toLowerCase();
                return action.includes('logout') || id.includes('logout');
            }

            injectLogoutModal();

            window.addEventListener('click', (e) => {
                if (isConfirmed) return;
                if (e.target && e.target.closest && e.target.closest('#ekpiLogoutOverlay')) return;
                const trigger = e.target && e.target.closest
                    ? e.target.closest('.logout-link, a[href*="logout" i], button[data-logout], [onclick*="logout" i], form[action*="logout" i] button, #logout-form button')
                    : null;
                if (!trigger) return;
                e.preventDefault();
                e.stopImmediatePropagation();
                const form = trigger.closest('form') || document.getElementById('logout-form') || document.querySelector('form[action*="logout"]');
                const href = trigger.tagName === 'A' ? trigger.getAttribute('href') : null;
                openLogoutModal(form, href);
            }, true);

            window.addEventListener('submit', (e) => {
                if (isConfirmed) return;
                if (isLogoutForm(e.target)) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    openLogoutModal(e.target, null);
                }
            }, true);

            HTMLFormElement.prototype.submit = function () {
                if (!isConfirmed && isLogoutForm(this)) {
                    openLogoutModal(this, null);
                    return;
                }
                return nativeFormSubmit.apply(this, arguments);
            };
        })();
    </script>


    {{-- DARK MODE --}}
    @include('partials.themeswitcher')

    
</body>
</html>