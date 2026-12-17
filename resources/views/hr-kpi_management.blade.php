@extends('layouts.app')

@section('title', 'HR KPI Management - E-KPI System')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/hr/kpi-management.css') }}">
@endpush

@push('svg_symbols')
    <symbol id="i-sliders" viewBox="0 0 24 24"><path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/></symbol>
    <symbol id="i-trophy" viewBox="0 0 24 24"><path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6M18 9h1.5a2.5 2.5 0 0 0 0-5H18M4 22h16M10 14.7V17c0 .6-.5 1-1 1.2-1.2.6-2 2-2 3.8M14 14.7V17c0 .6.5 1 1 1.2 1.2.6 2 2 2 3.8"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2z"/></symbol>
    <symbol id="i-building" viewBox="0 0 24 24"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4M8 6h.01M12 6h.01M16 6h.01M8 10h.01M12 10h.01M16 10h.01M8 14h.01M12 14h.01M16 14h.01"/></symbol>
    <symbol id="i-alert-circle" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></symbol>
    <symbol id="i-crown" viewBox="0 0 24 24"><path d="M11.6 3.3a.5.5 0 0 1 .8 0l3 5.6a1 1 0 0 0 1.5.3l4.3-3.7a.5.5 0 0 1 .8.5l-2.8 10.2a1 1 0 0 1-1 .7H5.8a1 1 0 0 1-1-.7L2 6a.5.5 0 0 1 .8-.5l4.3 3.7a1 1 0 0 0 1.5-.3z"/><path d="M5 21h14"/></symbol>
    <symbol id="i-medal" viewBox="0 0 24 24"><path d="M7.2 15 2.7 7.1a2 2 0 0 1 .1-2.2L4.4 2.8A2 2 0 0 1 6 2h12a2 2 0 0 1 1.6.8l1.6 2.1a2 2 0 0 1 .1 2.2L16.8 15"/><path d="M11 12 5.1 2.2M13 12l5.9-9.8M8 7h8"/><circle cx="12" cy="17" r="5"/></symbol>
    <symbol id="i-award" viewBox="0 0 24 24"><circle cx="12" cy="8" r="7"/><path d="M8.2 13.9 7 22l5-3 5 3-1.2-8.1"/></symbol>
    <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
    <symbol id="i-trash" viewBox="0 0 24 24"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></symbol>
    <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></symbol>
    <symbol id="i-edit" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></symbol>
    <symbol id="i-clipboard" viewBox="0 0 24 24"><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M9 12h6M9 16h6"/></symbol>
@endpush

@section('content')
    @php
        $componentList = ($components ?? collect())->isNotEmpty()
            ? $components
            : collect([
                (object)['component_id' => 1, 'component_code' => 'TASKS', 'component_name' => 'Tasks / E-Tracker', 'weightage' => $setting->tasks_weightage ?? 40, 'is_system' => true],
                (object)['component_id' => 2, 'component_code' => 'ATTENDANCE', 'component_name' => 'Attendance', 'weightage' => $setting->attendance_weightage ?? 20, 'is_system' => true],
                (object)['component_id' => 3, 'component_code' => 'LEADER', 'component_name' => 'Leader Rating', 'weightage' => $setting->leader_weightage ?? 40, 'is_system' => true],
            ]);
        $initialTotalWeight = (int) round($componentList->sum('weightage'));
        $segmentColors = ['#dc2626', '#0284c7', '#16a34a', '#d97706', '#7c3aed', '#0d9488'];
        $activeQuarter = $selectedQuarter ?? 'Q3';
        $activeYear = $evalYear ?? date('Y');
        $benchmarkPts = (int) ($setting->monthly_task_benchmark ?? 8);
        $staffCollection = collect($staffTaskList ?? []);
        $deptCounts = $staffCollection->groupBy(fn($s) => strtolower(trim($s['department'] ?? '')))->map->count();
        $allDepartments = collect($departments ?? [])
            ->pluck('department_name')
            ->merge($staffCollection->pluck('department'))
            ->filter()
            ->unique(fn($d) => strtolower(trim($d)))
            ->values();
    @endphp

    <main class="main-container" id="main">

        {{-- TOP PAGE HEADER & INLINE SUMMARY --}}
        <header class="kpi-page-header reveal" style="--i:1">
            <div class="kpi-page-title-group">
                <span class="kpi-eyebrow">HR KPI Management</span>
                <h1 class="kpi-page-title">KPI Formula, Targets &amp; Workload</h1>
                <p class="kpi-page-subtitle">Switch between tabs below to manage scoring formulas, quarterly department targets, or staff task workloads.</p>
            </div>

            <div class="kpi-summary-bar">
                <div class="summary-chip">
                    <span class="chip-dot {{ $initialTotalWeight === 100 ? 'ok' : '' }}" id="hdrWeightDot"></span>
                    <span>Weightage:</span>
                    <strong id="hdrWeightVal">{{ $initialTotalWeight }}%</strong>
                </div>
                <div class="summary-chip">
                    <span>Benchmark:</span>
                    <strong>{{ $benchmarkPts }} pts</strong>
                </div>
                <div class="summary-chip">
                    <span>Quarter:</span>
                    <strong>{{ $activeQuarter }} {{ $activeYear }}</strong>
                </div>
            </div>
        </header>

        {{-- SESSION ALERTS --}}
        @if(session('success'))
            <div class="kpi-alert success reveal" style="--i:1" role="status">
                <svg class="icon" aria-hidden="true"><use href="#i-check"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="kpi-alert error reveal" style="--i:1" role="alert">
                <svg class="icon" aria-hidden="true"><use href="#i-alert-circle"/></svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        {{-- 3-TAB NAVIGATION BAR (NO LONG SCROLL) --}}
        <nav class="kpi-tabs-bar reveal" style="--i:2" aria-label="KPI Management Sections">
            <button type="button" class="kpi-tab-btn active" data-tab="tabFormula" onclick="switchKpiTab('tabFormula')">
                <span class="tab-num">1</span>
                <span>Formula &amp; Badges</span>
            </button>
            <button type="button" class="kpi-tab-btn" data-tab="tabTargets" onclick="switchKpiTab('tabTargets')">
                <span class="tab-num">2</span>
                <span>Targets &amp; Deadlines</span>
            </button>
            <button type="button" class="kpi-tab-btn" data-tab="tabWorkload" onclick="switchKpiTab('tabWorkload')">
                <span class="tab-num">3</span>
                <span>Monthly Workload ({{ $staffCollection->count() }})</span>
            </button>
        </nav>

        {{-- ==================================================================
             TAB 1: WEIGHTAGE FORMULA & BADGE THRESHOLDS
             ================================================================== --}}
        <div class="kpi-tab-panel active" id="tabFormula">

            {{-- 1A. KPI WEIGHTAGE FORMULA --}}
            <section class="kpi-section" aria-labelledby="secFormulaTitle">
                <div class="kpi-section-head">
                    <div>
                        <h2 class="kpi-section-title" id="secFormulaTitle">
                            <svg class="icon" aria-hidden="true"><use href="#i-sliders"/></svg>
                            KPI Weightage Formula &amp; Workload Benchmark
                        </h2>
                        <p class="kpi-section-desc">Set percentage weights for each evaluation component (must equal 100%) and define the monthly task point benchmark.</p>
                    </div>
                </div>

                <div class="kpi-section-body">
                    <form id="formulaForm" action="{{ route('hr.updateFormula') }}" method="POST">
                        @csrf

                        <div class="formula-dist-bar" aria-hidden="true">
                            @foreach($componentList as $idx => $comp)
                                @php $segColor = $segmentColors[$idx % count($segmentColors)]; @endphp
                                <div class="formula-dist-seg"
                                     id="segComp{{ $comp->component_id }}"
                                     style="width: {{ max(0, min(100, (int) $comp->weightage)) }}%; background: {{ $segColor }};"></div>
                            @endforeach
                        </div>

                        <div class="formula-list">
                            @foreach($componentList as $idx => $comp)
                                @php $dotColor = $segmentColors[$idx % count($segmentColors)]; @endphp
                                <div class="formula-row">
                                    <div class="formula-name-wrap">
                                        <span class="formula-dot" style="background: {{ $dotColor }};" aria-hidden="true"></span>
                                        <span class="formula-name" id="lblComp{{ $comp->component_id }}" title="{{ $comp->component_name }}">
                                            {{ $comp->component_name }}
                                        </span>
                                        @if(empty($comp->is_system))
                                            <span class="custom-pill">CUSTOM</span>
                                        @endif
                                    </div>

                                    <input type="range"
                                        class="formula-slider"
                                        id="rangeComp{{ $comp->component_id }}"
                                        min="0" max="100" step="1"
                                        value="{{ (int) $comp->weightage }}"
                                        data-color="{{ $dotColor }}"
                                        style="--slider-color: {{ $dotColor }}; --slider-pct: {{ max(0, min(100, (int) $comp->weightage)) }}%;"
                                        aria-labelledby="lblComp{{ $comp->component_id }}"
                                        oninput="syncFormulaWeight({{ $comp->component_id }}, this.value)">

                                    <div class="formula-right-controls">
                                        <label class="pct-input-box" aria-label="{{ $comp->component_name }} percentage">
                                            <input type="number"
                                                   name="weights[{{ $comp->component_id }}]"
                                                   id="inputComp{{ $comp->component_id }}"
                                                   min="0" max="100" step="1"
                                                   value="{{ (int) $comp->weightage }}"
                                                   oninput="syncFormulaWeight({{ $comp->component_id }}, this.value)">
                                            <span>%</span>
                                        </label>

                                        @if(empty($comp->is_system))
                                            <button type="button"
                                                    class="btn-trash"
                                                    onclick="deleteKpiComponent({{ $comp->component_id }}, '{{ addslashes($comp->component_name) }}')"
                                                    title="Remove component"
                                                    aria-label="Remove {{ $comp->component_name }}">
                                                <svg class="icon" style="width:14px;height:14px;" aria-hidden="true"><use href="#i-trash"/></svg>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="formula-action-bar">
                            <div class="inline-benchmark">
                                <label for="benchmarkInput">Monthly Benchmark:</label>
                                <input type="number"
                                       id="benchmarkInput"
                                       name="monthly_task_benchmark"
                                       min="1" max="100"
                                       value="{{ $benchmarkPts }}"
                                       class="num-input">
                                <small>pts (Easy = 1 pt, Hard = 2 pts)</small>
                            </div>

                           <div class="inline-total-submit">
                                <label class="lock-100-toggle" for="lock100Toggle" title="Auto-balance other components so total stays 100%">
                                    <input type="checkbox" id="lock100Toggle" checked onchange="toggleLock100(this.checked)">
                                    <span class="lock-100-track" aria-hidden="true"></span>
                                    <span class="lock-100-label">Lock 100%</span>
                                </label>

                                <div class="total-pill {{ $initialTotalWeight === 100 ? 'valid' : 'invalid' }}" id="totalPill">
                                    <span>Total: <strong id="totalWeight">{{ $initialTotalWeight }}%</strong></span>
                                    <span id="totalHintText">
                                        {{ $initialTotalWeight === 100 ? '• Ready' : ($initialTotalWeight < 100 ? '• ' . (100 - $initialTotalWeight) . '% left' : '• ' . ($initialTotalWeight - 100) . '% over') }}
                                    </span>
                                </div>

                                <button class="btn-primary" id="saveFormulaBtn" type="submit" {{ $initialTotalWeight === 100 ? '' : 'disabled' }}>
                                    Save Formula Rules
                                </button>
                            </div>
                        </div>
                    </form>

                    <form action="{{ route('hr.kpi.component.add') }}" method="POST" class="add-component-strip">
                        @csrf
                        <label for="newComponentName">+ Custom Component:</label>
                        <input type="text"
                               id="newComponentName"
                               name="component_name"
                               required
                               maxlength="80"
                               placeholder="e.g. Innovation & Client Feedback (syncs to Leader Rating)">
                        <input type="hidden" name="weightage" value="0">
                        <button type="submit" class="btn-secondary-solid">
                            <svg class="icon" style="width:14px;height:14px;" aria-hidden="true"><use href="#i-plus"/></svg>
                            Add Component
                        </button>
                    </form>
                </div>
            </section>

            {{-- 1B. EMPLOYEE OF THE MONTH BADGE THRESHOLDS --}}
            <section class="kpi-section" aria-labelledby="secBadgesTitle">
                <div class="kpi-section-head">
                    <div>
                        <h2 class="kpi-section-title" id="secBadgesTitle">
                            <svg class="icon" aria-hidden="true"><use href="#i-trophy"/></svg>
                            Employee of the Month Badge Thresholds
                        </h2>
                        <p class="kpi-section-desc">Set minimum KPI score cut-offs for Gold, Silver, and Bronze monthly recognition badges.</p>
                    </div>
                </div>

                <div class="kpi-section-body">
                    <form id="thresholdForm" action="{{ route('hr.updateThresholds') }}" method="POST">
                        @csrf
                        <div class="badge-inline-grid">
                            <div class="tier-card gold">
                                <div class="tier-info">
                                    <span class="tier-label"><svg class="icon" aria-hidden="true"><use href="#i-crown"/></svg> GOLD TIER</span>
                                    <span class="tier-range" id="goldRange">85% – 100%</span>
                                </div>
                                <div style="display:inline-flex; align-items:center; gap:5px;">
                                    <input type="number" name="gold_threshold" id="goldInput" value="{{ (int)($setting->gold_threshold ?? 85) }}" min="0" max="100" step="1" class="num-input" aria-label="Gold threshold">
                                    <span style="font-weight:800; color:#b45309;">%</span>
                                </div>
                            </div>

                            <div class="tier-card silver">
                                <div class="tier-info">
                                    <span class="tier-label"><svg class="icon" aria-hidden="true"><use href="#i-medal"/></svg> SILVER TIER</span>
                                    <span class="tier-range" id="silverRange">75% – 84%</span>
                                </div>
                                <div style="display:inline-flex; align-items:center; gap:5px;">
                                    <input type="number" name="silver_threshold" id="silverInput" value="{{ (int)($setting->silver_threshold ?? 75) }}" min="0" max="100" step="1" class="num-input" aria-label="Silver threshold">
                                    <span style="font-weight:800; color:#475569;">%</span>
                                </div>
                            </div>

                            <div class="tier-card bronze">
                                <div class="tier-info">
                                    <span class="tier-label"><svg class="icon" aria-hidden="true"><use href="#i-award"/></svg> BRONZE TIER</span>
                                    <span class="tier-range" id="bronzeRange">65% – 74%</span>
                                </div>
                                <div style="display:inline-flex; align-items:center; gap:5px;">
                                    <input type="number" name="bronze_threshold" id="bronzeInput" value="{{ (int)($setting->bronze_threshold ?? 65) }}" min="0" max="100" step="1" class="num-input" aria-label="Bronze threshold">
                                    <span style="font-weight:800; color:#c2410c;">%</span>
                                </div>
                            </div>
                        </div>

                        <div class="formula-action-bar" style="margin-top:16px;">
                            <span id="thresholdStatusText" style="font-size:0.8rem; font-weight:700; color:#15803d;">
                                Tier order valid (Gold &gt; Silver &gt; Bronze)
                            </span>
                            <button class="btn-primary" id="saveThresholdBtn" type="submit" style="margin-left:auto;">
                                Update Badge Thresholds
                            </button>
                        </div>
                    </form>
                </div>
            </section>

        </div>

        {{-- ==================================================================
             TAB 2: QUARTERLY DEADLINES & DEPARTMENT TARGETS
             ================================================================== --}}
        <div class="kpi-tab-panel" id="tabTargets">
            <section class="kpi-section" aria-labelledby="secTargetsTitle">
                <div class="kpi-section-head">
                    <div>
                        <h2 class="kpi-section-title" id="secTargetsTitle">
                            <svg class="icon" aria-hidden="true"><use href="#i-building"/></svg>
                            Quarterly Deadlines &amp; Department Targets ({{ $activeYear }})
                        </h2>
                        <p class="kpi-section-desc">Set submission due dates for Q1–Q4 and assign minimum KPI target scores for each department.</p>
                    </div>
                </div>

                <div class="kpi-section-body">
                    <div class="sub-block-label">A. Report Submission Deadlines (Q1 – Q4)</div>
                    @php
                        $qLabels = [
                            'Q1' => 'Jan – Mar',
                            'Q2' => 'Apr – Jun',
                            'Q3' => 'Jul – Sep',
                            'Q4' => 'Oct – Dec',
                        ];
                    @endphp
                    <div class="quarter-strip-grid">
                        @foreach(['Q1', 'Q2', 'Q3', 'Q4'] as $qCode)
                            @php
                                $isCurrentQ = $activeQuarter === $qCode;
                                $dueVal = $quarterDeadlines[$qCode] ?? now()->format('Y-m-d');
                            @endphp
                            <form action="{{ route('hr.quarter.deadline') }}" method="POST" class="quarter-box {{ $isCurrentQ ? 'active-q' : '' }}">
                                @csrf
                                <input type="hidden" name="quarter" value="{{ $qCode }}">
                                <div class="quarter-box-top">
                                    <span>{{ $qCode }} ({{ $qLabels[$qCode] }})</span>
                                    @if($isCurrentQ)
                                        <span class="active-tag">ACTIVE</span>
                                    @endif
                                </div>
                                <div class="quarter-date-row">
                                    <input type="date" name="due_date" value="{{ $dueVal }}" required aria-label="{{ $qCode }} due date">
                                    <button type="submit" class="btn-q-save">Save</button>
                                </div>
                            </form>
                        @endforeach
                    </div>

                    <div class="dept-header-bar">
                        <div class="sub-block-label" style="margin:0;">B. Department Target Scores</div>
                        <form id="quarterFilterForm" action="{{ route('hr.kpi_management') }}" method="GET" style="margin:0;">
                            <select name="quarter" id="quarterSelect" class="quarter-select" aria-label="Filter target by quarter" onchange="this.form.submit()">
                                <option value="Q1" {{ $activeQuarter == 'Q1' ? 'selected' : '' }}>Viewing: Q1 ({{ $activeYear }})</option>
                                <option value="Q2" {{ $activeQuarter == 'Q2' ? 'selected' : '' }}>Viewing: Q2 ({{ $activeYear }})</option>
                                <option value="Q3" {{ $activeQuarter == 'Q3' ? 'selected' : '' }}>Viewing: Q3 ({{ $activeYear }})</option>
                                <option value="Q4" {{ $activeQuarter == 'Q4' ? 'selected' : '' }}>Viewing: Q4 ({{ $activeYear }})</option>
                            </select>
                        </form>
                    </div>

                    <form id="targetForm" action="{{ route('hr.updateTarget') }}" method="POST">
                        @csrf
                        <input type="hidden" name="quarter" value="{{ $activeQuarter }}">
                        <div style="overflow-x:auto;">
                            <table class="clean-table">
                                <thead>
                                    <tr>
                                        <th>Department</th>
                                        <th>Target Score (%)</th>
                                        <th>Assigned By</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($departments as $dept)
                                        @php $stLower = strtolower($dept->status ?? 'assigned'); @endphp
                                        <tr>
                                            <td><strong>{{ $dept->department_name }}</strong></td>
                                            <td>
                                                <div style="display:inline-flex; align-items:center; gap:6px;">
                                                    <input type="number"
                                                           name="targets[{{ $dept->department_name }}]"
                                                           value="{{ (int)$dept->target_score }}"
                                                           min="0" max="100" step="1"
                                                           class="num-input"
                                                           aria-label="Target score for {{ $dept->department_name }}">
                                                    <span style="font-weight:700; color:var(--ekpi-text-muted);">%</span>
                                                </div>
                                            </td>
                                            <td style="color:var(--ekpi-text-muted); font-weight:600;">{{ $dept->assigned_by ?? 'HR Manager' }}</td>
                                            <td>
                                                <span class="status-pill {{ $stLower }}">
                                                    <svg class="icon" aria-hidden="true"><use href="{{ $stLower == 'assigned' ? '#i-check' : '#i-clock' }}"/></svg>
                                                    {{ $dept->status ?? 'Assigned' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" style="text-align:center; color:#94a3b8; padding:20px;">No departments found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="table-footer-action">
                            <button type="submit" class="btn-primary">Save Target Scores ({{ $activeQuarter }})</button>
                        </div>
                    </form>
                </div>
            </section>
        </div>

        {{-- ==================================================================
             TAB 3: MONTHLY TASK WORKLOAD DIRECTORY
             ================================================================== --}}
        <div class="kpi-tab-panel" id="tabWorkload">
            <section class="kpi-section" aria-labelledby="secWorkloadTitle">
                <div class="kpi-section-head">
                    <div>
                        <h2 class="kpi-section-title" id="secWorkloadTitle">
                            <svg class="icon" aria-hidden="true"><use href="#i-clipboard"/></svg>
                            Monthly Task Workload ({{ now()->format('F Y') }})
                        </h2>
                        <p class="kpi-section-desc">Tap any staff member to update their completed and remaining tasks (Easy = 1 pt, Hard = 2 pts).</p>
                    </div>
                </div>

                <div class="kpi-section-body">
                    <div class="workload-toolbar">
                        <div class="dept-filter-pills" id="deptFilterPills">
                            <button type="button" class="dept-pill-btn active" data-dept="all">
                                All ({{ $staffCollection->count() }})
                            </button>
                            @foreach($allDepartments as $deptName)
                                @php $countInDept = $deptCounts[strtolower(trim($deptName))] ?? 0; @endphp
                                <button type="button"
                                        class="dept-pill-btn {{ $countInDept === 0 ? 'empty-dept' : '' }}"
                                        data-dept="{{ strtolower(trim($deptName)) }}"
                                        data-dept-label="{{ $deptName }}">
                                    {{ $deptName }} ({{ $countInDept }})
                                </button>
                            @endforeach
                        </div>

                        <div class="search-box">
                            <svg class="icon" aria-hidden="true"><use href="#i-search"/></svg>
                            <input type="search" id="staffWorkloadSearch" placeholder="Search staff name..." aria-label="Search staff name">
                        </div>
                    </div>

                    {{-- DESKTOP TABLE VIEW --}}
                    <div class="desktop-workload-table-wrap" style="overflow-x:auto;">
                        <table class="clean-table" id="staffWorkloadTable">
                            <thead>
                                <tr>
                                    <th>Staff Member</th>
                                    <th>Task Breakdown (Done / Left)</th>
                                    <th>Points &amp; Score</th>
                                    <th style="text-align:right;">Manage</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($staffCollection as $st)
                                    <tr class="staff-row-clickable staff-filter-item"
                                        data-dept="{{ strtolower($st['department'] ?? '') }}"
                                        data-search="{{ strtolower(($st['full_name'] ?? '') . ' ' . ($st['department'] ?? '')) }}"
                                        onclick='openWorkloadModal(@json($st))'>
                                        <td>
                                            <strong style="display:block; line-height:1.3;">{{ $st['full_name'] }}</strong>
                                            <small style="color:var(--ekpi-text-muted); font-weight:600;">{{ $st['department'] }}</small>
                                        </td>
                                        <td>
                                            <div class="task-summary-badges">
                                                <span class="mini-stat-chip easy">Easy: {{ $st['easy_done'] }} / {{ $st['easy_pending'] }}</span>
                                                <span class="mini-stat-chip hard">Hard: {{ $st['hard_done'] }} / {{ $st['hard_pending'] }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <strong>{{ $st['done_points'] }}/{{ $st['assigned_points'] }} pts</strong>
                                            <span style="color:var(--ekpi-brand); font-weight:800; margin-left:4px;">({{ number_format($st['score'], 1) }}%)</span>
                                            @if(!empty($st['is_overloaded']))
                                                <span class="pill-overload">OVERLOAD +{{ $st['overload_bonus'] }}%</span>
                                            @endif
                                        </td>
                                        <td style="text-align:right;" onclick="event.stopPropagation();">
                                            <button type="button"
                                                    class="btn-outline-edit"
                                                    onclick='openWorkloadModal(@json($st))'>
                                                <svg class="icon" style="width:14px;height:14px;" aria-hidden="true"><use href="#i-edit"/></svg>
                                                Edit
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" style="text-align:center; color:#94a3b8; padding:24px;">No staff records found for this month.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- MOBILE COMPACT CARD VIEW (CLEAN & READABLE) --}}
                    <div class="mobile-staff-list" id="mobileStaffList">
                        @forelse($staffCollection as $st)
                            <button type="button"
                                    class="mobile-staff-card staff-filter-item"
                                    data-dept="{{ strtolower($st['department'] ?? '') }}"
                                    data-search="{{ strtolower(($st['full_name'] ?? '') . ' ' . ($st['department'] ?? '')) }}"
                                    onclick='openWorkloadModal(@json($st))'>
                                <div class="mobile-staff-info">
                                    <span class="mobile-staff-name">{{ $st['full_name'] }}</span>
                                    <div class="mobile-staff-meta">
                                        <span>{{ $st['department'] }}</span>
                                        <span>•</span>
                                        <span style="color:#15803d; font-weight:700;">E: {{ $st['easy_done'] }}/{{ $st['easy_pending'] }}</span>
                                        <span style="color:#1d4ed8; font-weight:700;">H: {{ $st['hard_done'] }}/{{ $st['hard_pending'] }}</span>
                                    </div>
                                </div>
                                <div class="mobile-staff-right">
                                    <span class="mobile-staff-score">{{ number_format($st['score'], 1) }}%</span>
                                    <span class="mobile-staff-pts">{{ $st['done_points'] }}/{{ $st['assigned_points'] }} pts</span>
                                </div>
                            </button>
                        @empty
                            <p style="text-align:center; color:#94a3b8; padding:20px;">No staff records found for this month.</p>
                        @endforelse
                    </div>
                    <div id="workloadEmptyState" style="display:none; text-align:center; padding:32px 16px; border:1.5px dashed var(--ekpi-border-strong, #cbd5e1); border-radius:12px; background:var(--ekpi-subtle, #f8fafc); margin-top:8px;">
                        <strong id="workloadEmptyTitle" style="display:block; font-size:0.92rem; color:var(--ekpi-text, #0f172a); margin-bottom:4px;">
                            No staff members found
                        </strong>
                        <span id="workloadEmptyDesc" style="font-size:0.8rem; color:var(--ekpi-text-muted, #64748b);">
                            There are currently no staff assigned to this department.
                        </span>
                    </div>
                </div>
            </section>
        </div>

    </main>

    {{-- ANIMATED WORKLOAD EDITOR MODAL / MOBILE BOTTOM SHEET --}}
    <div class="wk-modal-backdrop" id="workloadModalBackdrop" aria-hidden="true">
        <div class="wk-modal-card" role="dialog" aria-modal="true" aria-labelledby="wkModalName">
            <div class="wk-modal-head">
                <div>
                    <h3 id="wkModalName">Staff Name</h3>
                    <p id="wkModalDept">Department</p>
                </div>
                <button type="button" class="wk-modal-close" onclick="closeWorkloadModal()" aria-label="Close modal">&times;</button>
            </div>

            <form action="{{ route('hr.updateStaffTasks') }}" method="POST" class="wk-modal-body">
                @csrf
                <input type="hidden" name="worker_id" id="wkWorkerId">

                <div class="wk-stepper-grid">
                    <div class="wk-stepper-box">
                        <div class="wk-stepper-label">
                            <span>Easy Done</span>
                            <span style="color:#16a34a;">1 pt</span>
                        </div>
                        <div class="wk-stepper-ctrl">
                            <button type="button" class="wk-step-btn" onclick="stepWkInput('wkEasyDone', -1)" aria-label="Decrease Easy Done">−</button>
                            <input type="number" name="easy_done" id="wkEasyDone" min="0" max="100" value="0" class="wk-step-input" oninput="recalcWorkloadModal()">
                            <button type="button" class="wk-step-btn" onclick="stepWkInput('wkEasyDone', 1)" aria-label="Increase Easy Done">+</button>
                        </div>
                    </div>

                    <div class="wk-stepper-box">
                        <div class="wk-stepper-label">
                            <span>Easy Left</span>
                            <span>Remaining</span>
                        </div>
                        <div class="wk-stepper-ctrl">
                            <button type="button" class="wk-step-btn" onclick="stepWkInput('wkEasyPending', -1)" aria-label="Decrease Easy Left">−</button>
                            <input type="number" name="easy_pending" id="wkEasyPending" min="0" max="100" value="0" class="wk-step-input" oninput="recalcWorkloadModal()">
                            <button type="button" class="wk-step-btn" onclick="stepWkInput('wkEasyPending', 1)" aria-label="Increase Easy Left">+</button>
                        </div>
                    </div>

                    <div class="wk-stepper-box">
                        <div class="wk-stepper-label">
                            <span>Hard Done</span>
                            <span style="color:#0284c7;">2 pts</span>
                        </div>
                        <div class="wk-stepper-ctrl">
                            <button type="button" class="wk-step-btn" onclick="stepWkInput('wkHardDone', -1)" aria-label="Decrease Hard Done">−</button>
                            <input type="number" name="hard_done" id="wkHardDone" min="0" max="100" value="0" class="wk-step-input" oninput="recalcWorkloadModal()">
                            <button type="button" class="wk-step-btn" onclick="stepWkInput('wkHardDone', 1)" aria-label="Increase Hard Done">+</button>
                        </div>
                    </div>

                    <div class="wk-stepper-box">
                        <div class="wk-stepper-label">
                            <span>Hard Left</span>
                            <span>Remaining</span>
                        </div>
                        <div class="wk-stepper-ctrl">
                            <button type="button" class="wk-step-btn" onclick="stepWkInput('wkHardPending', -1)" aria-label="Decrease Hard Left">−</button>
                            <input type="number" name="hard_pending" id="wkHardPending" min="0" max="100" value="0" class="wk-step-input" oninput="recalcWorkloadModal()">
                            <button type="button" class="wk-step-btn" onclick="stepWkInput('wkHardPending', 1)" aria-label="Increase Hard Left">+</button>
                        </div>
                    </div>
                </div>

                <div class="wk-live-preview">
                    <div>
                        <span style="display:block;">Live Task Calculation</span>
                        <small id="wkLiveStatus" style="font-size:0.72rem; font-weight:700; color:var(--ekpi-text-muted);">Benchmark: {{ $benchmarkPts }} pts</small>
                    </div>
                    <div class="wk-live-score" id="wkLiveScore">0/0 pts (0.0%)</div>
                </div>

                <button type="submit" class="btn-primary" style="width:100%;">Save Task Workload</button>
            </form>
        </div>
    </div>

    <form id="deleteComponentForm" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
@endsection

@push('scripts')
<script>
    const $ = id => document.getElementById(id);
    const BENCHMARK_PTS = {{ $benchmarkPts }};
    const TAB_STORAGE_KEY = 'ekpi_hr_active_tab';

    function switchKpiTab(tabId) {
        document.querySelectorAll('.kpi-tab-btn').forEach(btn => {
            btn.classList.toggle('active', btn.getAttribute('data-tab') === tabId);
        });
        document.querySelectorAll('.kpi-tab-panel').forEach(panel => {
            panel.classList.toggle('active', panel.id === tabId);
        });
        try { localStorage.setItem(TAB_STORAGE_KEY, tabId); } catch {}
    }

    function applySliderVisual(compId, val) {
        const rangeEl = $('rangeComp' + compId);
        if (!rangeEl) return;
        const color = rangeEl.getAttribute('data-color') || '#dc2626';
        rangeEl.style.setProperty('--slider-color', color);
        rangeEl.style.setProperty('--slider-pct', val + '%');
    }

    const LOCK_100_STORAGE_KEY = 'ekpi_hr_formula_lock_100';
    let isLock100Enabled = true;

    function getAllComponentIds() {
        return Array.from(document.querySelectorAll('input[id^="inputComp"]'))
            .map(inp => inp.id.replace('inputComp', ''));
    }

    function setSingleComponentValue(compId, rawVal) {
        const val = Math.max(0, Math.min(100, Math.round(parseFloat(rawVal) || 0)));
        const rangeEl = $('rangeComp' + compId);
        const inpEl   = $('inputComp' + compId);
        const segEl   = $('segComp' + compId);

        if (rangeEl) rangeEl.value = val;
        if (inpEl)   inpEl.value = val;
        if (segEl)   segEl.style.width = val + '%';
        applySliderVisual(compId, val);
        return val;
    }

    function rebalanceTo100(activeId, desiredActiveVal) {
        const ids = getAllComponentIds();
        if (!ids.length) return;

        const targetActive = Math.max(0, Math.min(100, Math.round(parseFloat(desiredActiveVal) || 0)));
        setSingleComponentValue(activeId, targetActive);

        const others = ids.filter(id => String(id) !== String(activeId));
        if (!others.length) return;

        const remaining = 100 - targetActive;
        const currentOthers = others.map(id => ({
            id,
            val: Math.max(0, parseInt($('inputComp' + id)?.value, 10) || 0)
        }));
        const sumOthers = currentOthers.reduce((acc, item) => acc + item.val, 0);

        let allocated = [];
        if (sumOthers > 0) {
            const exacts = currentOthers.map(item => ({
                id: item.id,
                exact: (item.val / sumOthers) * remaining,
                val: Math.floor((item.val / sumOthers) * remaining)
            }));
            let used = exacts.reduce((acc, item) => acc + item.val, 0);
            let diff = remaining - used;

            const sortedByRem = [...exacts].sort((a, b) => (b.exact - b.val) - (a.exact - a.val));
            for (let i = 0; i < diff; i++) {
                sortedByRem[i % sortedByRem.length].val += 1;
            }
            allocated = exacts;
        } else {
            const base = Math.floor(remaining / others.length);
            let diff = remaining - (base * others.length);
            allocated = others.map((id, idx) => ({
                id,
                val: base + (idx < diff ? 1 : 0)
            }));
        }

        allocated.forEach(item => setSingleComponentValue(item.id, item.val));
    }

    function syncFormulaWeight(compId, rawVal) {
        const parsed = parseInt(rawVal, 10);
        const val = Number.isNaN(parsed) ? 0 : Math.max(0, Math.min(100, parsed));

        if (isLock100Enabled) {
            rebalanceTo100(compId, val);
        } else {
            setSingleComponentValue(compId, val);
        }

        validateFormulaTotal();
    }

    function toggleLock100(enabled) {
        isLock100Enabled = Boolean(enabled);
        try { localStorage.setItem(LOCK_100_STORAGE_KEY, isLock100Enabled ? '1' : '0'); } catch {}

        if (isLock100Enabled) {
            const ids = getAllComponentIds();
            if (ids.length) {
                const currentFirst = parseInt($('inputComp' + ids[0])?.value, 10) || 0;
                rebalanceTo100(ids[0], currentFirst);
            }
        }
        validateFormulaTotal();
        
    }

    function validateFormulaTotal() {
        const inputs = document.querySelectorAll('input[id^="inputComp"]');
        let total = 0;
        inputs.forEach(inp => {
            total += parseFloat(inp.value) || 0;
        });
        total = Math.round(total);

        const isValid   = total === 100;
        const totalEl   = $('totalWeight');
        const pillEl    = $('totalPill');
        const hintEl    = $('totalHintText');
        const saveBtn   = $('saveFormulaBtn');
        const hdrVal    = $('hdrWeightVal');
        const hdrDot    = $('hdrWeightDot');

        if (totalEl) totalEl.textContent = total + '%';
        if (pillEl)  pillEl.className = 'total-pill ' + (isValid ? 'valid' : 'invalid');
        if (hintEl) {
            if (isValid) {
                hintEl.textContent = '• Ready';
            } else if (total < 100) {
                hintEl.textContent = '• ' + (100 - total) + '% left';
            } else {
                hintEl.textContent = '• ' + (total - 100) + '% over';
            }
        }
        if (hdrVal)  hdrVal.textContent = total + '%';
        if (hdrDot)  hdrDot.className = 'chip-dot ' + (isValid ? 'ok' : '');
        if (saveBtn) saveBtn.disabled = !isValid;
    }

    function deleteKpiComponent(compId, name) {
        if (!confirm(`Remove custom component "${name}"?`)) return;
        const form = $('deleteComponentForm');
        form.action = `{{ url('/hr/kpi-management/component') }}/${compId}`;
        form.submit();
    }

    function validateThresholds() {
        const g = Math.max(0, Math.min(100, parseInt($('goldInput')?.value, 10) || 0));
        const s = Math.max(0, Math.min(100, parseInt($('silverInput')?.value, 10) || 0));
        const b = Math.max(0, Math.min(100, parseInt($('bronzeInput')?.value, 10) || 0));

        const valid = g > s && s > b && b >= 0 && g <= 100;

        if ($('goldRange'))   $('goldRange').textContent   = valid ? `${g}% – 100%` : 'Invalid range';
        if ($('silverRange')) $('silverRange').textContent = valid ? `${s}% – ${g - 1}%` : 'Invalid range';
        if ($('bronzeRange')) $('bronzeRange').textContent = valid ? `${b}% – ${s - 1}%` : 'Invalid range';

        const statusTxt = $('thresholdStatusText');
        if (statusTxt) {
            statusTxt.textContent = valid
                ? 'Tier order valid (Gold > Silver > Bronze)'
                : 'Error: Gold must be higher than Silver, and Silver higher than Bronze.';
            statusTxt.style.color = valid ? '#15803d' : '#b91c1c';
        }
        if ($('saveThresholdBtn')) $('saveThresholdBtn').disabled = !valid;
    }

    function openWorkloadModal(st) {
        $('wkWorkerId').value        = st.worker_id;
        $('wkModalName').textContent = st.full_name || 'Staff Member';
        $('wkModalDept').textContent = st.department || '';
        $('wkEasyDone').value        = parseInt(st.easy_done, 10) || 0;
        $('wkEasyPending').value     = parseInt(st.easy_pending, 10) || 0;
        $('wkHardDone').value        = parseInt(st.hard_done, 10) || 0;
        $('wkHardPending').value     = parseInt(st.hard_pending, 10) || 0;

        recalcWorkloadModal();

        const backdrop = $('workloadModalBackdrop');
        backdrop.classList.add('open');
        backdrop.setAttribute('aria-hidden', 'false');
    }

    function closeWorkloadModal() {
        const backdrop = $('workloadModalBackdrop');
        backdrop.classList.remove('open');
        backdrop.setAttribute('aria-hidden', 'true');
    }

    function stepWkInput(inputId, delta) {
        const el = $(inputId);
        if (!el) return;
        const next = Math.max(0, Math.min(100, (parseInt(el.value, 10) || 0) + delta));
        el.value = next;
        recalcWorkloadModal();
    }

    function recalcWorkloadModal() {
        const ed = Math.max(0, parseInt($('wkEasyDone')?.value, 10) || 0);
        const ep = Math.max(0, parseInt($('wkEasyPending')?.value, 10) || 0);
        const hd = Math.max(0, parseInt($('wkHardDone')?.value, 10) || 0);
        const hp = Math.max(0, parseInt($('wkHardPending')?.value, 10) || 0);

        const donePts     = (ed * 1) + (hd * 2);
        const assignedPts = donePts + (ep * 1) + (hp * 2);
        const pct         = assignedPts > 0 ? ((donePts / assignedPts) * 100).toFixed(1) : '0.0';

        $('wkLiveScore').textContent = `${donePts}/${assignedPts} pts (${pct}%)`;
        $('wkLiveStatus').textContent = assignedPts > BENCHMARK_PTS
            ? `Overload workload (+${assignedPts - BENCHMARK_PTS} pts above ${BENCHMARK_PTS} pt benchmark)`
            : `Standard workload (Benchmark: ${BENCHMARK_PTS} pts)`;
    }

    let activeDeptFilter = 'all';
    let activeDeptLabel  = 'All';

    function filterWorkloadRows() {
        const q = ($('staffWorkloadSearch')?.value || '').trim().toLowerCase();
        let visibleCount = 0;

        document.querySelectorAll('.staff-filter-item').forEach(item => {
            const dept = (item.getAttribute('data-dept') || '').trim();
            const hay  = item.getAttribute('data-search') || '';
            const matchDept = activeDeptFilter === 'all' || dept === activeDeptFilter;
            const matchText = !q || hay.includes(q);
            const show = matchDept && matchText;

            item.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });

        const emptyBox = $('workloadEmptyState');
        if (emptyBox) {
            if (visibleCount === 0) {
                emptyBox.style.display = 'block';
                $('workloadEmptyTitle').textContent = q
                    ? `No matching staff found for "${$('staffWorkloadSearch').value.trim()}"`
                    : `No staff assigned to ${activeDeptLabel}`;
                $('workloadEmptyDesc').textContent = q
                    ? 'Try clearing your search keyword or switching to "All" departments.'
                    : 'This department currently has 0 registered workers in the system.';
            } else {
                emptyBox.style.display = 'none';
            }
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        try {
            const savedTab = localStorage.getItem(TAB_STORAGE_KEY);
            if (savedTab && $(savedTab)) switchKpiTab(savedTab);
        } catch {}

        try {
            const savedLock = localStorage.getItem(LOCK_100_STORAGE_KEY);
            if (savedLock !== null) {
                isLock100Enabled = savedLock === '1';
                if ($('lock100Toggle')) $('lock100Toggle').checked = isLock100Enabled;
            }
        } catch {}
        
        validateFormulaTotal();
        validateThresholds();

        ['goldInput', 'silverInput', 'bronzeInput'].forEach(id => {
            $(id)?.addEventListener('input', validateThresholds);
        });

        $('staffWorkloadSearch')?.addEventListener('input', filterWorkloadRows);

        document.querySelectorAll('#deptFilterPills .dept-pill-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('#deptFilterPills .dept-pill-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                activeDeptFilter = (this.getAttribute('data-dept') || 'all').trim();
                activeDeptLabel  = this.getAttribute('data-dept-label') || 'All';
                filterWorkloadRows();
            });
        });

        $('workloadModalBackdrop')?.addEventListener('click', function (e) {
            if (e.target === this) closeWorkloadModal();
        });

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeWorkloadModal();
        });
    });
</script>
@endpush