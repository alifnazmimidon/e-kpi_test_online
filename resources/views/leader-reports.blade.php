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
    <symbol id="i-award" viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></symbol>
@endpush

@section('content')
    <main class="reports-page" id="main">

        <section class="report-card reveal" style="--i:2">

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
                <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                    <span class="rpt-q-pill" id="bannerQuarterPill">Q1</span>
                    <span id="bannerDeadlineText">HR Submission Due Date: <strong>-</strong></span>
                </div>
                <div id="bannerLockStateText" style="font-weight:700;"></div>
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
                            <th scope="col" class="sortable" data-sort="task"><button type="button" class="sort-btn">TASK (/<span id="thTaskMax">{{ $seedData['weights']['tasks'] ?? 40 }}</span>) <span class="sort-ind" aria-hidden="true"></span></button></th>
                            <th scope="col" class="sortable" data-sort="att"><button type="button" class="sort-btn">ATTENDANCE (/<span id="thAttMax">{{ $seedData['weights']['attendance'] ?? 20 }}</span>) <span class="sort-ind" aria-hidden="true"></span></button></th>
                            <th scope="col" class="sortable" data-sort="leader"><button type="button" class="sort-btn">LEADER (/<span id="thLeaderMax">{{ $seedData['weights']['leader'] ?? 40 }}</span>) <span class="sort-ind" aria-hidden="true"></span></button></th>
                            <th scope="col" class="sortable" data-sort="total"><button type="button" class="sort-btn">TOTAL KPI <span class="sort-ind" aria-hidden="true"></span></button></th>
                            <th scope="col" class="sortable" data-sort="status"><button type="button" class="sort-btn">STATUS <span class="sort-ind" aria-hidden="true"></span></button></th>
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
                        <svg class="icon" aria-hidden="true" style="width:15px;height:15px;"><use href="#i-unlock"/></svg>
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
                    <button type="button" class="btn-action btn-export" id="btnRecalculate" title="Sync latest task & weightage scores">
                        <span>RECALCULATE SCORES</span>
                    </button>
                </div>
            </div>

        </section>

    </main>
@endsection

@push('modals')
    <!-- CONFIRMATION MODAL BEFORE SUBMITTING TO HR -->
    <dialog class="dept-dialog" id="hrConfirmDialog" aria-labelledby="hrConfirmTitle" aria-describedby="hrConfirmDesc" style="max-width:500px;width:94%;">
        <form method="dialog">
            <div class="confirm-body" style="align-items:flex-start;">
                <div class="confirm-icon"><svg class="icon" aria-hidden="true"><use href="#i-send"/></svg></div>
                <div style="flex:1;">
                    <h3 id="hrConfirmTitle">Confirm Quarterly / Monthly Submission to HR?</h3>
                    <p id="hrConfirmDesc" style="margin-top:4px;"></p>
                    <div class="confirm-summary-grid" id="hrConfirmGrid"></div>
                    <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:8px; padding:9px 11px; font-size:0.78rem; color:#991b1b; margin-top:8px;">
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
    <dialog class="dept-dialog" id="unlockRequestDialog" aria-labelledby="unlockReqTitle" style="max-width:480px;width:94%;">
        <form id="unlockRequestForm">
            <div class="confirm-body" style="align-items:flex-start;">
                <div class="confirm-icon" style="background:#fef3c7; color:#b45309;"><svg class="icon" aria-hidden="true"><use href="#i-unlock"/></svg></div>
                <div style="flex:1;">
                    <h3 id="unlockReqTitle">Request Report Unlock from HR</h3>
                    <p style="font-size:0.82rem; color:#64748b; margin-top:4px;">
                        Explain why you need to revise ratings or task counts after HR submission. HR will be notified immediately.
                    </p>
                    <div style="margin-top:10px;">
                        <label for="unlockReasonInput" style="display:block; font-size:0.75rem; font-weight:700; color:#334155; text-transform:uppercase; margin-bottom:5px;">
                            Reason for Revision (min. 10 characters) *
                        </label>
                        <textarea id="unlockReasonInput" rows="4" required minlength="10" maxlength="500"
                                  placeholder="e.g., Need to update hard task completion count for staff after late client sign-off..."
                                  style="width:100%; border:1.5px solid #cbd5e1; border-radius:8px; padding:10px; font-family:inherit; font-size:0.86rem;"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-secondary" id="btnCancelUnlockReq">Cancel</button>
                <button type="submit" class="btn-modal-primary" id="btnSendUnlockReq" style="background:#d97706;">Send Unlock Request</button>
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
            inputRating: @json(route('leader.input_rating'))
        };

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
            seedPayload = JSON.parse($('laravelReportsSeed')?.textContent || '{}');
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
                    lockText.innerHTML = `🔒 Locked (Submitted to HR)`;
                } else if (lockStatus === 'REQUESTED') {
                    lockText.innerHTML = `⏳ Unlock Requested — Awaiting HR Approval`;
                } else if (lockStatus === 'UNLOCKED') {
                    lockText.innerHTML = `✏️ Unlocked by HR — Ready for Revision & Re-submission`;
                } else {
                    lockText.innerHTML = `🟢 Open for Evaluation`;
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
                ? `<div style="width:100%;margin-top:8px;padding:8px 12px;background:#f8fafc;border-left:3px solid #2563eb;border-radius:6px;font-size:0.84rem;color:#1e293b;"><strong>Leader Justification:</strong> ${esc(s.remark)}</div>`
                : '';
            const actionBlock = s.leader === null
                ? `<a class="row-cta" href="${rateUrl}">Complete evaluation ${icon('arrow-right')}</a>`
                : `<div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;"><span class="detail-note">Evaluated by <strong>${esc(r.submittedBy || seedPayload.leaderName || 'Team Leader')}</strong> • Last saved ${fmtDateTime(r.draftAt)}</span><a class="row-cta" href="${rateUrl}" style="font-size:0.78rem;">View / Edit Rating ${icon('arrow-right')}</a></div>`;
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
                    <td>${col(s.task)}</td>
                    <td>${col(s.att)}</td>
                    <td>${col(s.leader)}</td>
                    <td>${s.total === null ? `<span class="pending-val">—</span>` : `<span class="total-val">${s.total.toFixed(1)}%</span>`}</td>
                    <td><span class="status-pill ${s.tier.key}">${icon(s.tier.icon)}${s.tier.label}</span></td>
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
        async function recalculateMonthScores() {
            const r = report();
            const lockStatus = (r.lockStatus || 'OPEN').toUpperCase();
            if (r.submittedAt && lockStatus !== 'UNLOCKED') {
                toast('Report is locked. Request unlock from HR first.', 'error');
                return;
            }
            const btn = $('btnRecalculate');
            if (btn) btn.disabled = true;
            try {
                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const res = await fetch(@json(route('leader.reports.recalculate')), {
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
                const data = await res.json();
                if (!res.ok || !data.success) throw new Error(data.message || 'Failed to recalculate.');
                await fetchReportsFromBackend();
                toast(data.message || 'All staff scores recalculated with latest weights.');
            } catch (err) {
                toast(err.message || 'Recalculation failed.', 'error');
            } finally {
                if (btn) btn.disabled = false;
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
            $('reportTableBody')?.addEventListener('click', e => { if (e.target.closest('a')) return; const tr = e.target.closest('tr.data-row'); if (tr) toggleRow(tr.dataset.id); });
            $('reportTableBody')?.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { const tr = e.target.closest('tr.data-row'); if (tr) { e.preventDefault(); toggleRow(tr.dataset.id); } } });

            $('btnExportCsv')?.addEventListener('click', exportCsv);
            $('btnPrintReport')?.addEventListener('click', () => {
                const prev = new Set(state.expanded);
                visibleStaff().forEach(s => state.expanded.add(s.id)); renderTable();
                window.addEventListener('afterprint', () => { state.expanded = prev; renderTable(); }, { once: true });
                window.print();
            });
            $('btnSubmitHr')?.addEventListener('click', submitToHr);
            $('btnRecalculate')?.addEventListener('click', recalculateMonthScores);

            // Request Unlock Modal handlers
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
        });
    })();
    </script>
@endpush