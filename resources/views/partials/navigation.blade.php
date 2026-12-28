@php
    $navRole = strtoupper(trim(Auth::user()->role ?? 'STAFF'));
@endphp

<nav class="navigation reveal" id="mainNavigation" style="--i:1" aria-label="Main navigation">
    @if($navRole === 'HR')
        <a href="{{ route('hr.dashboard') }}" class="nav-link {{ request()->routeIs('hr.dashboard') ? 'active' : '' }}" @if(request()->routeIs('hr.dashboard')) aria-current="page" @endif>Dashboard</a>
        <a href="{{ route('hr.kpi_management') }}" class="nav-link {{ request()->routeIs('hr.kpi_management') ? 'active' : '' }}" @if(request()->routeIs('hr.kpi_management')) aria-current="page" @endif>KPI Management</a>
        <a href="{{ route('hr.report') }}" class="nav-link {{ request()->routeIs('hr.report') ? 'active' : '' }}" @if(request()->routeIs('hr.report')) aria-current="page" @endif>Report</a>
        @if(config('app.features.emergency_leave'))
            <a href="{{ route('hr.emergency_leave') }}" class="nav-link {{ request()->routeIs('hr.emergency_leave') ? 'active' : '' }}" @if(request()->routeIs('hr.emergency_leave')) aria-current="page" @endif>Emergency Leave</a>
        @endif
    @elseif($navRole === 'LEADER')
        <a href="{{ route('leader.dashboard') }}" class="nav-link {{ request()->routeIs('leader.dashboard') ? 'active' : '' }}" @if(request()->routeIs('leader.dashboard')) aria-current="page" @endif>Dashboard</a>
        <a href="{{ route('leader.input_rating') }}" class="nav-link {{ request()->routeIs('leader.input_rating') ? 'active' : '' }}" @if(request()->routeIs('leader.input_rating')) aria-current="page" @endif>Input Rating</a>
        <a href="{{ route('leader.team_status') }}" class="nav-link {{ request()->routeIs('leader.team_status') ? 'active' : '' }}" @if(request()->routeIs('leader.team_status')) aria-current="page" @endif>Team Status</a>
       {{-- <a href="{{ route('leader.reports') }}" class="nav-link {{ request()->routeIs('leader.reports') ? 'active' : '' }}" @if(request()->routeIs('leader.reports')) aria-current="page" @endif>Reports</a>--}}
    @endif

    @yield('nav_extra')

    <div class="sync-status" id="syncStatus" style="margin-left: auto;">
        <span class="sync-dot" aria-hidden="true"></span>
        <span id="syncText" role="status" aria-live="polite">Synced just now</span>
        <button type="button" class="sync-btn" id="syncBtn" aria-label="Refresh data" title="Refresh data"
            onclick="if(!this.dataset.bound){const s=document.getElementById('syncStatus'),t=document.getElementById('syncText');s?.classList.add('loading');if(t)t.textContent='Syncing...';setTimeout(()=>window.location.reload(),350);}">
            <svg class="icon" id="syncIcon" viewBox="0 0 24 24" width="16" height="16" aria-hidden="true">
                <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                <path d="M3 3v5h5"/>
                <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/>
                <path d="M16 16h5v5"/>
            </svg>
        </button>
    </div>
</nav>