@extends('layouts.app')

@section('title', 'Department Dashboard - E-KPI System')
@section('show_sync', true)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/leader/dashboard.css') }}?v={{ filemtime(public_path('css/leader/dashboard.css')) }}">
@endpush

@push('svg_symbols')
    <symbol id="i-user" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></symbol>
    <symbol id="i-building" viewBox="0 0 24 24"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4M8 6h.01M12 6h.01M16 6h.01M8 10h.01M12 10h.01M16 10h.01M8 14h.01M12 14h.01M16 14h.01"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></symbol>
    <symbol id="i-arrow-up" viewBox="0 0 24 24"><path d="M12 19V5M5 12l7-7 7 7"/></symbol>
    <symbol id="i-arrow-down" viewBox="0 0 24 24"><path d="M12 5v14M19 12l-7 7-7-7"/></symbol>
    <symbol id="i-sort" viewBox="0 0 24 24"><path d="m7 15 5 5 5-5M7 9l5-5 5 5"/></symbol>
    <symbol id="i-medal" viewBox="0 0 24 24"><path d="M7.2 15 2.7 7.1a2 2 0 0 1 .1-2.2L4.4 2.8A2 2 0 0 1 6 2h12a2 2 0 0 1 1.6.8l1.6 2.1a2 2 0 0 1 .1 2.2L16.8 15"/><path d="M11 12 5.1 2.2M13 12l5.9-9.8M8 7h8"/><circle cx="12" cy="17" r="5"/></symbol>
    <symbol id="i-alert" viewBox="0 0 24 24"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/></symbol>
    <symbol id="i-alert-circle" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></symbol>
    <symbol id="i-mail" viewBox="0 0 24 24"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></symbol>
    <symbol id="i-users" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
    <symbol id="i-edit" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></symbol>
    <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
    <symbol id="i-x" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
    <symbol id="i-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></symbol>
    <symbol id="i-loader" viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-6.2-8.6"/></symbol>
    <symbol id="i-inbox" viewBox="0 0 24 24"><path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.5 5.1 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.5-6.9A2 2 0 0 0 16.7 4H7.3a2 2 0 0 0-1.8 1.1z"/></symbol>
    <symbol id="i-file-text" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></symbol>
    <symbol id="i-printer" viewBox="0 0 24 24"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></symbol>
    <symbol id="i-table" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M3 15h18M9 9v12"/></symbol>
    <symbol id="i-grid" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/></symbol>
@endpush

@section('content')
    @php
        $wTasks  = $seedData['weights']['tasks'] ?? 40;
        $wAtt    = $seedData['weights']['attendance'] ?? 20;
        $wLeader = $seedData['weights']['leader'] ?? 40;
    @endphp

    <main class="sw-shell" id="main">

        <header class="sw-topbar">
            <div class="sw-topbar-left">
                <span class="sw-eyebrow">DEPARTMENT OVERVIEW</span>
                <h1 class="sw-dept-heading" id="deptName">DEPARTMENT : {{ $seedData['deptName'] ?? 'WEBTECH' }}</h1>
            </div>
            <div class="cutoff-pill calm" id="cutoffPill">
                <svg class="icon" aria-hidden="true"><use href="#i-clock"/></svg>
                <span id="cutoffText">Loading schedule...</span>
            </div>
        </header>

        <div class="sw-grid">

            <section class="sw-main-col" aria-labelledby="tableTitle">

                <div class="sw-alert-bar" id="systemWarningBox" role="status" aria-live="polite">
                    <div class="sw-alert-content">
                        <span class="sw-alert-icon">
                            <svg class="icon" id="warningIcon" aria-hidden="true"><use href="#i-alert"/></svg>
                        </span>
                        <div class="sw-alert-text">
                            <strong id="warningTitle">SYSTEM WARNING :</strong>
                            <span id="warningMsgText">Checking team rating status...</span>
                        </div>
                    </div>
                    <button type="button" class="sw-btn-reminder" id="btnReminder" hidden>
                        <svg class="icon btn-icon" aria-hidden="true"><use href="#i-mail"/></svg>
                        <svg class="icon btn-spinner" aria-hidden="true"><use href="#i-loader"/></svg>
                        <span id="btnReminderLabel">SEND REMINDER</span>
                    </button>
                </div>

                <div class="sw-panel">
                    <div class="sw-panel-head">
                        <div class="sw-panel-title-wrap">
                            <h2 id="tableTitle" class="sw-panel-title">Team KPI Evaluation</h2>
                            <span class="sw-count-tag" id="staffCountBadge">0 Staff</span>
                        </div>

                        <div class="sw-toolbar-controls">
                            <div class="sw-filter-group" role="group" aria-label="Filter staff by rating status">
                                <button type="button" class="filter-btn" data-filter="all" aria-pressed="true">All <span id="cntAll">0</span></button>
                                <button type="button" class="filter-btn" data-filter="pending" aria-pressed="false">Pending <span id="cntPending">0</span></button>
                                <button type="button" class="filter-btn" data-filter="rated" aria-pressed="false">Rated <span id="cntRated">0</span></button>
                            </div>

                            <div class="sw-view-toggle" role="group" aria-label="Switch layout view">
                                <button type="button" class="view-btn active" data-view="table" aria-pressed="true" title="Table View">
                                    <svg class="icon" aria-hidden="true"><use href="#i-table"/></svg>
                                </button>
                                <button type="button" class="view-btn" data-view="cards" aria-pressed="false" title="Card View">
                                    <svg class="icon" aria-hidden="true"><use href="#i-grid"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="sw-table-wrap" id="tableViewWrap" tabindex="0" role="region" aria-labelledby="tableTitle">
                        <table class="sw-table">
                            <thead>
                                <tr>
                                    <th scope="col" class="col-no">NO</th>
                                    <th scope="col" class="col-name" aria-sort="none">
                                        <button type="button" class="sort-btn left" data-sort="name">STAFF<svg class="icon" aria-hidden="true"><use href="#i-sort"/></svg></button>
                                    </th>
                                    <th scope="col" class="col-num" aria-sort="none">
                                        <button type="button" class="sort-btn" data-sort="kpi">KPI (/{{ $wTasks }})<svg class="icon" aria-hidden="true"><use href="#i-sort"/></svg></button>
                                    </th>
                                    <th scope="col" class="col-num" aria-sort="none">
                                        <button type="button" class="sort-btn" data-sort="attendance">ATT (/{{ $wAtt }})<svg class="icon" aria-hidden="true"><use href="#i-sort"/></svg></button>
                                    </th>
                                    <th scope="col" class="col-num" aria-sort="none">
                                        <button type="button" class="sort-btn" data-sort="rating">RATE (/{{ $wLeader }})<svg class="icon" aria-hidden="true"><use href="#i-sort"/></svg></button>
                                    </th>
                                    <th scope="col" class="col-total" aria-sort="none">
                                        <button type="button" class="sort-btn" data-sort="totalScore">TOTAL<svg class="icon" aria-hidden="true"><use href="#i-sort"/></svg></button>
                                    </th>
                                    <th scope="col" class="col-status">STATUS</th>
                                    <th scope="col" class="col-badge">BADGE</th>
                                    <th scope="col" class="col-action">ACTION</th>
                                </tr>
                            </thead>
                            <tbody id="staffTableBody" aria-live="polite"></tbody>
                        </table>
                    </div>

                    <div class="sw-cards-wrap" id="cardsViewWrap" hidden aria-live="polite"></div>
                </div>
            </section>

            <aside class="sw-analytics-rail" aria-label="Department summary metrics">

                <div class="sw-metric-card sw-gauge-card">
                    <div class="sw-metric-label">DEPT AVERAGE KPI SCORE</div>
                    <div class="sw-gauge-wrap">
                        <svg class="sw-gauge-svg" viewBox="0 0 160 160" aria-hidden="true">
                            <circle class="sw-gauge-track" cx="80" cy="80" r="64"></circle>
                            <circle class="sw-gauge-fill" id="kpiGaugeArc" cx="80" cy="80" r="64" stroke-dasharray="402.12" stroke-dashoffset="402.12"></circle>
                        </svg>
                        <div class="sw-gauge-center">
                            <span class="sw-gauge-value" id="avgKpiVal">0.0%</span>
                            <span class="sw-gauge-caption">OVERALL AVG</span>
                        </div>
                    </div>
                    <div class="sw-trend-row">
                        <span class="trend-badge positive" id="avgKpiTrend">
                            <svg class="icon" aria-hidden="true"><use href="#i-arrow-up"/></svg>
                            <span id="avgKpiTrendText">0.0% vs last quarter</span>
                        </span>
                    </div>
                </div>

                <div class="sw-metric-card" id="ratingCard">
                    <div class="sw-metric-label">TEAM RATING STATUS</div>
                    <div class="sw-metric-value danger-text" id="ratingStatusVal">0/0 STAFF</div>
                    <div class="sw-segments" id="ratingSegments" aria-hidden="true"></div>
                    <div class="sw-metric-sub danger-text" id="pendingRatingSubtext">
                        <svg class="icon" aria-hidden="true"><use href="#i-clock"/></svg>
                        <span>Calculating...</span>
                    </div>
                </div>

                <div class="sw-metric-card">
                    <div class="sw-metric-label">DEPT EOM ELIGIBILITY</div>
                    <div class="sw-qualify-line" id="qualifyBadge">0 QUALIFIED</div>
                    <div class="sw-eom-grid">
                        <div class="sw-eom-box gold" id="goldPill">
                            <svg class="icon" aria-hidden="true"><use href="#i-medal"/></svg>
                            <span id="goldCount">0 GOLD</span>
                        </div>
                        <div class="sw-eom-box silver" id="silverPill">
                            <svg class="icon" aria-hidden="true"><use href="#i-medal"/></svg>
                            <span id="silverCount">0 SILVER</span>
                        </div>
                    </div>
                </div>

            </aside>
        </div>
    </main>
@endsection

@push('modals')
    <div class="sw-drawer-backdrop" id="ratingBackdrop" hidden></div>
    <aside class="sw-drawer" id="ratingDrawer" role="dialog" aria-modal="true" aria-labelledby="ratingTitle" hidden>
        <div class="sw-drawer-head">
            <div>
                <span class="sw-drawer-eyebrow">LEADER EVALUATION</span>
                <h3 id="ratingTitle">Input Rating Score</h3>
            </div>
            <button type="button" class="sw-icon-close" id="ratingCloseX" aria-label="Close evaluation drawer">
                <svg class="icon" aria-hidden="true"><use href="#i-x"/></svg>
            </button>
        </div>

        <div class="sw-drawer-body">
            <div class="sw-drawer-staff">
                <div class="sw-avatar-box md" id="modalStaffAvatar"></div>
                <div class="sw-drawer-staff-info">
                    <strong id="modalStaffName">Staff Name</strong>
                    <span id="modalStaffSub">ID &bull; Designation</span>
                </div>
            </div>

            <form id="ratingForm" novalidate>
                <div class="criteria-grid">
                    <div class="criteria-item">
                        <div class="criteria-head">
                            <label for="critQ1">1. Work Quality &amp; Output Accuracy</label>
                        </div>
                        <div class="criteria-controls">
                            <input type="range" id="sliderQ1" min="0" max="10" step="0.5" value="0" aria-label="Work Quality slider">
                            <div class="criteria-num-wrap">
                                <input type="number" id="critQ1" min="0" max="10" step="0.5" placeholder="0.0" required>
                                <span>/10</span>
                            </div>
                        </div>
                    </div>

                    <div class="criteria-item">
                        <div class="criteria-head">
                            <label for="critQ2">2. Problem Solving &amp; Technical Skill</label>
                        </div>
                        <div class="criteria-controls">
                            <input type="range" id="sliderQ2" min="0" max="10" step="0.5" value="0" aria-label="Problem Solving slider">
                            <div class="criteria-num-wrap">
                                <input type="number" id="critQ2" min="0" max="10" step="0.5" placeholder="0.0" required>
                                <span>/10</span>
                            </div>
                        </div>
                    </div>

                    <div class="criteria-item">
                        <div class="criteria-head">
                            <label for="critQ3">3. Teamwork &amp; Communication</label>
                        </div>
                        <div class="criteria-controls">
                            <input type="range" id="sliderQ3" min="0" max="10" step="0.5" value="0" aria-label="Teamwork slider">
                            <div class="criteria-num-wrap">
                                <input type="number" id="critQ3" min="0" max="10" step="0.5" placeholder="0.0" required>
                                <span>/10</span>
                            </div>
                        </div>
                    </div>

                    <div class="criteria-item">
                        <div class="criteria-head">
                            <label for="critQ4">4. Initiative &amp; Discipline</label>
                        </div>
                        <div class="criteria-controls">
                            <input type="range" id="sliderQ4" min="0" max="10" step="0.5" value="0" aria-label="Initiative slider">
                            <div class="criteria-num-wrap">
                                <input type="number" id="critQ4" min="0" max="10" step="0.5" placeholder="0.0" required>
                                <span>/10</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="sw-remark-wrap">
                    <div class="sw-remark-head">
                        <label for="modalRemark">5. Justification / Remarks (HR Audit) *</label>
                        <span id="modalRemarkCounter">0 / 15 min chars</span>
                    </div>
                    <textarea id="modalRemark" rows="3" maxlength="1000" required placeholder="Specify why you gave these scores (min. 15 characters)..."></textarea>
                </div>

                <span class="field-error" id="ratingError" role="alert" hidden></span>

                <div class="score-breakdown-box" aria-live="polite">
                    <div class="breakdown-row"><span>Weighted Leader (/{{ $wLeader }}%)</span><strong id="modalLeaderTotalVal">0.0 / {{ $wLeader }}%</strong></div>
                    <div class="breakdown-row"><span>KPI Score (/{{ $wTasks }}%)</span><strong id="modalKpiVal">0.0</strong></div>
                    <div class="breakdown-row"><span>Attendance (/{{ $wAtt }}%)</span><strong id="modalAttVal">0.0</strong></div>
                    <div class="breakdown-row"><span>Projected Status</span><strong id="modalStatus">-</strong></div>
                    <div class="breakdown-row highlight"><span>Projected Total</span><strong id="modalProjectedTotal">0.0%</strong></div>
                </div>
            </form>
        </div>

        <div class="sw-drawer-foot">
            <button type="button" class="btn-modal-secondary" id="ratingCancel">Cancel</button>
            <button type="submit" form="ratingForm" class="btn-modal-primary" id="ratingSave">
                <svg class="icon btn-spinner" aria-hidden="true"><use href="#i-loader"/></svg>
                <span id="ratingSaveLabel">Save Rating</span>
            </button>
        </div>
    </aside>

    <dialog class="dept-dialog" id="remarkDialog" aria-labelledby="remarkDialogTitle">
        <div class="modal-header">
            <div class="modal-title-group">
                <svg class="icon" aria-hidden="true"><use href="#i-file-text"/></svg>
                <h3 id="remarkDialogTitle">Leader Remarks</h3>
            </div>
            <button type="button" class="modal-close-btn" id="remarkCloseX" aria-label="Close">
                <svg class="icon" aria-hidden="true"><use href="#i-x"/></svg>
            </button>
        </div>
        <div class="modal-body">
            <div class="modal-staff-info" style="margin-bottom:10px;">
                <strong id="remarkStaffName">Staff Name</strong>
                <span>Evaluation Justification</span>
            </div>
            <div class="receipt-remark-box" id="remarkFullText"></div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-modal-primary" id="remarkDone">Close</button>
        </div>
    </dialog>

    <dialog class="dept-dialog" id="dashSlipDialog" aria-labelledby="dashSlipTitle" style="max-width:580px;width:94%;">
        <div class="modal-header">
            <div class="modal-title-group">
                <svg class="icon" aria-hidden="true"><use href="#i-file-text"/></svg>
                <h3 id="dashSlipTitle">Evaluation Summary Report Slip</h3>
            </div>
            <button type="button" class="modal-close-btn" id="dashSlipCloseX" aria-label="Close">
                <svg class="icon" aria-hidden="true"><use href="#i-x"/></svg>
            </button>
        </div>
        <div class="modal-body" id="dashSlipBody"></div>
        <div class="modal-footer">
            <a href="{{ route('leader.reports') }}" class="btn-modal-secondary" style="text-decoration:none;display:inline-flex;align-items:center;">Open Team Reports</a>
            <button type="button" class="btn-modal-secondary" id="btnDashPrintSlip">
                <svg class="icon" aria-hidden="true" style="margin-right:5px"><use href="#i-printer"/></svg>Print / PDF
            </button>
            <button type="button" class="btn-modal-primary" id="dashSlipDone">Done</button>
        </div>
    </dialog>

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
        const seed = {{ \Illuminate\Support\Js::from($seedData ?? []) }};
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
            'inputRating' => route('leader.input_rating'),
        ]) }};

        if (window.EKPI_Session && seed && seed.leader) {
            window.EKPI_Session.updateUserSession({
                name: seed.leader.name || '',
                title: seed.leader.title || '',
                profile_pic_url: seed.leader.photo || ''
            });
        }

        const $ = id => document.getElementById(id);
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const icon = (name, cls) => '<svg class="icon ' + (cls || '') + '" aria-hidden="true"><use href="#i-' + name + '"/></svg>';
        const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));
        const round1 = n => Math.round(n * 10) / 10;
        const GAUGE_CIRC = 2 * Math.PI * 64;
        const MINI_CIRC = 2 * Math.PI * 19;

        const getRole = s => String(
            s.designation || s.position || s.title || s.job_title || s.jawatan || s.role || ''
        ).trim() || '—';

        const getPhotoUrl = s => {
            const raw = s.photo || s.profile_photo || s.profile_pic_url || s.avatar || '';
            if (!raw) return '';
            if (/^(https?:|\/|data:)/i.test(raw)) return raw;
            return '/storage/' + raw.replace(/^\/+/, '');
        };

        const renderAvatarHtml = (s, sizeClass = 'sm') => {
            const url = getPhotoUrl(s);
            const fallbackIcon = icon('user', 'sw-avatar-fallback-icon');
            if (!url) {
                return '<div class="sw-avatar-box ' + sizeClass + '" aria-hidden="true">' + fallbackIcon + '</div>';
            }
            return '<div class="sw-avatar-box ' + sizeClass + '">'
                + '<img src="' + esc(url) + '" alt="' + esc(s.name) + '" loading="lazy" '
                + 'onerror="this.style.display=\'none\';this.nextElementSibling.style.display=\'inline-flex\';">'
                + '<span class="sw-avatar-fallback" style="display:none;" aria-hidden="true">' + fallbackIcon + '</span>'
                + '</div>';
        };

        function animateNumber(el, to, fmt) {
            if (!el) return;
            const from = parseFloat(el.dataset.val) || 0;
            el.dataset.val = to;
            if (prefersReduced || from === to) { el.textContent = fmt(to); return; }
            const start = performance.now(), dur = 850;
            const step = now => {
                const p = Math.min((now - start) / dur, 1);
                const eased = 1 - Math.pow(1 - p, 3);
                el.textContent = fmt(from + (to - from) * eased);
                if (p < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        }

        function animateGauge(pct) {
            const arc = $('kpiGaugeArc');
            if (!arc) return;
            const clamped = Math.max(0, Math.min(100, pct));
            const offset = GAUGE_CIRC * (1 - clamped / 100);
            arc.style.strokeDasharray = String(GAUGE_CIRC);
            requestAnimationFrame(() => { arc.style.strokeDashoffset = String(offset); });
            arc.classList.toggle('low', clamped < qualifyScore());
        }

        function toast(text, type = 'success', duration = 3500) {
            const region = $('toastRegion');
            if (!region) return;
            const el = document.createElement('div');
            el.className = 'toast ' + type;
            const ic = type === 'success' ? 'check' : type === 'error' ? 'alert-circle' : 'info';
            el.innerHTML = icon(ic) + '<span>' + esc(text) + '</span>'
                + '<button type="button" class="toast-close" aria-label="Dismiss notification">' + icon('x') + '</button>';
            const close = () => { el.classList.add('out'); setTimeout(() => el.remove(), prefersReduced ? 0 : 200); };
            el.querySelector('.toast-close').addEventListener('click', close);
            region.appendChild(el);
            setTimeout(close, duration);
        }

        function confirmDialog({ title, desc, ok = 'Confirm' }) {
            const dlg = $('confirmDialog');
            if (!dlg || typeof dlg.showModal !== 'function') return Promise.resolve(window.confirm(title + '\n\n' + desc));
            $('confirmTitle').textContent = title;
            $('confirmDesc').textContent = desc;
            $('confirmOk').textContent = ok;
            return new Promise(resolve => {
                dlg.returnValue = '';
                dlg.addEventListener('close', () => resolve(dlg.returnValue === 'confirm'), { once: true });
                dlg.showModal();
            });
        }

        const DEPT_NAME = seed.deptName || 'WEBTECH';
        const WEIGHTS = {
            tasks: Number(seed.weights?.tasks ?? 40),
            attendance: Number(seed.weights?.attendance ?? 20),
            leader: Number(seed.weights?.leader ?? 40)
        };
        let staffList = Array.isArray(seed.staffList) ? seed.staffList : [];
        const LAST_QUARTER_AVG = Number(seed.lastQuarterAvg || 85.9);

        const todayStart = () => { const d = new Date(); d.setHours(0, 0, 0, 0); return d; };
        const getCutoffDate = () => {
            const now = todayStart();
            return new Date(now.getFullYear(), now.getMonth(), Number(seed.cutoffDay || 28));
        };
        const qualifyScore = () => Number(seed.silverThreshold || 75);

        let filterKey = 'all';
        let viewMode = localStorage.getItem('ekpi_leader_view') || 'table';
        let sort = { key: null, dir: 'asc' };
        let activeEditId = null;
        let flashId = null;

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
                return {
                    ...s,
                    kpi: Number(s.kpi),
                    attendance: Number(s.attendance),
                    rating: s.rating === null ? null : Number(s.rating),
                    totalScore,
                    status: statusFor(totalScore),
                    eomBadge: null
                };
            });
            const ranked = processed
                .filter(s => s.totalScore !== null && s.totalScore >= q)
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
            if (days < 0) { tail = '<strong>PASSED ' + (-days) + 'D AGO</strong>'; cls = 'urgent'; }
            else if (days === 0) { tail = '<strong>LAST DAY</strong>'; cls = 'urgent'; }
            else { tail = '<strong>' + days + (days === 1 ? ' DAY' : ' DAYS') + ' LEFT</strong>'; cls = days <= 3 ? 'urgent' : days <= 7 ? 'soon' : 'calm'; }
            pill.className = 'cutoff-pill ' + cls;
            $('cutoffText').innerHTML = 'CUT-OFF: ' + date + ' (' + tail + ')';
        }

        function renderSummary({ processed, qualified, q }) {
            const rated = processed.filter(s => s.totalScore !== null);
            const pending = processed.filter(s => s.totalScore === null);
            const avg = rated.length ? rated.reduce((a, s) => a + s.totalScore, 0) / rated.length : 0;
            const trend = rated.length ? avg - LAST_QUARTER_AVG : 0;

            animateNumber($('avgKpiVal'), avg, v => v.toFixed(1) + '%');
            animateGauge(avg);

            const up = trend >= 0;
            $('avgKpiTrend').className = 'trend-badge ' + (up ? 'positive' : 'negative');
            $('avgKpiTrend').querySelector('use').setAttribute('href', up ? '#i-arrow-up' : '#i-arrow-down');
            $('avgKpiTrendText').textContent = (up ? '+' : '−') + Math.abs(trend).toFixed(1) + '% vs last quarter';

            const complete = pending.length === 0 && processed.length > 0;
            $('ratingStatusVal').textContent = rated.length + '/' + processed.length + ' STAFF';
            $('ratingStatusVal').className = 'sw-metric-value ' + (complete ? 'success-text' : 'danger-text');
            $('ratingCard').classList.toggle('complete', complete);

            const segWrap = $('ratingSegments');
            if (segWrap) {
                segWrap.innerHTML = processed.length
                    ? processed.map(s => '<span class="sw-seg ' + (s.totalScore !== null ? 'done' : 'pending') + '"></span>').join('')
                    : '<span class="sw-seg"></span>';
            }

            const sub = $('pendingRatingSubtext');
            sub.className = 'sw-metric-sub ' + (complete ? 'success-text' : 'danger-text');
            sub.innerHTML = complete
                ? icon('check') + '<span>All ratings completed</span>'
                : icon('alert-circle') + '<span>' + pending.length + ' staff rating pending</span>';

            const gold = processed.filter(s => s.eomBadge && s.eomBadge.type === 'gold').length;
            const silver = processed.filter(s => s.eomBadge && s.eomBadge.type === 'silver').length;
            $('qualifyBadge').textContent = qualified + ' QUALIFIED (SCORE >= ' + q + '%)';
            $('qualifyBadge').classList.toggle('none', qualified === 0);
            $('goldCount').textContent = gold + ' GOLD';
            $('silverCount').textContent = silver + ' SILVER';

            const box = $('systemWarningBox'), btn = $('btnReminder');
            box.classList.toggle('ok', complete);
            $('warningIcon').querySelector('use').setAttribute('href', complete ? '#i-check' : '#i-alert');
            $('warningTitle').textContent = complete ? 'ALL CLEAR :' : 'SYSTEM WARNING :';
            $('warningMsgText').textContent = complete
                ? 'All leader ratings and justifications have been submitted for this month.'
                : pending.length + ' staff member' + (pending.length > 1 ? 's' : '') + ' (' + pending.map(s => s.name.toUpperCase()).join(', ') + ') missing leader rating inputs before cut-off.';
            btn.hidden = complete || pending.length === 0;
        }

        function setViewMode(mode) {
            viewMode = mode === 'cards' ? 'cards' : 'table';
            localStorage.setItem('ekpi_leader_view', viewMode);
            $('tableViewWrap').hidden = viewMode !== 'table';
            $('cardsViewWrap').hidden = viewMode !== 'cards';
            document.querySelectorAll('.view-btn').forEach(b => {
                const active = b.dataset.view === viewMode;
                b.classList.toggle('active', active);
                b.setAttribute('aria-pressed', String(active));
            });
        }

        function renderSkeleton() {
            $('staffTableBody').innerHTML = Array.from({ length: 4 }, () =>
                '<tr>' + '<td><span class="skel"></span></td>'.repeat(9) + '</tr>'
            ).join('');
            $('cardsViewWrap').innerHTML = Array.from({ length: 4 }, () =>
                '<div class="sw-staff-card"><span class="skel" style="height:18px;width:60%;margin:0 0 12px"></span><span class="skel" style="height:12px;width:90%;margin:0 0 8px"></span><span class="skel" style="height:32px;width:100%;margin:12px 0 0"></span></div>'
            ).join('');
        }

        function renderStaffViews() {
            const data = processStaffData();
            renderSummary(data);

            const all = data.processed;
            const nPending = all.filter(s => s.totalScore === null).length;
            $('cntAll').textContent = all.length;
            $('cntPending').textContent = nPending;
            $('cntRated').textContent = all.length - nPending;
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

            $('staffCountBadge').textContent = rows.length + ' Staff';

            const tbody = $('staffTableBody');
            if (!rows.length) {
                tbody.innerHTML = '<tr><td colspan="9" class="empty-cell">' + icon('inbox') + ' No staff match this filter.</td></tr>';
                $('cardsViewWrap').innerHTML = '<div class="empty-cell" style="grid-column:1/-1;text-align:center;">' + icon('inbox') + ' No staff match this filter.</div>';
                return;
            }

            tbody.innerHTML = rows.map((s, i) => {
                const pending = s.totalScore === null;
                const eom = s.eomBadge
                    ? '<span class="eom-badge-cell ' + s.eomBadge.type + '">' + icon('medal') + s.eomBadge.label + '</span>'
                    : '<span class="eom-none">-</span>';
                const actionHtml = pending
                    ? '<button type="button" class="btn-table-action primary" data-edit="' + esc(s.id) + '" aria-label="Input rating for ' + esc(s.name) + '">' + icon('plus') + 'RATE</button>'
                    : '<a href="' + ROUTES.inputRating + '?worker_id=' + encodeURIComponent(s.id) + '" class="btn-table-action" aria-label="Revise rating for ' + esc(s.name) + '">' + icon('edit') + 'REVISE</a>';
                const remarkCell = s.remark
                    ? '<div class="staff-remark" title="' + esc(s.remark) + '">"' + esc(s.remark) + '"</div>'
                    : '';

                return '<tr class="' + (pending ? 'pending' : '') + ' ' + (String(s.id) === String(flashId) ? 'flash' : '') + '">'
                    + '<td><strong>' + String(i + 1).padStart(2, '0') + '</strong></td>'
                    + '<td class="td-name">'
                    + '<div class="sw-staff-cell">'
                    + renderAvatarHtml(s, 'sm')
                    + '<div class="sw-staff-meta">'
                    + '<span class="staff-name-text">' + esc(s.name) + '</span>'
                    + '<span class="staff-sub-meta">' + esc(s.id) + ' &bull; ' + esc(getRole(s)) + '</span>'
                    + remarkCell
                    + '</div></div></td>'
                    + '<td>' + s.kpi.toFixed(1) + '</td>'
                    + '<td>' + s.attendance.toFixed(1) + '</td>'
                    + '<td><span class="score-num ' + (pending ? 'empty' : '') + '">' + (pending ? '-' : s.rating.toFixed(1)) + '</span></td>'
                    + '<td><strong class="total-score-text">' + (pending ? 'PENDING' : s.totalScore.toFixed(1) + '%') + '</strong>'
                    + (pending ? '' : '<div class="mini-bar ' + (s.totalScore < qualifyScore() ? 'low' : '') + '"><i style="width:' + Math.min(s.totalScore, 100) + '%"></i></div>')
                    + '</td>'
                    + '<td><span class="status-pill ' + s.status.cls + '">' + icon(s.status.icon) + s.status.text + '</span></td>'
                    + '<td>' + eom + '</td>'
                    + '<td>' + actionHtml + '</td>'
                    + '</tr>';
            }).join('');

            $('cardsViewWrap').innerHTML = rows.map(s => {
                const pending = s.totalScore === null;
                const scoreClass = pending ? 'pending' : (s.totalScore < qualifyScore() ? 'low' : 'ok');

                const statusHtml = s.eomBadge
                    ? '<span class="eom-badge-cell ' + s.eomBadge.type + '">' + icon('medal') + s.eomBadge.label + '</span>'
                    : '<span class="sw-dot-status ' + s.status.cls + '"><i></i>' + s.status.text + '</span>';

                const actionHtml = pending
                    ? '<button type="button" class="btn-card-action primary" data-edit="' + esc(s.id) + '">Rate now</button>'
                    : '<a href="' + ROUTES.inputRating + '?worker_id=' + encodeURIComponent(s.id) + '" class="btn-card-action">Edit score</a>';

                const remarkBtn = s.remark
                    ? '<button type="button" class="sw-card-remark-btn" data-remark-id="' + esc(s.id) + '">' + icon('file-text') + 'Remark</button>'
                    : '<span class="sw-card-no-remark">No remark</span>';

                return '<article class="sw-staff-card ' + (pending ? 'pending' : '') + ' ' + (String(s.id) === String(flashId) ? 'flash' : '') + '">'
                    + '<div class="sw-card-head">'
                    + statusHtml
                    + '<div class="sw-card-score ' + scoreClass + '">'
                    + (pending ? '—' : s.totalScore.toFixed(1) + '<span>%</span>')
                    + '</div></div>'

                    + '<div class="sw-card-person">'
                    + renderAvatarHtml(s, 'sm')
                    + '<div class="sw-card-person-meta">'
                    + '<div class="sw-card-name" title="' + esc(s.name) + '">' + esc(s.name) + '</div>'
                    + '<div class="sw-card-sub">' + esc(s.id) + ' &middot; ' + esc(getRole(s)) + '</div>'
                    + '</div></div>'

                    + '<div class="sw-card-metrics">'
                    + '<div><span>KPI</span><strong>' + s.kpi.toFixed(1) + '</strong></div>'
                    + '<div><span>ATT</span><strong>' + s.attendance.toFixed(1) + '</strong></div>'
                    + '<div><span>RATE</span><strong>' + (pending ? '—' : s.rating.toFixed(1)) + '</strong></div>'
                    + '</div>'

                    + '<div class="sw-card-foot">' + remarkBtn + actionHtml + '</div>'
                    + '</article>';
            }).join('');

            flashId = null;
        }

        function openDrawer(id) {
            const s = staffList.find(x => String(x.id) === String(id));
            if (!s) return;
            if (s.rating !== null) {
                window.location.href = ROUTES.inputRating + '?worker_id=' + encodeURIComponent(s.id);
                return;
            }
            activeEditId = s.id;
            $('modalStaffAvatar').outerHTML = renderAvatarHtml(s, 'md').replace('<div class="sw-avatar-box', '<div id="modalStaffAvatar" class="sw-avatar-box');
            $('modalStaffName').textContent = s.name;
            $('modalStaffSub').textContent = s.id + ' • ' + getRole(s);
            $('modalKpiVal').textContent = Number(s.kpi).toFixed(1);
            $('modalAttVal').textContent = Number(s.attendance).toFixed(1);

            ['critQ1', 'critQ2', 'critQ3', 'critQ4'].forEach((cid, idx) => {
                $(cid).value = '';
                $('sliderQ' + (idx + 1)).value = 0;
            });
            if ($('modalRemark')) $('modalRemark').value = '';

            setRatingError('');
            previewTotals();

            const drawer = $('ratingDrawer'), backdrop = $('ratingBackdrop');
            backdrop.hidden = false;
            drawer.hidden = false;
            requestAnimationFrame(() => {
                backdrop.classList.add('open');
                drawer.classList.add('open');
            });
            document.body.style.overflow = 'hidden';
            setTimeout(() => $('critQ1').focus(), 180);
        }

        function closeDrawer() {
            const drawer = $('ratingDrawer'), backdrop = $('ratingBackdrop');
            drawer.classList.remove('open');
            backdrop.classList.remove('open');
            document.body.style.overflow = '';
            setTimeout(() => {
                drawer.hidden = true;
                backdrop.hidden = true;
                activeEditId = null;
            }, prefersReduced ? 0 : 260);
        }

        function getCriteriaValues() {
            const ids = ['critQ1', 'critQ2', 'critQ3', 'critQ4'];
            const vals = {};
            let sum = 0, allValid = true;
            ids.forEach((id, idx) => {
                const raw = $(id).value.trim();
                const num = parseFloat(raw);
                if (raw === '' || !Number.isFinite(num) || num < 0 || num > 10) {
                    allValid = false;
                } else {
                    vals['q' + (idx + 1)] = round1(num);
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

            const counter = $('modalRemarkCounter');
            if (counter) {
                counter.textContent = remarkOk ? remarkText.length + ' chars (Ready)' : remarkText.length + ' / 15 min chars';
                counter.style.color = remarkOk ? '#16a34a' : '#71717a';
            }

            const weightedLeader = valid ? round1((totalLeader / 40.0) * WEIGHTS.leader) : 0;
            $('modalLeaderTotalVal').textContent = valid ? weightedLeader.toFixed(1) + ' / ' + WEIGHTS.leader + '% (' + totalLeader.toFixed(1) + '/40)' : '0.0 / ' + WEIGHTS.leader + '%';
            const total = valid ? round1(Number(s.kpi) + Number(s.attendance) + weightedLeader) : null;
            $('modalProjectedTotal').textContent = total === null ? '-' : total.toFixed(1) + '%';
            const st = statusFor(total);
            $('modalStatus').textContent = valid ? st.text : '-';
            $('modalStatus').style.color = !valid ? '' : st.cls === 'attention' ? '#dc2626' : '#16a34a';
            $('ratingSave').disabled = !valid || !remarkOk;
            return { valid: valid && remarkOk, eval: evalObj, totalLeader: weightedLeader, remark: remarkText };
        }

        function setRatingError(msg) {
            const e = $('ratingError');
            e.hidden = !msg;
            e.innerHTML = msg ? icon('alert-circle') + esc(msg) : '';
        }

        function showDashSlip(receipt) {
            const c = receipt.criteria || {};
            const w = receipt.weights || WEIGHTS;
            $('dashSlipBody').innerHTML =
                '<div class="modal-staff-info" style="margin-bottom:12px;">'
                + '<strong>' + esc(receipt.staffName) + ' (' + esc(receipt.workerId) + ')</strong>'
                + '<span>' + esc(receipt.designation) + ' &bull; Period: ' + esc(receipt.period) + '</span></div>'
                + '<div class="receipt-grid">'
                + '<div class="receipt-cell"><span>1. Work Quality</span><strong>' + Number(c.q1 ?? 0).toFixed(1) + ' / 10</strong></div>'
                + '<div class="receipt-cell"><span>2. Problem Solving</span><strong>' + Number(c.q2 ?? 0).toFixed(1) + ' / 10</strong></div>'
                + '<div class="receipt-cell"><span>3. Teamwork</span><strong>' + Number(c.q3 ?? 0).toFixed(1) + ' / 10</strong></div>'
                + '<div class="receipt-cell"><span>4. Initiative &amp; Discipline</span><strong>' + Number(c.q4 ?? 0).toFixed(1) + ' / 10</strong></div>'
                + '<div class="receipt-cell"><span>Task Score (/' + w.tasks + '%)</span><strong>' + Number(receipt.tasksScore).toFixed(1) + '%</strong></div>'
                + '<div class="receipt-cell"><span>Attendance (/' + w.attendance + '%)</span><strong>' + Number(receipt.attendanceScore).toFixed(1) + '%</strong></div>'
                + '<div class="receipt-cell"><span>Weighted Leader (/' + w.leader + '%)</span><strong>' + Number(receipt.leaderScore).toFixed(1) + '% (' + Number(receipt.rawLeaderSum).toFixed(1) + '/40)</strong></div>'
                + '<div class="receipt-cell total"><span>Final Total KPI Score</span><strong>' + Number(receipt.totalScore).toFixed(1) + '% (' + esc(receipt.status) + ')</strong></div>'
                + '</div>'
                + '<div class="receipt-remark-label">Leader Justification / Remarks:</div>'
                + '<div class="receipt-remark-box">' + esc(receipt.remark || 'No justification provided.') + '</div>'
                + '<div class="receipt-meta"><span>Evaluated by: <strong>' + esc(receipt.evaluatedBy) + '</strong></span>'
                + '<span>Submitted: ' + esc(receipt.submittedAt) + '</span></div>';
            $('dashSlipDialog').showModal();
        }

        async function saveRating(e) {
            e.preventDefault();
            const { valid, eval: evalObj, remark } = previewTotals();
            if (!valid) {
                setRatingError('Please enter valid scores (0–10) for all 4 criteria and a justification of at least 15 characters.');
                return;
            }
            const id = activeEditId;
            const s = staffList.find(x => String(x.id) === String(id));
            if (!s) return;

            const btn = $('ratingSave'), label = $('ratingSaveLabel');
            btn.disabled = true;
            btn.classList.add('loading');
            label.textContent = 'Saving...';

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
                    body: JSON.stringify({ worker_id: id, eval: evalObj, remark })
                });

                const data = await res.json();
                if (!res.ok) throw new Error(data.message || ('HTTP ' + res.status));
                if (data.payload && Array.isArray(data.payload.staffList)) {
                    staffList = data.payload.staffList;
                }
                flashId = id;
                closeDrawer();
                renderStaffViews();
                if (data.receipt) showDashSlip(data.receipt);
                toast('Rating & justification for ' + s.name + ' saved.', 'success', 4500);
            } catch (err) {
                setRatingError(err.message || 'Failed to save rating to database.');
                toast(err.message || 'Failed to save rating.', 'error');
            } finally {
                btn.classList.remove('loading');
                label.textContent = 'Save Rating';
                btn.disabled = false;
            }
        }

        let cooldownTimer = null;
        async function sendEmailReminder() {
            const pending = staffList.filter(s => s.rating === null);
            if (!pending.length) return;
            const ok = await confirmDialog({
                title: 'Send email reminder?',
                desc: 'A reminder will be sent regarding ' + pending.map(s => s.name).join(', ') + ' for missing leader rating before the cut-off date.',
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
                toast('Reminder sent for ' + pending.map(s => s.name).join(', ') + '.', 'success');
            } catch (err) {
                toast('Could not send the reminder. Please try again.', 'error');
                btn.disabled = false; label.textContent = 'SEND REMINDER';
                return;
            } finally {
                btn.classList.remove('loading');
            }

            let left = 60;
            clearInterval(cooldownTimer);
            const tick = () => {
                if (left <= 0) { clearInterval(cooldownTimer); btn.disabled = false; label.textContent = 'SEND REMINDER'; return; }
                label.textContent = 'SENT (' + left + 's)'; left--;
            };
            tick(); cooldownTimer = setInterval(tick, 1000);
        }

        let syncState = 'idle';
        function renderSync() {
            const box = $('syncStatus'), text = $('syncText');
            if (!box || !text) return;
            box.classList.toggle('loading', syncState === 'loading');
            box.classList.toggle('error', syncState === 'error');
            text.textContent = syncState === 'loading' ? 'Syncing...' : syncState === 'error' ? 'Sync failed' : 'Synced just now';
        }

        document.addEventListener('DOMContentLoaded', () => {
            $('deptName').textContent = 'DEPARTMENT : ' + DEPT_NAME;

            const syncBtn = $('syncBtn');
            if (syncBtn) {
                syncBtn.dataset.bound = '1';
                syncBtn.addEventListener('click', () => {
                    if (syncState === 'loading') return;
                    syncState = 'loading';
                    renderSync();
                    window.location.reload();
                });
            }

            setViewMode(viewMode);
            renderSkeleton();
            renderCutoff();
            setTimeout(() => {
                renderStaffViews();
                syncState = 'ok';
                renderSync();
            }, 180);

            setInterval(renderCutoff, 60000);

            document.querySelectorAll('.filter-btn').forEach(b =>
                b.addEventListener('click', () => { filterKey = b.dataset.filter; renderStaffViews(); })
            );
            document.querySelectorAll('.view-btn').forEach(b =>
                b.addEventListener('click', () => setViewMode(b.dataset.view))
            );
            document.querySelectorAll('.sort-btn').forEach(b =>
                b.addEventListener('click', () => {
                    const k = b.dataset.sort;
                    if (sort.key !== k) sort = { key: k, dir: 'asc' };
                    else if (sort.dir === 'asc') sort.dir = 'desc';
                    else sort = { key: null, dir: 'asc' };
                    renderStaffViews();
                })
            );

            $('main').addEventListener('click', e => {
                const editBtn = e.target.closest('[data-edit]');
                if (editBtn) { openDrawer(editBtn.dataset.edit); return; }

                const remarkBtn = e.target.closest('[data-remark-id]');
                if (remarkBtn) {
                    const s = staffList.find(x => String(x.id) === String(remarkBtn.dataset.remarkId));
                    if (!s || !s.remark) return;
                    $('remarkStaffName').textContent = s.name.toUpperCase();
                    $('remarkFullText').textContent = s.remark;
                    $('remarkDialog').showModal();
                }
            });

            $('ratingForm').addEventListener('submit', saveRating);
            $('ratingCancel').addEventListener('click', closeDrawer);
            $('ratingCloseX').addEventListener('click', closeDrawer);
            $('ratingBackdrop').addEventListener('click', closeDrawer);

            document.addEventListener('keydown', e => {
                if (e.key === 'Escape' && $('ratingDrawer').classList.contains('open')) closeDrawer();
            });

            ['Q1', 'Q2', 'Q3', 'Q4'].forEach(code => {
                const numEl = $('crit' + code), sldEl = $('slider' + code);
                sldEl.addEventListener('input', () => { numEl.value = sldEl.value; setRatingError(''); previewTotals(); });
                numEl.addEventListener('input', () => {
                    const v = parseFloat(numEl.value);
                    if (Number.isFinite(v)) sldEl.value = Math.min(10, Math.max(0, v));
                    setRatingError(''); previewTotals();
                });
            });

            $('modalRemark')?.addEventListener('input', () => { setRatingError(''); previewTotals(); });
            $('remarkCloseX')?.addEventListener('click', () => $('remarkDialog').close());
            $('remarkDone')?.addEventListener('click', () => $('remarkDialog').close());
            $('remarkDialog')?.addEventListener('click', e => { if (e.target === $('remarkDialog')) $('remarkDialog').close(); });
            $('dashSlipCloseX')?.addEventListener('click', () => $('dashSlipDialog').close());
            $('dashSlipDone')?.addEventListener('click', () => $('dashSlipDialog').close());
            $('btnDashPrintSlip')?.addEventListener('click', () => window.print());
            $('btnReminder').addEventListener('click', sendEmailReminder);
        });
    })();
    </script>
@endpush