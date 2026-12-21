@php
    $navUser     = Auth::user();
    $navRole     = strtoupper(trim($navUser->role ?? 'STAFF'));
    $navRawPhoto = $navUser->profile_photo ?? '';
    $navPhotoUrl = '';

    if (!empty($navRawPhoto)) {
        $cleanNav = ltrim($navRawPhoto, '/');
        $navPhotoUrl = (str_starts_with($navRawPhoto, 'http://') || str_starts_with($navRawPhoto, 'https://') || str_starts_with($navRawPhoto, '/'))
            ? $navRawPhoto
            : (str_starts_with($cleanNav, 'uploads/') || str_starts_with($cleanNav, 'storage/')
                ? asset($cleanNav)
                : asset('storage/' . $cleanNav));
    }

    $dashboardRoute = match($navRole) {
        'HR'     => route('hr.dashboard'),
        'LEADER' => route('leader.dashboard'),
        default  => route('staff.profile'),
    };

    $displayRole = match($navRole) {
        'HR'     => 'HR Administrator',
        'LEADER' => $navUser->designation ?? 'Team Lead',
        default  => $navUser->designation ?? 'Staff Member',
    };
@endphp

<header class="header {{ View::hasSection('hide_nav') ? '' : 'slim-header' }}">
    <div class="header-left" style="gap: 12px;">
        @if(!View::hasSection('hide_nav'))
            <button type="button" class="header-icon mobile-menu-btn" id="mobileMenuBtn"
                    aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mainNavigation">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
        @endif

        @hasSection('header_left')
            @yield('header_left')
        @else
            <span class="system-title">E-KPI SYSTEM</span>
        @endif
    </div>

    <div class="header-right">
        @if(!View::hasSection('hide_nav'))
            <span class="topbar-sync-label">
                <span class="topbar-sync-dot" aria-hidden="true"></span>
                <span id="syncText" role="status" aria-live="polite">Synced just now</span>
            </span>
        @endif

        @if(!View::hasSection('hide_notifications'))
            <div class="notification-wrapper">
                <button type="button" class="header-icon" id="notificationBtn" aria-label="Notifications"
                        aria-haspopup="true" aria-expanded="false" aria-controls="notificationDropdown">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                    <span class="notification-badge" id="notifBadge" style="display: none;">0</span>
                </button>

                <div class="notification-dropdown" id="notificationDropdown">
                    <div class="notification-header">
                        <h3>Notifications</h3>
                        <button type="button" class="mark-read" id="markAllRead">Mark all as read</button>
                    </div>
                    <div class="notification-list" id="notificationList" aria-live="polite">
                        <div class="no-notifications" id="emptyState">
                            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                            </svg>
                            <p>No new notifications</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <div class="profile-wrapper">
            <button type="button" class="header-icon profile-btn" id="profileBtn" aria-label="User profile menu"
                    aria-haspopup="true" aria-expanded="false" aria-controls="profileDropdown">
                <div class="profile-avatar-wrapper" id="headerAvatarContainer">
                    <svg id="defaultAvatarSvg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="{{ $navPhotoUrl ? 'display: none;' : '' }}">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <img @if($navPhotoUrl) src="{{ $navPhotoUrl }}" @endif id="headerUserProfilePic" alt="" class="profile-avatar-img" style="{{ $navPhotoUrl ? 'display: block;' : 'display: none;' }}" onerror="showAvatarFallback()">
                </div>
            </button>

            <div class="profile-dropdown" id="profileDropdown">
                <div class="profile-dropdown-header">
                    <span class="user-name" id="dropdownUserName">{{ $navUser->full_name ?? $navUser->name ?? 'User' }}</span>
                    <span class="user-role" id="dropdownUserRole">{{ $displayRole }}</span>
                </div>
                <ul class="profile-dropdown-menu">
                    <li><a href="{{ route('staff.profile') }}"><svg class="icon" aria-hidden="true" style="font-size:15px"><use href="#i-user"/></svg>View Profile</a></li>
                    @if($navRole !== 'STAFF')
                        <li><a href="{{ $dashboardRoute }}"><svg class="icon" aria-hidden="true" style="font-size:15px"><use href="#i-dashboard"/></svg>Dashboard</a></li>
                    @endif
                    <li class="divider"></li>
                    <li>
                        <a href="{{ route('logout') }}" class="logout-link"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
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