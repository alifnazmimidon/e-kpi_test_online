@extends('layouts.app')

@section('title', 'Team Status - E-KPI System')
@php($sync = true)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/leader/team-status.css') }}">
@endpush

@push('svg_symbols')
    <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></symbol>
    <symbol id="i-users" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
    <symbol id="i-sort" viewBox="0 0 24 24"><path d="m7 15 5 5 5-5M7 9l5-5 5 5"/></symbol>
    <symbol id="i-arrow-up" viewBox="0 0 24 24"><path d="M12 19V5M5 12l7-7 7 7"/></symbol>
    <symbol id="i-arrow-down" viewBox="0 0 24 24"><path d="M12 5v14M19 12l-7 7-7-7"/></symbol>
    <symbol id="i-arrow-right" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></symbol>
    <symbol id="i-chev-l" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></symbol>
    <symbol id="i-chev-r" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></symbol>
    <symbol id="i-x" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
    <symbol id="i-alert-circle" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></symbol>
    <symbol id="i-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></symbol>
    <symbol id="i-inbox" viewBox="0 0 24 24"><path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.5 5.1 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.5-6.9A2 2 0 0 0 16.7 4H7.3a2 2 0 0 0-1.8 1.1z"/></symbol>
    <symbol id="i-download" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5M12 15V3"/></symbol>
    <symbol id="i-award" viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.5 13.5 17 22l-5-3-5 3 1.5-8.5"/></symbol>
    <symbol id="i-medal" viewBox="0 0 24 24"><path d="M7.2 15 2.7 7.1a2 2 0 0 1 .1-2.2L4.4 2.8A2 2 0 0 1 6 2h12a2 2 0 0 1 1.6.8l1.6 2.1a2 2 0 0 1 .1 2.2L16.8 15"/><path d="M11 12 5.1 2.2M13 12l5.9-9.8M8 7h8"/><circle cx="12" cy="17" r="5"/></symbol>
    <symbol id="i-crown" viewBox="0 0 24 24"><path d="M11.6 3.3a.5.5 0 0 1 .8 0l3 5.6a1 1 0 0 0 1.5.3l4.3-3.7a.5.5 0 0 1 .8.5l-2.8 10.2a1 1 0 0 1-1 .7H5.8a1 1 0 0 1-1-.7L2 6a.5.5 0 0 1 .8-.5l4.3 3.7a1 1 0 0 0 1.5-.3z"/><path d="M5 21h14"/></symbol>
    <symbol id="i-activity" viewBox="0 0 24 24"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></symbol>
    <symbol id="i-eye" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></symbol>
    <symbol id="i-user" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></symbol>
@endpush

@section('content')
    <main class="breakdown-page" id="main">

        <!-- SUMMARY CARDS -->
        <section class="summary-cards-grid reveal" style="--i:2" aria-label="Team summary">
            <div class="summary-card">
                <div class="card-icon-wrap red"><svg class="icon" aria-hidden="true"><use href="#i-activity"/></svg></div>
                <div class="card-info">
                    <span class="card-label">Team Average Score</span>
                    <strong class="card-value" id="statTeamAvg" data-val="0">0.0%</strong>
                    <span class="card-sub" id="statTeamAvgSub"></span>
                </div>
            </div>
            <button type="button" class="summary-card" id="cardPending" title="Show pending members">
                <div class="card-icon-wrap dark"><svg class="icon" aria-hidden="true"><use href="#i-alert-circle"/></svg></div>
                <div class="card-info">
                    <span class="card-label">Pending Evaluations</span>
                    <strong class="card-value" id="statPendingCount" data-val="0">0 Members</strong>
                    <span class="card-sub">Click to filter</span>
                </div>
            </button>
            <div class="summary-card">
                <div class="card-icon-wrap green"><svg class="icon" aria-hidden="true"><use href="#i-user"/></svg></div>
                <div class="card-info">
                    <span class="card-label">Leader Rating Avg</span>
                    <strong class="card-value" id="statLeaderAvg" data-val="0">--</strong>
                    <span class="card-sub" id="statLeaderAvgSub"></span>
                </div>
            </div>
            <button type="button" class="summary-card" id="cardTop" title="Inspect top performer">
                <div class="card-icon-wrap gold"><svg class="icon" aria-hidden="true"><use href="#i-award"/></svg></div>
                <div class="card-info">
                    <span class="card-label">Top Performer</span>
                    <strong class="card-value" id="statTopStaff">None yet</strong>
                    <span class="card-sub">Click to inspect</span>
                </div>
            </button>
        </section>

        <!-- MAIN TABLE CARD -->
        <section class="breakdown-card reveal" style="--i:3" aria-labelledby="pageTitle">

            <div class="breakdown-title-bar">
                <div class="title-meta">
                    <h1 class="page-title" id="pageTitle">{{ strtoupper($seedData['deptName'] ?? 'WEBTECH') }} TEAM EVALUATION &amp; STATUS</h1>
                    <span class="subtitle">Real-time status overview of individual team member task, attendance, and leader evaluation ratings.</span>
                </div>
                <button type="button" class="btn-export" id="btnExportCSV" title="Export the rows currently shown as CSV">
                    <svg class="icon" aria-hidden="true"><use href="#i-download"/></svg>
                    <span>Export CSV</span>
                </button>
            </div>

            <div class="table-controls-row">
                <div class="search-input-wrap">
                    <svg class="icon search-icon" aria-hidden="true"><use href="#i-search"/></svg>
                    <input type="search" id="searchInput" placeholder="Search staff name..." aria-label="Search staff members" autocomplete="off">
                    <button type="button" class="search-clear" id="searchClear" aria-label="Clear search" hidden><svg class="icon" aria-hidden="true"><use href="#i-x"/></svg></button>
                    <span class="kbd" aria-hidden="true">/</span>
                </div>

                <div class="filter-pills" role="group" aria-label="Filter by status">
                    <button type="button" class="pill-btn" data-filter="all" aria-pressed="true">All <span id="cntAll">0</span></button>
                    <button type="button" class="pill-btn" data-filter="completed" aria-pressed="false">Completed <span id="cntCompleted">0</span></button>
                    <button type="button" class="pill-btn" data-filter="pending" aria-pressed="false">Pending <span id="cntPending">0</span></button>
                </div>
            </div>
            <p class="result-meta" id="resultMeta" aria-live="polite"></p>

            <div class="table-responsive-wrapper" tabindex="0" role="region" aria-labelledby="pageTitle">
                <table class="breakdown-table" id="breakdownTable">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 60px;">NO</th>
                            <th scope="col" style="width: 190px;" aria-sort="none"><button type="button" class="sort-btn" data-sort="name">STAFF NAME<svg class="icon sort-icon" aria-hidden="true"><use href="#i-sort"/></svg></button></th>
                            <th scope="col" style="width: 130px;" aria-sort="none"><button type="button" class="sort-btn" data-sort="tasks">TASKS (/{{ $seedData['weights']['tasks'] ?? 40 }})<svg class="icon sort-icon" aria-hidden="true"><use href="#i-sort"/></svg></button></th>
                            <th scope="col" style="width: 150px;" aria-sort="none"><button type="button" class="sort-btn" data-sort="attendance">ATTENDANCE (/{{ $seedData['weights']['attendance'] ?? 20 }})<svg class="icon sort-icon" aria-hidden="true"><use href="#i-sort"/></svg></button></th>
                            <th scope="col" style="width: 160px;" aria-sort="none"><button type="button" class="sort-btn" data-sort="rating">LEADER (/{{ $seedData['weights']['leader'] ?? 40 }})<svg class="icon sort-icon" aria-hidden="true"><use href="#i-sort"/></svg></button></th>
                            <th scope="col" style="width: 140px;" aria-sort="none"><button type="button" class="sort-btn" data-sort="total">TOTAL SCORE<svg class="icon sort-icon" aria-hidden="true"><use href="#i-sort"/></svg></button></th>
                            <th scope="col" style="width: 130px;">STATUS</th>
                            <th scope="col" style="width: 120px;">ACTION</th>
                        </tr>
                    </thead>
                    <tbody id="breakdownTbody" aria-live="polite"></tbody>
                </table>
            </div>

        </section>
    </main>
@endsection

@push('modals')
    <!-- STAFF INSPECTION DIALOG -->
    <dialog class="detail-dialog" id="detailDialog" aria-labelledby="dlgTitle">
        <div class="dialog-header">
            <h3 id="dlgTitle"><svg class="icon" aria-hidden="true"><use href="#i-eye"/></svg>Staff Team Status Details</h3>
            <button type="button" class="dialog-close" id="dialogCloseX" aria-label="Close dialog"><svg class="icon" aria-hidden="true"><use href="#i-x"/></svg></button>
        </div>

        <div class="dialog-body">
            <div class="dialog-content" id="dlgContent">
                <div class="dialog-user-badge">
                    <div>
                        <strong id="dlgStaffName">STAFF NAME</strong>
                        <span class="dept" id="dlgStaffDept">{{ $seedData['deptLabel'] ?? 'WebTech' }} Department</span>
                    </div>
                    <div class="dialog-tags" id="dlgTags"></div>
                </div>

                <div class="dialog-metrics-grid">
                    <div class="metric-box">
                        <span class="m-label" id="dlgTaskLabel">Tasks ({{ $seedData['weights']['tasks'] ?? 40 }}%)</span>
                        <span class="m-val" id="dlgTaskVal">-</span>
                        <div class="meter"><i id="dlgTaskBar"></i></div>
                    </div>
                    <div class="metric-box">
                        <span class="m-label" id="dlgAttLabel">Attendance ({{ $seedData['weights']['attendance'] ?? 20 }}%)</span>
                        <span class="m-val" id="dlgAttVal">-</span>
                        <div class="meter"><i id="dlgAttBar"></i></div>
                    </div>
                    <div class="metric-box">
                        <span class="m-label" id="dlgLeaderLabel">Leader Rating ({{ $seedData['weights']['leader'] ?? 40 }}%)</span>
                        <span class="m-val" id="dlgLeaderVal">-</span>
                        <div class="meter"><i id="dlgLeaderBar"></i></div>
                    </div>
                    <div class="metric-box">
                        <span class="m-label">Position in team</span>
                        <span class="m-val" id="dlgRankVal">-</span>
                        <div class="meter"><i id="dlgRankBar"></i></div>
                    </div>
                    <div class="metric-box highlight">
                        <span class="m-label">Overall projected</span>
                        <span class="m-val" id="dlgTotalVal">-</span>
                        <div class="stack-mini" id="dlgStack" aria-hidden="true"></div>
                    </div>
                </div>

                <div class="insight-row" id="dlgInsights"></div>
            </div>
        </div>

        <div class="dialog-footer">
            <div class="dialog-nav">
                <button type="button" id="dlgPrev" aria-label="Previous team member"><svg class="icon" aria-hidden="true"><use href="#i-chev-l"/></svg></button>
                <span class="pos" id="dlgPos"></span>
                <button type="button" id="dlgNext" aria-label="Next team member"><svg class="icon" aria-hidden="true"><use href="#i-chev-r"/></svg></button>
            </div>
            <button type="button" class="btn-modal-secondary" id="dialogCloseBtn">Close</button>
            <a href="{{ route('leader.input_rating') }}" class="btn-modal-primary" id="dialogGoEval">
                <span id="dialogGoLabel">Evaluate Member</span>
                <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"/></svg>
            </a>
        </div>
    </dialog>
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
        const icon = (name, cls = '') => `<svg class="icon ${cls}" aria-hidden="true"><use href="#i-${name}"/></svg>`;
        const round1 = n => Math.round(n * 10) / 10;

        function esc(s) {
            if (s === null || s === undefined) return '';
            const d = document.createElement('div');
            d.textContent = String(s);
            return d.innerHTML
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function animateNumber(el, to, fmt) {
            if (!el) return;
            const from = parseFloat(el.dataset.val) || 0;
            el.dataset.val = to;
            if (prefersReduced || from === to) { el.textContent = fmt(to); return; }
            const start = performance.now(), dur = 700;
            const step = now => {
                const p = Math.min((now - start) / dur, 1);
                el.textContent = fmt(from + (to - from) * (1 - Math.pow(1 - p, 3)));
                if (p < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        }

        function getToastRegion() {
            let region = byId('toastRegion');
            if (!region) {
                region = document.createElement('div');
                region.id = 'toastRegion';
                region.className = 'toast-region';
                region.style.cssText = 'position:fixed;bottom:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:8px;';
                document.body.appendChild(region);
            }
            return region;
        }

        function toast(text, type = 'info', duration = 3200) {
            const el = document.createElement('div');
            el.className = 'toast ' + type;
            el.innerHTML = `${icon(type === 'success' ? 'check' : type === 'error' ? 'alert-circle' : 'info')}<span>${esc(text)}</span>
                <button type="button" class="toast-close" aria-label="Dismiss notification">${icon('x')}</button>`;
            const close = () => { el.classList.add('out'); setTimeout(() => el.remove(), prefersReduced ? 0 : 220); };
            el.querySelector('.toast-close').addEventListener('click', close);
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

        let currentFilter = 'all', currentSearch = '', sort = { key: null, asc: true };
        let animateRows = true, flashId = null, dialogOrder = [], dialogId = null;

        const SORT_FIELD = { name: 'name', tasks: 'task', attendance: 'att', rating: 'leader', total: 'total' };

        function derived() {
            const rows = breakdownData.map(d => {
                const pending = d.leader === null || d.leader === undefined;
                return {
                    ...d,
                    task: Number(d.task || 0),
                    att: Number(d.att || 0),
                    leader: pending ? null : Number(d.leader),
                    remark: d.remark || '',
                    pending,
                    status: pending ? 'PENDING' : 'COMPLETE',
                    total: pending ? null : round1(Number(d.task || 0) + Number(d.att || 0) + Number(d.leader))
                };
            });
            const done = rows.filter(r => !r.pending).sort((a, b) => b.total - a.total);
            done.forEach((r, i) => { r.rank = i + 1; });
            const avg = done.length ? round1(done.reduce((a, r) => a + r.total, 0) / done.length) : null;
            return { rows, done, avg, top: done[0] || null };
        }

        function tierFor(total) {
            const t = dbThresholds;
            return total >= t.gold ? ['gold', 'Gold tier']
                 : total >= t.silver ? ['silver', 'Silver tier']
                 : total >= t.bronze ? ['bronze', 'Bronze tier']
                 : ['none', 'Below badge range'];
        }

        function renderSummaryStats() {
            const { rows, done, avg, top } = derived();
            const pending = rows.length - done.length;

            if (avg !== null) animateNumber(byId('statTeamAvg'), avg, v => v.toFixed(1) + '%');
            else byId('statTeamAvg').textContent = '--';
            byId('statTeamAvgSub').textContent = rows.length ? `Based on ${done.length} of ${rows.length} completed` : '';

            animateNumber(byId('statPendingCount'), pending, v => { const n = Math.round(v); return `${n} Member${n === 1 ? '' : 's'}`; });
            byId('cardPending').disabled = pending === 0;

            if (done.length) {
                const l = done.reduce((a, r) => a + r.leader, 0) / done.length;
                animateNumber(byId('statLeaderAvg'), round1(l), v => `${v.toFixed(1)} / ${MAX.leader}`);
                byId('statLeaderAvgSub').textContent = `${Math.round(l / Math.max(1, MAX.leader) * 100)}% of maximum`;
            } else {
                byId('statLeaderAvg').textContent = '--';
                byId('statLeaderAvgSub').textContent = '';
            }

            byId('statTopStaff').textContent = top ? `${top.name} (${top.total.toFixed(1)}%)` : 'None yet';
            byId('cardTop').disabled = !top;
        }

        function visibleRows() {
            const { rows } = derived(), q = currentSearch.toLowerCase();
            let list = rows.filter(r => (currentFilter === 'all' || (currentFilter === 'completed' ? !r.pending : r.pending)) && (!q || r.name.toLowerCase().includes(q)));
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

        const scoreCell = (v, max, i) => `<div class="score-cell"><span>${v.toFixed(1)} <small>/ ${max}</small></span><div class="meter"><i style="--p:${Math.min(v / Math.max(1, max), 1)};--i:${i}"></i></div></div>`;

        function renderTable() {
            const { rows, top } = derived(), tbody = byId('breakdownTbody'), list = visibleRows();
            if (!tbody) return;

            byId('cntAll').textContent = rows.length;
            byId('cntCompleted').textContent = rows.filter(r => !r.pending).length;
            byId('cntPending').textContent = rows.filter(r => r.pending).length;
            document.querySelectorAll('.pill-btn').forEach(b => b.setAttribute('aria-pressed', String(b.dataset.filter === currentFilter)));
            document.querySelectorAll('th[aria-sort]').forEach(th => {
                const b = th.querySelector('.sort-btn'), on = b.dataset.sort === sort.key;
                th.setAttribute('aria-sort', on ? (sort.asc ? 'ascending' : 'descending') : 'none');
                b.querySelector('use').setAttribute('href', on ? (sort.asc ? '#i-arrow-up' : '#i-arrow-down') : '#i-sort');
            });
            byId('resultMeta').textContent = rows.length ? `Showing ${list.length} of ${rows.length} team members` : '';
            byId('btnExportCSV').disabled = !list.length;

            if (!list.length) {
                tbody.innerHTML = `<tr><td colspan="8" class="empty-msg">${icon('inbox')}No team members match your criteria.</td></tr>`;
                return;
            }

            tbody.innerHTML = list.map((r, i) => {
                const stack = r.pending ? '' : `<div class="stack-mini" title="Task ${r.task} · Attendance ${r.att} · Leader ${r.leader}">
                    <i class="s-task" style="width:${r.task}%"></i><i class="s-att" style="width:${r.att}%"></i><i class="s-leader" style="width:${r.leader}%"></i></div>`;
                return `
                    <tr class="table-row-item ${animateRows ? 'enter' : ''} ${r.pending ? 'pending' : ''} ${String(r.id) === String(flashId) ? 'flash' : ''}" style="--i:${i}" data-id="${esc(r.id)}">
                        <td class="col-center"><strong>${i + 1}</strong></td>
                        <td><strong class="staff-name">${highlight(r.name, currentSearch)}${top && String(top.id) === String(r.id) ? `<span class="crown" title="Top performer">${icon('crown')}</span>` : ''}</strong></td>
                        <td class="col-center">${scoreCell(r.task, MAX.task, i)}</td>
                        <td class="col-center">${scoreCell(r.att, MAX.att, i)}</td>
                        <td class="col-center">${r.pending ? `<span class="pending-tag">${icon('clock')}PENDING</span>` : scoreCell(r.leader, MAX.leader, i)}</td>
                        <td class="col-center">${r.pending ? '<span class="dash">--</span>' : `<div class="score-cell"><strong>${r.total.toFixed(1)}%</strong>${stack}</div>`}</td>
                        <td class="col-center"><span class="status-pill ${r.pending ? 'pending' : 'complete'}">${icon(r.pending ? 'clock' : 'check')}${r.pending ? 'PENDING' : 'COMPLETE'}</span></td>
                        <td class="col-center"><button type="button" class="btn-inspect" data-inspect="${esc(r.id)}" aria-label="Inspect ${esc(r.name)}">${icon('eye')}Inspect</button></td>
                    </tr>`;
            }).join('');
            animateRows = false;
            flashId = null;
        }

        function renderAll() {
            renderSummaryStats();
            renderTable();
        }

        function openDetailModal(id, { keepOrder = false } = {}) {
            const { rows, done, avg } = derived();
            const r = rows.find(x => String(x.id) === String(id));
            if (!r) return;
            if (!keepOrder) {
                dialogOrder = visibleRows().map(x => String(x.id));
                if (!dialogOrder.includes(String(r.id))) dialogOrder = rows.map(x => String(x.id));
            }
            dialogId = String(r.id);

            byId('dlgStaffName').textContent = r.name;
            byId('dlgStaffDept').textContent = `${DEPT} Department`;
            byId('dlgTaskLabel').textContent = `Tasks (${MAX.task}%)`;
            byId('dlgAttLabel').textContent = `Attendance (${MAX.att}%)`;
            byId('dlgLeaderLabel').textContent = `Leader Rating (${MAX.leader}%)`;

            const setMetric = (valId, barId, v, max) => {
                byId(valId).textContent = v === null ? '(PENDING)' : `${v.toFixed(1)} / ${max}`;
                byId(barId).style.setProperty('--p', v === null ? 0 : Math.min(v / Math.max(1, max), 1));
            };
            setMetric('dlgTaskVal', 'dlgTaskBar', r.task, MAX.task);
            setMetric('dlgAttVal', 'dlgAttBar', r.att, MAX.att);
            setMetric('dlgLeaderVal', 'dlgLeaderBar', r.leader, MAX.leader);
            byId('dlgRankVal').textContent = r.pending ? '-' : `#${r.rank} of ${done.length}`;
            byId('dlgRankBar').style.setProperty('--p', r.pending || done.length < 2 ? (r.pending ? 0 : 1) : 1 - (r.rank - 1) / (done.length - 1));
            byId('dlgTotalVal').textContent = r.pending ? '--' : `${r.total.toFixed(1)}%`;
            byId('dlgStack').innerHTML = r.pending ? '' : `<i class="s-task" style="width:${r.task}%"></i><i class="s-att" style="width:${r.att}%"></i><i class="s-leader" style="width:${r.leader}%"></i>`;

            const [tc, tl] = r.pending ? ['none', 'Awaiting leader rating'] : tierFor(r.total);
            byId('dlgTags').innerHTML = `<span class="status-pill ${r.pending ? 'pending' : 'complete'}">${icon(r.pending ? 'clock' : 'check')}${r.status}</span>
                <span class="tier-tag ${tc}">${tc === 'none' ? '' : icon('medal')}${tl}</span>`;

            const ins = [];
            if (!r.pending && avg !== null) {
                const d = round1(r.total - avg);
                ins.push(d === 0 ? `<span>${icon('activity')}On par with the team average</span>`
                    : `<span class="${d > 0 ? 'up' : 'down'}">${icon(d > 0 ? 'arrow-up' : 'arrow-down')}${Math.abs(d).toFixed(1)} pts ${d > 0 ? 'above' : 'below'} team average (${avg.toFixed(1)}%)</span>`);
            } else if (r.pending) {
                ins.push(`<span class="down">${icon('alert-circle')}The leader rating (${MAX.leader}%) is still missing</span>`);
            }
            if (r.remark) {
                ins.push(`<span style="display:block;width:100%;margin-top:6px;padding:8px 10px;background:#f8fafc;border-left:3px solid #2563eb;border-radius:6px;color:#1e293b;"><strong>Leader Remarks:</strong> ${esc(r.remark)}</span>`);
            }
            byId('dlgInsights').innerHTML = ins.join('');

            byId('dialogGoEval').href = `${INPUT_KPI_URL}?worker_id=${encodeURIComponent(r.id)}`;
            byId('dialogGoLabel').textContent = r.pending ? 'Evaluate Member' : 'Revise Evaluation';

            const pos = dialogOrder.indexOf(String(r.id));
            byId('dlgPos').textContent = `${pos + 1} / ${dialogOrder.length}`;
            byId('dlgPrev').disabled = pos <= 0;
            byId('dlgNext').disabled = pos >= dialogOrder.length - 1;

            const c = byId('dlgContent'); c.classList.remove('swap'); void c.offsetWidth; if (keepOrder) c.classList.add('swap');
            const dlg = byId('detailDialog');
            if (!dlg.open) { if (typeof dlg.showModal === 'function') dlg.showModal(); else window.alert(`Staff overview: ${r.name}`); }
        }

        function stepDialog(delta) {
            const pos = dialogOrder.indexOf(String(dialogId)) + delta;
            if (pos >= 0 && pos < dialogOrder.length) openDetailModal(dialogOrder[pos], { keepOrder: true });
        }

        function exportToCSV() {
            const list = visibleRows();
            if (!list.length) return;
            const q = v => `"${String(v).split('"').join('""')}"`;
            const headers = ['NO', 'STAFF NAME', `TASKS (/${MAX.task})`, `ATTENDANCE (/${MAX.att})`, `LEADER RATING (/${MAX.leader})`, 'TOTAL SCORE (%)', 'STATUS', 'REMARKS'];
            const lines = list.map((r, i) => [i + 1, r.name, r.task.toFixed(1), r.att.toFixed(1), r.pending ? 'PENDING' : r.leader.toFixed(1), r.pending ? '' : r.total.toFixed(1), r.status, r.remark || ''].map(q).join(','));
            const blob = new Blob(['\ufeff' + [headers.map(q).join(','), ...lines].join('\r\n')], { type: 'text/csv;charset=utf-8' });
            const url = URL.createObjectURL(blob), a = document.createElement('a');
            a.href = url;
            a.download = `${DEPT}_Team_Status_${new Date().toISOString().slice(0, 10)}.csv`;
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
                : syncState === 'error' ? (lastSync ? `Sync failed (last synced ${relTime(lastSync)})` : 'Sync failed')
                : `Synced ${lastSync ? relTime(lastSync) : 'just now'}`;
            if (btn) btn.setAttribute('aria-label', syncState === 'error' ? 'Retry sync' : 'Refresh data');
        }

        async function syncTeamStatus() {
            if (syncState === 'loading') return;
            syncState = 'loading';
            renderSync();

            try {
                const response = await fetch(DATA_ENDPOINT, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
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

                animateRows = true;
                renderAll();
                const dlg = byId('detailDialog');
                if (dlg && dlg.open && dialogId) openDetailModal(dialogId, { keepOrder: true });

                lastSync = Date.now();
                syncState = 'ok';
                toast('Team status synced with database.', 'success');
            } catch (err) {
                console.error('[TeamStatus] Sync error:', err);
                window.location.reload();
                return;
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

            const search = byId('searchInput');
            if (search) {
                search.addEventListener('input', () => setSearch(search.value.trim()));
                search.addEventListener('keydown', e => { if (e.key === 'Escape' && search.value) { e.stopPropagation(); setSearch(''); } });
            }
            const searchClear = byId('searchClear');
            if (searchClear) searchClear.addEventListener('click', () => { setSearch(''); search.focus(); });

            document.addEventListener('keydown', e => {
                if (e.key === '/' && !/^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement.tagName) && !byId('detailDialog').open) {
                    e.preventDefault();
                    if (search) search.focus();
                }
            });

            document.querySelectorAll('.pill-btn').forEach(b => b.addEventListener('click', () => {
                currentFilter = b.dataset.filter;
                animateRows = true;
                renderTable();
            }));

            byId('cardPending').addEventListener('click', () => {
                currentFilter = 'pending';
                animateRows = true;
                renderTable();
                byId('breakdownTable').scrollIntoView({ behavior: prefersReduced ? 'auto' : 'smooth', block: 'center' });
            });

            byId('cardTop').addEventListener('click', () => {
                const t = derived().top;
                if (t) openDetailModal(t.id);
            });

            document.querySelectorAll('.sort-btn').forEach(b => b.addEventListener('click', () => {
                const k = b.dataset.sort;
                if (sort.key !== k) sort = { key: k, asc: true };
                else if (sort.asc) sort.asc = false;
                else sort = { key: null, asc: true };
                animateRows = true;
                renderTable();
            }));

            byId('breakdownTbody').addEventListener('click', e => {
                const row = e.target.closest('tr[data-id]');
                if (row) openDetailModal(row.dataset.id);
            });

            byId('btnExportCSV').addEventListener('click', exportToCSV);

            const dlg = byId('detailDialog');
            byId('dialogCloseX').addEventListener('click', () => dlg.close());
            byId('dialogCloseBtn').addEventListener('click', () => dlg.close());
            dlg.addEventListener('click', e => { if (e.target === dlg) dlg.close(); });
            byId('dlgPrev').addEventListener('click', () => stepDialog(-1));
            byId('dlgNext').addEventListener('click', () => stepDialog(1));
            dlg.addEventListener('keydown', e => { if (e.key === 'ArrowLeft') stepDialog(-1); if (e.key === 'ArrowRight') stepDialog(1); });

            renderAll();
            renderSync();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', init);
        } else {
            init();
        }
    })();
    </script>
@endpush