@php
    $navRole = strtoupper(trim(Auth::user()->role ?? 'STAFF'));
    $homeRoute = match($navRole) {
        'HR'     => route('hr.dashboard'),
        'LEADER' => route('leader.dashboard'),
        default  => route('staff.profile'),
    };
@endphp

<aside class="slim-rail" id="mainNavigation" aria-label="Main navigation">
    <a href="{{ $homeRoute }}" class="rail-brand" title="E-KPI System">
        <img src="{{ asset('assets/ILMgroups-logo-4.png') }}" alt="ILM Groups logo">
    </a>

    <nav class="rail-nav">
        @if($navRole === 'HR')
            <a href="{{ route('hr.dashboard') }}" data-label="Dashboard"
               class="rail-link {{ request()->routeIs('hr.dashboard') ? 'active' : '' }}"
               @if(request()->routeIs('hr.dashboard')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('hr.kpi_management') }}" data-label="KPI Management"
               class="rail-link {{ request()->routeIs('hr.kpi_management') ? 'active' : '' }}"
               @if(request()->routeIs('hr.kpi_management')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                <span>KPI</span>
            </a>
            <a href="{{ route('hr.report') }}" data-label="Report"
               class="rail-link {{ request()->routeIs('hr.report') ? 'active' : '' }}"
               @if(request()->routeIs('hr.report')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8"/></svg>
                <span>Report</span>
            </a>
            @if(config('app.features.emergency_leave'))
                <a href="{{ route('hr.emergency_leave') }}" data-label="Emergency Leave"
                   class="rail-link {{ request()->routeIs('hr.emergency_leave') ? 'active' : '' }}"
                   @if(request()->routeIs('hr.emergency_leave')) aria-current="page" @endif>
                    <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                    <span>Leave</span>
                </a>
            @endif
        @elseif($navRole === 'LEADER')
            <a href="{{ route('leader.dashboard') }}" data-label="Dashboard"
               class="rail-link {{ request()->routeIs('leader.dashboard') ? 'active' : '' }}"
               @if(request()->routeIs('leader.dashboard')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></svg>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('leader.input_rating') }}" data-label="Input Rating"
               class="rail-link {{ request()->routeIs('leader.input_rating') ? 'active' : '' }}"
               @if(request()->routeIs('leader.input_rating')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                <span>Input Rating</span>
            </a>
            <a href="{{ route('leader.team_status') }}" data-label="Team Status"
               class="rail-link {{ request()->routeIs('leader.team_status') ? 'active' : '' }}"
               @if(request()->routeIs('leader.team_status')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <span>Team Status</span>
            </a>
            <a href="{{ route('leader.reports') }}" data-label="Reports"
               class="rail-link {{ request()->routeIs('leader.reports') ? 'active' : '' }}"
               @if(request()->routeIs('leader.reports')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></svg>
                <span>Reports</span>
            </a>
        @endif
    </nav>

    <div class="rail-bottom">
        <div class="sync-status" id="syncStatus">
            <button type="button" class="rail-sync-btn" id="syncBtn" aria-label="Refresh data" title="Sync data"
                onclick="if(!this.dataset.bound){const s=document.getElementById('syncStatus'),t=document.getElementById('syncText');s?.classList.add('loading');if(t)t.textContent='Syncing...';setTimeout(()=>window.location.reload(),350);}">
                <span class="rail-sync-dot" aria-hidden="true"></span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 12a9 9 0 0 0-9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                    <path d="M3 3v5h5"/>
                    <path d="M3 12a9 9 0 0 0 9 9 9.75 9.75 0 0 0 6.74-2.74L21 16"/>
                    <path d="M16 16h5v5"/>
                </svg>
            </button>
        </div>
        <div id="railThemeSlot"></div>
    </div>
</aside>