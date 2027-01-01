@extends('layouts.app')

@section('title', 'E-KPI System - HR Dashboard')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/hr/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/hr/report.css') }}">
    <style>
        .dashboard {
            width: calc(100% - 65px) !important;
            max-width: none !important;
            margin: 18px auto 40px !important;
        }
        @media (max-width: 800px) {
            .dashboard { width: calc(100% - 35px) !important; }
        }
        #aiCardContent {
            height: 148px !important;
            min-height: 148px !important;
            max-height: 148px !important;
            overflow-y: auto !important;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            padding: 14px 12px 14px 16px !important;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }
        #aiCardContent::-webkit-scrollbar { width: 5px; }
        #aiCardContent::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 999px; }
        #aiCardContent * { white-space: normal !important; text-overflow: unset !important; }

        #overloadCard { transition: transform 0.18s ease, box-shadow 0.18s ease, border-color 0.18s ease; }
        #overloadCard:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(225, 29, 72, 0.14); border-color: #fda4af; }
        .overload-modal-card { background: #fff; width: 100%; max-width: 680px; border-radius: 16px; box-shadow: 0 20px 40px rgba(15, 23, 42, 0.24); overflow: hidden; animation: modalPop 0.2s ease-out; }
        .overload-modal-body { padding: 18px 20px; max-height: 64vh; overflow-y: auto; display: flex; flex-direction: column; gap: 16px; }
        .overload-dept-group { border: 1px solid #fecdd3; border-radius: 14px; background: #fff; flex-shrink: 0; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04); }
        .overload-dept-header { background: #fff1f2; padding: 12px 16px; border-bottom: 1px solid #fecdd3; border-radius: 13px 13px 0 0; display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
        .overload-dept-title { display: flex; align-items: center; gap: 8px; font-size: 0.95rem; font-weight: 800; color: #881337; }
        .overload-dept-count { background: #be123c; color: #fff; font-size: 0.72rem; font-weight: 700; padding: 2px 8px; border-radius: 999px; }
        .overload-leader-sub { font-size: 0.77rem; color: #475569; margin-top: 3px; }
        .overload-dept-staff-list { padding: 10px 12px; display: flex; flex-direction: column; gap: 8px; }
        .overload-staff-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 10px 12px; border: 1px solid #f1f5f9; background: #f8fafc; border-radius: 10px; }
        .overload-staff-left { display: flex; align-items: center; gap: 10px; min-width: 0; }
        .overload-avatar { width: 38px; height: 38px; border-radius: 50%; background: #fee2e2; color: #be123c; display: flex; align-items: center; justify-content: center; flex-shrink: 0; overflow: hidden; }
        .overload-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .overload-name { font-size: 0.9rem; font-weight: 700; color: #111827; margin-bottom: 2px; }
        .overload-meta { font-size: 0.76rem; color: #475569; display: flex; flex-wrap: wrap; align-items: center; gap: 6px; }
        .overload-issue-pill { background: #fef3c7; color: #92400e; font-weight: 600; padding: 2px 7px; border-radius: 6px; font-size: 0.72rem; }
        .overload-score-pill { background: #fee2e2; color: #b91c1c; font-weight: 800; font-size: 0.82rem; padding: 4px 10px; border-radius: 999px; flex-shrink: 0; }

        .ai-remind-btn { display: inline-flex; align-items: center; gap: 6px; background: linear-gradient(135deg, #be123c, #e11d48); color: #fff; border: none; border-radius: 8px; padding: 6px 12px; font-size: 0.8rem; font-weight: 600; cursor: pointer; transition: transform 0.15s ease, box-shadow 0.15s ease; }
        .ai-remind-btn:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(225, 29, 72, 0.28); }
        .unlock-review-btn { display: inline-flex; align-items: center; gap: 6px; background: linear-gradient(135deg, #d97706, #f59e0b); color: #fff; border: none; border-radius: 8px; padding: 6px 12px; font-size: 0.78rem; font-weight: 700; cursor: pointer; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.28); animation: pulseAmber 2s infinite; }
        @keyframes pulseAmber { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.03); } }
        .lock-badge { display: inline-flex; align-items: center; gap: 4px; font-size: 0.72rem; font-weight: 700; padding: 3px 8px; border-radius: 999px; margin-top: 4px; }
        .lock-badge.locked { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
        .lock-badge.requested { background: #fef3c7; color: #b45309; border: 1px solid #fcd34d; }
        .lock-badge.unlocked { background: #dcfce7; color: #15803d; border: 1px solid #86efac; }

        .ai-modal-backdrop { position: fixed; inset: 0; background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(3px); display: none; align-items: center; justify-content: center; z-index: 9999; padding: 16px; }
        .ai-modal-backdrop.open { display: flex; }
        .ai-modal-card { background: #fff; width: 100%; max-width: 560px; border-radius: 16px; box-shadow: 0 20px 40px rgba(15, 23, 42, 0.22); overflow: hidden; animation: modalPop 0.2s ease-out; }
        @keyframes modalPop { from { opacity: 0; transform: scale(0.96); } to { opacity: 1; transform: scale(1); } }
        .ai-modal-header { background: #111827; color: #fff; padding: 16px 20px; display: flex; align-items: center; justify-content: space-between; }
        .ai-modal-header h3 { margin: 0; font-size: 1rem; display: flex; align-items: center; gap: 8px; }
        .ai-modal-close { background: none; border: none; color: #9ca3af; font-size: 1.4rem; cursor: pointer; line-height: 1; }
        .ai-modal-body { padding: 20px; display: flex; flex-direction: column; gap: 12px; }
        .ai-field label { display: block; font-size: 0.78rem; font-weight: 700; color: #374151; margin-bottom: 4px; text-transform: uppercase; }
        .ai-field input, .ai-field textarea { width: 100%; border: 1px solid #d1d5db; border-radius: 8px; padding: 9px 12px; font-size: 0.9rem; font-family: inherit; color: #111827; }
        .ai-field textarea { min-height: 165px; resize: vertical; line-height: 1.5; }
        .ai-modal-footer { padding: 14px 20px; background: #f9fafb; border-top: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; }
        .ai-btn-secondary { background: #fff; border: 1px solid #d1d5db; color: #374151; padding: 8px 14px; border-radius: 8px; font-size: 0.85rem; font-weight: 600; cursor: pointer; }
        .ai-btn-primary { background: #be123c; border: none; color: #fff; padding: 8px 16px; border-radius: 8px; font-size: 0.85rem; font-weight: 600; cursor: pointer; }
        .ai-btn-approve { background: #16a34a; border: none; color: #fff; padding: 8px 16px; border-radius: 8px; font-size: 0.85rem; font-weight: 700; cursor: pointer; }
        .badge-section {
            min-width: 0 !important;
            width: 100%;
            overflow: hidden;
        }

        .badge-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            flex-wrap: wrap;
        }

        .badge-header h3 {
            white-space: nowrap;
            margin: 0;
        }

        .badge-header #departmentSelect {
            max-width: 100%;
            min-width: 110px;
        }

        .badge-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            min-width: 0;
            width: 100%;
        }

        .badge-user {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            gap: 10px !important;
            min-width: 0 !important;
            width: 100% !important;
        }

        .badge-user .user-info {
            display: flex !important;
            align-items: center !important;
            gap: 10px !important;
            flex: 1 1 auto !important;
            min-width: 0 !important;
        }

        .badge-user .user-avatar {
            flex-shrink: 0 !important;
        }

        .badge-user .name {
            display: block;
            flex: 1 1 auto;
            min-width: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .badge-user .rank-badge {
            flex-shrink: 0 !important;
            white-space: nowrap !important;
        }

        /* Bila skrin sempit / DevTools dibuka (<= 1100px), susun semula supaya tak sempit */
        @media (max-width: 1100px) {
            .top-section {
                display: flex !important;
                flex-direction: column !important;
            }
            .top-left,
            .top-right {
                width: 100% !important;
                max-width: 100% !important;
            }
        }
    </style>
@endpush

@push('svg_symbols')
    <symbol id="i-chart" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="M8 17v-4M13 17V8M18 17v-7"/></symbol>
    <symbol id="i-alert" viewBox="0 0 24 24"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/></symbol>
    <symbol id="i-target" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></symbol>
    <symbol id="i-trophy" viewBox="0 0 24 24"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6M18 9h1.5a2.5 2.5 0 0 0 0-5H18M4 22h16M10 14.7V17c0 .6-.5 1-1 1.2-1.2.6-2 2-2 3.8M14 14.7V17c0 .6.5 1 1 1.2 1.2.6 2 2 2 3.8"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2z"/></symbol>
    <symbol id="i-sparkles" viewBox="0 0 24 24"><path d="m12 3-1.9 5.8a2 2 0 0 1-1.3 1.3L3 12l5.8 1.9a2 2 0 0 1 1.3 1.3L12 21l1.9-5.8a2 2 0 0 1 1.3-1.3L21 12l-5.8-1.9a2 2 0 0 1-1.3-1.3z"/></symbol>
    <symbol id="i-arrow-up" viewBox="0 0 24 24"><path d="M12 19V5M5 12l7-7 7 7"/></symbol>
    <symbol id="i-arrow-down" viewBox="0 0 24 24"><path d="M12 5v14M19 12l-7 7-7-7"/></symbol>
    <symbol id="i-chev-l" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></symbol>
    <symbol id="i-chev-r" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></symbol>
    <symbol id="i-crown" viewBox="0 0 24 24"><path d="M11.6 3.3a.5.5 0 0 1 .8 0l3 5.6a1 1 0 0 0 1.5.3l4.3-3.7a.5.5 0 0 1 .8.5l-2.8 10.2a1 1 0 0 1-1 .7H5.8a1 1 0 0 1-1-.7L2 6a.5.5 0 0 1 .8-.5l4.3 3.7a1 1 0 0 0 1.5-.3z"/><path d="M5 21h14"/></symbol>
    <symbol id="i-medal" viewBox="0 0 24 24"><path d="M7.2 15 2.7 7.1a2 2 0 0 1 .1-2.2L4.4 2.8A2 2 0 0 1 6 2h12a2 2 0 0 1 1.6.8l1.6 2.1a2 2 0 0 1 .1 2.2L16.8 15"/><path d="M11 12 5.1 2.2M13 12l5.9-9.8M8 7h8"/><circle cx="12" cy="17" r="5"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></symbol>
    <symbol id="i-pause" viewBox="0 0 24 24"><rect x="6" y="4" width="4" height="16" rx="1"/><rect x="14" y="4" width="4" height="16" rx="1"/></symbol>
    <symbol id="i-play" viewBox="0 0 24 24"><path d="m6 3 14 9-14 9z"/></symbol>
    <symbol id="i-building" viewBox="0 0 24 24"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4M8 6h.01M12 6h.01M16 6h.01M8 10h.01M12 10h.01M16 10h.01M8 14h.01M12 14h.01M16 14h.01"/></symbol>
@endpush

@section('content')
    @php
        $syncPayloadData = [
            'kpiTrend' => $kpiTrend ?? [20, 45, 60, 75],
            'departmentScores' => collect($departmentsPerformance ?? [])->map(function ($dept) {
                return [
                    'name'  => strtoupper($dept->department_name),
                    'score' => (float) $dept->avg_kpi,
                ];
            })->values(),
            'aiInsights' => $aiInsights ?? [],
            'overloadedDepartments' => $overloadedDepartments ?? [],
        ];

        $headerChipsHtml = '
            <div class="summary-chip">
                <span class="chip-dot ok"></span>
                <span>Period:</span>
                <strong>' . e(($qMeta['quarter'] ?? ('Q' . now()->quarter)) . ' ' . ($qMeta['year'] ?? now()->year)) . '</strong>
            </div>
            <div class="summary-chip">
                <span>Departments:</span>
                <strong>' . count($departmentsPerformance ?? []) . '</strong>
            </div>';

        if (($pendingUnlockCount ?? 0) > 0) {
            $headerChipsHtml .= '
            <div class="summary-chip" style="border-color:#fcd34d; background:#fffbeb; color:#92400e;">
                <span class="chip-dot" style="background:#d97706;"></span>
                <span>Pending Unlocks:</span>
                <strong style="color:#92400e;">' . (int) $pendingUnlockCount . '</strong>
            </div>';
        }
    @endphp

    <main class="dashboard" id="main" data-sync-payload='@json($syncPayloadData, JSON_HEX_APOS)'>

        @include('partials.top-section', [
            'eyebrow'  => 'HR Analytics & Overview',
            'title'    => 'Organization KPI Dashboard',
            'subtitle' => 'Track company-wide KPI averages, monitor department progress, and review AI-generated workload insights.',
            'chips'    => $headerChipsHtml,
        ])

        <section class="top-section">

            <!-- LEFT SIDE -->
            <div class="top-left">
                <!-- KPI SUMMARY CARDS -->
                <div class="summary-cards">

                    <!-- 1. AVERAGE KPI SCORE -->
                    <div class="summary-card reveal" style="--i:2" id="avgKpiCard">
                        <div class="card-header-row">
                            <h3>Average KPI Score (%)</h3>
                            <div class="card-icon blue"><svg class="icon" aria-hidden="true"><use href="#i-chart"/></svg></div>
                        </div>
                        <div class="summary-value" id="avgKpiVal">
                            {{ number_format($avgKpiScore ?? 0, 1) }}%
                        </div>
                        <div class="card-footer">
                            <span class="trend-badge {{ ($kpiTrendDiff ?? 0) >= 0 ? 'positive' : 'negative' }}" id="avgKpiTrend">
                                <span class="trend-icon"><svg class="icon" aria-hidden="true"><use href="{{ ($kpiTrendDiff ?? 0) >= 0 ? '#i-arrow-up' : '#i-arrow-down' }}"/></svg></span>
                                <span id="avgKpiTrendText">{{ ($kpiTrendDiff ?? 0) >= 0 ? '+' : '−' }}{{ number_format(abs($kpiTrendDiff ?? 0), 1) }}% vs last quarter</span>
                            </span>
                        </div>
                    </div>

                    <!-- 2. UNHEALTHY / OVERLOAD -->
                    <div class="summary-card {{ ($unhealthyStaffCount ?? 0) > 0 ? 'overload' : '' }} reveal"
                         style="--i:3; cursor: pointer;"
                         id="overloadCard"
                         role="button"
                         tabindex="0"
                         aria-haspopup="dialog"
                         aria-controls="overloadStaffModal"
                         onclick="openOverloadModal()"
                         onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openOverloadModal();}"
                         title="Click to view overloaded staff list">
                        <div class="card-header-row">
                            <h3>At-Risk Staff</h3>
                            <div class="card-icon red"><svg class="icon" aria-hidden="true"><use href="#i-alert"/></svg></div>
                        </div>
                        <div class="summary-value danger-value" id="overloadVal">
                            {{ $unhealthyStaffCount ?? 0 }} Staff
                        </div>
                        <div class="card-footer" style="display:flex; justify-content:space-between; align-items:center;">
                            <span class="sub-text {{ ($unhealthyStaffCount ?? 0) > 0 ? 'danger-text' : '' }}" id="overloadSubText">
                                {{ ($unhealthyStaffCount ?? 0) > 0 ? 'Need HR Attention!' : 'Normal Workload' }}
                            </span>
                            <span style="font-size:0.75rem; font-weight:600; color:#e11d48;">View list &rarr;</span>
                        </div>
                    </div>

                    <!-- 3. TARGET ACHIEVEMENT -->
                    <div class="summary-card reveal" style="--i:4" id="targetCard">
                        <div class="card-header-row">
                            <h3>Target Achievement</h3>
                            <div class="card-icon green"><svg class="icon" aria-hidden="true"><use href="#i-target"/></svg></div>
                        </div>
                        <div class="summary-value" id="targetVal">
                            {{ number_format($targetAchievement ?? 78.0, 1) }}%
                        </div>
                        <div class="card-footer">
                            <span class="sub-text" id="targetProgressText">
                                {{ $qMeta['quarter'] ?? ('Q' . now()->quarter) }} Due: {{ $qMeta['dueDateLabel'] ?? '-' }}
                            </span>
                        </div>
                    </div>

                </div>

                <!-- CHARTS -->
                <section class="charts-section reveal" style="--i:5" aria-labelledby="chartsTitle">
                    <h2 class="section-title-chart" id="chartsTitle">
                        <svg class="icon" aria-hidden="true"><use href="#i-chart"/></svg> Charts
                    </h2>

                    <div class="charts-container">
                        <!-- CHART 1: KPI TREND -->
                        <div class="chart-card">
                            <h3>Chart 1: KPI Trend (Q1-Q4)</h3>

                            <div class="line-chart">
                                <div class="y-axis" aria-hidden="true">
                                    <span style="--p:0%">100</span>
                                    <span style="--p:20%">80</span>
                                    <span style="--p:40%">60</span>
                                    <span style="--p:60%">40</span>
                                    <span style="--p:80%">20</span>
                                    <span style="--p:100%">0</span>
                                </div>

                                <div class="chart-area" id="trendChart" role="group" aria-label="KPI trend by quarter">
                                    <div class="grid-line line-100"></div>
                                    <div class="grid-line line-80"></div>
                                    <div class="grid-line line-60"></div>
                                    <div class="grid-line line-40"></div>
                                    <div class="grid-line line-20"></div>
                                    <div class="grid-line line-0"></div>

                                    <svg class="trend-svg" viewBox="0 0 400 160" preserveAspectRatio="none" aria-hidden="true">
                                        <defs>
                                            <linearGradient id="trendFill" x1="0" y1="0" x2="0" y2="1">
                                                <stop offset="0" stop-color="#e11d48" stop-opacity="0.18"/>
                                                <stop offset="1" stop-color="#e11d48" stop-opacity="0"/>
                                            </linearGradient>
                                        </defs>
                                        <path id="trendArea" d="" fill="url(#trendFill)"/>
                                        <polyline id="trendPolyline" points="" fill="none" stroke="#e11d48" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/>
                                    </svg>

                                    <div id="trendDots"></div>

                                    <div class="x-axis" aria-hidden="true">
                                        <span style="left:5%">Q1</span>
                                        <span style="left:35%">Q2</span>
                                        <span style="left:65%">Q3</span>
                                        <span style="left:95%">Q4</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- CHART 2: DEPARTMENT BARS -->
                        <div class="chart-card">
                            <h3>Chart 2: KPI Overall By Department</h3>
                            <div class="department-bars" id="departmentBarsContainer"></div>
                        </div>
                    </div>
                </section>
            </div>

            <!-- RIGHT SIDE -->
            <div class="top-right">

                <!-- BADGE RANKING -->
                <section class="badge-section reveal" style="--i:3" aria-labelledby="badgeTitle">
                    <div class="badge-header">
                        <h3 id="badgeTitle"><svg class="icon" aria-hidden="true"><use href="#i-trophy"/></svg> Badge Ranking</h3>
                        <select id="departmentSelect" aria-label="Filter ranking by department" onchange="filterBadgeRanking(this.value)">
                            <option value="WEBTECH" {{ strtoupper($selectedDeptName ?? '') == 'WEBTECH' ? 'selected' : '' }}>WEBTECH</option>
                            <option value="PRODUCTION TEAM" {{ strtoupper($selectedDeptName ?? '') == 'PRODUCTION TEAM' ? 'selected' : '' }}>PRODUCTION TEAM</option>
                            <option value="CREATIVE MEDIA" {{ strtoupper($selectedDeptName ?? '') == 'CREATIVE MEDIA' ? 'selected' : '' }}>CREATIVE MEDIA</option>
                            <option value="MARKETING" {{ strtoupper($selectedDeptName ?? '') == 'MARKETING' ? 'selected' : '' }}>MARKETING</option>
                            <option value="BUSINESS DEVELOPMENT" {{ strtoupper($selectedDeptName ?? '') == 'BUSINESS DEVELOPMENT' ? 'selected' : '' }}>BUSINESS DEVELOPMENT</option>
                            <option value="MANAGEMENT" {{ strtoupper($selectedDeptName ?? '') == 'MANAGEMENT' ? 'selected' : '' }}>MANAGEMENT</option>
                        </select>
                    </div>

                    <div class="badge-list" id="badgeList">
                        @forelse($badgeRankings as $index => $worker)
                        <div class="badge-user rank-{{ $index + 1 }}" style="--i:{{ $index }}">
                            <div class="user-info">
                                <div class="user-avatar">
                                    @if(!empty($worker->profile_photo))
                                        <img src="{{ $worker->profile_photo }}"
                                             alt="{{ $worker->name }}"
                                             style="width:100%; height:100%; object-fit:cover; border-radius:50%; display:block;"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='';">
                                        <svg class="icon" aria-hidden="true" style="display:none;"><use href="#i-user"/></svg>
                                    @else
                                        <svg class="icon" aria-hidden="true"><use href="#i-user"/></svg>
                                    @endif

                                    @if($index === 0)
                                        <span class="rank-icon"><svg class="icon" aria-hidden="true"><use href="#i-crown"/></svg></span>
                                    @elseif($index < 3)
                                        <span class="rank-icon"><svg class="icon" aria-hidden="true"><use href="#i-medal"/></svg></span>
                                    @endif
                                </div>
                                <span class="name">{{ $worker->name }}</span>
                            </div>
                            <span class="rank-badge">#{{ $index + 1 }} ({{ number_format($worker->kpi_score ?? 0, 1) }}%)</span>
                        </div>
                        @empty
                        <p style="text-align: center; color: #94a3b8; padding: 15px;">No worker records found.</p>
                        @endforelse
                    </div>
                </section>

                <!-- AI ANALYTICS -->
                <section class="ai-section reveal" style="--i:4" aria-label="AI Analytics" role="group" aria-roledescription="carousel">
                    <div class="ai-header">
                        <div class="section-title">
                            <svg class="icon ai-sparkle" aria-hidden="true"><use href="#i-sparkles"/></svg> AI Analytics
                        </div>
                        <div style="display:flex; align-items:center; gap:8px;">
                            <span class="ai-status-badge" id="aiStatusBadge">
                                {{ ($aiSource ?? '') === 'gemini-ai' ? 'Gemini AI Live' : 'Smart Insights' }}
                            </span>
                            <form action="{{ route('hr.ai.refresh') }}" method="POST" id="aiRefreshForm" style="margin:0;">
                                @csrf
                                <button type="button" class="nav-btn" id="aiRefreshBtn"
                                        onclick="refreshAiAnalytics()"
                                        title="Regenerate AI Analysis" aria-label="Regenerate AI Analysis">
                                    <svg class="icon" id="aiRefreshIcon" aria-hidden="true"><use href="#i-refresh"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="ai-content-wrapper">
                        <div class="ai-content" id="aiCardContent"></div>
                        <script type="application/json" id="aiInsightsPayload">@json($aiInsights ?? [])</script>
                    </div>

                    <div class="ai-navigation">
                        <button type="button" class="nav-btn" onclick="prevAISlide()" aria-label="Previous insight">
                            <svg class="icon" aria-hidden="true"><use href="#i-chev-l"/></svg>
                        </button>
                        <div class="dot-indicators" id="aiDots"></div>
                        <button type="button" class="nav-btn" onclick="nextAISlide()" aria-label="Next insight">
                            <svg class="icon" aria-hidden="true"><use href="#i-chev-r"/></svg>
                        </button>
                        <button type="button" class="nav-btn ghost" id="aiToggle" aria-label="Pause auto-rotation">
                            <svg class="icon fill" aria-hidden="true"><use href="#i-pause"/></svg>
                        </button>
                    </div>
                </section>

            </div>
        </section>

        <!-- DEPARTMENTS PERFORMANCE TABLE -->
        <section class="performance-section reveal" style="--i:6" aria-labelledby="perfTitle">
            <h2 class="performance-title" id="perfTitle">
                <span><svg class="icon" aria-hidden="true"><use href="#i-building"/></svg> Departments’ Performance</span>
                <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                    @if(($pendingUnlockCount ?? 0) > 0)
                        <span class="lock-badge requested" style="font-size:0.78rem; padding:5px 12px;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-2px;margin-right:4px;"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/></svg>{{ $pendingUnlockCount }} Unlock Request{{ $pendingUnlockCount > 1 ? 's' : '' }} Pending
                        </span>
                    @endif
                    <span class="dept-count-badge" id="deptCount">
                        {{ count($departmentsPerformance ?? []) }} Departments
                    </span>
                </div>
            </h2>

            <div class="table-wrapper" tabindex="0" role="region" aria-labelledby="perfTitle">
                <table class="performance-table">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 60px;">No.</th>
                            <th scope="col" style="width: 180px;">Department</th>
                            <th scope="col" style="width: 120px;">Avg. KPI (%)</th>
                            <th scope="col" style="width: 120px;">Total Staff</th>
                            <th scope="col" style="width: 240px;">Submission & Lock Status</th>
                            <th scope="col" style="width: 150px;">EOM Recipients</th>
                            <th scope="col" style="width: 190px;">HR / AI Action</th>
                        </tr>
                    </thead>
                    <tbody id="performanceTableBody">
                        @forelse($departmentsPerformance as $index => $dept)
                        @php
                            $isComplete = strtolower($dept->status) === 'complete' || $dept->submitted == $dept->total_staff;
                            $lockStatus = strtoupper($dept->lock_status ?? 'OPEN');
                        @endphp
                        <tr style="--i:{{ $index }}">
                            <td>{{ $index + 1 }}</td>
                            <td class="dept-name"><strong>{{ strtoupper($dept->department_name) }}</strong></td>
                            <td class="kpi-score">{{ number_format($dept->avg_kpi, 1) }}%</td>
                            <td>{{ $dept->total_staff }} STAFF</td>
                            <td>
                                <span class="status-pill {{ $isComplete ? 'complete' : 'pending' }}">
                                    <svg class="icon" aria-hidden="true"><use href="{{ $isComplete ? '#i-check' : '#i-clock' }}"/></svg>
                                    {{ strtoupper($dept->status) }} ({{ $dept->submitted }}/{{ $dept->total_staff }})
                                </span>
                                @if($lockStatus === 'REQUESTED')
                                    <div><span class="lock-badge requested">Unlock Requested</span></div>
                                @elseif($lockStatus === 'LOCKED')
                                    <div><span class="lock-badge locked">Locked</span></div>
                                @elseif($lockStatus === 'UNLOCKED')
                                    <div><span class="lock-badge unlocked">Unlocked for Revision</span></div>
                                @endif
                            </td>
                            <td>
                                @if(($dept->gold_badges ?? 0) > 0 || ($dept->silver_badges ?? 0) > 0)
                                    <div class="eom-container">
                                        @if(($dept->gold_badges ?? 0) > 0)
                                            <span class="eom-badge gold" title="1st place"><svg class="icon" aria-hidden="true"><use href="#i-crown"/></svg> {{ $dept->gold_badges }}</span>
                                        @endif
                                        @if(($dept->gold_badges ?? 0) > 0 && ($dept->silver_badges ?? 0) > 0)
                                            <span class="eom-sep" aria-hidden="true"></span>
                                        @endif
                                        @if(($dept->silver_badges ?? 0) > 0)
                                            <span class="eom-badge silver" title="2nd place"><svg class="icon" aria-hidden="true"><use href="#i-medal"/></svg> {{ $dept->silver_badges }}</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="eom-empty">-</span>
                                @endif
                            </td>
                            <td>
                                @if($lockStatus === 'REQUESTED' && !empty($dept->submission_id))
                                    @php
                                        $unlockPayload = [
                                            'id'     => $dept->submission_id,
                                            'dept'   => strtoupper($dept->department_name),
                                            'leader' => $dept->leader_name ?? 'Team Leader',
                                            'period' => $dept->submission_period ?? '',
                                            'reason' => $dept->unlock_reason ?? 'Leader requested edit access after submission.',
                                        ];
                                    @endphp
                                    <button type="button"
                                            class="unlock-review-btn"
                                            data-unlock-id="{{ $dept->submission_id }}"
                                            onclick='openUnlockReviewModal(@json($unlockPayload, JSON_HEX_APOS))'>
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-2px;margin-right:2px;"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/></svg> Review Unlock
                                    </button>
                                @elseif(!empty($dept->target_worker_id) && (!$isComplete || ($dept->avg_kpi ?? 0) < 80))
                                    <button type="button"
                                            class="ai-remind-btn"
                                            onclick="openAiReminderModal('{{ $dept->target_worker_id }}', '{{ strtoupper($dept->department_name) }}')">
                                        <svg class="icon" style="width:14px;height:14px;" aria-hidden="true"><use href="#i-sparkles"/></svg>
                                        {{ !$isComplete ? 'AI Remind' : 'AI Follow-Up' }}
                                    </button>
                                @else
                                    <span style="color:#16a34a; font-size:0.82rem; font-weight:600;">✓ On Track</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr class="empty-table-row">
                            <td colspan="7" style="text-align: center; color: #94a3b8; padding: 20px;">
                                No department performance records found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
@endsection

@push('modals')
    <!-- UNLOCK REQUEST REVIEW MODAL -->
    <div class="ai-modal-backdrop" id="unlockReviewModal" role="dialog" aria-modal="true" aria-labelledby="unlockModalTitle"
         onclick="if(event.target === this) closeUnlockReviewModal()">
        <div class="ai-modal-card" style="max-width:500px;">
            <div class="ai-modal-header" style="background:#78350f;">
                <h3 id="unlockModalTitle"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-2px;margin-right:4px;"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/></svg>Report Unlock Request (<span id="unlockModalDept">DEPT</span>)</h3>
                <button type="button" class="ai-modal-close" onclick="closeUnlockReviewModal()" aria-label="Close">&times;</button>
            </div>
            <div class="ai-modal-body">
                <div style="background:#fffbeb; border:1px solid #fde68a; border-radius:10px; padding:12px 14px; font-size:0.85rem; color:#78350f;">
                    <strong>Requested By:</strong> <span id="unlockModalLeader">-</span><br>
                    <strong>Reporting Period:</strong> <span id="unlockModalPeriod">-</span>
                </div>
                <div class="ai-field">
                    <label>Leader's Reason for Unlocking</label>
                    <div id="unlockModalReason" style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:12px; font-size:0.88rem; color:#1e293b; line-height:1.5; white-space:pre-wrap;"></div>
                </div>
                <p style="font-size:0.78rem; color:#64748b; margin:0;">
                    Approving will unlock <strong>Input Rating</strong> and <strong>Task Workload</strong> edits for this department until the leader re-submits the report.
                </p>
            </div>
            <div class="ai-modal-footer">
                <button type="button" class="ai-btn-secondary" onclick="closeUnlockReviewModal()">Cancel</button>
                <div style="display:flex; gap:8px;">
                    <button type="button" class="ai-btn-primary" id="btnRejectUnlock" onclick="submitUnlockDecision('reject')">Reject (Keep Locked)</button>
                    <button type="button" class="ai-btn-approve" id="btnApproveUnlock" onclick="submitUnlockDecision('approve')">✓ Approve Unlock</button>
                </div>
            </div>
        </div>
    </div>

    <!-- UNHEALTHY / OVERLOAD STAFF MODAL -->
    <div class="ai-modal-backdrop" id="overloadStaffModal" role="dialog" aria-modal="true" aria-labelledby="overloadModalTitle"
         onclick="if(event.target === this) closeOverloadModal()">
        <div class="overload-modal-card">
            <div class="ai-modal-header">
                <h3 id="overloadModalTitle">
                    <svg class="icon" style="width:18px;height:18px;color:#fb7185;" aria-hidden="true"><use href="#i-alert"/></svg>
                    At-Risk Staff (<span id="overloadModalCount">{{ $unhealthyStaffCount ?? 0 }}</span>)
                </h3>
                <button type="button" class="ai-modal-close" onclick="closeOverloadModal()" aria-label="Close">&times;</button>
            </div>

            <div style="padding:10px 20px; background:#fef2f2; border-bottom:1px solid #fee2e2; font-size:0.8rem; color:#991b1b;">
                Grouped by department. Click <strong>AI Email Leader</strong> to send one consolidated action plan to the department leader.
            </div>

            <div class="overload-modal-body" id="overloadModalBody"></div>

            <div class="ai-modal-footer" style="justify-content:flex-end;">
                <button type="button" class="ai-btn-secondary" onclick="closeOverloadModal()">Close</button>
            </div>
        </div>
    </div>

    <!-- AI EMAIL REMINDER MODAL -->
    <div class="ai-modal-backdrop" id="aiReminderModal" role="dialog" aria-modal="true" aria-labelledby="aiModalTitle"
         onclick="if(event.target === this) closeAiReminderModal()">
        <div class="ai-modal-card">
            <div class="ai-modal-header">
                <h3 id="aiModalTitle">
                    <svg class="icon" style="width:18px;height:18px;color:#fb7185;" aria-hidden="true"><use href="#i-sparkles"/></svg>
                    AI Smart Email Reminder (<span id="aiModalDept">DEPT</span>)
                </h3>
                <button type="button" class="ai-modal-close" onclick="closeAiReminderModal()" aria-label="Close">&times;</button>
            </div>

            <div class="ai-modal-body">
                <div id="aiModalLoading" style="text-align:center; padding:32px 12px; color:#4b5563;">
                    <p style="font-weight:600; margin-bottom:6px;">Generating personalized email draft with Gemini AI...</p>
                    <small style="color:#6b7280;">Analyzing evaluation records & department deadline</small>
                </div>

                <div id="aiModalForm" style="display:none; flex-direction:column; gap:12px;">
                    <div class="ai-field">
                        <label for="aiDraftTo">Recipient (<span id="aiDraftRecipientName">-</span>)</label>
                        <input type="email" id="aiDraftTo" placeholder="recipient@infiniteloop.com.my">
                    </div>
                    <div class="ai-field">
                        <label for="aiDraftSubject">Email Subject</label>
                        <input type="text" id="aiDraftSubject">
                    </div>
                    <div class="ai-field">
                        <label for="aiDraftBody">AI-Generated Message</label>
                        <textarea id="aiDraftBody"></textarea>
                    </div>
                </div>
            </div>

            <div class="ai-modal-footer">
                <button type="button" class="ai-btn-secondary" id="aiRegenerateBtn" onclick="regenerateCurrentDraft()">Regenerate</button>
                <div style="display:flex; gap:8px;">
                    <button type="button" class="ai-btn-secondary" id="aiCopyBtn" onclick="copyAiDraft()">Copy Draft</button>
                    <button type="button" class="ai-btn-primary" onclick="openMailClient()">Open in Email App</button>
                </div>
            </div>
        </div>
    </div>
@endpush

@push('scripts')
<script>
    const $ = id => document.getElementById(id);
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const icon = (name, cls = '') => `<svg class="icon ${cls}" aria-hidden="true"><use href="#i-${name}"/></svg>`;
    const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    let activeUnlockSubmissionId = null;

    function openUnlockReviewModal(info) {
        activeUnlockSubmissionId = info.id;
        $('unlockModalDept').textContent = info.dept || 'DEPT';
        $('unlockModalLeader').textContent = info.leader || 'Team Leader';
        $('unlockModalPeriod').textContent = info.period || 'Current Period';
        $('unlockModalReason').textContent = info.reason || '';
        $('unlockReviewModal').classList.add('open');
    }

    function closeUnlockReviewModal() {
        $('unlockReviewModal')?.classList.remove('open');
        activeUnlockSubmissionId = null;
    }

    async function submitUnlockDecision(decision) {
        if (!activeUnlockSubmissionId) return;
        const btnApprove = $('btnApproveUnlock');
        const btnReject = $('btnRejectUnlock');
        btnApprove.disabled = true;
        btnReject.disabled = true;

        try {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const res = await fetch("{{ route('hr.submission.unlock') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({
                    submission_id: activeUnlockSubmissionId,
                    decision: decision
                })
            });

            const data = await res.json();
            if (!res.ok || data.status !== 'success') {
                throw new Error(data.message || 'Failed to process decision');
            }

            closeUnlockReviewModal();
            showAiToast(data.message);
            setTimeout(() => window.location.reload(), 800);
        } catch (err) {
            showAiToast(err.message || 'Action failed.', true);
            btnApprove.disabled = false;
            btnReject.disabled = false;
        }
    }

    function renderCharts(data) {
        if (data.kpiTrend && data.kpiTrend.length === 4) {
            const xs = [20, 140, 260, 380];
            const pts = data.kpiTrend.map((v, i) => ({
                i, v, x: xs[i],
                y: 160 - (Math.min(Math.max(v, 0), 100) / 100 * 160)
            }));
            const line = pts.map(p => `${p.x},${p.y}`).join(' ');

            if ($('trendPolyline')) $('trendPolyline').setAttribute('points', line);
            if ($('trendArea')) $('trendArea').setAttribute('d', `M${pts[0].x},160 L${line.replace(/ /g, ' L')} L${pts[3].x},160 Z`);
            if ($('trendDots')) {
                $('trendDots').innerHTML = pts.map(p => `
                    <span class="plot-dot" tabindex="0" style="left:${p.x / 4}%;top:${(p.y / 160) * 100}%;--i:${p.i}"
                          data-tip="Q${p.i + 1}: ${p.v}%" aria-label="Q${p.i + 1}: ${p.v} percent"></span>`).join('');
            }
        }

        const box = $('departmentBarsContainer');
        if (box && data.departmentScores && data.departmentScores.length) {
            box.innerHTML = data.departmentScores.map((d, i) => `
                <div class="bar-row">
                    <strong title="${esc(d.name)}">${esc(d.name)}</strong>
                    <div class="bar" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="${d.score}">
                        <div class="bar-fill" style="--w:${d.score}%;--d:${300 + i * 90}ms"></div>
                    </div>
                    <b>${d.score}%</b>
                </div>`).join('');
        }
    }

    let aiInsights = [];
    let currentSlide = 0, aiTimer = null, aiPaused = prefersReduced, aiHover = false;

    function renderAISlide(index) {
        const card = $('aiCardContent');
        if (!card || !aiInsights || aiInsights.length === 0) return;
        const item = aiInsights[index];
        card.style.opacity = '0';
        card.style.transform = 'translateY(6px)';
        setTimeout(() => {
            card.innerHTML = `
                <span class="ai-tag">${esc(item.tag ?? 'AI Insight')}</span>
                <div class="ai-title">${esc(item.title ?? '')}</div>
                <div class="ai-desc">${esc(item.desc ?? '')}</div>
                <div class="ai-stat">${esc(item.stat ?? '')}</div>`;
            if ($('aiDots')) {
                $('aiDots').innerHTML = aiInsights.map((_, i) =>
                    `<button type="button" class="${i === index ? 'active' : ''}" onclick="goToAISlide(${i})"></button>`).join('');
            }
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, prefersReduced ? 0 : 150);
    }

    function nextAISlide() { if (aiInsights.length) { currentSlide = (currentSlide + 1) % aiInsights.length; renderAISlide(currentSlide); } }
    function prevAISlide() { if (aiInsights.length) { currentSlide = (currentSlide - 1 + aiInsights.length) % aiInsights.length; renderAISlide(currentSlide); } }
    function goToAISlide(i) { currentSlide = i; renderAISlide(i); }

    function syncAIAutoplay() {
        clearInterval(aiTimer);
        if (!aiPaused && !aiHover && aiInsights.length > 0) aiTimer = setInterval(nextAISlide, 6000);
    }

    async function refreshAiAnalytics() {
        const form = $('aiRefreshForm');
        const btn = $('aiRefreshBtn');
        const iconEl = $('aiRefreshIcon');
        const card = $('aiCardContent');
        const badge = $('aiStatusBadge');
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        if (!form || !btn || btn.disabled) return;

        btn.disabled = true;
        btn.style.opacity = '0.65';
        if (iconEl) iconEl.style.animation = 'spin 0.85s linear infinite';
        clearInterval(aiTimer);

        if (card) {
            card.innerHTML = `
                <span class="ai-tag">ANALYZING DATA</span>
                <div class="ai-title">Regenerating AI Insights...</div>
                <div class="ai-desc">Analyzing latest department KPI & submission records.</div>`;
        }

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                cache: 'no-store',
                body: new FormData(form),
                headers: {
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json, text/html'
                }
            });

            if (!res.ok) throw new Error('Failed to refresh AI insights');

            const contentType = res.headers.get('content-type') || '';
            let latestInsights = null;

            if (contentType.includes('application/json')) {
                const data = await res.json();
                if (Array.isArray(data.aiInsights) && data.aiInsights.length > 0) {
                    latestInsights = data.aiInsights;
                }
                if (badge && data.aiSource) {
                    badge.textContent = data.aiSource === 'gemini-ai' ? 'Gemini AI Live' : 'Smart Insights';
                }
            } else {
                const html = await res.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const payloadEl = doc.getElementById('aiInsightsPayload');
                const newBadge = doc.getElementById('aiStatusBadge');

                if (payloadEl && payloadEl.textContent.trim()) {
                    const parsed = JSON.parse(payloadEl.textContent);
                    if (Array.isArray(parsed) && parsed.length > 0) {
                        latestInsights = parsed;
                    }
                }
                if (newBadge && badge) {
                    badge.textContent = newBadge.textContent.trim();
                }
            }

            if (latestInsights) {
                aiInsights.splice(0, aiInsights.length, ...latestInsights);
            }

            currentSlide = 0;
            renderAISlide(0);
            showAiToast('AI Analytics updated with latest records.');
        } catch (err) {
            console.error('AI Refresh Error:', err);
            renderAISlide(currentSlide);
            showAiToast('Failed to refresh AI Analytics.', true);
        } finally {
            btn.disabled = false;
            btn.style.opacity = '1';
            if (iconEl) iconEl.style.animation = '';
            syncAIAutoplay();
        }
    }

    async function filterBadgeRanking(dept) {
        const selectEl = $('departmentSelect');
        const listEl = $('badgeList');
        if (!selectEl || !listEl) return;

        const url = new URL(window.location.href);
        url.searchParams.set('dept_filter', dept);

        selectEl.disabled = true;
        listEl.style.opacity = '0.45';
        listEl.style.transition = 'opacity 180ms ease';

        try {
            const res = await fetch(url.toString(), {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json, text/html'
                }
            });

            if (!res.ok) throw new Error('Failed to load badge rankings');

            const html = await res.text();
            const doc = new DOMParser().parseFromString(html, 'text/html');
            const newList = doc.getElementById('badgeList');
            if (newList) {
                listEl.innerHTML = newList.innerHTML;
            }

            window.history.replaceState({}, '', url.toString());
        } catch (err) {
            console.error('Badge Filter Error:', err);
        } finally {
            selectEl.disabled = false;
            listEl.style.opacity = '1';
        }
    }

    function showAiToast(message, isError = false) {
        const region = $('toastRegion');
        if (!region) return;
        const toast = document.createElement('div');
        toast.className = `toast ${isError ? 'error' : ''}`;
        toast.innerHTML = `${icon(isError ? 'alert' : 'check')}<span>${esc(message)}</span>`;
        region.appendChild(toast);
        setTimeout(() => {
            toast.classList.add('out');
            setTimeout(() => toast.remove(), 220);
        }, 2600);
    }

    @php
        $chartTrendData = $kpiTrend ?? [20, 45, 60, 75];
        $chartDeptScores = collect($departmentsPerformance ?? [])->map(fn($dept) => [
            'name'  => strtoupper($dept->department_name),
            'score' => (float) $dept->avg_kpi,
        ])->values();
        $chartAiInsights = $aiInsights ?? [
            ['tag' => 'AI Recommendation', 'title' => 'Top Performance', 'desc' => 'Department performance metrics updated.', 'stat' => 'Optimal']
        ];
    @endphp

    document.addEventListener('DOMContentLoaded', () => {
        const liveDatabaseChartData = {
            kpiTrend: @json($chartTrendData),
            departmentScores: @json($chartDeptScores)
        };

        aiInsights = @json($chartAiInsights);
        renderCharts(liveDatabaseChartData);
        if (aiInsights.length > 0) renderAISlide(0);

        const urlParams = new URLSearchParams(window.location.search);
        const targetUnlockId = urlParams.get('unlock_id');
        if (targetUnlockId) {
            const targetBtn = document.querySelector(`[data-unlock-id="${targetUnlockId}"]`);
            if (targetBtn) {
                targetBtn.click();
                urlParams.delete('unlock_id');
                const cleanUrl = window.location.pathname + (urlParams.toString() ? '?' + urlParams.toString() : '');
                window.history.replaceState({}, '', cleanUrl);
            }
        }

        const aiSection = document.querySelector('.ai-section');
        if (aiSection) {
            aiSection.addEventListener('mouseenter', () => { aiHover = true; syncAIAutoplay(); });
            aiSection.addEventListener('mouseleave', () => { aiHover = false; syncAIAutoplay(); });
        }
        const aiToggleBtn = $('aiToggle');
        if (aiToggleBtn) {
            aiToggleBtn.addEventListener('click', () => {
                aiPaused = !aiPaused;
                syncAIAutoplay();
                const iconUse = aiToggleBtn.querySelector('use');
                if (iconUse) iconUse.setAttribute('href', aiPaused ? '#i-play' : '#i-pause');
                aiToggleBtn.setAttribute('aria-label', aiPaused ? 'Play AI insights' : 'Pause AI insights');
            });
        }
        syncAIAutoplay();

        const syncStatusEl = $('syncStatus');
        const syncBtn = $('syncBtn');
        const syncText = $('syncText');
        let lastSyncedAt = Date.now();
        let isSyncing = false;

        function formatSyncAge(ts) {
            const diffSec = Math.floor((Date.now() - ts) / 1000);
            if (diffSec < 10) return 'Synced just now';
            if (diffSec < 60) return `Synced ${diffSec}s ago`;
            const diffMin = Math.floor(diffSec / 60);
            if (diffMin < 60) return `Synced ${diffMin}m ago`;
            return `Synced ${Math.floor(diffMin / 60)}h ago`;
        }

        setInterval(() => {
            if (!isSyncing && syncText && !syncStatusEl?.classList.contains('error')) {
                syncText.textContent = formatSyncAge(lastSyncedAt);
            }
        }, 30000);

        async function syncDashboardData() {
            if (isSyncing) return;
            isSyncing = true;

            if (syncStatusEl) {
                syncStatusEl.classList.remove('error');
                syncStatusEl.classList.add('loading');
            }
            if (syncBtn) syncBtn.disabled = true;
            if (syncText) syncText.textContent = 'Syncing...';

            try {
                const url = new URL(window.location.href);
                const deptSelect = $('departmentSelect');
                if (deptSelect && deptSelect.value) {
                    url.searchParams.set('dept_filter', deptSelect.value);
                }

                const res = await fetch(url.toString(), {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html'
                    }
                });

                if (!res.ok) throw new Error('Sync request failed');

                const html = await res.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');

                ['avgKpiVal', 'avgKpiTrendText', 'overloadVal', 'overloadSubText', 'targetVal', 'targetProgressText'].forEach(id => {
                    const currentEl = $(id);
                    const freshEl = doc.getElementById(id);
                    if (currentEl && freshEl) currentEl.textContent = freshEl.textContent.trim();
                });

                ['avgKpiTrend', 'overloadCard', 'overloadSubText'].forEach(id => {
                    const currentEl = $(id);
                    const freshEl = doc.getElementById(id);
                    if (currentEl && freshEl) {
                        currentEl.className = freshEl.className;
                        if (id === 'avgKpiTrend') currentEl.innerHTML = freshEl.innerHTML;
                    }
                });

                const freshMain = doc.getElementById('main');
                if (freshMain && freshMain.dataset.syncPayload) {
                    const payload = JSON.parse(freshMain.dataset.syncPayload);
                    renderCharts({
                        kpiTrend: payload.kpiTrend,
                        departmentScores: payload.departmentScores
                    });
                    if (Array.isArray(payload.aiInsights) && payload.aiInsights.length > 0) {
                        aiInsights = payload.aiInsights;
                        currentSlide = 0;
                        renderAISlide(0);
                    }
                    if (Array.isArray(payload.overloadedDepartments)) {
                        overloadedDepartments = payload.overloadedDepartments;
                    }
                }

                const freshPerfBody = doc.getElementById('performanceTableBody');
                if ($('performanceTableBody') && freshPerfBody) {
                    $('performanceTableBody').innerHTML = freshPerfBody.innerHTML;
                }

                lastSyncedAt = Date.now();
                if (syncStatusEl) syncStatusEl.classList.remove('loading', 'error');
                if (syncText) syncText.textContent = 'Synced just now';
                showAiToast('Dashboard data synced.');
            } catch (err) {
                console.error('Dashboard Sync Error:', err);
                if (syncStatusEl) {
                    syncStatusEl.classList.remove('loading');
                    syncStatusEl.classList.add('error');
                }
                if (syncText) syncText.textContent = 'Sync failed';
                showAiToast('Failed to sync dashboard data.', true);
            } finally {
                isSyncing = false;
                if (syncBtn) syncBtn.disabled = false;
            }
        }

        if (syncBtn) syncBtn.addEventListener('click', syncDashboardData);
    });

    let overloadedDepartments = @json($overloadedDepartments ?? []);
    let activeReminderWorkerId = null;
    let activeReminderDept = '';
    let activeReminderMode = 'default';
    let reminderVariation = 1;
    let returnToOverloadModal = false;

    function renderOverloadDeptGroups() {
        const body = document.getElementById('overloadModalBody');
        const countEl = document.getElementById('overloadModalCount');
        if (!body) return;

        const totalStaff = overloadedDepartments.reduce((sum, g) => sum + (g.staff?.length || 0), 0);
        if (countEl) countEl.textContent = totalStaff;

        if (!overloadedDepartments.length || totalStaff === 0) {
            body.innerHTML = `
                <div style="text-align:center; padding:32px 16px; color:#64748b;">
                    <p style="font-weight:700; color:#16a34a; margin-bottom:4px;">All Clear!</p>
                    <small>No staff members are currently below the 75% KPI threshold.</small>
                </div>`;
            return;
        }

        body.innerHTML = overloadedDepartments.map(group => {
            const staffRowsHtml = (group.staff || []).map(staff => {
                const score = Number(staff.kpi_score ?? 0).toFixed(1);
                const tasks = Number(staff.unfinished_tasks ?? 0);
                const avatar = staff.profile_photo
                    ? `<img src="${esc(staff.profile_photo)}" alt="${esc(staff.full_name)}"
                            onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                       <svg class="icon" aria-hidden="true" style="display:none;"><use href="#i-user"/></svg>`
                    : `<svg class="icon" aria-hidden="true"><use href="#i-user"/></svg>`;

                return `
                    <div class="overload-staff-row">
                        <div class="overload-staff-left">
                            <div class="overload-avatar">${avatar}</div>
                            <div>
                                <div class="overload-name">${esc(staff.full_name)}</div>
                                <div class="overload-meta">
                                    <span>ID: ${esc(staff.worker_id)}</span>
                                    <span>&bull; ${tasks} pending ${tasks === 1 ? 'task' : 'tasks'}</span>
                                    <span class="overload-issue-pill">${esc(staff.issue_tag || 'KPI Below 75%')}</span>
                                </div>
                            </div>
                        </div>
                        <span class="overload-score-pill">${score}% KPI</span>
                    </div>`;
            }).join('');

            const leaderEmailText = group.leader_email ? ` &bull; ${esc(group.leader_email)}` : '';

            return `
                <div class="overload-dept-group">
                    <div class="overload-dept-header">
                        <div>
                            <div class="overload-dept-title">
                                <span>${esc(group.department)}</span>
                                <span class="overload-dept-count">${group.staff_count} Staff</span>
                            </div>
                            <div class="overload-leader-sub">
                                Leader: <strong>${esc(group.leader_name)}</strong>${leaderEmailText}
                            </div>
                        </div>
                        <button type="button" class="ai-remind-btn"
                                onclick="openDeptOverloadEmail('${esc(group.department)}')">
                            <svg class="icon" style="width:14px;height:14px;" aria-hidden="true"><use href="#i-sparkles"/></svg>
                            AI Email Leader
                        </button>
                    </div>
                    <div class="overload-dept-staff-list">
                        ${staffRowsHtml}
                    </div>
                </div>`;
        }).join('');
    }

    function openOverloadModal() {
        renderOverloadDeptGroups();
        document.getElementById('overloadStaffModal')?.classList.add('open');
    }

    function closeOverloadModal() {
        document.getElementById('overloadStaffModal')?.classList.remove('open');
    }

    function openDeptOverloadEmail(deptName) {
        returnToOverloadModal = true;
        closeOverloadModal();
        activeReminderMode = 'department_overload';
        activeReminderWorkerId = null;
        activeReminderDept = deptName;
        reminderVariation = 1;
        document.getElementById('aiModalDept').textContent = `${deptName} — Overload Report`;
        document.getElementById('aiReminderModal').classList.add('open');
        fetchAiDraft();
    }

    function openAiReminderModal(workerId, deptName) {
        returnToOverloadModal = false;
        activeReminderMode = 'default';
        activeReminderWorkerId = workerId;
        activeReminderDept = deptName;
        reminderVariation = 1;
        document.getElementById('aiModalDept').textContent = deptName;
        document.getElementById('aiReminderModal').classList.add('open');
        fetchAiDraft();
    }

    function closeAiReminderModal() {
        document.getElementById('aiReminderModal').classList.remove('open');
        if (returnToOverloadModal) {
            returnToOverloadModal = false;
            openOverloadModal();
        }
    }

    function regenerateCurrentDraft() {
        reminderVariation++;
        fetchAiDraft();
    }

    async function fetchAiDraft() {
        const loading = document.getElementById('aiModalLoading');
        const form = document.getElementById('aiModalForm');
        const regenBtn = document.getElementById('aiRegenerateBtn');

        loading.style.display = 'block';
        form.style.display = 'none';
        regenBtn.disabled = true;
        regenBtn.textContent = 'Generating...';

        const payload = activeReminderMode === 'department_overload'
            ? { mode: 'department_overload', department: activeReminderDept, variation: reminderVariation }
            : { mode: 'default', worker_id: activeReminderWorkerId, variation: reminderVariation };

        try {
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const res = await fetch("{{ route('hr.ai.reminder') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify(payload)
            });

            const data = await res.json();
            if (data.status === 'success' && data.draft) {
                document.getElementById('aiDraftRecipientName').textContent = `${data.draft.recipient_name} (${data.draft.recipient_role})`;
                document.getElementById('aiDraftTo').value = data.draft.recipient_email || '';
                document.getElementById('aiDraftSubject').value = data.draft.subject || '';
                document.getElementById('aiDraftBody').value = data.draft.body || '';
            }
        } catch (err) {
            console.error('AI Draft Error:', err);
        } finally {
            loading.style.display = 'none';
            form.style.display = 'flex';
            regenBtn.disabled = false;
            regenBtn.textContent = 'Regenerate';
        }
    }

    function copyAiDraft() {
        const subject = document.getElementById('aiDraftSubject').value;
        const body = document.getElementById('aiDraftBody').value;
        navigator.clipboard.writeText(`Subject: ${subject}\n\n${body}`);
        const btn = document.getElementById('aiCopyBtn');
        btn.textContent = 'Copied!';
        setTimeout(() => { btn.textContent = 'Copy Draft'; }, 2000);
    }

    function openMailClient() {
        const to = encodeURIComponent(document.getElementById('aiDraftTo').value);
        const subject = encodeURIComponent(document.getElementById('aiDraftSubject').value);
        const body = encodeURIComponent(document.getElementById('aiDraftBody').value);
        window.location.href = `mailto:${to}?subject=${subject}&body=${body}`;
    }

    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        const unlockModal = document.getElementById('unlockReviewModal');
        const aiModal = document.getElementById('aiReminderModal');
        const overloadModal = document.getElementById('overloadStaffModal');
        if (unlockModal && unlockModal.classList.contains('open')) closeUnlockReviewModal();
        else if (aiModal && aiModal.classList.contains('open')) closeAiReminderModal();
        else if (overloadModal && overloadModal.classList.contains('open')) closeOverloadModal();
    });

    const aiCardEl = document.getElementById('aiCardContent');
    if (aiCardEl) {
        const applyAiTooltips = () => {
            aiCardEl.querySelectorAll('h3, h4, p, div, span').forEach(el => {
                if (el.children.length === 0 && el.textContent.trim().length > 0) {
                    el.title = el.textContent.trim();
                }
            });
        };
        applyAiTooltips();
        new MutationObserver(applyAiTooltips).observe(aiCardEl, { childList: true, subtree: true });
    }
</script>
@endpush