@extends('layouts.app')

@section('title', 'Department Reports - E-KPI System')

@php($sync = true)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/leader/reports.css') }}">
    <style>
        .rpt-quarter-banner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 14px;
            font-size: 0.84rem;
        }
        .rpt-quarter-banner.overdue {
            background: #fef2f2;
            border-color: #fecaca;
            color: #991b1b;
        }
        .rpt-quarter-banner.unlocked {
            background: #f0fdf4;
            border-color: #bbf7d0;
            color: #166534;
        }
        .rpt-quarter-banner.requested {
            background: #fffbeb;
            border-color: #fde68a;
            color: #92400e;
        }
        .rpt-q-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.74rem;
            font-weight: 800;
            background: #0f172a;
            color: #fff;
        }
        .btn-unlock-req {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fffbeb;
            color: #b45309;
            border: 1.5px solid #f59e0b;
            border-radius: 10px;
            padding: 9px 14px;
            font-size: 0.8rem;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .btn-unlock-req:hover {
            background: #fef3c7;
        }
        .btn-unlock-req:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }
        .confirm-summary-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
            margin: 12px 0;
        }
        .confirm-summary-cell {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 10px;
        }
        .confirm-summary-cell span {
            display: block;
            font-size: 0.68rem;
            text-transform: uppercase;
            color: #64748b;
            font-weight: 700;
        }
        .confirm-summary-cell strong {
            font-size: 0.9rem;
            color: #0f172a;
        }

        /* Elak bertindih bila print banyak pekerja */
        .print-staff-page {
            page-break-after: always;
            break-after: page;
        }
        .print-staff-page:last-child {
            page-break-after: auto;
            break-after: auto;
        }

    </style>
@endpush

@push('svg_symbols')
    <symbol id="i-report" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 17v-5M12 17v-7M16 17v-3"/></symbol>
    <symbol id="i-printer" viewBox="0 0 24 24"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></symbol>
    <symbol id="i-send" viewBox="0 0 24 24"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></symbol>
    <symbol id="i-alert-circle" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></symbol>
    <symbol id="i-alert" viewBox="0 0 24 24"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/></symbol>
    <symbol id="i-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></symbol>
    <symbol id="i-x" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
    <symbol id="i-loader" viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-6.2-8.6"/></symbol>
    <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></symbol>
    <symbol id="i-chev-d" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></symbol>
    <symbol id="i-arrow-right" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></symbol>
    <symbol id="i-download" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5"/><path d="M12 15V3"/></symbol>
    <symbol id="i-lock" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></symbol>
    <symbol id="i-unlock" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></symbol>
    <symbol id="i-edit" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></symbol>
    <symbol id="i-award" viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.5 13.5 17 22l-5-3-5 3 1.5-8.5"/></symbol>
@endpush

@section('content')
    <main class="reports-container" id="main">

        <section class="report-card primary-accent reveal" style="--i:2">

            <!-- HEADER -->
            <div class="card-header">
                <div class="title-group">
                    <svg class="icon" aria-hidden="true"><use href="#i-report"/></svg>
                    <h2>DEPARTMENT REPORTS</h2>
                </div>
                <div class="month-selector">
                    <label for="monthSelect">SELECT REPORT MONTH :</label>
                    <select id="monthSelect" class="month-dropdown">
                        @foreach(($seedData['monthKeys'] ?? []) as $mk)
                            <option value="{{ $mk }}" {{ ($seedData['defaultMonth'] ?? '') === $mk ? 'selected' : '' }}>{{ str_replace('_', ' ', $mk) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- QUARTER DEADLINE & HR LOCK STATUS BANNER -->
            <div class="rpt-quarter-banner" id="quarterBanner">
                <div class="banner-left">
                    <span class="rpt-q-pill" id="bannerQuarterPill">Q1</span>
                    <span id="bannerDeadlineText">HR Submission Due Date: <strong>-</strong></span>
                </div>
                <div id="bannerLockStateText" class="banner-lock-state"></div>
            </div>

            <!-- STATS BAR -->
            <div class="stats-bar">
                <div class="stat-pill"><span class="stat-label">DEPARTMENT AVERAGE</span><strong class="stat-value" id="statAvg">-</strong></div>
                <div class="stat-pill"><span class="stat-label">COMPLETED EVALUATIONS</span><strong class="stat-value" id="statComp">0 of 0</strong><div class="stat-bar" aria-hidden="true"><i id="statBar"></i></div></div>
                <div class="stat-pill"><span class="stat-label">GOLD QUALIFIERS</span><strong class="stat-value" id="statGold">0</strong></div>
                <div class="stat-pill"><span class="stat-label">HR SUBMISSION</span><strong class="stat-value" id="statHr">Pending</strong></div>
            </div>

            <!-- FILTER + SEARCH BAR -->
            <div class="controls-bar">
                <div class="seg" role="group" aria-label="Filter by status">
                    <button type="button" class="seg-btn active" data-filter="all">All <span class="seg-count" id="cAll">0</span></button>
                    <button type="button" class="seg-btn" data-filter="pending">Pending <span class="seg-count" id="cPending">0</span></button>
                    <button type="button" class="seg-btn" data-filter="complete">Completed <span class="seg-count" id="cComplete">0</span></button>
                </div>
                <div class="search-box">
                    <svg class="icon" aria-hidden="true"><use href="#i-search"/></svg>
                    <input type="search" id="searchInput" placeholder="Search staff or ID..." aria-label="Search staff">
                </div>
            </div>

            <!-- REPORT TABLE -->
            <div class="table-container" tabindex="0" role="region" aria-label="Department KPI report">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th scope="col" class="sortable" data-sort="name"><button type="button" class="sort-btn">STAFF NAME <span class="sort-ind" aria-hidden="true"></span></button></th>
                            <th scope="col" class="sortable col-num" data-sort="task"><button type="button" class="sort-btn">TASK (/<span id="thTaskMax">{{ $seedData['weights']['tasks'] ?? 40 }}</span>)<span class="sort-ind" aria-hidden="true"></span></button></th>
                            <th scope="col" class="sortable col-num" data-sort="att"><button type="button" class="sort-btn">ATTENDANCE (/<span id="thAttMax">{{ $seedData['weights']['attendance'] ?? 20 }}</span>)<span class="sort-ind" aria-hidden="true"></span></button></th>
                            <th scope="col" class="sortable col-num" data-sort="leader"><button type="button" class="sort-btn">LEADER (/<span id="thLeaderMax">{{ $seedData['weights']['leader'] ?? 40 }}</span>)<span class="sort-ind" aria-hidden="true"></span></button></th>
                            <th scope="col" class="sortable col-num" data-sort="total"><button type="button" class="sort-btn">TOTAL KPI <span class="sort-ind" aria-hidden="true"></span></button></th>
                            <th scope="col" class="sortable col-status" data-sort="status"><button type="button" class="sort-btn">STATUS <span class="sort-ind" aria-hidden="true"></span></button></th>
                        </tr>
                    </thead>
                    <tbody id="reportTableBody"></tbody>
                </table>
            </div>

            <!-- ACTION FOOTER -->
            <div class="report-footer">
                <span class="submit-hint" id="submitHint" aria-live="polite"></span>
                <div class="footer-actions">
                    <button type="button" class="btn-unlock-req" id="btnRequestUnlock" hidden>
                        <svg class="icon" aria-hidden="true"><use href="#i-unlock"/></svg>
                        <span id="btnUnlockText">REQUEST UNLOCK FROM HR</span>
                    </button>
                    <button type="button" class="btn-action btn-export" id="btnExportCsv">
                        <svg class="icon btn-icon" aria-hidden="true"><use href="#i-download"/></svg>
                        <span>EXPORT CSV</span>
                    </button>
                    <button type="button" class="btn-action btn-print" id="btnPrintReport">
                        <svg class="icon btn-icon" aria-hidden="true"><use href="#i-printer"/></svg>
                        <span>PRINT REPORT</span>
                    </button>
                    <button type="button" class="btn-action btn-submit-hr" id="btnSubmitHr">
                        <svg class="icon btn-icon" aria-hidden="true"><use href="#i-send"/></svg>
                        <svg class="icon btn-spinner" aria-hidden="true"><use href="#i-loader"/></svg>
                        <span id="submitHrLabel">SUBMIT REPORT TO HR</span>
                    </button>
                    <button type="button" class="btn-action btn-print" id="btnPrintAllStaff">
                        <svg class="icon btn-icon" aria-hidden="true"><use href="#i-printer"/></svg>
                        <span>PRINT FOR ALL STAFF</span>
                    </button>
                </div>
            </div>

        </section>

    </main>
    <div id="printSheet" aria-hidden="true"></div>
@endsection

@push('modals')
    <!-- CONFIRMATION MODAL BEFORE SUBMITTING TO HR -->
    <dialog class="dept-dialog confirm-dialog" id="hrConfirmDialog" aria-labelledby="hrConfirmTitle" aria-describedby="hrConfirmDesc">
        <form method="dialog">
            <div class="confirm-body confirm-body-top">
                <div class="confirm-icon"><svg class="icon" aria-hidden="true"><use href="#i-send"/></svg></div>
                <div class="confirm-content">
                    <h3 id="hrConfirmTitle">Confirm Quarterly / Monthly Submission to HR?</h3>
                    <p id="hrConfirmDesc" class="confirm-desc-spaced"></p>
                    <div class="confirm-summary-grid" id="hrConfirmGrid"></div>
                    <div class="confirm-warning-box">
                        <strong>Important:</strong> Once submitted to HR, all ratings and task counts for this period will be <strong>locked</strong>. Any future edits require HR unlock approval.
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" value="cancel" class="btn-modal-secondary">Cancel &amp; Review</button>
                <button type="submit" value="confirm" class="btn-modal-primary">Yes, Submit &amp; Lock Report</button>
            </div>
        </form>
    </dialog>

    <!-- REQUEST UNLOCK FROM HR MODAL -->
    <dialog class="dept-dialog confirm-dialog" id="unlockRequestDialog" aria-labelledby="unlockReqTitle">
        <form id="unlockRequestForm">
            <div class="confirm-body confirm-body-top">
                <div class="confirm-icon confirm-icon-amber"><svg class="icon" aria-hidden="true"><use href="#i-unlock"/></svg></div>
                <div class="confirm-content">
                    <h3 id="unlockReqTitle">Request Report Unlock from HR</h3>
                    <p class="unlock-subtext">
                        Explain why you need to revise ratings or task counts after HR submission. HR will be notified immediately.
                    </p>
                    <div class="unlock-field-wrap">
                        <label for="unlockReasonInput" class="unlock-label">
                            Reason for Revision (min. 10 characters) *
                        </label>
                        <textarea id="unlockReasonInput" rows="4" required minlength="10" maxlength="500"
                                  placeholder="e.g., Need to update hard task completion count for staff after late client sign-off..."
                                  class="unlock-textarea"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-secondary" id="btnCancelUnlockReq">Cancel</button>
                <button type="submit" class="btn-modal-primary btn-modal-amber" id="btnSendUnlockReq">Send Unlock Request</button>
            </div>
        </form>
    </dialog>
@endpush

@push('scripts')
    <script type="application/json" id="laravelReportsSeed">
        @json($seedData)
    </script>

    <script>
    (function () {
        const $ = id => document.getElementById(id);
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const icon = (name, cls = '') => `<svg class="icon ${cls}" aria-hidden="true"><use href="#i-${name}"/></svg>`;
        const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        }[c]));
        const round1 = n => Math.round(n * 10) / 10;
        const pad = n => String(n).padStart(2, '0');
        const fmtDateTime = d => {
            if (!d) return '-';
            const dt = d instanceof Date ? d : new Date(d);
            if (isNaN(dt.getTime())) return '-';
            return `${pad(dt.getDate())}/${pad(dt.getMonth() + 1)}/${dt.getFullYear()}, ${pad(dt.getHours())}:${pad(dt.getMinutes())}`;
        };

        const ROUTES = {
            data: @json(route('leader.reports.data')),
            submit: @json(route('leader.reports.submit')),
            unlockRequest: @json(route('leader.reports.unlock_request')),
            inputRating: @json(route('leader.input_rating')),
            aiInsight: @json(route('leader.reports.ai_insight'))
        };

        const PRINT_LOGO_URL = @json(asset('assets/ILMgroups-logo-4.png'));

        function getToastRegion() {
            let region = $('toastRegion');
            if (!region) {
                region = document.createElement('div');
                region.id = 'toastRegion';
                region.className = 'toast-region';
                region.style.cssText = 'position:fixed;bottom:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:8px;';
                document.body.appendChild(region);
            }
            return region;
        }

        function toast(text, type = 'success', { duration = 3500 } = {}) {
            const el = document.createElement('div');
            el.className = 'toast ' + type;
            el.innerHTML = `${icon(type === 'success' ? 'check' : type === 'error' ? 'alert-circle' : 'info')}<span>${esc(text)}</span>
                <button type="button" class="toast-close" aria-label="Dismiss notification">${icon('x')}</button>`;
            const close = () => { el.classList.add('out'); setTimeout(() => el.remove(), prefersReduced ? 0 : 220); };
            el.querySelector('.toast-close').addEventListener('click', close);
            getToastRegion().appendChild(el);
            setTimeout(close, duration);
        }

        let seedPayload = {};
        try {
            const rawSeed = $('laravelReportsSeed')?.textContent || '{}';
            seedPayload = JSON.parse(rawSeed);
        } catch (e) {
            console.error('Seed parse error:', e);
        }

        function getWeights() {
            const w = seedPayload.weights || {};
            return {
                tasks: Number(w.tasks ?? 40),
                attendance: Number(w.attendance ?? 20),
                leader: Number(w.leader ?? 40)
            };
        }

        const state = {
            month: seedPayload.defaultMonth || 'MARCH_2026',
            filter: 'all',
            search: '',
            sort: { key: 'name', dir: 'asc' },
            expanded: new Set(),
            reports: seedPayload.months || {},
            thresholds: seedPayload.thresholds || { gold: 85, silver: 75, bronze: 65 }
        };

        const report = () => state.reports[state.month] || {
            title: state.month.replace(/_/g, ' '),
            quarter: 'Q1',
            dueDateLabel: '-',
            daysLeft: 0,
            isOverdue: false,
            submittedAt: null,
            submittedBy: seedPayload.leaderName || 'Team Leader',
            lockStatus: 'OPEN',
            unlockReason: null,
            draftAt: null,
            syncAt: null,
            staff: []
        };

        const totalOf = s => s.leader === null ? null : round1((Number(s.task) || 0) + (Number(s.att) || 0) + (Number(s.leader) || 0));

        function tierOf(total) {
            if (total === null) return { key: 'pending', label: 'PENDING', icon: 'clock', rank: 4 };
            const t = state.thresholds;
            if (total >= t.gold)   return { key: 'gold',   label: 'GOLD QUALIFIER',   icon: 'award', rank: 1 };
            if (total >= t.silver) return { key: 'silver', label: 'SILVER QUALIFIER', icon: 'award', rank: 2 };
            if (total >= t.bronze) return { key: 'bronze', label: 'BRONZE QUALIFIER', icon: 'award', rank: 3 };
            return { key: 'below', label: 'BELOW TARGET', icon: 'alert-circle', rank: 5 };
        }

        function visibleStaff() {
            const q = state.search.trim().toLowerCase();
            return (report().staff || [])
                .map(s => ({ ...s, total: totalOf(s), tier: tierOf(totalOf(s)) }))
                .filter(s => {
                    if (state.filter === 'pending' && s.leader !== null) return false;
                    if (state.filter === 'complete' && s.leader === null) return false;
                    if (q && !s.name.toLowerCase().includes(q) && !(s.empId || '').toLowerCase().includes(q)) return false;
                    return true;
                })
                .sort((a, b) => {
                    const { key, dir } = state.sort, sign = dir === 'asc' ? 1 : -1;
                    if (key === 'name') return sign * a.name.localeCompare(b.name);
                    if (key === 'status') return sign * (a.tier.rank - b.tier.rank || a.name.localeCompare(b.name));
                    const va = a[key], vb = b[key];
                    if (va === null && vb === null) return a.name.localeCompare(b.name);
                    if (va === null) return 1;
                    if (vb === null) return -1;
                    return sign * (va - vb);
                });
        }

        function renderQuarterBanner(r) {
            const banner = $('quarterBanner');
            const pill = $('bannerQuarterPill');
            const dueText = $('bannerDeadlineText');
            const lockText = $('bannerLockStateText');
            if (!banner) return;

            const lockStatus = (r.lockStatus || 'OPEN').toUpperCase();
            banner.className = 'rpt-quarter-banner ' + (
                lockStatus === 'UNLOCKED' ? 'unlocked' :
                lockStatus === 'REQUESTED' ? 'requested' :
                r.isOverdue && !r.submittedAt ? 'overdue' : ''
            );

            if (pill) pill.textContent = r.quarter || 'Q1';
            if (dueText) {
                const daysStr = r.daysLeft >= 0 ? `(${r.daysLeft} days remaining)` : `(Overdue by ${Math.abs(r.daysLeft)} days)`;
                dueText.innerHTML = `HR Submission Due Date: <strong>${esc(r.dueDateLabel || '-')}</strong> ${r.submittedAt ? '' : daysStr}`;
            }

            if (lockText) {
                if (lockStatus === 'LOCKED') {
                    lockText.innerHTML = `<span class="banner-status-badge is-locked">${icon('lock')}<span>Locked (Submitted to HR)</span></span>`;
                } else if (lockStatus === 'REQUESTED') {
                    lockText.innerHTML = `<span class="banner-status-badge is-requested">${icon('clock')}<span>Unlock Requested — Awaiting HR Approval</span></span>`;
                } else if (lockStatus === 'UNLOCKED') {
                    lockText.innerHTML = `<span class="banner-status-badge is-unlocked">${icon('edit')}<span>Unlocked by HR — Ready for Revision &amp; Re-submission</span></span>`;
                } else {
                    lockText.innerHTML = `<span class="banner-status-badge is-open">${icon('check')}<span>Open for Evaluation</span></span>`;
                }
            }
        }

        function renderStats() {
            const r = report(), all = r.staff || [];
            renderQuarterBanner(r);

            const done = all.filter(s => s.leader !== null), pend = all.length - done.length;
            const totals = done.map(totalOf);
            const avg = totals.length ? round1(totals.reduce((a, b) => a + b, 0) / totals.length) : null;
            const gold = totals.filter(t => t >= state.thresholds.gold).length;

            if ($('statAvg')) $('statAvg').textContent = avg === null ? '—' : avg.toFixed(1) + '%';
            if ($('statComp')) $('statComp').textContent = `${done.length} of ${all.length}`;
            if ($('statBar')) $('statBar').style.setProperty('--p', all.length ? done.length / all.length : 0);
            if ($('statGold')) $('statGold').textContent = gold;
            if ($('statHr')) {
                const lockStatus = (r.lockStatus || 'OPEN').toUpperCase();
                $('statHr').textContent = r.submittedAt
                    ? (lockStatus === 'UNLOCKED' ? 'Unlocked' : (lockStatus === 'REQUESTED' ? 'Unlock Req.' : 'Locked'))
                    : (pend ? 'Pending' : 'Ready');
            }

            if ($('cAll')) $('cAll').textContent = all.length;
            if ($('cPending')) $('cPending').textContent = pend;
            if ($('cComplete')) $('cComplete').textContent = done.length;

            const btn = $('btnSubmitHr'), hint = $('submitHint'), unlockBtn = $('btnRequestUnlock');
            const lockStatus = (r.lockStatus || 'OPEN').toUpperCase();
            const isLocked = r.submittedAt && (lockStatus === 'LOCKED' || lockStatus === 'REQUESTED');
            const isUnlocked = r.submittedAt && lockStatus === 'UNLOCKED';

            if (unlockBtn) {
                unlockBtn.hidden = !r.submittedAt || isUnlocked;
                unlockBtn.disabled = lockStatus === 'REQUESTED';
                if ($('btnUnlockText')) {
                    $('btnUnlockText').textContent = lockStatus === 'REQUESTED' ? 'UNLOCK REQUEST PENDING' : 'REQUEST UNLOCK FROM HR';
                }
            }

            if (btn) {
                btn.classList.toggle('done', !!isLocked);
                btn.disabled = isLocked || pend > 0 || all.length === 0;
            }
            if ($('submitHrLabel')) {
                $('submitHrLabel').textContent = isLocked ? 'SUBMITTED & LOCKED' : (isUnlocked ? 'RE-SUBMIT TO HR' : 'SUBMIT REPORT TO HR');
            }
            if (hint) {
                hint.classList.toggle('ready', !isLocked && pend === 0 && all.length > 0);
                hint.innerHTML = all.length === 0 ? icon('info') + 'No staff found in this department'
                    : lockStatus === 'REQUESTED' ? icon('clock') + 'Unlock request sent to HR — waiting for approval'
                    : isLocked ? icon('lock') + `Submitted to HR on ${fmtDateTime(r.submittedAt)} (Locked)`
                    : isUnlocked ? icon('unlock') + 'Unlocked by HR — update scores in Input Rating, then click Re-submit to HR'
                    : pend > 0 ? icon('info') + `${pend} evaluation${pend > 1 ? 's' : ''} still pending — complete all to submit`
                    : icon('check') + 'All evaluations complete — ready to submit to HR';
            }
        }

        function detailHtml(s) {
            const w = getWeights();
            const r = report();
            const rateUrl = `${ROUTES.inputRating}?worker_id=${encodeURIComponent(s.empId || s.id)}`;
            const remarkBlock = s.remark
                ? `<div class="detail-remark"><strong>Leader Justification:</strong> ${esc(s.remark)}</div>`
                : '';
            const actionBlock = s.leader === null
                ? `<a class="row-cta" href="${rateUrl}">Complete evaluation ${icon('arrow-right')}</a>`
                : `<div class="detail-meta-actions"><span class="detail-note">Evaluated by <strong>${esc(r.submittedBy || seedPayload.leaderName || 'Team Leader')}</strong> • Last saved ${fmtDateTime(r.draftAt)}</span><a class="row-cta row-cta-sm" href="${rateUrl}">View / Edit Rating ${icon('arrow-right')}</a></div>`;
            return `<div class="detail-inner">
                <div class="detail-grid">
                    <div class="detail-item"><span>Employee ID</span><strong>${esc(s.empId || s.id)}</strong></div>
                    <div class="detail-item"><span>Tasks completed</span><strong>${s.task} / ${w.tasks} pts</strong></div>
                    <div class="detail-item"><span>Attendance record</span><strong>${s.att} / ${w.attendance} pts</strong></div>
                    <div class="detail-item"><span>Leader evaluation</span><strong>${s.leader === null ? 'Not submitted' : `${s.leader} / ${w.leader} pts`}</strong></div>
                </div>
                ${actionBlock}
                ${remarkBlock}
            </div>`;
        }

        function renderTable() {
            const rows = visibleStaff(), tbody = $('reportTableBody'), total = (report().staff || []).length;
            if (!tbody) return;
            if (!rows.length) {
                tbody.innerHTML = `<tr class="empty-row"><td colspan="6">${total ? 'No staff match the current filter.' : 'No staff records found for this department.'}</td></tr>`;
                return;
            }
            const col = v => v === null ? `<span class="pending-val">—</span>` : `<span class="num-val">${Number(v).toFixed(1)}</span>`;
            tbody.innerHTML = rows.map(s => {
                const open = state.expanded.has(s.id);
                return `<tr class="data-row ${open ? 'expanded' : ''}" data-id="${esc(s.id)}" tabindex="0" aria-expanded="${open}">
                    <td class="staff-cell"><button type="button" class="exp-btn" tabindex="-1" aria-hidden="true">${icon('chev-d')}</button><span class="staff-name">${esc(s.name)}</span></td>
                    <td class="col-num">${col(s.task)}</td>
                    <td class="col-num">${col(s.att)}</td>
                    <td class="col-num">${col(s.leader)}</td>
                    <td class="col-num">${s.total === null ? `<span class="pending-val">—</span>` : `<span class="total-val">${s.total.toFixed(1)}%</span>`}</td>
                    <td class="col-status"><span class="status-pill ${s.tier.key}">${icon(s.tier.icon)}${s.tier.label}</span></td>
                </tr>
                <tr class="detail-row" data-detail="${esc(s.id)}" ${open ? '' : 'hidden'}><td colspan="6">${open ? detailHtml(s) : ''}</td></tr>`;
            }).join('');
        }

        function renderSortHeaders() {
            document.querySelectorAll('.report-table th.sortable').forEach(th => {
                const active = th.dataset.sort === state.sort.key;
                th.setAttribute('aria-sort', active ? (state.sort.dir === 'asc' ? 'ascending' : 'descending') : 'none');
            });
        }

        function render() {
            const w = getWeights();
            if ($('thTaskMax')) $('thTaskMax').textContent = w.tasks;
            if ($('thAttMax')) $('thAttMax').textContent = w.attendance;
            if ($('thLeaderMax')) $('thLeaderMax').textContent = w.leader;

            renderStats();
            renderSortHeaders();
            renderTable();
            document.title = `Department Reports (${report().title}) - E-KPI System`;
        }

        function toggleRow(id) {
            const tr = document.querySelector(`tr.data-row[data-id="${CSS.escape(id)}"]`);
            const detail = document.querySelector(`tr.detail-row[data-detail="${CSS.escape(id)}"]`);
            if (!tr || !detail) return;
            const open = !state.expanded.has(id);
            open ? state.expanded.add(id) : state.expanded.delete(id);
            tr.classList.toggle('expanded', open);
            tr.setAttribute('aria-expanded', String(open));
            if (open) {
                const s = (report().staff || []).find(x => x.id === id);
                detail.firstElementChild.innerHTML = detailHtml(s);
            }
            detail.hidden = !open;
        }

        function confirmHrSubmission(r) {
            const dlg = $('hrConfirmDialog');
            const done = (r.staff || []).filter(s => s.leader !== null);
            const avg = done.length ? round1(done.map(totalOf).reduce((a, b) => a + b, 0) / done.length) : 0;
            const gold = done.filter(s => totalOf(s) >= state.thresholds.gold).length;

            if ($('hrConfirmDesc')) {
                $('hrConfirmDesc').textContent = `Please verify the summary below before submitting ${r.title} (${r.quarter}) to Human Resources:`;
            }
            if ($('hrConfirmGrid')) {
                $('hrConfirmGrid').innerHTML = `
                    <div class="confirm-summary-cell"><span>Department</span><strong>${esc(seedPayload.deptName || 'DEPT')}</strong></div>
                    <div class="confirm-summary-cell"><span>Reporting Period</span><strong>${esc(r.title)} (${esc(r.quarter)})</strong></div>
                    <div class="confirm-summary-cell"><span>Department Avg KPI</span><strong>${avg.toFixed(1)}%</strong></div>
                    <div class="confirm-summary-cell"><span>Evaluated Staff</span><strong>${done.length} / ${(r.staff || []).length} (${gold} Gold)</strong></div>
                `;
            }

            if (!dlg || typeof dlg.showModal !== 'function') {
                return Promise.resolve(window.confirm(`Submit ${r.title} (${avg.toFixed(1)}% Avg KPI) to HR? This will lock all records.`));
            }
            return new Promise(resolve => {
                dlg.returnValue = '';
                dlg.addEventListener('close', () => resolve(dlg.returnValue === 'confirm'), { once: true });
                dlg.showModal();
            });
        }

        async function submitToHr() {
            const r = report();
            const lockStatus = (r.lockStatus || 'OPEN').toUpperCase();
            if (r.submittedAt && lockStatus !== 'UNLOCKED') return;
            if ((r.staff || []).some(s => s.leader === null)) return;

            const ok = await confirmHrSubmission(r);
            if (!ok) return;

            const btn = $('btnSubmitHr');
            if (btn) {
                btn.classList.add('loading');
                btn.disabled = true;
                btn.setAttribute('aria-busy', 'true');
            }

            try {
                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const response = await fetch(ROUTES.submit, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({ month: state.month })
                });

                const resData = await response.json();
                if (!response.ok || !resData.success) {
                    throw new Error(resData.message || 'Failed to submit report.');
                }

                r.submittedAt = resData.submittedAt || new Date().toISOString();
                r.submittedBy = resData.submittedBy || seedPayload.leaderName || 'Team Leader';
                r.lockStatus = resData.lockStatus || 'LOCKED';
                toast(`Report (${r.title}) submitted to HR and locked.`);
            } catch (err) {
                toast(err.message || 'Could not submit the report. Please try again.', 'error');
            } finally {
                if (btn) {
                    btn.classList.remove('loading');
                    btn.removeAttribute('aria-busy');
                }
                renderStats();
            }
        }

        function exportCsv() {
            const w = getWeights();
            const r = report(), rows = visibleStaff();
            const lines = [['Employee ID', 'Staff Name', `Task (/${w.tasks})`, `Attendance (/${w.attendance})`, `Leader (/${w.leader})`, 'Total KPI (%)', 'Status', 'Justification / Remarks']];
            rows.forEach(s => lines.push([s.empId || s.id, s.name, s.task, s.att, s.leader ?? '', s.total === null ? '' : s.total.toFixed(1), s.tier.label, s.remark || '']));
            const csv = '\uFEFF' + lines.map(row => row.map(v => `"${String(v).replace(/"/g, '""')}"`).join(',')).join('\r\n');
            const a = Object.assign(document.createElement('a'), {
                href: URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' })),
                download: `${(seedPayload.deptName || 'DEPT').toLowerCase()}-kpi-${state.month.toLowerCase()}.csv`
            });
            a.click(); URL.revokeObjectURL(a.href);
            toast(`Exported ${rows.length} row${rows.length === 1 ? '' : 's'} as CSV.`, 'info');
        }

        // Jana HTML 1 muka surat untuk seorang pekerja
        // Jana HTML 1 muka surat untuk seorang pekerja
        function buildSingleStaffHtml(s) {
            const w = getWeights();
            const r = report();
            const all = r.staff || [];
            const done = all.filter(x => x.leader !== null);
            const total = totalOf(s);
            const tier = tierOf(total);
            const fmtNum = v => v === null ? '—' : Number(v).toFixed(1);
            const pct = (val, max) => (val === null || !max) ? '—' : ((Number(val) / Number(max)) * 100).toFixed(0) + '%';

            const totalWeight = round1((Number(w.tasks) || 0) + (Number(w.attendance) || 0) + (Number(w.leader) || 0));

            const deptTotals = done.map(totalOf).filter(v => v !== null);
            const deptAvg = deptTotals.length ? round1(deptTotals.reduce((a, b) => a + b, 0) / deptTotals.length) : null;
            const diff = (total !== null && deptAvg !== null) ? round1(total - deptAvg) : null;
            const diffText = diff === null ? 'N/A' : (diff >= 0 ? `+${diff.toFixed(1)}% above dept. avg` : `${diff.toFixed(1)}% below dept. avg`);

            const taskPct = w.tasks ? (Number(s.task || 0) / w.tasks) * 100 : 0;
            const attPct = w.attendance ? (Number(s.att || 0) / w.attendance) * 100 : 0;
            const aiText = s.aiSummary || (
                `Based on the evaluation data for ${esc(r.title)}, ${esc(s.name)} achieved an overall KPI score of ${total === null ? 'Pending' : total.toFixed(1) + '%'} (${esc(tier.label)}). ` +
                `Task completion stands at ${taskPct.toFixed(0)}% while attendance and discipline record stands at ${attPct.toFixed(0)}%. ` +
                (diff !== null ? `This performance is ${Math.abs(diff).toFixed(1)}% ${diff >= 0 ? 'above' : 'below'} the department average (${deptAvg.toFixed(1)}%). ` : '') +
                (taskPct < 75
                    ? 'It is recommended that the supervisor set milestone-based task targets and conduct weekly check-ins for the upcoming quarter.'
                    : 'Task performance is highly satisfactory and should be maintained or scaled further in the next quarter.')
            );

            // Auto-papar kriteria tambahan yang HR tambah (is_custom === true) jika ada
            const criteriaList = Array.isArray(seedPayload.criteriaList) ? seedPayload.criteriaList : [];
            const customCriteria = criteriaList.filter(c => c.is_custom);
            const cScores = s.criteriaScores || {};

            const customRowsHtml = customCriteria.map((c, idx) => {
                const rawScore = cScores[c.key];
                const hasScore = rawScore !== undefined && rawScore !== null && rawScore !== '';
                const scoreVal = hasScore ? Number(rawScore) : null;
                const achPct = scoreVal !== null ? `${Math.round((scoreVal / 10) * 100)}%` : '—';
                const statusTxt = scoreVal === null ? 'PENDING' : (scoreVal >= 7.5 ? 'ON TARGET' : 'NEEDS FOCUS');
                return `
                    <tr style="background:#f8fafc;">
                        <td class="p-center" style="padding: 4px 6px !important; font-size: 9.5px; color: #64748b; line-height: 1.25;">3.${idx + 1}</td>
                        <td style="text-align:left; padding: 4px 10px 4px 20px !important; font-size: 9.5px; color: #334155; line-height: 1.25;">
                            &bull; ${esc(c.label)} <span style="font-size:8.5px; color:#64748b;">(HR Custom Criteria)</span>
                        </td>
                        <td class="p-num" style="padding: 4px 10px !important; font-size: 9.5px; color: #475569; line-height: 1.25;">${Number(c.weightage || 0)} pts</td>
                        <td class="p-num" style="padding: 4px 10px !important; font-size: 9.5px; color: #475569; line-height: 1.25;">${scoreVal === null ? '—' : `${scoreVal.toFixed(1)}/10`}</td>
                        <td class="p-num" style="padding: 4px 10px !important; font-size: 9.5px; color: #475569; line-height: 1.25;">${achPct}</td>
                        <td class="p-center" style="padding: 4px 6px !important; font-size: 8.5px; color: #475569; line-height: 1.25;">${statusTxt}</td>
                    </tr>
                `;
            }).join('');

            const deptTitle = esc(seedPayload.deptLabel || seedPayload.deptName || 'Department');
            const generatedAt = fmtDateTime(new Date());

            const secHeadingStyle = 'font-size:9px; font-weight:800; text-transform:uppercase; letter-spacing:0.5px; color:#0f172a; margin:14px 0 5px; text-align:left;';

            return `
                <div class="print-page print-report print-staff-page" style="display: flex; flex-direction: column; height: 266mm; box-sizing: border-box;">
                    <!-- HEADER (CENTER ALIGNED) -->
                    <header class="p-doc-header" style="align-items: center; margin-bottom: 12px; padding-bottom: 10px;">
                        <div class="p-brand-wrap" style="align-items: center;">
                            <img src="${esc(PRINT_LOGO_URL)}" alt="Infinite Loop Media Sdn Bhd Logo" class="p-logo" style="width: 56px;">
                            <div>
                                <div class="p-eyebrow">INFINITE LOOP MEDIA SDN BHD &bull; E-KPI SYSTEM</div>
                                <h1 class="p-doc-title" style="font-size: 16px;">INDIVIDUAL KPI EVALUATION REPORT</h1>
                                <p class="p-doc-sub">${deptTitle} &bull; Period: <strong>${esc(r.title)}</strong> (${esc(r.quarter || 'Q4')})</p>
                            </div>
                        </div>
                        <div class="p-meta-box" style="padding: 6px 10px; font-size: 9.5px; min-width: 175px;">
                            <div><span>Employee ID</span><strong>${esc(s.empId || s.id)}</strong></div>
                            <div><span>Status</span><strong>${esc(tier.label)}</strong></div>
                            <div><span>Generated On</span><strong>${esc(generatedAt)}</strong></div>
                            <div><span>Ref. Period</span><strong>${esc(r.quarter || 'Q4')}</strong></div>
                        </div>
                    </header>

                    <!-- 1. EXECUTIVE SUMMARY -->
                    <h3 style="${secHeadingStyle} margin-top: 2px;">1. Executive Summary / Purpose of Report</h3>
                    <section style="margin-bottom: 10px; padding: 8px 12px; background: #f8fafc; border-left: 3px solid #0f172a; font-size: 9.5px; color: #334155; line-height: 1.45; text-align: left;">
                        This performance evaluation report is officially generated by the Infinite Loop Media Sdn Bhd E-KPI System for Human Resources (HR) review, quarterly performance verification, and career development planning for <strong>${esc(s.name)}</strong> (${esc(s.empId || s.id)}) for the period of <strong>${esc(r.title)}</strong>.
                    </section>

                    <!-- KPI SUMMARY CARDS -->
                    <section class="p-kpis" style="margin-bottom: 4px;">
                        <div class="p-kpi-card" style="padding: 6px 10px;">
                            <span>Task (/${w.tasks})</span>
                            <strong style="font-size: 13px;">${fmtNum(s.task)}</strong>
                        </div>
                        <div class="p-kpi-card" style="padding: 6px 10px;">
                            <span>Attendance (/${w.attendance})</span>
                            <strong style="font-size: 13px;">${fmtNum(s.att)}</strong>
                        </div>
                        <div class="p-kpi-card" style="padding: 6px 10px;">
                            <span>Leader (/${w.leader})</span>
                            <strong style="font-size: 13px;">${fmtNum(s.leader)}</strong>
                        </div>
                        <div class="p-kpi-card" style="background:#0f172a; color:#fff; padding: 6px 10px;">
                            <span style="color:#cbd5e1;">Total KPI</span>
                            <strong style="color:#fff; font-size: 13px;">${total === null ? '—' : total.toFixed(1) + '%'}</strong>
                        </div>
                    </section>

                    <!-- 2. DETAILED KPI BREAKDOWN (BALANCED & DINAMIK) -->
                    <h3 style="${secHeadingStyle}">2. Detailed KPI Breakdown</h3>
                    <table class="p-table" style="font-size: 10.5px; margin-bottom: 4px; border-collapse: collapse;">
                        <thead>
                            <tr>
                                <th class="p-center" style="width:36px; padding: 5px 6px !important; font-size: 9.5px; line-height: 1.2;">#</th>
                                <th style="text-align:left; padding: 5px 10px !important; font-size: 9.5px; line-height: 1.2;">Evaluation Component</th>
                                <th class="p-num" style="width:88px; padding: 5px 10px !important; font-size: 9.5px; line-height: 1.2;">Weightage</th>
                                <th class="p-num" style="width:74px; padding: 5px 10px !important; font-size: 9.5px; line-height: 1.2;">Score</th>
                                <th class="p-num" style="width:94px; padding: 5px 10px !important; font-size: 9.5px; line-height: 1.2;">Achievement</th>
                                <th class="p-center" style="width:124px; padding: 5px 6px !important; font-size: 9.5px; line-height: 1.2;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="p-center" style="padding: 6px 6px !important; font-size: 10.5px; line-height: 1.25;">1</td>
                                <td style="text-align:left; padding: 6px 10px !important; font-size: 10.5px; font-weight: 600; line-height: 1.25;">Task Completion &amp; Delivery</td>
                                <td class="p-num" style="padding: 6px 10px !important; font-size: 10.5px; line-height: 1.25;">${w.tasks} pts</td>
                                <td class="p-num" style="padding: 6px 10px !important; font-size: 10.5px; line-height: 1.25;">${fmtNum(s.task)}</td>
                                <td class="p-num" style="padding: 6px 10px !important; font-size: 10.5px; line-height: 1.25;">${pct(s.task, w.tasks)}</td>
                                <td class="p-center" style="padding: 6px 6px !important; font-size: 9.5px; line-height: 1.25;">${taskPct >= 75 ? 'ON TARGET' : 'NEEDS FOCUS'}</td>
                            </tr>
                            <tr>
                                <td class="p-center" style="padding: 6px 6px !important; font-size: 10.5px; line-height: 1.25;">2</td>
                                <td style="text-align:left; padding: 6px 10px !important; font-size: 10.5px; font-weight: 600; line-height: 1.25;">Attendance &amp; Discipline</td>
                                <td class="p-num" style="padding: 6px 10px !important; font-size: 10.5px; line-height: 1.25;">${w.attendance} pts</td>
                                <td class="p-num" style="padding: 6px 10px !important; font-size: 10.5px; line-height: 1.25;">${fmtNum(s.att)}</td>
                                <td class="p-num" style="padding: 6px 10px !important; font-size: 10.5px; line-height: 1.25;">${pct(s.att, w.attendance)}</td>
                                <td class="p-center" style="padding: 6px 6px !important; font-size: 9.5px; line-height: 1.25;">${attPct >= 80 ? 'EXCELLENT' : 'MONITOR'}</td>
                            </tr>
                            <tr>
                                <td class="p-center" style="padding: 6px 6px !important; font-size: 10.5px; line-height: 1.25;">3</td>
                                <td style="text-align:left; padding: 6px 10px !important; font-size: 10.5px; font-weight: 600; line-height: 1.25;">Leader Qualitative Evaluation</td>
                                <td class="p-num" style="padding: 6px 10px !important; font-size: 10.5px; line-height: 1.25;">${w.leader} pts</td>
                                <td class="p-num" style="padding: 6px 10px !important; font-size: 10.5px; line-height: 1.25;">${fmtNum(s.leader)}</td>
                                <td class="p-num" style="padding: 6px 10px !important; font-size: 10.5px; line-height: 1.25;">${pct(s.leader, w.leader)}</td>
                                <td class="p-center" style="padding: 6px 6px !important; font-size: 9.5px; line-height: 1.25;">${s.leader === null ? 'PENDING' : 'COMPLETED'}</td>
                            </tr>
                            ${customRowsHtml}
                            <tr style="background:#f1f5f9;">
                                <td colspan="2" style="text-align:left; padding: 7px 10px !important; font-size: 10.5px; font-weight: 700; line-height: 1.25;">
                                    OVERALL KPI SCORE <span style="font-weight: 500; color: #475569; font-size: 9.5px;">(${esc(deptTitle)} Avg: ${deptAvg === null ? '—' : deptAvg.toFixed(1) + '%'})</span>
                                </td>
                                <td class="p-num" style="padding: 7px 10px !important; font-size: 10.5px; font-weight: 600; line-height: 1.25;">${totalWeight} pts</td>
                                <td class="p-num" style="padding: 7px 10px !important; font-size: 10.5px; font-weight: 700; line-height: 1.25;">${total === null ? '—' : total.toFixed(1)}</td>
                                <td class="p-num" style="padding: 7px 10px !important; font-size: 10.5px; font-weight: 700; line-height: 1.25;">${total === null ? '—' : total.toFixed(1) + '%'}</td>
                                <td class="p-center" style="padding: 7px 6px !important; line-height: 1.25;"><span class="p-badge p-${esc(tier.key)}" style="font-size: 8.5px; padding: 2px 7px;">${esc(tier.label)}</span></td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- 3. LEADER REMARKS -->
                    <h3 style="${secHeadingStyle}">3. Leader Justification &amp; Remarks</h3>
                    <div style="border: 1px solid #cbd5e1; border-left: 3px solid #2563eb; background: #fff; padding: 8px 12px; border-radius: 4px; font-size: 9.5px; color: #1e293b; text-align: left; line-height: 1.5; min-height: 44px;">
                        ${esc(s.remark || 'No additional remarks were recorded by the Team Leader for this period.')}
                    </div>

                    <!-- 4. AUTOMATED PERFORMANCE INSIGHTS -->
                    <h3 style="${secHeadingStyle}">4. Automated Performance Insights &amp; Recommendations</h3>
                    <div style="border: 1px solid #cbd5e1; background: #f8fafc; padding: 8px 12px; border-radius: 4px; font-size: 9.5px; color: #334155; text-align: left; margin-bottom: 12px; line-height: 1.5;">
                        <div style="display:flex; justify-content:space-between; margin-bottom:10px; font-size:9px; color:#475569;">
                            <strong>Comparison vs Department Average:</strong>
                            <strong style="color:#0f172a;">${esc(diffText)}</strong>
                        </div>
                        <p style="margin:0; text-align:justify;">${aiText}</p>
                    </div>

                    <!-- ACKNOWLEDGEMENT & SIGNATURES (STICK TO BOTTOM) -->
                    <div style="margin-top: auto; padding-top: 8px; page-break-inside: avoid;">
                        <p style="font-size: 9px; color: #475569; text-align: left; margin-bottom: 12px; line-height: 1.4;">
                            <strong>Official Acknowledgement:</strong> By signing this report, both parties acknowledge that the KPI evaluation results for <strong>${esc(r.title)}</strong> have been reviewed and discussed. Any appeal or request for re-evaluation must be submitted to the Human Resources (HR) Department within 7 working days.
                        </p>

                        <div class="p-sig-grid" style="margin-top: 0; gap: 36px;">
                            <div class="p-sig-box">
                                <div class="p-sig-title" style="margin-bottom: 50px;">Acknowledged By (Staff):</div>
                                <div class="p-sig-line">
                                    <strong>${esc(s.name)}</strong>
                                    <span>${esc(s.empId || s.id)} &bull; Date: ________________</span>
                                </div>
                            </div>
                            <div class="p-sig-box">
                                <div class="p-sig-title" style="margin-bottom: 50px;">Evaluated By (Team Leader):</div>
                                <div class="p-sig-line">
                                    <strong>${esc(r.submittedBy || seedPayload.leaderName || 'Team Leader')}</strong>
                                    <span>${deptTitle} &bull; Date: ________________</span>
                                </div>
                            </div>
                        </div>

                        <footer class="p-doc-footer" style="margin-top: 14px; padding-top: 6px;">
                            <div><strong>Report Period:</strong> ${esc(r.title)} (${esc(r.quarter || 'Q4')}) &bull; Confidential HR Record</div>
                            <div>System Generated Individual Report</div>
                        </footer>
                    </div>
                </div>
            `;
        }

        // Fungsi panggil AI Gemini (jika belum ada) + buka window.print()
        async function printStaffList(staffArray) {
            const sheet = $('printSheet');
            if (!sheet || !staffArray.length) {
                toast('Tiada rekod pekerja untuk dicetak.', 'error');
                return;
            }

            const originalTitle = document.title;
            const r = report();
            const w = getWeights();
            const done = (r.staff || []).filter(x => x.leader !== null);
            const deptTotals = done.map(totalOf).filter(v => v !== null);
            const deptAvg = deptTotals.length ? round1(deptTotals.reduce((a, b) => a + b, 0) / deptTotals.length) : null;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            toast('Generating AI insights for report...', 'info', { duration: 4000 });

            // Jana ulasan AI untuk staf yang belum ada aiSummary
            await Promise.all(staffArray.map(async (s) => {
                if (s.aiSummary) return;
                try {
                    const res = await fetch(ROUTES.aiInsight, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrf
                        },
                        body: JSON.stringify({
                            staff: {
                                name: s.name,
                                empId: s.empId || s.id,
                                task: s.task,
                                att: s.att,
                                leader: s.leader,
                                total: totalOf(s),
                                tier: tierOf(totalOf(s)).label,
                                remark: s.remark || ''
                            },
                            context: {
                                periodTitle: r.title,
                                deptName: seedPayload.deptLabel || seedPayload.deptName || 'Department',
                                deptAvg,
                                weights: w
                            }
                        })
                    });
                    if (res.ok) {
                        const data = await res.json();
                        if (data.success && data.summary) {
                            s.aiSummary = data.summary;
                        }
                    }
                } catch (err) {
                    console.warn('AI insight fallback used for', s.name, err);
                }
            }));

            const deptLabel = String(seedPayload.deptLabel || seedPayload.deptName || 'Department').trim();

            if (staffArray.length === 1) {
                const s = staffArray[0];
                const safeName = String(s.name || 'STAFF').trim();
                const empId = String(s.empId || s.id || '').trim();
                document.title = `KPI Report - ${safeName} (${empId}) - ${deptLabel} - ${r.title}`;
            } else {
                document.title = `All Staff KPI Reports - ${deptLabel} - ${r.title}`;
            }

            sheet.innerHTML = staffArray.map(buildSingleStaffHtml).join('');

            window.addEventListener('afterprint', () => {
                sheet.innerHTML = '';
                document.title = originalTitle;
            }, { once: true });

            window.print();
        }

        function buildPrintReportHtml() {
            const w = getWeights();
            const r = report();
            const rows = visibleStaff();
            const all = r.staff || [];
            const done = all.filter(s => s.leader !== null);
            const totals = done.map(totalOf);
            const avg = totals.length ? round1(totals.reduce((a, b) => a + b, 0) / totals.length) : null;
            const goldCount = totals.filter(t => t >= state.thresholds.gold).length;
            const lockStatus = (r.lockStatus || 'OPEN').toUpperCase();
            const deptTitle = esc(seedPayload.deptLabel || seedPayload.deptName || 'Department');
            const deptCode = esc(seedPayload.deptName || 'DEPT');
            const generatedAt = fmtDateTime(new Date());

            const tableRowsHtml = rows.length
                ? rows.map((s, idx) => {
                    const fmtNum = v => v === null ? '—' : Number(v).toFixed(1);
                    const totalStr = s.total === null ? '—' : `${s.total.toFixed(1)}%`;
                    return `
                        <tr>
                            <td class="p-center">${idx + 1}</td>
                            <td>
                                <strong>${esc(s.name)}</strong>
                                <span class="p-emp-id">ID: ${esc(s.empId || s.id)}</span>
                            </td>
                            <td class="p-num">${fmtNum(s.task)}</td>
                            <td class="p-num">${fmtNum(s.att)}</td>
                            <td class="p-num">${fmtNum(s.leader)}</td>
                            <td class="p-num"><strong>${totalStr}</strong></td>
                            <td class="p-center"><span class="p-badge p-${esc(s.tier.key)}">${esc(s.tier.label)}</span></td>
                        </tr>
                        ${s.remark ? `<tr class="p-remark-row"><td colspan="7"><strong>Remarks:</strong> ${esc(s.remark)}</td></tr>` : ''}
                    `;
                }).join('')
                : `<tr><td colspan="7" class="p-empty">No staff records match the current report selection.</td></tr>`;

            return `
                <div class="print-page print-report">
                    <header class="p-doc-header">
                        <div class="p-brand-wrap">
                            <img src="${esc(PRINT_LOGO_URL)}" alt="Infinite Loop Media Sdn Bhd Logo" class="p-logo">
                            <div>
                                <div class="p-eyebrow">E-KPI PERFORMANCE MANAGEMENT SYSTEM</div>
                                <h1 class="p-doc-title">DEPARTMENT KPI EVALUATION REPORT</h1>
                                <p class="p-doc-sub">${deptTitle} (${deptCode}) &bull; Period: <strong>${esc(r.title)}</strong> (${esc(r.quarter || 'Q1')})</p>
                            </div>
                        </div>
                        <div class="p-meta-box">
                            <div><span>HR Due Date</span><strong>${esc(r.dueDateLabel || '-')}</strong></div>
                            <div><span>Report Status</span><strong>${esc(lockStatus)}</strong></div>
                            <div><span>Generated On</span><strong>${esc(generatedAt)}</strong></div>
                        </div>
                    </header>

                    <section class="p-kpis" aria-label="Department KPI summary">
                        <div class="p-kpi-card">
                            <span>Department Average</span>
                            <strong>${avg === null ? '—' : `${avg.toFixed(1)}%`}</strong>
                        </div>
                        <div class="p-kpi-card">
                            <span>Evaluations Completed</span>
                            <strong>${done.length} of ${all.length}</strong>
                        </div>
                        <div class="p-kpi-card">
                            <span>Gold Qualifiers (&ge;${esc(state.thresholds.gold)}%)</span>
                            <strong>${goldCount}</strong>
                        </div>
                        <div class="p-kpi-card">
                            <span>Evaluated By</span>
                            <strong>${esc(r.submittedBy || seedPayload.leaderName || 'Team Leader')}</strong>
                        </div>
                    </section>

                    <table class="p-table">
                        <thead>
                            <tr>
                                <th class="p-center" style="width:46px;">#</th>
                                <th>Staff Name &amp; ID</th>
                                <th class="p-num" style="width:92px;">Task (/${w.tasks})</th>
                                <th class="p-num" style="width:118px;">Attendance (/${w.attendance})</th>
                                <th class="p-num" style="width:96px;">Leader (/${w.leader})</th>
                                <th class="p-num" style="width:96px;">Total KPI</th>
                                <th class="p-center" style="width:138px;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${tableRowsHtml}
                        </tbody>
                    </table>
                    <div class="p-sig-grid">
                        <div class="p-sig-box">
                            <div class="p-sig-title">Prepared & Evaluated By (Team Leader):</div>
                            <div class="p-sig-line">
                                <strong>${esc(seedPayload.leaderName || 'Team Leader')}</strong>
                                <span>${esc(seedPayload.deptLabel || seedPayload.deptName || '')} • Date: ________________</span>
                            </div>
                        </div>
                        <div class="p-sig-box">
                            <div class="p-sig-title">Verified & Received By (Human Resources):</div>
                            <div class="p-sig-line">
                                <strong>Human Resources Department</strong>
                                <span>Authorized Representative • Date: ________________</span>
                            </div>
                        </div>
                    </div>

                    <footer class="p-doc-footer">
                        <div>
                            <strong>Filter Applied:</strong> ${esc(state.filter.toUpperCase())}${state.search.trim() ? ` &bull; <strong>Search:</strong> "${esc(state.search.trim())}"` : ''}
                        </div>
                        <div>
                            Showing ${rows.length} of ${all.length} team member${all.length === 1 ? '' : 's'} &bull; System Generated Report
                        </div>
                    </footer>
                </div>
            `;
        }

        function buildIndividualPrintHtml(s) {
            const w = getWeights();
            const r = report();
            const total = totalOf(s);
            const tier = tierOf(total);
            const deptTitle = esc(seedPayload.deptLabel || seedPayload.deptName || 'Department');
            const deptCode = esc(seedPayload.deptName || 'DEPT');
            const generatedAt = fmtDateTime(new Date());
            const fmtNum = v => v === null ? '—' : Number(v).toFixed(1);
            const totalStr = total === null ? '—' : `${total.toFixed(1)}%`;

            return `
                <div class="print-page print-report">
                    <header class="p-doc-header">
                        <div class="p-brand-wrap">
                            <img src="${esc(PRINT_LOGO_URL)}" alt="Infinite Loop Media Sdn Bhd Logo" class="p-logo">
                            <div>
                                <div class="p-eyebrow">E-KPI PERFORMANCE MANAGEMENT SYSTEM</div>
                                <h1 class="p-doc-title">INDIVIDUAL STAFF KPI REPORT</h1>
                                <p class="p-doc-sub">${deptTitle} (${deptCode}) • Period: <strong>${esc(r.title)}</strong> (${esc(r.quarter || 'Q1')})</p>
                            </div>
                        </div>
                        <div class="p-meta-box">
                            <div><span>Employee ID</span><strong>${esc(s.empId || s.id)}</strong></div>
                            <div><span>Report Status</span><strong>${esc((r.lockStatus || 'OPEN').toUpperCase())}</strong></div>
                            <div><span>Generated On</span><strong>${esc(generatedAt)}</strong></div>
                        </div>
                    </header>

                    <section class="p-kpis" style="grid-template-columns: 2fr 1fr 1fr;">
                        <div class="p-kpi-card">
                            <span>Staff Name</span>
                            <strong style="font-size:13px;">${esc(s.name)}</strong>
                        </div>
                        <div class="p-kpi-card">
                            <span>Total KPI Score</span>
                            <strong>${totalStr}</strong>
                        </div>
                        <div class="p-kpi-card">
                            <span>Achievement Tier</span>
                            <strong style="font-size:12px;">${esc(tier.label)}</strong>
                        </div>
                    </section>

                    <table class="p-table">
                        <thead>
                            <tr>
                                <th class="p-center" style="width:46px;">#</th>
                                <th style="text-align:left;">Evaluation Component</th>
                                <th class="p-num" style="width:120px;">Max Marks</th>
                                <th class="p-num" style="width:120px;">Score Obtained</th>
                                <th class="p-num" style="width:120px;">Percentage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="p-center">1</td>
                                <td style="text-align:left;font-weight:700;">Tasks Completed</td>
                                <td class="p-num">${w.tasks.toFixed(1)}</td>
                                <td class="p-num">${fmtNum(s.task)}</td>
                                <td class="p-num">${w.tasks ? ((Number(s.task || 0) / w.tasks) * 100).toFixed(1) + '%' : '—'}</td>
                            </tr>
                            <tr>
                                <td class="p-center">2</td>
                                <td style="text-align:left;font-weight:700;">Attendance Record</td>
                                <td class="p-num">${w.attendance.toFixed(1)}</td>
                                <td class="p-num">${fmtNum(s.att)}</td>
                                <td class="p-num">${w.attendance ? ((Number(s.att || 0) / w.attendance) * 100).toFixed(1) + '%' : '—'}</td>
                            </tr>
                            <tr>
                                <td class="p-center">3</td>
                                <td style="text-align:left;font-weight:700;">Leader Evaluation</td>
                                <td class="p-num">${w.leader.toFixed(1)}</td>
                                <td class="p-num">${fmtNum(s.leader)}</td>
                                <td class="p-num">${s.leader === null || !w.leader ? '—' : ((Number(s.leader) / w.leader) * 100).toFixed(1) + '%'}</td>
                            </tr>
                            <tr style="background:#f8fafc;">
                                <td class="p-center"></td>
                                <td style="text-align:left;font-weight:800;">OVERALL TOTAL KPI</td>
                                <td class="p-num"><strong>${(w.tasks + w.attendance + w.leader).toFixed(1)}</strong></td>
                                <td class="p-num"><strong>${total === null ? '—' : total.toFixed(1)}</strong></td>
                                <td class="p-num"><strong>${totalStr}</strong></td>
                            </tr>
                        </tbody>
                    </table>

                    <div style="margin-top:16px; border:1px solid #cbd5e1; border-radius:4px; padding:10px 12px; background:#f8fafc; font-size:10px;">
                        <strong style="display:block; text-transform:uppercase; font-size:8.5px; color:#475569; margin-bottom:4px;">Leader Justification / Remarks:</strong>
                        <span style="color:#0f172a;">${esc(s.remark || 'No additional remarks provided.')}</span>
                    </div>

                    <div class="p-sig-grid" style="grid-template-columns: repeat(3, 1fr); gap:28px;">
                        <div class="p-sig-box">
                            <div class="p-sig-title">Prepared By (Team Leader):</div>
                            <div class="p-sig-line">
                                <strong>${esc(seedPayload.leaderName || 'Team Leader')}</strong>
                                <span>Date: ______________</span>
                            </div>
                        </div>
                        <div class="p-sig-box">
                            <div class="p-sig-title">Acknowledged By (Staff):</div>
                            <div class="p-sig-line">
                                <strong>${esc(s.name)}</strong>
                                <span>Date: ______________</span>
                            </div>
                        </div>
                        <div class="p-sig-box">
                            <div class="p-sig-title">Verified By (HR Dept.):</div>
                            <div class="p-sig-line">
                                <strong>Human Resources</strong>
                                <span>Date: ______________</span>
                            </div>
                        </div>
                    </div>

                    <footer class="p-doc-footer">
                        <div><strong>Employee:</strong> ${esc(s.name)} (${esc(s.empId || s.id)})</div>
                        <div>Individual Performance Slip • System Generated Report</div>
                    </footer>
                </div>
            `;
        }

        let lastSync = null, syncState = 'idle', firstLoad = true;
        function relTime(ts) { const s = Math.round((Date.now() - ts) / 1000); if (s < 45) return 'just now'; const mn = Math.round(s / 60); return mn < 60 ? `${mn} min ago` : `${Math.round(mn / 60)} h ago`; }
        function renderSync() {
            const box = $('syncStatus'), text = $('syncText');
            if (!box || !text) return;
            box.classList.toggle('loading', syncState === 'loading'); box.classList.toggle('error', syncState === 'error');
            text.textContent = syncState === 'loading' ? 'Syncing...' : syncState === 'error' ? (lastSync ? `Sync failed (last synced ${relTime(lastSync)})` : 'Sync failed') : `Synced ${lastSync ? relTime(lastSync) : 'just now'}`;
            $('syncBtn')?.setAttribute('aria-label', syncState === 'error' ? 'Retry sync' : 'Refresh data');
        }

        async function fetchReportsFromBackend() {
            if (syncState === 'loading') return;
            syncState = 'loading'; renderSync();
            try {
                if (!firstLoad) {
                    const response = await fetch(ROUTES.data, {
                        credentials: 'same-origin',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    if (!response.ok) throw new Error('Failed to sync');
                    const fresh = await response.json();
                    seedPayload = fresh;
                    state.reports = fresh.months || {};
                    if (fresh.thresholds) state.thresholds = fresh.thresholds;
                    if (!state.reports[state.month] && fresh.defaultMonth) {
                        state.month = fresh.defaultMonth;
                    }
                }
                render();
                lastSync = Date.now(); syncState = 'ok';
                if (!firstLoad) toast('Reports data synchronized.', 'success');
            } catch (err) {
                console.error(err);
                syncState = 'error'; toast('Could not refresh reports. Please try again.', 'error');
            } finally {
                firstLoad = false; renderSync();
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            render();

            $('monthSelect')?.addEventListener('change', e => {
                state.month = e.target.value;
                state.expanded.clear();
                render();
            });
            document.querySelectorAll('.seg-btn').forEach(b => b.addEventListener('click', () => {
                document.querySelectorAll('.seg-btn').forEach(x => x.classList.remove('active'));
                b.classList.add('active'); state.filter = b.dataset.filter; renderTable();
            }));
            $('searchInput')?.addEventListener('input', e => { state.search = e.target.value; renderTable(); });
            document.querySelectorAll('.report-table th.sortable .sort-btn').forEach(b => b.addEventListener('click', () => {
                const key = b.parentElement.dataset.sort;
                state.sort = state.sort.key === key ? { key, dir: state.sort.dir === 'asc' ? 'desc' : 'asc' } : { key, dir: key === 'name' || key === 'status' ? 'asc' : 'desc' };
                renderSortHeaders(); renderTable();
            }));
            $('reportTableBody')?.addEventListener('click', e => {
                const printBtn = e.target.closest('.btn-print-individual');
                if (printBtn) {
                    const id = printBtn.dataset.printId;
                    const s = (report().staff || []).find(x => String(x.id) === String(id));
                    if (!s) return;
                    const sheet = $('printSheet');
                    if (!sheet) return;
                    sheet.innerHTML = buildIndividualPrintHtml(s);
                    window.addEventListener('afterprint', () => { sheet.innerHTML = ''; }, { once: true });
                    window.print();
                    return;
                }
                if (e.target.closest('a') || e.target.closest('button:not(.exp-btn)')) return;
                const tr = e.target.closest('tr.data-row');
                if (tr) toggleRow(tr.dataset.id);
            });
            $('reportTableBody')?.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { const tr = e.target.closest('tr.data-row'); if (tr) { e.preventDefault(); toggleRow(tr.dataset.id); } } });

            $('btnExportCsv')?.addEventListener('click', exportCsv);
            $('btnPrintReport')?.addEventListener('click', () => {
                const sheet = $('printSheet');
                if (!sheet) return;
                sheet.innerHTML = buildPrintReportHtml();
                window.addEventListener('afterprint', () => {
                    sheet.innerHTML = '';
                }, { once: true });
                window.print();
            });
            $('btnSubmitHr')?.addEventListener('click', submitToHr);

            $('btnRequestUnlock')?.addEventListener('click', () => {
                $('unlockReasonInput').value = '';
                $('unlockRequestDialog')?.showModal();
            });
            $('btnCancelUnlockReq')?.addEventListener('click', () => {
                $('unlockRequestDialog')?.close();
            });
            $('unlockRequestForm')?.addEventListener('submit', async (e) => {
                e.preventDefault();
                const reason = ($('unlockReasonInput')?.value || '').trim();
                if (reason.length < 10) {
                    toast('Sila masukkan sebab sekurang-kurangnya 10 aksara.', 'error');
                    return;
                }
                const btn = $('btnSendUnlockReq');
                btn.disabled = true;
                try {
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                    const res = await fetch(ROUTES.unlockRequest, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrf
                        },
                        body: JSON.stringify({ month: state.month, reason })
                    });
                    const data = await res.json();
                    if (!res.ok || !data.success) {
                        throw new Error(data.message || 'Gagal menghantar permohonan buka kunci.');
                    }
                    report().lockStatus = 'REQUESTED';
                    report().unlockReason = reason;
                    $('unlockRequestDialog')?.close();
                    renderStats();
                    toast(data.message || 'Permohonan buka kunci telah dihantar kepada HR.');
                } catch (err) {
                    toast(err.message || 'Gagal menghantar permohonan.', 'error');
                } finally {
                    btn.disabled = false;
                }
            });

            $('syncBtn')?.addEventListener('click', fetchReportsFromBackend);
            setInterval(renderSync, 30000);
            fetchReportsFromBackend();

            // 1. Bila klik butang "Print Report" pada 1 pekerja
            $('reportTableBody')?.addEventListener('click', e => {
                const printBtn = e.target.closest('[data-print-id]');
                if (printBtn) {
                    e.stopPropagation(); // Elak baris tertutup masa klik print
                    const id = printBtn.dataset.printId;
                    const staff = (report().staff || []).find(x => String(x.id) === String(id));
                    if (staff) printStaffList([staff]);
                    return;
                }
            });

            // 2. Bila klik butang "PRINT ALL STAFF"
            $('btnPrintReport')?.addEventListener('click', () => {
                const sheet = $('printSheet');
                if (!sheet) return;
                const originalTitle = document.title;
                const deptLabel = String(seedPayload.deptLabel || seedPayload.deptName || 'Department').trim();
                const r = report();

                document.title = `Department KPI Report - ${deptLabel} - ${r.title}`;
                sheet.innerHTML = buildPrintReportHtml();
                window.addEventListener('afterprint', () => {
                    sheet.innerHTML = '';
                    document.title = originalTitle;
                }, { once: true });
                window.print();
            });

        });
    })();
    </script>
@endpush