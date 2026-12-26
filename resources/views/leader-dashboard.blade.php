@extends('layouts.app')

@section('title', 'Department Dashboard - E-KPI System')
@section('show_sync', true)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/leader/dashboard.css') }}">
    <style>
        .receipt-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin: 14px 0; }
        .receipt-cell { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px; }
        .receipt-cell span { display: block; font-size: 0.72rem; text-transform: uppercase; color: #64748b; font-weight: 600; }
        .receipt-cell strong { font-size: 0.95rem; color: #0f172a; }
        .receipt-remark-box { background: #f1f5f9; border-left: 3px solid #2563eb; padding: 10px 12px; border-radius: 6px; font-size: 0.88rem; color: #1e293b; margin-top: 8px; white-space: pre-wrap; }
        @media print {
            body * { visibility: hidden; }
            #dashSlipDialog, #dashSlipDialog * { visibility: visible; }
            #dashSlipDialog { position: fixed; inset: 0; width: 100%; max-width: 100%; border: none; box-shadow: none; }
            #dashSlipDialog .modal-footer, #dashSlipDialog .modal-close-btn { display: none !important; }
        }
    </style>
@endpush

@push('svg_symbols')
    <symbol id="i-building" viewBox="0 0 24 24"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4M8 6h.01M12 6h.01M16 6h.01M8 10h.01M12 10h.01M16 10h.01M8 14h.01M12 14h.01M16 14h.01"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></symbol>
    <symbol id="i-arrow-up" viewBox="0 0 24 24"><path d="M12 19V5M5 12l7-7 7 7"/></symbol>
    <symbol id="i-arrow-down" viewBox="0 0 24 24"><path d="M12 5v14M19 12l-7 7-7-7"/></symbol>
    <symbol id="i-sort" viewBox="0 0 24 24"><path d="m7 15 5 5 5-5M7 9l5-5 5 5"/></symbol>
    <symbol id="i-medal" viewBox="0 0 24 24"><path d="M7.2 15 2.7 7.1a2 2 0 0 1 .1-2.2L4.4 2.8A2 2 0 0 1 6 2h12a2 2 0 0 1 1.6.8l1.6 2.1a2 2 0 0 1 .1 2.2L16.8 15"/><path d="M11 12 5.1 2.2M13 12l5.9-9.8M8 7h8"/><circle cx="12" cy="17" r="5"/></symbol>
    <symbol id="i-alert" viewBox="0 0 24 24"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/></symbol>
    <symbol id="i-alert-circle" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></symbol>
    <symbol id="i-mail" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></symbol>
    <symbol id="i-users" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
    <symbol id="i-edit" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></symbol>
    <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
    <symbol id="i-minus" viewBox="0 0 24 24"><path d="M5 12h14"/></symbol>
    <symbol id="i-x" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
    <symbol id="i-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></symbol>
    <symbol id="i-loader" viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-6.2-8.6"/></symbol>
    <symbol id="i-inbox" viewBox="0 0 24 24"><path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.5 5.1 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.5-6.9A2 2 0 0 0 16.7 4H7.3a2 2 0 0 0-1.8 1.1z"/></symbol>
    <symbol id="i-file-text" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></symbol>
    <symbol id="i-printer" viewBox="0 0 24 24"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></symbol>
    @endpush

@section('content')
    @php
        $wTasks  = $seedData['weights']['tasks'] ?? 40;
        $wAtt    = $seedData['weights']['attendance'] ?? 20;
        $wLeader = $seedData['weights']['leader'] ?? 40;
    @endphp
    <main class="dept-main-container" id="main">

        <!-- HEADER STRIP -->
        <div class="dept-header-strip reveal" style="--i:2">
            <div class="dept-title-group">
                <svg class="icon" aria-hidden="true"><use href="#i-building"/></svg>
                <span class="dept-name" id="deptName">DEPARTMENT : {{ $seedData['deptName'] ?? 'WEBTECH' }}</span>
            </div>
            <div class="cutoff-pill" id="cutoffPill">
                <svg class="icon" aria-hidden="true"><use href="#i-clock"/></svg>
                <span id="cutoffText"></span>
            </div>
        </div>

        <!-- METRIC CARDS -->
        <section class="dept-summary-cards" aria-label="Department summary">

            <div class="dept-card reveal" style="--i:3">
                <div class="dept-card-header"><h3>DEPT AVERAGE KPI SCORE (%)</h3></div>
                <div class="dept-card-value" id="avgKpiVal">0.0%</div>
                <div class="dept-card-footer">
                    <span class="trend-badge positive" id="avgKpiTrend">
                        <svg class="icon" aria-hidden="true"><use href="#i-arrow-up"/></svg>
                        <span id="avgKpiTrendText">0.0% vs last quarter</span>
                    </span>
                </div>
            </div>

            <div class="dept-card reveal" style="--i:4" id="ratingCard">
                <div class="dept-card-header"><h3>TEAM RATING STATUS</h3></div>
                <div class="dept-card-value danger-text" id="ratingStatusVal">0/0 STAFF</div>
                <div class="dept-card-footer">
                    <span class="sub-status-text danger-text" id="pendingRatingSubtext"></span>
                </div>
            </div>

            <div class="dept-card reveal" style="--i:5">
                <div class="dept-card-header"><h3>DEPT EOM ELIGIBILITY</h3></div>
                <div class="eom-eligibility-info">
                    <span class="qualify-badge" id="qualifyBadge">0 QUALIFIED</span>
                    <div class="eom-badges-row">
                        <div class="eom-badge-pill gold" id="goldPill">
                            <svg class="icon" aria-hidden="true"><use href="#i-medal"/></svg><span id="goldCount">0 GOLD</span>
                        </div>
                        <div class="eom-badges-row-divider" aria-hidden="true"></div>
                        <div class="eom-badge-pill silver" id="silverPill">
                            <svg class="icon" aria-hidden="true"><use href="#i-medal"/></svg><span id="silverCount">0 SILVER</span>
                        </div>
                    </div>
                </div>
            </div>

        </section>

        <!-- SYSTEM WARNING BANNER -->
        <div class="system-warning-box reveal" style="--i:6" id="systemWarningBox" role="status" aria-live="polite">
            <div class="warning-content">
                <div class="warning-icon-wrapper"><svg class="icon" id="warningIcon" aria-hidden="true"><use href="#i-alert"/></svg></div>
                <div class="warning-text-group">
                    <strong class="warning-title" id="warningTitle">SYSTEM WARNING :</strong>
                    <span id="warningMsgText"></span>
                </div>
            </div>
            <button type="button" class="btn-email-reminder" id="btnReminder">
                <svg class="icon btn-icon" aria-hidden="true"><use href="#i-mail"/></svg>
                <svg class="icon btn-spinner" aria-hidden="true"><use href="#i-loader"/></svg>
                <span id="btnReminderLabel">SEND EMAIL REMINDER</span>
            </button>
        </div>

        <!-- STAFF TABLE -->
        <section class="performance-section reveal" style="--i:7" aria-labelledby="tableTitle">
            <div class="performance-title">
                <h2 class="table-title-group" id="tableTitle" style="font-weight:500">
                    <svg class="icon" aria-hidden="true"><use href="#i-users"/></svg>TEAM KPI EVALUATION TABLE
                </h2>
                <div class="title-tools">
                    <div class="filter-group" role="group" aria-label="Filter staff by rating status">
                        <button type="button" class="filter-btn" data-filter="all" aria-pressed="true">All <span id="cntAll">0</span></button>
                        <button type="button" class="filter-btn" data-filter="pending" aria-pressed="false">Pending <span id="cntPending">0</span></button>
                        <button type="button" class="filter-btn" data-filter="rated" aria-pressed="false">Rated <span id="cntRated">0</span></button>
                    </div>
                    <span class="dept-count-badge" id="staffCountBadge">0 Staff Members</span>
                </div>
            </div>

            <div class="table-wrapper" tabindex="0" role="region" aria-labelledby="tableTitle">
                <table class="performance-table">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 50px;">NO</th>
                            <th scope="col" style="width: 180px;" aria-sort="none"><button type="button" class="sort-btn left" data-sort="name">STAFF NAME<svg class="icon" aria-hidden="true"><use href="#i-sort"/></svg></button></th>
                            <th scope="col" style="width: 110px;" aria-sort="none"><button type="button" class="sort-btn" data-sort="kpi">KPI (/{{ $wTasks }})<svg class="icon" aria-hidden="true"><use href="#i-sort"/></svg></button></th>
                            <th scope="col" style="width: 140px;" aria-sort="none"><button type="button" class="sort-btn" data-sort="attendance">ATTENDANCE (/{{ $wAtt }})<svg class="icon" aria-hidden="true"><use href="#i-sort"/></svg></button></th>
                            <th scope="col" style="width: 130px;" aria-sort="none"><button type="button" class="sort-btn" data-sort="rating">RATING (/{{ $wLeader }})<svg class="icon" aria-hidden="true"><use href="#i-sort"/></svg></button></th>
                            <th scope="col" style="width: 120px;" aria-sort="none"><button type="button" class="sort-btn" data-sort="totalScore">TOTAL SCORE<svg class="icon" aria-hidden="true"><use href="#i-sort"/></svg></button></th>
                            <th scope="col" style="width: 140px;">STATUS</th>
                            <th scope="col" style="width: 130px;">EOM BADGE</th>
                            <th scope="col" style="width: 120px;">ACTION</th>
                        </tr>
                    </thead>
                    <tbody id="staffTableBody" aria-live="polite"></tbody>
                </table>
            </div>
        </section>

    </main>
@endsection

@push('modals')
    <!-- RATING DIALOG -->
    <dialog class="dept-dialog" id="ratingDialog" aria-labelledby="ratingTitle">
        <div class="modal-header">
            <div class="modal-title-group">
                <svg class="icon" aria-hidden="true"><use href="#i-edit"/></svg>
                <h3 id="ratingTitle">Input Leader Rating Score</h3>
            </div>
            <button type="button" class="modal-close-btn" id="ratingCloseX" aria-label="Close"><svg class="icon" aria-hidden="true"><use href="#i-x"/></svg></button>
        </div>

        <div class="modal-body">
            <div class="modal-staff-info">
                <strong id="modalStaffName">Staff Name</strong>
                <span id="modalStaffSub">{{ $seedData['deptLabel'] ?? 'WebTech' }} Department</span>
            </div>

            <form id="ratingForm" novalidate>
                <div class="criteria-grid">
                    <div class="criteria-item">
                        <div class="criteria-head">
                            <label for="critQ1">1. Work Quality &amp; Output Accuracy</label>
                        </div>
                        <div class="criteria-controls">
                            <input type="range" class="ekpi-range" id="sliderQ1" min="0" max="10" step="0.5" value="0" aria-label="Work Quality slider">
                            <div class="criteria-num-wrap">
                                <input type="number" id="critQ1" data-slider="sliderQ1" min="0" max="10" step="0.5" placeholder="0.0" required>
                                <span>/10</span>
                            </div>
                        </div>
                    </div>

                    <div class="criteria-item">
                        <div class="criteria-head">
                            <label for="critQ2">2. Problem Solving &amp; Technical Skill</label>
                        </div>
                        <div class="criteria-controls">
                            <input type="range" class="ekpi-range" id="sliderQ2" min="0" max="10" step="0.5" value="0" aria-label="Work Quality slider">
                            <div class="criteria-num-wrap">
                                <input type="number" id="critQ2" data-slider="sliderQ2" min="0" max="10" step="0.5" placeholder="0.0" required>
                                <span>/10</span>
                            </div>
                        </div>
                    </div>

                    <div class="criteria-item">
                        <div class="criteria-head">
                            <label for="critQ3">3. Teamwork &amp; Communication</label>
                        </div>
                        <div class="criteria-controls">
                            <input type="range" class="ekpi-range" id="sliderQ3" min="0" max="10" step="0.5" value="0" aria-label="Work Quality slider">
                            <div class="criteria-num-wrap">
                                <input type="number" id="critQ3" data-slider="sliderQ3" min="0" max="10" step="0.5" placeholder="0.0" required>
                                <span>/10</span>
                            </div>
                        </div>
                    </div>

                    <div class="criteria-item">
                        <div class="criteria-head">
                            <label for="critQ4">4. Initiative &amp; Discipline</label>
                        </div>
                        <div class="criteria-controls">
                            <input type="range" class="ekpi-range" id="sliderQ4" min="0" max="10" step="0.5" value="0" aria-label="Work Quality slider">
                            <div class="criteria-num-wrap">
                                <input type="number" id="critQ4" data-slider="sliderQ4" min="0" max="10" step="0.5" placeholder="0.0" required>
                                <span>/10</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="margin-top:12px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                        <label for="modalRemark" style="font-size:0.8rem;font-weight:700;">5. Evaluation Justification / Remarks (Required for HR Audit) *</label>
                        <span id="modalRemarkCounter" style="font-size:0.75rem;color:#64748b;">0 / 15 min chars</span>
                    </div>
                    <textarea id="modalRemark" rows="3" maxlength="1000" required placeholder="Specify why you gave these scores (min. 15 characters)..." style="width:100%;padding:9px 12px;border:1.5px solid #cbd5e1;border-radius:8px;font-family:inherit;font-size:0.86rem;"></textarea>
                </div>

                <span class="field-error" id="ratingError" role="alert" hidden></span>

                <div class="score-breakdown-box" aria-live="polite">
                    <div class="breakdown-row"><span>Weighted Leader (/{{ $wLeader }}%):</span> <strong id="modalLeaderTotalVal">0.0 / {{ $wLeader }}%</strong></div>
                    <div class="breakdown-row"><span>KPI Score (/{{ $wTasks }}%):</span> <strong id="modalKpiVal">0.0</strong></div>
                    <div class="breakdown-row"><span>Attendance (/{{ $wAtt }}%):</span> <strong id="modalAttVal">0.0</strong></div>
                    <div class="breakdown-row"><span>Projected Status:</span> <strong id="modalStatus">-</strong></div>
                    <div class="breakdown-row highlight"><span>Projected Total:</span> <strong id="modalProjectedTotal">0.0%</strong></div>
                </div>
            </form>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn-modal-secondary" id="ratingCancel">Cancel</button>
            <button type="submit" form="ratingForm" class="btn-modal-primary" id="ratingSave">Save Rating</button>
        </div>
    </dialog>

    <!-- EVALUATION SLIP RECEIPT DIALOG -->
    <dialog class="dept-dialog" id="dashSlipDialog" aria-labelledby="dashSlipTitle" style="max-width:580px;width:94%;">
        <div class="modal-header">
            <div class="modal-title-group">
                <svg class="icon" aria-hidden="true"><use href="#i-file-text"/></svg>
                <h3 id="dashSlipTitle">Evaluation Summary Report Slip</h3>
            </div>
            <button type="button" class="modal-close-btn" id="dashSlipCloseX" aria-label="Close"><svg class="icon" aria-hidden="true"><use href="#i-x"/></svg></button>
        </div>
        <div class="modal-body" id="dashSlipBody"></div>
        <div class="modal-footer">
            <a href="{{ route('leader.reports') }}" class="btn-modal-secondary" style="text-decoration:none;">Open Team Reports</a>
            <button type="button" class="btn-modal-secondary" id="btnDashPrintSlip"><svg class="icon" aria-hidden="true" style="vertical-align:-2px;margin-right:4px"><use href="#i-printer"/></svg>Print / PDF</button>
            <button type="button" class="btn-modal-primary" id="dashSlipDone">Done</button>
        </div>
    </dialog>

    <!-- CONFIRM DIALOG (email reminder) -->
    <dialog class="dept-dialog" id="confirmDialog" aria-labelledby="confirmTitle" aria-describedby="confirmDesc">
        <form method="dialog">
            <div class="confirm-body">
                <div class="confirm-icon"><svg class="icon" aria-hidden="true"><use href="#i-mail"/></svg></div>
                <div><h3 id="confirmTitle"></h3><p id="confirmDesc"></p></div>
            </div>
            <div class="modal-footer">
                <button type="submit" value="cancel" class="btn-modal-secondary">Cancel</button>
                <button type="submit" value="confirm" class="btn-modal-primary" id="confirmOk">Send</button>
            </div>
        </form>
    </dialog>
@endpush

@push('scripts')
    <script>
    (() => {
        let seed = {{ \Illuminate\Support\Js::from($seedData ?? []) }};
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        const ROUTES = {{ \Illuminate\Support\Js::from([
            'rating' => \Illuminate\Support\Facades\Route::has('leader.rating.save')
                ? route('leader.rating.save')
                : url('/leader/rating'),
            'reminder' => \Illuminate\Support\Facades\Route::has('leader.reminder')
                ? route('leader.reminder')
                : url('/leader/reminder'),
            'dashboardData' => \Illuminate\Support\Facades\Route::has('leader.dashboard.data')
                ? route('leader.dashboard.data')
                : url('/leader/dashboard/data'),
        ]) }};

        if (window.EKPI_Session && seed?.leader) {
            window.EKPI_Session.updateUserSession({
                name: seed.leader.name || '',
                title: seed.leader.title || '',
                profile_pic_url: seed.leader.photo || ''
            });
        }

        const markAllRead = document.getElementById('markAllRead');
        if (markAllRead) {
            markAllRead.addEventListener('click', () => {
                const badge = document.getElementById('notifBadge');
                if (badge) badge.style.display = 'none';
                toast('Notifications marked as read', 'info');
            });
        }

        const $ = id => document.getElementById(id);
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const icon = (name, cls = '') => `<svg class="icon ${cls}" aria-hidden="true"><use href="#i-${name}"/></svg>`;
        const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({
            '\u0026': '\u0026amp;',
            '\u003C': '\u0026lt;',
            '\u003E': '\u0026gt;',
            '\u0022': '\u0026quot;',
            '\u0027': '\u0026#39;'
        }[c]));
        const round1 = n => Math.round(n * 10) / 10;

        function animateNumber(el, to, fmt) {
            const from = parseFloat(el.dataset.val) || 0;
            el.dataset.val = to;
            if (prefersReduced || from === to) { el.textContent = fmt(to); return; }
            const start = performance.now(), dur = 900;
            const step = now => {
                const p = Math.min((now - start) / dur, 1);
                el.textContent = fmt(from + (to - from) * (1 - Math.pow(1 - p, 3)));
                if (p < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        }

        function toast(text, type = 'success', { action = null, duration = 3500 } = {}) {
            const el = document.createElement('div');
            el.className = 'toast ' + type;
            el.innerHTML = `${icon(type === 'success' ? 'check' : type === 'error' ? 'alert-circle' : 'info')}<span>${esc(text)}</span>
                ${action ? `<button type="button" class="toast-action">${esc(action.label)}</button>` : ''}
                <button type="button" class="toast-close" aria-label="Dismiss notification">${icon('x')}</button>`;
            const close = () => { el.classList.add('out'); setTimeout(() => el.remove(), prefersReduced ? 0 : 220); };
            el.querySelector('.toast-close').addEventListener('click', close);
            if (action) el.querySelector('.toast-action').addEventListener('click', () => { action.onClick(); close(); });
            $('toastRegion').appendChild(el);
            setTimeout(close, duration);
        }

        function confirmDialog({ title, desc, ok = 'Confirm' }) {
            const dlg = $('confirmDialog');
            if (typeof dlg.showModal !== 'function') return Promise.resolve(window.confirm(`${title}\n\n${desc}`));
            $('confirmTitle').textContent = title; $('confirmDesc').textContent = desc; $('confirmOk').textContent = ok;
            return new Promise(resolve => {
                dlg.returnValue = '';
                dlg.addEventListener('close', () => resolve(dlg.returnValue === 'confirm'), { once: true });
                dlg.showModal();
            });
        }

        let DEPT_NAME = seed.deptName || 'WEBTECH';
        const WEIGHTS = {
            tasks: Number(seed.weights?.tasks ?? 40),
            attendance: Number(seed.weights?.attendance ?? 20),
            leader: Number(seed.weights?.leader ?? 40)
        };
        let staffList = Array.isArray(seed.staffList) ? seed.staffList : [];
        let LAST_QUARTER_AVG = Number(seed.lastQuarterAvg || 85.9);

        const todayStart = () => { const d = new Date(); d.setHours(0, 0, 0, 0); return d; };
        function getCutoffDate() {
            const now = todayStart();
            const day = Number(seed.cutoffDay || 28);
            return new Date(now.getFullYear(), now.getMonth(), day);
        }

        function qualifyScore() {
            return Number(seed.silverThreshold || 75);
        }

        let filterKey = 'all', sort = { key: null, dir: 'asc' }, activeEditId = null, flashId = null, animateRows = true;

        function statusFor(total) {
            const gold = Number(seed.goldThreshold || 85);
            const silver = Number(seed.silverThreshold || 75);
            if (total === null) return { text: 'INCOMPLETE', cls: 'incomplete', icon: 'clock' };
            if (total >= gold) return { text: 'EXCELLENCE', cls: 'complete', icon: 'check' };
            if (total >= silver) return { text: 'GOOD', cls: 'complete', icon: 'check' };
            return { text: 'ATTENTION', cls: 'attention', icon: 'alert-circle' };
        }

        function processStaffData() {
            const q = qualifyScore();
            const processed = staffList.map(s => {
                const totalScore = s.rating === null ? null : round1(Number(s.kpi) + Number(s.attendance) + Number(s.rating));
                return { ...s, kpi: Number(s.kpi), attendance: Number(s.attendance), rating: s.rating === null ? null : Number(s.rating), totalScore, status: statusFor(totalScore), eomBadge: null };
            });
            const ranked = processed.filter(s => s.totalScore !== null && s.totalScore >= q)
                .sort((a, b) => b.totalScore - a.totalScore || b.rating - a.rating || a.name.localeCompare(b.name));
            if (ranked[0]) ranked[0].eomBadge = { label: 'EOM 1', type: 'gold' };
            if (ranked[1]) ranked[1].eomBadge = { label: 'EOM 2', type: 'silver' };
            return { processed, qualified: ranked.length, q };
        }

        function renderCutoff() {
            const cutoff = getCutoffDate();
            const days = Math.round((cutoff - todayStart()) / 86400000);
            const date = cutoff.toLocaleDateString('en-GB', { day: 'numeric', month: 'long', year: 'numeric' }).toUpperCase();
            const pill = $('cutoffPill');
            let tail, cls;
            if (days < 0) { tail = `<strong>CUT-OFF PASSED ${-days} ${-days === 1 ? 'DAY' : 'DAYS'} AGO</strong>`; cls = 'urgent'; }
            else if (days === 0) { tail = '<strong>LAST DAY</strong>'; cls = 'urgent'; }
            else { tail = `<strong>${days} ${days === 1 ? 'DAY' : 'DAYS'} LEFT</strong>`; cls = days <= 3 ? 'urgent' : days <= 7 ? 'soon' : 'calm'; }
            pill.className = 'cutoff-pill ' + cls;
            $('cutoffText').innerHTML = `CUT-OFF : ${date} ( ${tail} )`;
        }

        function renderSummary({ processed, qualified, q }) {
            const rated = processed.filter(s => s.totalScore !== null), pending = processed.filter(s => s.totalScore === null);
            const avg = rated.length ? rated.reduce((a, s) => a + s.totalScore, 0) / rated.length : 0;
            const trend = rated.length ? avg - LAST_QUARTER_AVG : 0;

            animateNumber($('avgKpiVal'), avg, v => v.toFixed(1) + '%');
            const up = trend >= 0;
            $('avgKpiTrend').className = 'trend-badge ' + (up ? 'positive' : 'negative');
            $('avgKpiTrend').querySelector('use').setAttribute('href', up ? '#i-arrow-up' : '#i-arrow-down');
            animateNumber($('avgKpiTrendText'), Math.abs(trend), v => `${up ? '+' : '−'}${v.toFixed(1)}% vs last quarter`);

            const complete = pending.length === 0 && processed.length > 0;
            $('ratingStatusVal').textContent = `${rated.length}/${processed.length} STAFF`;
            $('ratingStatusVal').className = 'dept-card-value ' + (complete ? 'success-text' : 'danger-text');
            $('ratingCard').classList.toggle('complete', complete);
            const sub = $('pendingRatingSubtext');
            sub.className = 'sub-status-text ' + (complete ? 'success-text' : 'danger-text');
            sub.innerHTML = complete ? icon('check') + 'ALL RATINGS COMPLETED' : icon('alert-circle') + `${pending.length} STAFF RATING PENDING`;

            const gold = processed.filter(s => s.eomBadge && s.eomBadge.type === 'gold').length;
            const silver = processed.filter(s => s.eomBadge && s.eomBadge.type === 'silver').length;
            $('qualifyBadge').textContent = `${qualified} QUALIFIED (SCORE >= ${q}%)`;
            $('qualifyBadge').classList.toggle('none', qualified === 0);
            [['goldCount', 'goldPill', `${gold} GOLD`], ['silverCount', 'silverPill', `${silver} SILVER`]].forEach(([t, p, txt]) => {
                if ($(t).textContent !== txt) { $(t).textContent = txt; $(p).classList.remove('pop'); void $(p).offsetWidth; $(p).classList.add('pop'); }
            });

            const box = $('systemWarningBox'), btn = $('btnReminder');
            box.classList.toggle('ok', complete);
            $('warningIcon').querySelector('use').setAttribute('href', complete ? '#i-check' : '#i-alert');
            $('warningTitle').textContent = complete ? 'ALL CLEAR :' : 'SYSTEM WARNING :';
            $('warningMsgText').textContent = complete
                ? 'ALL LEADER RATINGS AND JUSTIFICATIONS HAVE BEEN SUBMITTED FOR THIS MONTH.'
                : `${pending.length} STAFF MEMBER${pending.length > 1 ? 'S' : ''} (${pending.map(s => s.name.toUpperCase()).join(', ')}) ${pending.length > 1 ? 'ARE' : 'IS'} MISSING LEADER RATING INPUTS BEFORE CUT OFF DATE.`;
            btn.hidden = complete || pending.length === 0;
        }

        function renderStaffTable() {
            const data = processStaffData();
            renderSummary(data);

            const all = data.processed;
            const nPending = all.filter(s => s.totalScore === null).length;
            $('cntAll').textContent = all.length; $('cntPending').textContent = nPending; $('cntRated').textContent = all.length - nPending;
            document.querySelectorAll('.filter-btn').forEach(b => b.setAttribute('aria-pressed', String(b.dataset.filter === filterKey)));

            let rows = all.filter(s => filterKey === 'all' || (filterKey === 'pending' ? s.totalScore === null : s.totalScore !== null));
            if (sort.key) {
                const v = s => s[sort.key] === null ? -1 : s[sort.key];
                rows = [...rows].sort((a, b) => {
                    const x = v(a), y = v(b);
                    return (typeof x === 'string' ? x.localeCompare(y) : x - y) * (sort.dir === 'asc' ? 1 : -1);
                });
            }
            document.querySelectorAll('th[aria-sort]').forEach(th => {
                const btn = th.querySelector('.sort-btn'), on = btn.dataset.sort === sort.key;
                th.setAttribute('aria-sort', on ? (sort.dir === 'asc' ? 'ascending' : 'descending') : 'none');
                btn.querySelector('use').setAttribute('href', on ? (sort.dir === 'asc' ? '#i-arrow-up' : '#i-arrow-down') : '#i-sort');
            });
            $('staffCountBadge').textContent = `${rows.length} Staff ${rows.length === 1 ? 'Member' : 'Members'}`;

            const tbody = $('staffTableBody');
            if (!rows.length) { tbody.innerHTML = `<tr><td colspan="9" class="empty-cell">${icon('inbox')} No staff match this filter.</td></tr>`; return; }

            tbody.innerHTML = rows.map((s, i) => {
                const pending = s.totalScore === null;
                const eom = s.eomBadge ? `<div class="eom-badge-cell ${s.eomBadge.type}">${icon('medal')}<span>${s.eomBadge.label}</span></div>` : '<span class="eom-none">-</span>';
                return `
                    <tr class="${animateRows ? 'enter' : ''} ${pending ? 'pending' : ''} ${String(s.id) === String(flashId) ? 'flash' : ''}" style="--i:${i}">
                        <td><strong>${i + 1}</strong></td>
                        <td style="text-align:left;padding-left:16px">
                            <span class="staff-name-text">${esc(s.name)}</span>
                            ${s.remark ? `<div style="font-size:0.74rem;color:#64748b;margin-top:2px;max-width:220px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="${esc(s.remark)}">"${esc(s.remark)}"</div>` : ''}
                        </td>
                        <td>${s.kpi.toFixed(1)}</td>
                        <td>${s.attendance.toFixed(1)}</td>
                        <td><span class="score-highlight ${pending ? 'empty' : ''}">${pending ? '-' : s.rating.toFixed(1)}</span></td>
                        <td>
                            <strong class="total-score-text">${pending ? 'PENDING' : s.totalScore.toFixed(1) + '%'}</strong>
                            ${pending ? '' : `<div class="mini-bar ${s.totalScore < qualifyScore() ? 'low' : ''}"><i style="--p:${Math.min(s.totalScore, 100) / 100}"></i></div>`}
                        </td>
                        <td><span class="status-pill ${s.status.cls}">${icon(s.status.icon)}${s.status.text}</span></td>
                        <td>${eom}</td>
                        <td>
                            ${pending
                                ? `<button type="button" class="btn-table-action primary" data-edit="${esc(s.id)}" aria-label="Input rating for ${esc(s.name)}">${icon('plus')}RATE</button>`
                                : `<a href="{{ route('leader.input_rating') }}?worker_id=${encodeURIComponent(s.id)}" class="btn-table-action" style="text-decoration:none;display:inline-flex;align-items:center;justify-content:center;gap:4px;" aria-label="Revise rating for ${esc(s.name)}">${icon('edit')}REVISE</a>`
                            }
                        </td>
                    </tr>`;
            }).join('');
            flashId = null; animateRows = false;
        }

        function renderSkeleton() {
            $('staffTableBody').innerHTML = Array.from({ length: 4 }, () => `<tr>${'<td><span class="skel"></span></td>'.repeat(9)}</tr>`).join('');
        }

        function getCriteriaValues() {
            const ids = ['critQ1', 'critQ2', 'critQ3', 'critQ4'];
            const vals = {};
            let sum = 0;
            let allValid = true;

            ids.forEach((id, idx) => {
                const raw = $(id).value.trim();
                const num = parseFloat(raw);
                if (raw === '' || !Number.isFinite(num) || num < 0 || num > 10) {
                    allValid = false;
                } else {
                    vals[`q${idx + 1}`] = round1(num);
                    sum += round1(num);
                }
            });

            return { valid: allValid, eval: vals, totalLeader: round1(sum) };
        }

        function previewTotals() {
            const s = staffList.find(x => String(x.id) === String(activeEditId));
            if (!s) return { valid: false };
            const { valid, eval: evalObj, totalLeader } = getCriteriaValues();
            const remarkText = ($('modalRemark')?.value || '').trim();
            const remarkOk = remarkText.length >= 15;

            if ($('modalRemarkCounter')) {
                $('modalRemarkCounter').textContent = remarkOk ? `${remarkText.length} chars (Ready)` : `${remarkText.length} / 15 min chars`;
                $('modalRemarkCounter').style.color = remarkOk ? '#16a34a' : '#64748b';
            }

            const weightedLeader = valid ? round1((totalLeader / 40.0) * WEIGHTS.leader) : 0;
            $('modalLeaderTotalVal').textContent = valid ? `${weightedLeader.toFixed(1)} / ${WEIGHTS.leader}% (Raw ${totalLeader.toFixed(1)}/40)` : `0.0 / ${WEIGHTS.leader}%`;
            const total = valid ? round1(Number(s.kpi) + Number(s.attendance) + weightedLeader) : null;
            $('modalProjectedTotal').textContent = total === null ? '-' : total.toFixed(1) + '%';
            const st = statusFor(total);
            $('modalStatus').textContent = valid ? st.text : '-';
            $('modalStatus').style.color = !valid ? '' : st.cls === 'attention' ? '#e11d48' : '#16a34a';
            $('ratingSave').disabled = !valid || !remarkOk;
            return { valid: valid && remarkOk, eval: evalObj, totalLeader: weightedLeader, remark: remarkText };
        }

        function setRatingError(msg) {
            const e = $('ratingError');
            e.hidden = !msg;
            e.innerHTML = msg ? icon('alert-circle') + esc(msg) : '';
        }
        
        function syncSliderTrack(sliderEl, val) {
            if (!sliderEl) return;
            const min = parseFloat(sliderEl.min) || 0;
            const max = parseFloat(sliderEl.max) || 10;
            const clamped = Math.min(max, Math.max(min, Number.isFinite(val) ? val : min));
            const pct = ((clamped - min) / (max - min)) * 100;
            sliderEl.value = clamped;
            sliderEl.style.setProperty('--pct', `${pct}%`);
        }

        function openRatingModal(id) {
            const s = staffList.find(x => String(x.id) === String(id));
            if (!s) return;

            if (s.rating !== null) {
                window.location.href = `{{ route('leader.input_rating') }}?worker_id=${encodeURIComponent(s.id)}`;
                return;
            }

            activeEditId = s.id;
            $('modalStaffName').textContent = s.name.toUpperCase();
            $('modalStaffSub').textContent = `${seed.deptLabel || 'WebTech'} Department`;
            $('modalKpiVal').textContent = Number(s.kpi).toFixed(1);
            $('modalAttVal').textContent = Number(s.attendance).toFixed(1);

            ['critQ1', 'critQ2', 'critQ3', 'critQ4'].forEach((critId, idx) => {
                const sldEl = $(`sliderQ${idx + 1}`);
                $(critId).value = '';
                syncSliderTrack(sldEl, 0);
            });
            if ($('modalRemark')) $('modalRemark').value = '';

            setRatingError('');
            previewTotals();
            $('ratingDialog').showModal();
            $('critQ1').focus();
        }

        function showDashSlip(receipt) {
            const c = receipt.criteria || {};
            const w = receipt.weights || WEIGHTS;
            $('dashSlipBody').innerHTML = `
                <div class="modal-staff-info" style="margin-bottom:12px;">
                    <strong>${esc(receipt.staffName)} (${esc(receipt.workerId)})</strong>
                    <span>${esc(receipt.designation)} • Period: ${esc(receipt.period)}</span>
                </div>
                <div class="receipt-grid">
                    <div class="receipt-cell"><span>1. Work Quality</span><strong>${Number(c.q1 ?? 0).toFixed(1)} / 10</strong></div>
                    <div class="receipt-cell"><span>2. Problem Solving</span><strong>${Number(c.q2 ?? 0).toFixed(1)} / 10</strong></div>
                    <div class="receipt-cell"><span>3. Teamwork</span><strong>${Number(c.q3 ?? 0).toFixed(1)} / 10</strong></div>
                    <div class="receipt-cell"><span>4. Initiative &amp; Discipline</span><strong>${Number(c.q4 ?? 0).toFixed(1)} / 10</strong></div>
                    <div class="receipt-cell"><span>Task Score (/${w.tasks}%)</span><strong>${Number(receipt.tasksScore).toFixed(1)}%</strong></div>
                    <div class="receipt-cell"><span>Attendance (/${w.attendance}%)</span><strong>${Number(receipt.attendanceScore).toFixed(1)}%</strong></div>
                    <div class="receipt-cell"><span>Weighted Leader (/${w.leader}%)</span><strong>${Number(receipt.leaderScore).toFixed(1)}% (${Number(receipt.rawLeaderSum).toFixed(1)}/40)</strong></div>
                    <div class="receipt-cell" style="background:#eff6ff;border-color:#bfdbfe;"><span>Final Total KPI Score</span><strong style="color:#1d4ed8;font-size:1.05rem;">${Number(receipt.totalScore).toFixed(1)}% (${esc(receipt.status)})</strong></div>
                </div>
                <div style="font-size:0.78rem;font-weight:700;color:#475569;text-transform:uppercase;">Leader Justification / Remarks:</div>
                <div class="receipt-remark-box">${esc(receipt.remark || 'No justification provided.')}</div>
                <div style="margin-top:12px;font-size:0.78rem;color:#64748b;display:flex;justify-content:space-between;">
                    <span>Evaluated by: <strong>${esc(receipt.evaluatedBy)}</strong></span>
                    <span>Submitted: ${esc(receipt.submittedAt)}</span>
                </div>
            `;
            $('dashSlipDialog').showModal();
        }

        async function applyRating(id, evalPayload, remarkText) {
            const s = staffList.find(x => String(x.id) === String(id));
            if (!s) return;

            try {
                const res = await fetch(ROUTES.rating, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ worker_id: id, eval: evalPayload, remark: remarkText })
                });

                const data = await res.json();
                if (!res.ok) {
                    throw new Error(data.message || ('HTTP ' + res.status));
                }

                if (data.payload && Array.isArray(data.payload.staffList)) {
                    staffList = data.payload.staffList;
                }

                flashId = id;
                renderStaffTable();
                if (data.receipt) {
                    showDashSlip(data.receipt);
                }
                toast(`Rating & justification for ${s.name} saved.`, 'success', { duration: 5000 });
            } catch (err) {
                console.error('[Save Rating Error]:', err);
                toast(err.message || 'Failed to save rating to database.', 'error');
            }
        }

        function saveRating(e) {
            e.preventDefault();
            const { valid, eval: evalObj, remark } = previewTotals();
            if (!valid) {
                setRatingError('Please enter valid scores (0-10) for all 4 criteria and a justification of at least 15 characters.');
                return;
            }
            const id = activeEditId;
            $('ratingDialog').close();
            applyRating(id, evalObj, remark);
        }

        let cooldownTimer = null;

        async function sendEmailReminder() {
            const pending = staffList.filter(s => s.rating === null);
            if (!pending.length) return;
            const ok = await confirmDialog({
                title: 'Send email reminder?',
                desc: `A reminder will be sent regarding ${pending.map(s => s.name).join(', ')} for missing leader rating before the cut-off date.`,
                ok: 'Send reminder'
            });
            if (!ok) return;

            const btn = $('btnReminder'), label = $('btnReminderLabel');
            btn.disabled = true; btn.classList.add('loading'); label.textContent = 'SENDING...';
            try {
                const res = await fetch(ROUTES.reminder, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({})
                });
                if (!res.ok) throw new Error('HTTP ' + res.status);
                toast(`Reminder sent for ${pending.map(s => s.name).join(', ')}.`, 'success');
            } catch (err) {
                console.error(err);
                toast('Could not send the reminder. Please try again.', 'error');
                btn.disabled = false; label.textContent = 'SEND EMAIL REMINDER';
                return;
            } finally {
                btn.classList.remove('loading');
            }
            let left = 60;
            clearInterval(cooldownTimer);
            const tick = () => {
                if (left <= 0) { clearInterval(cooldownTimer); btn.disabled = false; label.textContent = 'SEND EMAIL REMINDER'; return; }
                label.textContent = `REMINDER SENT (RESEND IN ${left}s)`; left--;
            };
            tick(); cooldownTimer = setInterval(tick, 1000);
        }

        let lastSync = null, syncState = 'idle', firstLoad = true;

        function relTime(ts) {
            const s = Math.round((Date.now() - ts) / 1000);
            if (s < 45) return 'just now';
            const m = Math.round(s / 60);
            return m < 60 ? `${m} min ago` : `${Math.round(m / 60)} h ago`;
        }

        function renderSync() {
            const box = $('syncStatus'), text = $('syncText');
            if (!box || !text) return;
            box.classList.toggle('loading', syncState === 'loading');
            box.classList.toggle('error', syncState === 'error');
            text.textContent = syncState === 'loading' ? 'Syncing...'
                : syncState === 'error' ? (lastSync ? `Sync failed (last synced ${relTime(lastSync)})` : 'Sync failed')
                : `Synced ${lastSync ? relTime(lastSync) : 'just now'}`;
            const syncBtn = $('syncBtn');
            if (syncBtn) syncBtn.setAttribute('aria-label', syncState === 'error' ? 'Retry sync' : 'Refresh data');
        }

        async function fetchDeptDataFromBackend() {
            if (syncState === 'loading') return;
            syncState = 'loading';
            renderSync();

            if (!firstLoad) {
                window.location.reload();
                return;
            }

            renderSkeleton();
            animateRows = true;
            renderCutoff();
            renderStaffTable();

            lastSync = Date.now();
            syncState = 'ok';
            firstLoad = false;
            renderSync();
        }

        document.addEventListener('DOMContentLoaded', () => {
            $('deptName').textContent = `DEPARTMENT : ${DEPT_NAME}`;

            $('syncBtn')?.addEventListener('click', fetchDeptDataFromBackend);
            setInterval(renderSync, 30000);
            setInterval(renderCutoff, 60000);
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden && lastSync && Date.now() - lastSync > 5 * 60 * 1000) fetchDeptDataFromBackend();
            });

            document.querySelectorAll('.filter-btn').forEach(b => b.addEventListener('click', () => { filterKey = b.dataset.filter; animateRows = true; renderStaffTable(); }));
            document.querySelectorAll('.sort-btn').forEach(b => b.addEventListener('click', () => {
                const k = b.dataset.sort;
                if (sort.key !== k) sort = { key: k, dir: 'asc' }; else if (sort.dir === 'asc') sort.dir = 'desc'; else sort = { key: null, dir: 'asc' };
                animateRows = true; renderStaffTable();
            }));
            $('staffTableBody').addEventListener('click', e => {
                const b = e.target.closest('[data-edit]');
                if (b) openRatingModal(b.dataset.edit);
            });

            const dlg = $('ratingDialog');
            $('ratingForm').addEventListener('submit', saveRating);

            ['Q1', 'Q2', 'Q3', 'Q4'].forEach(code => {
                const numEl = $(`crit${code}`);
                const sldEl = $(`slider${code}`);

                sldEl.addEventListener('input', () => {
                    const v = parseFloat(sldEl.value);
                    numEl.value = Number.isFinite(v) ? v.toFixed(1) : '0.0';
                    syncSliderTrack(sldEl, v);
                    setRatingError('');
                    previewTotals();
                });

                numEl.addEventListener('input', () => {
                    const v = parseFloat(numEl.value);
                    if (Number.isFinite(v)) {
                        syncSliderTrack(sldEl, v);
                    } else {
                        syncSliderTrack(sldEl, 0);
                    }
                    setRatingError('');
                    previewTotals();
                });
            });

            $('modalRemark')?.addEventListener('input', () => {
                setRatingError('');
                previewTotals();
            });

            $('ratingCancel').addEventListener('click', () => dlg.close());
            $('ratingCloseX').addEventListener('click', () => dlg.close());
            dlg.addEventListener('click', e => { if (e.target === dlg) dlg.close(); });
            dlg.addEventListener('close', () => { activeEditId = null; });

            $('dashSlipCloseX')?.addEventListener('click', () => $('dashSlipDialog').close());
            $('dashSlipDone')?.addEventListener('click', () => $('dashSlipDialog').close());
            $('btnDashPrintSlip')?.addEventListener('click', () => window.print());

            $('btnReminder').addEventListener('click', sendEmailReminder);

            fetchDeptDataFromBackend();
        });
    })();

    

    </script>
@endpush