@extends('layouts.app')

@section('title', 'Team Status - E-KPI System')
@php($sync = true)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/leader/team-status.css') }}?v={{ filemtime(public_path('css/leader/team-status.css')) }}">
@endpush

@push('svg_symbols')
    <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></symbol>
    <symbol id="i-sort" viewBox="0 0 24 24"><path d="m7 15 5 5 5-5M7 9l5-5 5 5"/></symbol>
    <symbol id="i-arrow-up" viewBox="0 0 24 24"><path d="M12 19V5M5 12l7-7 7 7"/></symbol>
    <symbol id="i-arrow-down" viewBox="0 0 24 24"><path d="M12 5v14M19 12l-7 7-7-7"/></symbol>
    <symbol id="i-arrow-right" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></symbol>
    <symbol id="i-chev-l" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></symbol>
    <symbol id="i-chev-r" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></symbol>
    <symbol id="i-x" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
    <symbol id="i-alert-circle" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></symbol>
    <symbol id="i-alert-tri" viewBox="0 0 24 24"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4M12 17h.01"/></symbol>
    <symbol id="i-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></symbol>
    <symbol id="i-inbox" viewBox="0 0 24 24"><path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.5 5.1 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.5-6.9A2 2 0 0 0 16.7 4H7.3a2 2 0 0 0-1.8 1.1z"/></symbol>
    <symbol id="i-download" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5M12 15V3"/></symbol>
    <symbol id="i-medal" viewBox="0 0 24 24"><path d="M7.2 15 2.7 7.1a2 2 0 0 1 .1-2.2L4.4 2.8A2 2 0 0 1 6 2h12a2 2 0 0 1 1.6.8l1.6 2.1a2 2 0 0 1 .1 2.2L16.8 15"/><path d="M11 12 5.1 2.2M13 12l5.9-9.8M8 7h8"/><circle cx="12" cy="17" r="5"/></symbol>
    <symbol id="i-crown" viewBox="0 0 24 24"><path d="M11.6 3.3a.5.5 0 0 1 .8 0l3 5.6a1 1 0 0 0 1.5.3l4.3-3.7a.5.5 0 0 1 .8.5l-2.8 10.2a1 1 0 0 1-1 .7H5.8a1 1 0 0 1-1-.7L2 6a.5.5 0 0 1 .8-.5l4.3 3.7a1 1 0 0 0 1.5-.3z"/><path d="M5 21h14"/></symbol>
    <symbol id="i-activity" viewBox="0 0 24 24"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></symbol>
    <symbol id="i-eye" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></symbol>
    <symbol id="i-chart" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></symbol>
@endpush

@section('content')
    <main class="ts-shell" id="main">

        {{-- 1. HEADER & CALIBRATION BAR --}}
        <header class="ts-header">
            <div class="ts-header-left">
                <span class="ts-eyebrow">TEAM CALIBRATION &amp; WORKLOAD MATRIX</span>
                <h1 id="pageTitle">{{ strtoupper($seedData['deptName'] ?? 'WEBTECH') }} TEAM STATUS</h1>
                <p>Compare scores, workload balance, monthly trends, and evaluation anomalies side-by-side.</p>
            </div>

            <div class="ts-header-actions">
                <div class="ts-weight-toggle" role="group" aria-label="Score calculation mode">
                    <button type="button" class="ts-seg-btn active" data-mode="normalized" aria-pressed="true" title="Cap/normalize legacy scores to current HR weight">Normalized</button>
                    <button type="button" class="ts-seg-btn" data-mode="legacy" aria-pressed="false" title="Show raw database values">Legacy DB</button>
                </div>

                <button type="button" class="ts-btn ts-btn-secondary" id="btnExportCSV" title="Export the rows currently shown as CSV">
                    <svg class="ts-icon" aria-hidden="true"><use href="#i-download"/></svg>
                    <span>Export CSV</span>
                </button>
            </div>
        </header>

        {{-- 2. FLAT 4-COL CALIBRATION STRIP --}}
        <section class="ts-strip" aria-label="Team calibration summary">
            <button type="button" class="ts-strip-cell" id="cardReadiness" title="Show pending evaluations">
                <span class="ts-strip-label">Submission Readiness</span>
                <div class="ts-strip-val-row">
                    <strong id="statReadiness">0 / 0</strong>
                    <span class="ts-pill neutral" id="statPendingPill">0 Pending</span>
                </div>
                <div class="ts-bar-track"><div class="ts-bar-fill dark" id="barReadiness" style="width:0%"></div></div>
            </button>

            <div class="ts-strip-cell">
                <span class="ts-strip-label">Score Spread (Min – Max)</span>
                <div class="ts-strip-val-row">
                    <strong id="statSpread">--</strong>
                </div>
                <span class="ts-strip-sub" id="statAvgSub">Team Avg: --</span>
            </div>

            <button type="button" class="ts-strip-cell" id="cardWorkload" title="Show unassigned or overloaded staff">
                <span class="ts-strip-label">Workload Balance</span>
                <div class="ts-strip-val-row">
                    <strong id="statOverload">0 Overloaded</strong>
                </div>
                <span class="ts-strip-sub" id="statUnassignedSub">0 unassigned / 0 tasks</span>
            </button>

            <button type="button" class="ts-strip-cell ts-strip-alert" id="cardFlags" title="Filter members with anomalies">
                <span class="ts-strip-label">Flags / Outliers</span>
                <div class="ts-strip-val-row">
                    <strong id="statFlagsCount">0</strong>
                    <span class="ts-pill danger" id="statFlagsPill" hidden>Review</span>
                </div>
                <span class="ts-strip-sub">Click to filter anomalies</span>
            </button>
        </section>

        {{-- 3. MAIN MATRIX CARD --}}
        <section class="ts-card" aria-labelledby="pageTitle">

            <div class="ts-toolbar">
                <div class="ts-search-wrap">
                    <svg class="ts-icon ts-search-icon" aria-hidden="true"><use href="#i-search"/></svg>
                    <input type="search" id="searchInput" placeholder="Search staff name..." aria-label="Search staff members" autocomplete="off">
                    <button type="button" class="ts-search-clear" id="searchClear" aria-label="Clear search" hidden>
                        <svg class="ts-icon" aria-hidden="true"><use href="#i-x"/></svg>
                    </button>
                    <kbd class="ts-kbd" aria-hidden="true">/</kbd>
                </div>

                <div class="ts-filters" role="group" aria-label="Filter by status">
                    <button type="button" class="ts-pill-btn" data-filter="all" aria-pressed="true">All <span id="cntAll">0</span></button>
                    <button type="button" class="ts-pill-btn" data-filter="completed" aria-pressed="false">Completed <span id="cntCompleted">0</span></button>
                    <button type="button" class="ts-pill-btn" data-filter="pending" aria-pressed="false">Pending <span id="cntPending">0</span></button>
                    <button type="button" class="ts-pill-btn ts-pill-flag" data-filter="flagged" aria-pressed="false">Flagged <span id="cntFlagged">0</span></button>
                </div>
            </div>

            <div class="ts-meta-row">
                <p class="ts-result-meta" id="resultMeta" aria-live="polite"></p>
                <span class="ts-mode-note" id="modeNote">Normalized mode active: legacy scores exceeding max weight are capped for calibration.</span>
            </div>

            <div class="ts-table-wrap" tabindex="0" role="region" aria-label="Team calibration table">
                <table class="ts-table" id="breakdownTable">
                    <thead>
                        <tr>
                            <th scope="col" class="col-no">#</th>
                            <th scope="col" class="col-name" aria-sort="none"><button type="button" class="ts-sort-btn" data-sort="name">Staff Name<svg class="ts-icon ts-sort-icon" aria-hidden="true"><use href="#i-sort"/></svg></button></th>
                            <th scope="col" class="col-num" aria-sort="none"><button type="button" class="ts-sort-btn" data-sort="tasks">Tasks <small id="hdrTasks">(/{{ $seedData['weights']['tasks'] ?? 40 }})</small><svg class="ts-icon ts-sort-icon" aria-hidden="true"><use href="#i-sort"/></svg></button></th>
                            <th scope="col" class="col-num" aria-sort="none"><button type="button" class="ts-sort-btn" data-sort="attendance">Attend. <small id="hdrAtt">(/{{ $seedData['weights']['attendance'] ?? 20 }})</small><svg class="ts-icon ts-sort-icon" aria-hidden="true"><use href="#i-sort"/></svg></button></th>
                            <th scope="col" class="col-num" aria-sort="none"><button type="button" class="ts-sort-btn" data-sort="rating">Leader <small id="hdrLeader">(/{{ $seedData['weights']['leader'] ?? 40 }})</small><svg class="ts-icon ts-sort-icon" aria-hidden="true"><use href="#i-sort"/></svg></button></th>
                            <th scope="col" class="col-total" aria-sort="none"><button type="button" class="ts-sort-btn" data-sort="total">Total &amp; Δ<svg class="ts-icon ts-sort-icon" aria-hidden="true"><use href="#i-sort"/></svg></button></th>
                            <th scope="col" class="col-wl">Workload</th>
                            <th scope="col" class="col-status">Status</th>
                            <th scope="col" class="col-action">Action</th>
                        </tr>
                    </thead>
                    <tbody id="breakdownTbody" aria-live="polite"></tbody>
                </table>
            </div>
        </section>
    </main>
@endsection

@push('modals')
    {{-- SLIDE-OVER MONTHLY MONITORING DRAWER --}}
    <div class="ts-drawer-backdrop" id="drawerBackdrop" hidden></div>
    <aside class="ts-drawer" id="detailDrawer" role="dialog" aria-modal="true" aria-labelledby="dlgStaffName" hidden>
        <div class="ts-drawer-head">
            <div class="ts-drawer-title">
                <svg class="ts-icon" aria-hidden="true"><use href="#i-chart"/></svg>
                <span>Monthly KPI Monitor</span>
            </div>
            <button type="button" class="ts-icon-btn" id="drawerCloseX" aria-label="Close drawer">
                <svg class="ts-icon" aria-hidden="true"><use href="#i-x"/></svg>
            </button>
        </div>

        <div class="ts-drawer-body" id="drawerBody">
            <div class="ts-drawer-identity">
                <div>
                    <h2 id="dlgStaffName">STAFF NAME</h2>
                    <p id="dlgStaffDept">{{ $seedData['deptLabel'] ?? 'WebTech' }} Department</p>
                </div>
                <div class="ts-drawer-tags" id="dlgTags"></div>
            </div>

            {{-- 6-MONTH SVG KPI TREND GRAPH --}}
            <div class="ts-drawer-section">
                <div class="ts-section-head">
                    <h3>6-Month KPI Trend</h3>
                    <span class="ts-trend-meta" id="dlgTrendMeta">Current period</span>
                </div>
                <div class="ts-chart-box" id="dlgChartBox"></div>
            </div>

            {{-- SCORE BREAKDOWN --}}
            <div class="ts-drawer-section">
                <div class="ts-section-head">
                    <h3>Score Breakdown</h3>
                    <span class="ts-trend-meta" id="dlgRankText">—</span>
                </div>
                <div class="ts-metrics-grid">
                    <div class="ts-metric-box">
                        <span id="dlgTaskLabel">Tasks</span>
                        <strong id="dlgTaskVal">-</strong>
                        <div class="ts-bar-track"><div class="ts-bar-fill red" id="dlgTaskBar" style="width:0%"></div></div>
                    </div>
                    <div class="ts-metric-box">
                        <span id="dlgAttLabel">Attendance</span>
                        <strong id="dlgAttVal">-</strong>
                        <div class="ts-bar-track"><div class="ts-bar-fill green" id="dlgAttBar" style="width:0%"></div></div>
                    </div>
                    <div class="ts-metric-box">
                        <span id="dlgLeaderLabel">Leader Rating</span>
                        <strong id="dlgLeaderVal">-</strong>
                        <div class="ts-bar-track"><div class="ts-bar-fill dark" id="dlgLeaderBar" style="width:0%"></div></div>
                    </div>
                    <div class="ts-metric-box total">
                        <span>Overall Total</span>
                        <strong id="dlgTotalVal">-</strong>
                        <div class="ts-stack-mini" id="dlgStack" aria-hidden="true"></div>
                    </div>
                </div>
            </div>

            {{-- SMART INSIGHTS & REMARKS --}}
            <div class="ts-drawer-section">
                <h3>Calibration Insights &amp; Remarks</h3>
                <div class="ts-insights" id="dlgInsights"></div>
            </div>
        </div>

        <div class="ts-drawer-footer">
            <div class="ts-drawer-nav">
                <button type="button" class="ts-icon-btn" id="dlgPrev" aria-label="Previous team member">
                    <svg class="ts-icon" aria-hidden="true"><use href="#i-chev-l"/></svg>
                </button>
                <span id="dlgPos">1 / 1</span>
                <button type="button" class="ts-icon-btn" id="dlgNext" aria-label="Next team member">
                    <svg class="ts-icon" aria-hidden="true"><use href="#i-chev-r"/></svg>
                </button>
            </div>
            <a href="{{ route('leader.input_rating') }}" class="ts-btn ts-btn-primary" id="dialogGoEval">
                <span id="dialogGoLabel">Evaluate Member</span>
                <svg class="ts-icon" aria-hidden="true"><use href="#i-arrow-right"/></svg>
            </a>
        </div>
    </aside>
@endpush

@push('scripts')
    <script>
    (function () {
        const SEED_PAYLOAD  = {{ \Illuminate\Support\Js::from($seedData ?? ['members' => []]) }};
        const DATA_ENDPOINT = {{ \Illuminate\Support\Js::from(
            \Illuminate\Support\Facades\Route::has('leader.team_status.data')
                ? route('leader.team_status.data')
                : url('/leader/team-status/data')
        ) }};
        const INPUT_KPI_URL = {{ \Illuminate\Support\Js::from(route('leader.input_rating')) }};

        const byId = id => document.getElementById(id);
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const icon = (name, cls = '') => `<svg class="ts-icon ${cls}" aria-hidden="true"><use href="#i-${name}"/></svg>`;
        const round1 = n => Math.round(n * 10) / 10;

        function esc(s) {
            if (s === null || s === undefined) return '';
            const d = document.createElement('div');
            d.textContent = String(s);
            return d.innerHTML.replace(/"/g, '&quot;').replace(/'/g, '&#039;');
        }

        function getToastRegion() {
            let region = byId('toastRegion');
            if (!region) {
                region = document.createElement('div');
                region.id = 'toastRegion';
                region.className = 'ts-toast-region';
                document.body.appendChild(region);
            }
            return region;
        }

        function toast(text, type = 'info', duration = 3200) {
            const el = document.createElement('div');
            el.className = 'ts-toast ' + type;
            el.innerHTML = `${icon(type === 'success' ? 'check' : type === 'error' ? 'alert-circle' : 'info')}<span>${esc(text)}</span>
                <button type="button" aria-label="Dismiss">${icon('x')}</button>`;
            const close = () => { el.classList.add('out'); setTimeout(() => el.remove(), prefersReduced ? 0 : 200); };
            el.querySelector('button').addEventListener('click', close);
            getToastRegion().appendChild(el);
            setTimeout(close, duration);
        }

        let MAX = {
            task: Number(SEED_PAYLOAD.weights?.tasks ?? 40),
            att: Number(SEED_PAYLOAD.weights?.attendance ?? 20),
            leader: Number(SEED_PAYLOAD.weights?.leader ?? 40)
        };
        let breakdownData = Array.isArray(SEED_PAYLOAD.members) ? SEED_PAYLOAD.members : [];
        const DEPT = SEED_PAYLOAD.deptLabel || 'WebTech';
        let dbThresholds = SEED_PAYLOAD.thresholds || { gold: 85, silver: 70, bronze: 50 };

        let calcMode = 'normalized'; // 'normalized' | 'legacy'
        let currentFilter = 'all', currentSearch = '', sort = { key: null, asc: true };
        let isLoading = false, drawerOrder = [], drawerId = null;

        const SORT_FIELD = { name: 'name', tasks: 'task', attendance: 'att', rating: 'leaderEff', total: 'total' };

        function derived() {
            const rows = breakdownData.map(d => {
                const pending = d.leader === null || d.leader === undefined;
                const task = Number(d.task || 0);
                const att = Number(d.att || 0);
                const leaderRaw = pending ? null : Number(d.leader);
                const isWeightMismatch = !pending && leaderRaw > MAX.leader;
                const leaderEff = pending ? null : (calcMode === 'normalized' && isWeightMismatch ? MAX.leader : leaderRaw);
                const total = pending ? null : round1(task + att + leaderEff);

                const isOverloaded = Boolean(d.is_overloaded || d.taskBreakdown?.is_overloaded);
                const noTaskLogged = task === 0 && att >= (MAX.att * 0.8);

                const flags = [];
                if (isWeightMismatch) flags.push({ key: 'WEIGHT_MISMATCH', label: 'Weight Mismatch' });
                if (noTaskLogged) flags.push({ key: 'NO_TASK_LOGGED', label: 'No Task Logged' });
                if (isOverloaded) flags.push({ key: 'OVERLOADED', label: 'Overloaded' });

                const delta = (d.delta !== undefined && d.delta !== null) ? Number(d.delta) : null;
                const history = Array.isArray(d.history) ? d.history : [];

                return {
                    ...d,
                    task,
                    att,
                    leaderRaw,
                    leaderEff,
                    isWeightMismatch,
                    isOverloaded,
                    noTaskLogged,
                    flags,
                    delta,
                    history,
                    remark: d.remark || '',
                    pending,
                    status: pending ? 'PENDING' : 'COMPLETE',
                    total
                };
            });

            const done = rows.filter(r => !r.pending).sort((a, b) => b.total - a.total);
            done.forEach((r, i) => { r.rank = i + 1; });
            const avg = done.length ? round1(done.reduce((a, r) => a + r.total, 0) / done.length) : null;
            const min = done.length ? done[done.length - 1].total : null;
            const max = done.length ? done[0].total : null;

            return { rows, done, avg, min, max, top: done[0] || null };
        }

        function tierFor(total) {
            const t = dbThresholds;
            return total >= t.gold ? ['gold', 'Gold tier']
                 : total >= t.silver ? ['silver', 'Silver tier']
                 : total >= t.bronze ? ['bronze', 'Bronze tier']
                 : ['below', 'Below target'];
        }

        function renderSummaryStrip() {
            const { rows, done, avg, min, max } = derived();
            const pending = rows.length - done.length;
            const pct = rows.length ? Math.round((done.length / rows.length) * 100) : 0;
            const overloaded = rows.filter(r => r.isOverloaded).length;
            const unassigned = rows.filter(r => r.task === 0).length;
            const flagged = rows.filter(r => r.flags.length > 0).length;

            byId('statReadiness').textContent = `${done.length} / ${rows.length}`;
            byId('statPendingPill').textContent = `${pending} Pending`;
            byId('statPendingPill').className = `ts-pill ${pending > 0 ? 'amber' : 'green'}`;
            byId('barReadiness').style.width = `${pct}%`;

            byId('statSpread').textContent = (min !== null && max !== null) ? `${min.toFixed(1)}% – ${max.toFixed(1)}%` : '--';
            byId('statAvgSub').textContent = avg !== null ? `Team Avg: ${avg.toFixed(1)}% (${done.length} rated)` : 'No completed evaluations yet';

            byId('statOverload').textContent = `${overloaded} Overloaded`;
            byId('statUnassignedSub').textContent = `${unassigned} with 0 task score`;

            byId('statFlagsCount').textContent = String(flagged);
            byId('statFlagsPill').hidden = flagged === 0;
            byId('cardFlags').classList.toggle('has-alert', flagged > 0);
        }

        function visibleRows() {
            const { rows } = derived(), q = currentSearch.toLowerCase();
            let list = rows.filter(r => {
                if (currentFilter === 'completed' && r.pending) return false;
                if (currentFilter === 'pending' && !r.pending) return false;
                if (currentFilter === 'flagged' && r.flags.length === 0) return false;
                if (q && !r.name.toLowerCase().includes(q)) return false;
                return true;
            });

            if (sort.key) {
                const f = SORT_FIELD[sort.key], dir = sort.asc ? 1 : -1;
                list = [...list].sort((a, b) => {
                    const x = a[f], y = b[f];
                    if (x === null && y === null) return 0;
                    if (x === null) return 1;
                    if (y === null) return -1;
                    return (typeof x === 'string' ? x.localeCompare(y) : x - y) * dir;
                });
            }
            return list;
        }

        function highlight(name, q) {
            const i = q ? name.toLowerCase().indexOf(q.toLowerCase()) : -1;
            return i < 0 ? esc(name) : `${esc(name.slice(0, i))}<mark>${esc(name.slice(i, i + q.length))}</mark>${esc(name.slice(i + q.length))}`;
        }

        function scoreCell(v, max, warn = false) {
            const pct = Math.min(100, Math.round((v / Math.max(1, max)) * 100));
            return `<div class="ts-score-cell">
                <span class="${warn ? 'is-warn' : ''}">${v.toFixed(1)}<small> / ${max}</small></span>
                <div class="ts-bar-track sm"><div class="ts-bar-fill ${warn ? 'red' : 'dark'}" style="width:${pct}%"></div></div>
            </div>`;
        }

        function renderSkeleton() {
            const tbody = byId('breakdownTbody');
            if (!tbody) return;
            tbody.innerHTML = Array.from({ length: 4 }).map(() => `
                <tr class="ts-skel-row">
                    <td class="col-center"><span class="ts-skel w-xs"></span></td>
                    <td><span class="ts-skel w-lg"></span></td>
                    <td><span class="ts-skel w-sm"></span></td>
                    <td><span class="ts-skel w-sm"></span></td>
                    <td><span class="ts-skel w-sm"></span></td>
                    <td><span class="ts-skel w-md"></span></td>
                    <td><span class="ts-skel w-sm"></span></td>
                    <td><span class="ts-skel w-sm"></span></td>
                    <td><span class="ts-skel w-sm"></span></td>
                </tr>`).join('');
        }

        function renderTable() {
            const { rows, top } = derived(), tbody = byId('breakdownTbody');
            if (!tbody) return;

            byId('hdrTasks').textContent = `(/${MAX.task})`;
            byId('hdrAtt').textContent = `(/${MAX.att})`;
            byId('hdrLeader').textContent = `(/${MAX.leader})`;

            byId('cntAll').textContent = rows.length;
            byId('cntCompleted').textContent = rows.filter(r => !r.pending).length;
            byId('cntPending').textContent = rows.filter(r => r.pending).length;
            byId('cntFlagged').textContent = rows.filter(r => r.flags.length > 0).length;

            document.querySelectorAll('.ts-pill-btn').forEach(b => b.setAttribute('aria-pressed', String(b.dataset.filter === currentFilter)));
            document.querySelectorAll('th[aria-sort]').forEach(th => {
                const b = th.querySelector('.ts-sort-btn'), on = b.dataset.sort === sort.key;
                th.setAttribute('aria-sort', on ? (sort.asc ? 'ascending' : 'descending') : 'none');
                b.querySelector('use').setAttribute('href', on ? (sort.asc ? '#i-arrow-up' : '#i-arrow-down') : '#i-sort');
            });

            byId('modeNote').textContent = calcMode === 'normalized'
                ? 'Normalized mode: legacy scores exceeding max weight are capped to HR limit.'
                : 'Legacy DB mode: showing unadjusted stored database values.';

            if (isLoading) {
                byId('resultMeta').textContent = 'Synchronizing team calibration data...';
                renderSkeleton();
                return;
            }

            const list = visibleRows();
            byId('resultMeta').textContent = rows.length ? `Showing ${list.length} of ${rows.length} team members` : '';
            byId('btnExportCSV').disabled = !list.length;

            if (!list.length) {
                const title = rows.length ? 'No matching team members' : 'No team data available';
                const sub = rows.length ? 'Try adjusting your search or clearing the active filter.' : 'Assign team members or sync again once evaluations begin.';
                tbody.innerHTML = `<tr><td colspan="9" class="ts-empty-cell">
                    <div class="ts-empty-state">
                        ${icon('inbox')}
                        <strong>${title}</strong>
                        <span>${sub}</span>
                    </div>
                </td></tr>`;
                return;
            }

            tbody.innerHTML = list.map((r, i) => {
                const deltaHtml = (r.delta === null)
                    ? ''
                    : `<span class="ts-delta ${r.delta >= 0 ? 'up' : 'down'}">${r.delta >= 0 ? '▲' : '▼'} ${Math.abs(r.delta).toFixed(1)}%</span>`;

                const wlPill = r.isOverloaded
                    ? `<span class="ts-pill amber">Overloaded</span>`
                    : r.noTaskLogged
                        ? `<span class="ts-pill danger">0 Task</span>`
                        : `<span class="ts-pill neutral">Optimal</span>`;

                const flagChip = r.flags.length
                    ? `<span class="ts-flag-dot" title="${esc(r.flags.map(f => f.label).join(', '))}">${icon('alert-tri')} ${esc(r.flags[0].label)}</span>`
                    : '';

                const actionBtn = r.pending
                    ? `<a href="${INPUT_KPI_URL}?worker_id=${encodeURIComponent(r.id)}" class="ts-row-btn primary" data-stop="1">Rate Now</a>`
                    : `<button type="button" class="ts-row-btn" data-inspect="${esc(r.id)}">${icon('eye')} Monitor</button>`;

                return `
                    <tr class="ts-row ${r.pending ? 'is-pending' : ''}" data-id="${esc(r.id)}">
                        <td class="col-center"><strong>${i + 1}</strong></td>
                        <td>
                            <div class="ts-name-cell">
                                <strong class="ts-staff-name">${highlight(r.name, currentSearch)}${top && String(top.id) === String(r.id) ? `<span class="ts-crown" title="Top performer">${icon('crown')}</span>` : ''}</strong>
                                ${flagChip}
                            </div>
                        </td>
                        <td class="col-center">${scoreCell(r.task, MAX.task, r.noTaskLogged)}</td>
                        <td class="col-center">${scoreCell(r.att, MAX.att)}</td>
                        <td class="col-center">${r.pending ? `<span class="ts-pending-text">${icon('clock')} Pending</span>` : scoreCell(r.leaderEff, MAX.leader, r.isWeightMismatch && calcMode === 'legacy')}</td>
                        <td class="col-center">${r.pending ? '<span class="ts-dash">—</span>' : `<div class="ts-total-cell"><strong>${r.total.toFixed(1)}%</strong>${deltaHtml}</div>`}</td>
                        <td class="col-center">${wlPill}</td>
                        <td class="col-center"><span class="ts-status-pill ${r.pending ? 'pending' : 'complete'}">${icon(r.pending ? 'clock' : 'check')}${r.pending ? 'Pending' : 'Complete'}</span></td>
                        <td class="col-center">${actionBtn}</td>
                    </tr>`;
            }).join('');
        }

        function renderAll() {
            renderSummaryStrip();
            renderTable();
        }

        function renderTrendChart(history) {
            const box = byId('dlgChartBox');
            if (!box) return;

            if (!Array.isArray(history) || history.length < 2) {
                box.innerHTML = `<div class="ts-chart-empty">
                    ${icon('chart')}
                    <strong>No multi-month history yet</strong>
                    <span>Monthly trend will appear once at least 2 evaluation periods are recorded.</span>
                </div>`;
                return;
            }

            const w = 380, h = 140, padX = 28, padY = 20;
            const vals = history.map(p => Number(p.score ?? p.total ?? 0));
            const minV = Math.max(0, Math.floor((Math.min(...vals) - 10) / 10) * 10);
            const maxV = Math.min(100, Math.ceil((Math.max(...vals) + 10) / 10) * 10);
            const span = Math.max(10, maxV - minV);

            const coords = history.map((p, idx) => {
                const x = padX + (idx / (history.length - 1)) * (w - padX * 2);
                const y = (h - padY) - ((Number(p.score ?? p.total ?? 0) - minV) / span) * (h - padY * 2);
                return { x, y, label: p.month || p.label || `M${idx + 1}`, val: Number(p.score ?? p.total ?? 0) };
            });

            const linePath = coords.map((c, i) => `${i === 0 ? 'M' : 'L'}${c.x.toFixed(1)},${c.y.toFixed(1)}`).join(' ');
            const areaPath = `${linePath} L${coords[coords.length - 1].x.toFixed(1)},${h - padY} L${coords[0].x.toFixed(1)},${h - padY} Z`;

            box.innerHTML = `<svg viewBox="0 0 ${w} ${h}" class="ts-svg-chart" role="img" aria-label="6-month KPI trend">
                <line x1="${padX}" y1="${padY}" x2="${w - padX}" y2="${padY}" class="ts-grid-line"/>
                <line x1="${padX}" y1="${h / 2}" x2="${w - padX}" y2="${h / 2}" class="ts-grid-line"/>
                <line x1="${padX}" y1="${h - padY}" x2="${w - padX}" y2="${h - padY}" class="ts-grid-line"/>
                <path d="${areaPath}" class="ts-chart-area"/>
                <path d="${linePath}" class="ts-chart-line"/>
                ${coords.map(c => `
                    <circle cx="${c.x.toFixed(1)}" cy="${c.y.toFixed(1)}" r="4" class="ts-chart-dot">
                        <title>${esc(c.label)}: ${c.val.toFixed(1)}%</title>
                    </circle>
                    <text x="${c.x.toFixed(1)}" y="${h - 4}" text-anchor="middle" class="ts-chart-label">${esc(c.label)}</text>
                `).join('')}
            </svg>`;
        }

        function openDrawer(id, { keepOrder = false } = {}) {
            const { rows, done, avg } = derived();
            const r = rows.find(x => String(x.id) === String(id));
            if (!r) return;

            if (!keepOrder) {
                drawerOrder = visibleRows().map(x => String(x.id));
                if (!drawerOrder.includes(String(r.id))) drawerOrder = rows.map(x => String(x.id));
            }
            drawerId = String(r.id);

            byId('dlgStaffName').textContent = r.name;
            byId('dlgStaffDept').textContent = `${DEPT} Department • ID: ${r.id}`;

            const [tc, tl] = r.pending ? ['neutral', 'Awaiting rating'] : tierFor(r.total);
            byId('dlgTags').innerHTML = `<span class="ts-status-pill ${r.pending ? 'pending' : 'complete'}">${icon(r.pending ? 'clock' : 'check')}${r.pending ? 'Pending' : 'Complete'}</span>
                <span class="ts-pill ${tc}">${tc === 'neutral' ? '' : icon('medal')}${tl}</span>`;

            renderTrendChart(r.history);
            byId('dlgTrendMeta').textContent = r.history.length >= 2 ? `Last ${r.history.length} months` : 'Current month';

            byId('dlgTaskLabel').textContent = `Tasks (${MAX.task}%)`;
            byId('dlgAttLabel').textContent = `Attendance (${MAX.att}%)`;
            byId('dlgLeaderLabel').textContent = `Leader (${MAX.leader}%)`;

            byId('dlgTaskVal').textContent = `${r.task.toFixed(1)} / ${MAX.task}`;
            byId('dlgTaskBar').style.width = `${Math.min(100, (r.task / Math.max(1, MAX.task)) * 100)}%`;

            byId('dlgAttVal').textContent = `${r.att.toFixed(1)} / ${MAX.att}`;
            byId('dlgAttBar').style.width = `${Math.min(100, (r.att / Math.max(1, MAX.att)) * 100)}%`;

            byId('dlgLeaderVal').textContent = r.pending ? 'Pending' : `${r.leaderEff.toFixed(1)} / ${MAX.leader}`;
            byId('dlgLeaderBar').style.width = r.pending ? '0%' : `${Math.min(100, (r.leaderEff / Math.max(1, MAX.leader)) * 100)}%`;

            byId('dlgRankText').textContent = r.pending ? 'Unranked' : `Rank #${r.rank} of ${done.length}`;
            byId('dlgTotalVal').textContent = r.pending ? '—' : `${r.total.toFixed(1)}%`;
            byId('dlgStack').innerHTML = r.pending ? '' : `<i class="s-task" style="width:${r.task}%"></i><i class="s-att" style="width:${r.att}%"></i><i class="s-leader" style="width:${r.leaderEff}%"></i>`;

            const ins = [];
            if (!r.pending && avg !== null) {
                const d = round1(r.total - avg);
                ins.push(`<div class="ts-insight-item ${d >= 0 ? 'up' : 'down'}">${icon(d >= 0 ? 'arrow-up' : 'arrow-down')}<span>${d === 0 ? 'On par with team average' : `${Math.abs(d).toFixed(1)} pts ${d > 0 ? 'above' : 'below'} team average (${avg.toFixed(1)}%)`}</span></div>`);
            }
            if (r.isWeightMismatch) {
                ins.push(`<div class="ts-insight-item warn">${icon('alert-tri')}<span>Stored leader score (${r.leaderRaw.toFixed(1)}) exceeds current max (${MAX.leader}). ${calcMode === 'normalized' ? 'Normalized to ' + MAX.leader + '.' : 'Switch to Normalized mode to calibrate.'}</span></div>`);
            }
            if (r.noTaskLogged) {
                ins.push(`<div class="ts-insight-item warn">${icon('alert-circle')}<span>0 task score logged despite high attendance (${r.att.toFixed(1)} / ${MAX.att}).</span></div>`);
            }
            if (r.remark) {
                ins.push(`<div class="ts-remark-box"><small>Leader Remarks</small><p>${esc(r.remark)}</p></div>`);
            } else {
                ins.push(`<div class="ts-remark-box muted"><small>Leader Remarks</small><p>No justification remarks recorded yet.</p></div>`);
            }
            byId('dlgInsights').innerHTML = ins.join('');

            byId('dialogGoEval').href = `${INPUT_KPI_URL}?worker_id=${encodeURIComponent(r.id)}`;
            byId('dialogGoLabel').textContent = r.pending ? 'Evaluate Member' : 'Revise Evaluation';

            const pos = drawerOrder.indexOf(String(r.id));
            byId('dlgPos').textContent = `${pos + 1} / ${drawerOrder.length}`;
            byId('dlgPrev').disabled = pos <= 0;
            byId('dlgNext').disabled = pos >= drawerOrder.length - 1;

            byId('drawerBackdrop').hidden = false;
            byId('detailDrawer').hidden = false;
            requestAnimationFrame(() => {
                byId('drawerBackdrop').classList.add('open');
                byId('detailDrawer').classList.add('open');
            });
        }

        function closeDrawer() {
            const bd = byId('drawerBackdrop'), dr = byId('detailDrawer');
            bd.classList.remove('open');
            dr.classList.remove('open');
            setTimeout(() => {
                bd.hidden = true;
                dr.hidden = true;
            }, prefersReduced ? 0 : 220);
        }

        function stepDrawer(delta) {
            const pos = drawerOrder.indexOf(String(drawerId)) + delta;
            if (pos >= 0 && pos < drawerOrder.length) openDrawer(drawerOrder[pos], { keepOrder: true });
        }

        function exportToCSV() {
            const list = visibleRows();
            if (!list.length) return;
            const q = v => `"${String(v).split('"').join('""')}"`;
            const headers = ['NO', 'STAFF NAME', `TASKS (/${MAX.task})`, `ATTENDANCE (/${MAX.att})`, `LEADER (/${MAX.leader})`, 'TOTAL SCORE (%)', 'FLAGS', 'STATUS', 'REMARKS'];
            const lines = list.map((r, i) => [
                i + 1,
                r.name,
                r.task.toFixed(1),
                r.att.toFixed(1),
                r.pending ? 'PENDING' : r.leaderEff.toFixed(1),
                r.pending ? '' : r.total.toFixed(1),
                r.flags.map(f => f.label).join('; '),
                r.status,
                r.remark || ''
            ].map(q).join(','));
            const blob = new Blob(['\ufeff' + [headers.map(q).join(','), ...lines].join('\r\n')], { type: 'text/csv;charset=utf-8' });
            const url = URL.createObjectURL(blob), a = document.createElement('a');
            a.href = url;
            a.download = `${DEPT}_Team_Calibration_${new Date().toISOString().slice(0, 10)}.csv`;
            document.body.appendChild(a); a.click(); a.remove();
            setTimeout(() => URL.revokeObjectURL(url), 1000);
            toast(`CSV downloaded (${list.length} ${list.length === 1 ? 'row' : 'rows'})`, 'success');
        }

        let lastSync = Date.now(), syncState = 'ok';
        function relTime(ts) {
            const s = Math.round((Date.now() - ts) / 1000);
            if (s < 45) return 'just now';
            const m = Math.round(s / 60);
            return m < 60 ? `${m} min ago` : `${Math.round(m / 60)} h ago`;
        }
        function renderSync() {
            const box = byId('syncStatus'), text = byId('syncText'), btn = byId('syncBtn');
            if (!box || !text) return;
            box.classList.toggle('loading', syncState === 'loading');
            box.classList.toggle('error', syncState === 'error');
            text.textContent = syncState === 'loading' ? 'Syncing...'
                : syncState === 'error' ? `Sync failed`
                : `Synced ${relTime(lastSync)}`;
            if (btn) btn.setAttribute('aria-label', syncState === 'error' ? 'Retry sync' : 'Refresh data');
        }

        async function syncTeamStatus() {
            if (syncState === 'loading') return;
            syncState = 'loading';
            isLoading = true;
            renderSync();
            renderTable();

            try {
                const response = await fetch(DATA_ENDPOINT, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!response.ok) throw new Error('HTTP ' + response.status);
                const payload = await response.json();

                breakdownData = Array.isArray(payload.members) ? payload.members : [];
                if (payload.thresholds) dbThresholds = payload.thresholds;
                if (payload.weights) {
                    MAX = {
                        task: Number(payload.weights.tasks ?? 40),
                        att: Number(payload.weights.attendance ?? 20),
                        leader: Number(payload.weights.leader ?? 40)
                    };
                }

                isLoading = false;
                renderAll();
                if (!byId('detailDrawer').hidden && drawerId) openDrawer(drawerId, { keepOrder: true });

                lastSync = Date.now();
                syncState = 'ok';
                toast('Team status synced with database.', 'success');
            } catch (err) {
                console.error('[TeamStatus] Sync error:', err);
                isLoading = false;
                syncState = 'error';
                renderTable();
                toast('Could not refresh team status.', 'error');
            } finally {
                renderSync();
            }
        }

        function setSearch(v) {
            currentSearch = v;
            byId('searchInput').value = v;
            byId('searchClear').hidden = !v;
            renderTable();
        }

        function init() {
            const syncBtn = byId('syncBtn');
            if (syncBtn) {
                syncBtn.dataset.bound = '1';
                syncBtn.addEventListener('click', syncTeamStatus);
            }
            setInterval(renderSync, 30000);

            document.querySelectorAll('.ts-seg-btn').forEach(btn => btn.addEventListener('click', () => {
                calcMode = btn.dataset.mode;
                document.querySelectorAll('.ts-seg-btn').forEach(b => {
                    const active = b.dataset.mode === calcMode;
                    b.classList.toggle('active', active);
                    b.setAttribute('aria-pressed', String(active));
                });
                renderAll();
                if (!byId('detailDrawer').hidden && drawerId) openDrawer(drawerId, { keepOrder: true });
            }));

            const search = byId('searchInput');
            if (search) {
                search.addEventListener('input', () => setSearch(search.value.trim()));
                search.addEventListener('keydown', e => { if (e.key === 'Escape' && search.value) { e.stopPropagation(); setSearch(''); } });
            }
            byId('searchClear')?.addEventListener('click', () => { setSearch(''); search.focus(); });

            document.addEventListener('keydown', e => {
                if (e.key === '/' && !/^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement.tagName) && byId('detailDrawer').hidden) {
                    e.preventDefault();
                    search?.focus();
                } else if (e.key === 'Escape' && !byId('detailDrawer').hidden) {
                    closeDrawer();
                } else if (!byId('detailDrawer').hidden && e.key === 'ArrowLeft') {
                    stepDrawer(-1);
                } else if (!byId('detailDrawer').hidden && e.key === 'ArrowRight') {
                    stepDrawer(1);
                }
            });

            document.querySelectorAll('.ts-pill-btn').forEach(b => b.addEventListener('click', () => {
                currentFilter = b.dataset.filter;
                renderTable();
            }));

            byId('cardReadiness')?.addEventListener('click', () => { currentFilter = 'pending'; renderTable(); });
            byId('cardWorkload')?.addEventListener('click', () => { currentFilter = 'flagged'; renderTable(); });
            byId('cardFlags')?.addEventListener('click', () => { currentFilter = 'flagged'; renderTable(); });

            document.querySelectorAll('.ts-sort-btn').forEach(b => b.addEventListener('click', () => {
                const k = b.dataset.sort;
                if (sort.key !== k) sort = { key: k, asc: true };
                else if (sort.asc) sort.asc = false;
                else sort = { key: null, asc: true };
                renderTable();
            }));

            byId('breakdownTbody')?.addEventListener('click', e => {
                if (e.target.closest('[data-stop]')) return;
                const row = e.target.closest('tr[data-id]');
                if (row) openDrawer(row.dataset.id);
            });

            byId('btnExportCSV')?.addEventListener('click', exportToCSV);
            byId('drawerCloseX')?.addEventListener('click', closeDrawer);
            byId('drawerBackdrop')?.addEventListener('click', closeDrawer);
            byId('dlgPrev')?.addEventListener('click', () => stepDrawer(-1));
            byId('dlgNext')?.addEventListener('click', () => stepDrawer(1));

            renderAll();
            renderSync();
        }

        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
        else init();
    })();
    </script>
@endpush