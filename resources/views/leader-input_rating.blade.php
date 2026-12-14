@extends('layouts.app')

@section('title', 'Department KPI Management - E-KPI System')

@php($sync = true)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/leader/input-rating.css') }}">
    <style>
        .justification-box { margin-top: 18px; padding-top: 16px; border-top: 1px dashed var(--border, #e2e8f0); }
        .justification-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; gap: 8px; }
        .justification-head label { font-size: 0.82rem; font-weight: 700; letter-spacing: 0.03em; color: var(--text-main, #1e293b); }
        .char-counter { font-size: 0.78rem; color: #64748b; font-weight: 600; }
        .char-counter.ok { color: #16a34a; }
        .justification-textarea {
            width: 100%; min-height: 92px; padding: 12px 14px; border-radius: 10px;
            border: 1.5px solid #cbd5e1; font-family: inherit; font-size: 0.9rem;
            color: #0f172a; background: #fff; resize: vertical; transition: border-color .15s, box-shadow .15s;
        }
        .justification-textarea:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12); }
        .justification-textarea:disabled { background: #f8fafc; color: #475569; cursor: not-allowed; }
        .justification-textarea.invalid { border-color: #e11d48; }
        .receipt-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin: 14px 0; }
        .receipt-cell { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px; }
        .receipt-cell span { display: block; font-size: 0.72rem; text-transform: uppercase; color: #64748b; font-weight: 600; }
        .receipt-cell strong { font-size: 0.95rem; color: #0f172a; }
        .receipt-remark-box { background: #f1f5f9; border-left: 3px solid #2563eb; padding: 10px 12px; border-radius: 6px; font-size: 0.88rem; color: #1e293b; margin-top: 10px; white-space: pre-wrap; }
        @media print {
            body * { visibility: hidden; }
            #evalSlipDialog, #evalSlipDialog * { visibility: visible; }
            #evalSlipDialog { position: fixed; inset: 0; width: 100%; max-width: 100%; border: none; box-shadow: none; }
            #evalSlipDialog .modal-footer, #evalSlipDialog .modal-close-btn { display: none !important; }
        }
    </style>
@endpush

@push('svg_symbols')
    <symbol id="i-sliders" viewBox="0 0 24 24"><path d="M4 21v-7M4 10V3M12 21v-9M12 8V3M20 21v-5M20 12V3M1 14h6M9 8h6M17 16h6"/></symbol>
    <symbol id="i-users" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
    <symbol id="i-save" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8M7 3v5h8"/></symbol>
    <symbol id="i-send" viewBox="0 0 24 24"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></symbol>
    <symbol id="i-alert-circle" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></symbol>
    <symbol id="i-alert" viewBox="0 0 24 24"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/></symbol>
    <symbol id="i-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></symbol>
    <symbol id="i-x" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
    <symbol id="i-loader" viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-6.2-8.6"/></symbol>
    <symbol id="i-cpu" viewBox="0 0 24 24"><rect width="16" height="16" x="4" y="4" rx="2"/><rect width="6" height="6" x="9" y="9" rx="1"/><path d="M15 2v2M15 20v2M2 15h2M2 9h2M20 15h2M20 9h2M9 2v2M9 20v2"/></symbol>
    <symbol id="i-medal" viewBox="0 0 24 24"><path d="M7.2 15 2.7 7.1a2 2 0 0 1 .1-2.2L4.4 2.8A2 2 0 0 1 6 2h12a2 2 0 0 1 1.6.8l1.6 2.1a2 2 0 0 1 .1 2.2L16.8 15"/><path d="M11 12 5.1 2.2M13 12l5.9-9.8M8 7h8"/><circle cx="12" cy="17" r="5"/></symbol>
    <symbol id="i-lock" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></symbol>
    <symbol id="i-edit" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></symbol>
    <symbol id="i-chev-l" viewBox="0 0 24 24"><path d="m15 18-6-6 6-6"/></symbol>
    <symbol id="i-chev-r" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></symbol>
    <symbol id="i-arrow-right" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></symbol>
    <symbol id="i-file-text" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></symbol>
    <symbol id="i-printer" viewBox="0 0 24 24"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></symbol>
@endpush

@section('content')
    <main class="dept-kpi-page" id="main">

        <!-- TEAM PROGRESS -->
        <section class="team-progress reveal" style="--i:2" aria-label="Team evaluation progress">
            <div class="tp-top">
                <span class="tp-title"><svg class="icon" aria-hidden="true" style="vertical-align:-2px;margin-right:6px"><use href="#i-users"/></svg>TEAM EVALUATION PROGRESS</span>
                <span class="tp-count" id="tpCount">0 of 0 submitted</span>
                <div class="tp-chips">
                    <span class="tp-chip complete"><svg class="icon" aria-hidden="true"><use href="#i-check"/></svg><span id="tpSubmitted">0</span> Submitted</span>
                    <span class="tp-chip draft"><svg class="icon" aria-hidden="true"><use href="#i-edit"/></svg><span id="tpDraft">0</span> Draft</span>
                    <span class="tp-chip pending"><svg class="icon" aria-hidden="true"><use href="#i-clock"/></svg><span id="tpPending">0</span> Pending</span>
                </div>
            </div>
            <div class="tp-track" role="progressbar" aria-label="Evaluations submitted" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="tpTrack"><div class="tp-bar" id="tpBar"></div></div>
            <button type="button" class="btn-next" id="btnNext">
                <span id="btnNextLabel">NEXT TO EVALUATE</span><svg class="icon" aria-hidden="true"><use href="#i-arrow-right"/></svg>
            </button>
        </section>

        <section class="kpi-config-container reveal" style="--i:3">

            <!-- CARD HEADER -->
            <div class="card-top-header">
                <div class="card-title-group">
                    <svg class="icon" aria-hidden="true"><use href="#i-sliders"/></svg>
                    <h2>WEIGHTAGE FORMULA CONFIGURATION (HR SYNCED)</h2>
                </div>
                <div class="member-selector-wrap">
                    <label for="memberSelect">SELECT TEAM MEMBER :</label>
                    <button type="button" class="member-nav" id="memberPrev" aria-label="Previous team member"><svg class="icon" aria-hidden="true"><use href="#i-chev-l"/></svg></button>
                    <select id="memberSelect" class="member-dropdown">
                        @foreach($seedData['members'] ?? [] as $m)
                            <option value="{{ $m['id'] }}">{{ strtoupper($m['name']) }}{{ ($m['status'] ?? '') === 'SUBMITTED' ? ' (submitted)' : '' }}</option>
                        @endforeach
                    </select>
                    <button type="button" class="member-nav" id="memberNext" aria-label="Next team member"><svg class="icon" aria-hidden="true"><use href="#i-chev-r"/></svg></button>
                </div>
            </div>

            <!-- SECTION 1: AUTOMATED SYSTEM INPUT -->
            <div class="config-section">
                <div class="section-sub-header">
                    <svg class="icon" aria-hidden="true"><use href="#i-cpu"/></svg>
                    <h3>AUTOMATED SYSTEM INPUT (READ-ONLY) :</h3>
                </div>

                <div class="system-scores-grid">
                    <div class="score-input-item">
                        <div class="score-row">
                            <span class="score-label">TASK SCORE :</span>
                            <div class="readonly-badge"><span id="taskScoreVal">0.0</span> / <span id="taskMaxLabel">{{ $seedData['weights']['tasks'] ?? 40 }}</span>%</div>
                        </div>
                        <div class="mini-meter" aria-hidden="true"><i id="taskMeter"></i></div>
                    </div>
                    <div class="score-input-item">
                        <div class="score-row">
                            <span class="score-label">ATTENDANCE SYSTEM SCORE :</span>
                            <div class="readonly-badge"><span id="attendanceScoreVal">0.0</span> / <span id="attMaxLabel">{{ $seedData['weights']['attendance'] ?? 20 }}</span>%</div>
                        </div>
                        <div class="mini-meter" aria-hidden="true"><i id="attMeter"></i></div>
                    </div>
                </div>
            </div>

            <!-- SECTION 2: LEADER EVALUATION INPUT -->
            <div class="config-section border-top">
                <div class="section-sub-header">
                    <svg class="icon" aria-hidden="true"><use href="#i-user"/></svg>
                    <h3>LEADER EVALUATION INPUT (<span id="leaderHeadMax">{{ $seedData['weights']['leader'] ?? 40 }}</span>% HR WEIGHTAGE)</h3>
                    <span class="status-pill-sub" id="evaluationStatus"></span>
                </div>

                <div class="leader-eval-form" id="evalForm">

                    <div class="lock-note" id="lockNote" hidden>
                        <svg class="icon" aria-hidden="true"><use href="#i-lock"/></svg>
                        <span id="lockNoteText"></span>
                    </div>

                    <div class="eval-row" data-row="1">
                        <label for="eval1">1. WORK QUALITY & OUTPUT ACCURACY :</label>
                        <input type="range" class="eval-slider" id="slide1" min="0" max="10" step="0.5" value="0" aria-label="Work quality score slider" oninput="window.syncCriterionFromSlider && window.syncCriterionFromSlider(1, this.value)">
                        <div class="input-score-box"><input type="number" id="eval1" min="0" max="10" step="0.5" class="score-field" placeholder="-" inputmode="decimal" aria-describedby="err1" oninput="window.syncCriterionFromInput && window.syncCriterionFromInput(1, this.value)"><span class="max-denom">/ 10</span></div>
                        <span class="row-error" id="err1" role="alert" hidden></span>
                    </div>

                    <div class="eval-row" data-row="2">
                        <label for="eval2">2. PROBLEM SOLVING & TECHNICAL SKILL :</label>
                        <input type="range" class="eval-slider" id="slide2" min="0" max="10" step="0.5" value="0" aria-label="Problem solving score slider" oninput="window.syncCriterionFromSlider && window.syncCriterionFromSlider(2, this.value)">
                        <div class="input-score-box"><input type="number" id="eval2" min="0" max="10" step="0.5" class="score-field" placeholder="-" inputmode="decimal" aria-describedby="err2" oninput="window.syncCriterionFromInput && window.syncCriterionFromInput(2, this.value)"><span class="max-denom">/ 10</span></div>
                        <span class="row-error" id="err2" role="alert" hidden></span>
                    </div>

                    <div class="eval-row" data-row="3">
                        <label for="eval3">3. TEAMWORK & COMMUNICATION :</label>
                        <input type="range" class="eval-slider" id="slide3" min="0" max="10" step="0.5" value="0" aria-label="Teamwork score slider" oninput="window.syncCriterionFromSlider && window.syncCriterionFromSlider(3, this.value)">
                        <div class="input-score-box"><input type="number" id="eval3" min="0" max="10" step="0.5" class="score-field" placeholder="-" inputmode="decimal" aria-describedby="err3" oninput="window.syncCriterionFromInput && window.syncCriterionFromInput(3, this.value)"><span class="max-denom">/ 10</span></div>
                        <span class="row-error" id="err3" role="alert" hidden></span>
                    </div>

                    <div class="eval-row" data-row="4">
                        <label for="eval4">4. INITIATIVE & DISCIPLINE :</label>
                        <input type="range" class="eval-slider" id="slide4" min="0" max="10" step="0.5" value="0" aria-label="Initiative score slider" oninput="window.syncCriterionFromSlider && window.syncCriterionFromSlider(4, this.value)">
                        <div class="input-score-box"><input type="number" id="eval4" min="0" max="10" step="0.5" class="score-field" placeholder="-" inputmode="decimal" aria-describedby="err4" oninput="window.syncCriterionFromInput && window.syncCriterionFromInput(4, this.value)"><span class="max-denom">/ 10</span></div>
                        <span class="row-error" id="err4" role="alert" hidden></span>
                    </div>

                    <!-- JUSTIFICATION / REMARKS (MANDATORY FOR FINAL SUBMIT) -->
                    <div class="justification-box">
                        <div class="justification-head">
                            <label for="evalRemark">5. EVALUATION JUSTIFICATION / REMARKS (REQUIRED FOR AUDIT &amp; HR REPORT) :</label>
                            <span class="char-counter" id="remarkCounter">0 / 15 min chars</span>
                        </div>
                        <textarea id="evalRemark" class="justification-textarea" maxlength="1000" placeholder="Specify concrete reasons for the scores given above (e.g., key deliverables achieved, code/design quality, communication strengths, or areas requiring improvement)..."></textarea>
                        <span class="row-error" id="errRemark" role="alert" hidden></span>
                    </div>

                    <div class="eval-summary-row margin-top">
                        <span class="summary-label">WEIGHTED LEADER SCORE (RAW <span id="rawLeaderScore">0.0</span>/40) :</span>
                        <div class="summary-badge"><strong id="totalLeaderScore">0.0</strong> / <span id="leaderMaxLabel">{{ $seedData['weights']['leader'] ?? 40 }}</span>%</div>
                    </div>

                    <div class="eval-summary-row highlight">
                        <span class="summary-label">OVERALL PROJECTED SCORE :</span>
                        <div class="overall-badge" id="overallBadgeBox">
                            <strong id="overallScoreVal">0.0%</strong>
                            <span class="badge-icon-tag" id="badgeIconTag"></span>
                        </div>
                    </div>

                    <div>
                        <div class="stack-bar" id="stackBar" role="img" aria-label="Score composition"><span class="seg1"></span><span class="seg2"></span><span class="seg3"></span><span class="seg4"></span></div>
                        <div class="stack-legend" id="stackLegend"></div>
                    </div>

                </div>
            </div>

            <!-- ACTION BUTTONS -->
            <div class="action-footer-row">
                <span class="submit-hint" id="submitHint" aria-live="polite"></span>
                <div class="footer-buttons">
                    <button type="button" class="btn-action btn-secondary" id="btnViewSlip" hidden>
                        <svg class="icon btn-icon" aria-hidden="true"><use href="#i-file-text"/></svg>
                        <span>VIEW EVALUATION SLIP</span>
                    </button>
                    <button type="button" class="btn-action btn-secondary" id="btnSaveDraft">
                        <svg class="icon btn-icon" aria-hidden="true"><use href="#i-save"/></svg>
                        <svg class="icon btn-spinner" aria-hidden="true"><use href="#i-loader"/></svg>
                        <span>SAVE DRAFT</span>
                    </button>
                    <button type="button" class="btn-action btn-primary" id="btnSubmitFinal">
                        <svg class="icon btn-icon" aria-hidden="true"><use id="submitIcon" href="#i-send"/></svg>
                        <svg class="icon btn-spinner" aria-hidden="true"><use href="#i-loader"/></svg>
                        <span id="submitLabel">SUBMIT FINAL</span>
                    </button>
                </div>
            </div>

        </section>

    </main>
@endsection

@push('modals')
    <!-- CONFIRM DIALOG -->
    <dialog class="dept-dialog" id="confirmDialog" aria-labelledby="confirmTitle" aria-describedby="confirmDesc">
        <form method="dialog">
            <div class="confirm-body">
                <div class="confirm-icon" id="confirmIconBox"><svg class="icon" aria-hidden="true"><use id="confirmIconUse" href="#i-send"/></svg></div>
                <div><h3 id="confirmTitle"></h3><p id="confirmDesc"></p></div>
            </div>
            <div class="modal-footer">
                <button type="submit" value="cancel" class="btn-modal-secondary" id="confirmCancel">Cancel</button>
                <button type="submit" value="confirm" class="btn-modal-primary" id="confirmOk">Confirm</button>
            </div>
        </form>
    </dialog>

    <!-- EVALUATION SLIP / REPORT RECEIPT DIALOG -->
    <dialog class="dept-dialog" id="evalSlipDialog" aria-labelledby="slipTitle" style="max-width:600px;width:94%;">
        <div class="modal-header">
            <div class="modal-title-group">
                <svg class="icon" aria-hidden="true"><use href="#i-file-text"/></svg>
                <h3 id="slipTitle">Staff KPI Evaluation Report Slip</h3>
            </div>
            <button type="button" class="modal-close-btn" id="slipCloseX" aria-label="Close"><svg class="icon" aria-hidden="true"><use href="#i-x"/></svg></button>
        </div>
        <div class="modal-body" id="evalSlipBody"></div>
        <div class="modal-footer">
            <a href="{{ route('leader.reports') }}" class="btn-modal-secondary" style="text-decoration:none;">Open Team Reports</a>
            <button type="button" class="btn-modal-secondary" id="btnPrintSlip"><svg class="icon" aria-hidden="true" style="vertical-align:-2px;margin-right:4px"><use href="#i-printer"/></svg>Print / Save PDF</button>
            <button type="button" class="btn-modal-primary" id="slipCloseBtn">Done</button>
        </div>
    </dialog>
@endpush

@push('scripts')
    <script type="application/json" id="laravelInputRatingSeed">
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
            const dt = d instanceof Date ? d : new Date(d);
            if (Number.isNaN(dt.getTime())) return '-';
            return `${pad(dt.getDate())}/${pad(dt.getMonth() + 1)}/${dt.getFullYear()}, ${pad(dt.getHours())}:${pad(dt.getMinutes())}`;
        };

        const ROUTES = {
            data: @json(route('leader.kpi.data')),
            save: @json(route('leader.kpi.save'))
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

        function toast(text, type = 'success', { action = null, duration = 3500 } = {}) {
            const el = document.createElement('div');
            el.className = 'toast ' + type;
            el.innerHTML = `${icon(type === 'success' ? 'check' : type === 'error' ? 'alert-circle' : 'info')}<span>${esc(text)}</span>
                ${action ? `<button type="button" class="toast-action">${esc(action.label)}</button>` : ''}
                <button type="button" class="toast-close" aria-label="Dismiss notification">${icon('x')}</button>`;
            const close = () => { el.classList.add('out'); setTimeout(() => el.remove(), prefersReduced ? 0 : 220); };
            el.querySelector('.toast-close').addEventListener('click', close);
            if (action) el.querySelector('.toast-action').addEventListener('click', () => { action.onClick(); close(); });
            getToastRegion().appendChild(el);
            setTimeout(close, duration);
        }

        function confirmDialog({ title, desc, ok = 'Confirm', cancel = 'Cancel', iconName = 'send', warn = false }) {
            const dlg = $('confirmDialog');
            if (!dlg || typeof dlg.showModal !== 'function') return Promise.resolve(window.confirm(`${title}\n\n${desc}`));
            $('confirmTitle').textContent = title; $('confirmDesc').textContent = desc;
            $('confirmOk').textContent = ok; $('confirmCancel').textContent = cancel;
            $('confirmIconUse').setAttribute('href', '#i-' + iconName);
            $('confirmIconBox').classList.toggle('warn', warn);
            return new Promise(resolve => {
                dlg.returnValue = '';
                dlg.addEventListener('close', () => resolve(dlg.returnValue === 'confirm'), { once: true });
                dlg.showModal();
            });
        }

        let seedPayload = {};
        try {
            seedPayload = JSON.parse($('laravelInputRatingSeed')?.textContent || '{}');
        } catch (e) {
            console.error('Seed parse error:', e);
        }

        const KEYS = ['q1', 'q2', 'q3', 'q4'];
        const MAX_PER_CRITERION = 10;
        const MIN_REMARK_LEN = 15;

        function getWeights() {
            const w = seedPayload.weights || {};
            return {
                tasks: Number(w.tasks ?? 40),
                attendance: Number(w.attendance ?? 20),
                leader: Number(w.leader ?? 40)
            };
        }

        function normalizeMembers(rawList) {
            return (Array.isArray(rawList) ? rawList : []).map(m => ({
                id: String(m.id),
                name: m.name || 'Staff',
                designation: m.designation || 'Staff',
                taskScore: Number(m.taskScore) || 0,
                attendanceScore: Number(m.attendanceScore) || 0,
                leaderScore: Number(m.leaderScore) || 0,
                totalScore: Number(m.totalScore) || 0,
                eomBadge: m.eomBadge || 'NONE',
                eval: {
                    q1: m.eval?.q1 !== null && m.eval?.q1 !== undefined ? Number(m.eval.q1) : null,
                    q2: m.eval?.q2 !== null && m.eval?.q2 !== undefined ? Number(m.eval.q2) : null,
                    q3: m.eval?.q3 !== null && m.eval?.q3 !== undefined ? Number(m.eval.q3) : null,
                    q4: m.eval?.q4 !== null && m.eval?.q4 !== undefined ? Number(m.eval.q4) : null,
                },
                remark: String(m.remark ?? ''),
                status: m.status || 'PENDING',
                submittedAt: m.submittedAt ? new Date(m.submittedAt) : null
            }));
        }

        let teamMembers = normalizeMembers(seedPayload.members);
        let dbThresholds = seedPayload.thresholds || { gold: 85, silver: 75, bronze: 65 };

        const requestedId = String(seedPayload.initialMemberId || '');
        let selectedMemberId = teamMembers.some(m => m.id === requestedId)
            ? requestedId
            : (teamMembers[0]?.id || '');

        const member = () => teamMembers.find(m => m.id === selectedMemberId) || {
            id: '', name: 'No Staff', designation: 'Staff', taskScore: 0, attendanceScore: 0,
            eval: { q1: null, q2: null, q3: null, q4: null }, remark: '', status: 'PENDING', submittedAt: null
        };

        function syncLeaderHeader() {
            const ldr = seedPayload.leader || {};
            const w = getWeights();
            if ($('taskMaxLabel')) $('taskMaxLabel').textContent = w.tasks;
            if ($('attMaxLabel')) $('attMaxLabel').textContent = w.attendance;
            if ($('leaderHeadMax')) $('leaderHeadMax').textContent = w.leader;
            if ($('leaderMaxLabel')) $('leaderMaxLabel').textContent = w.leader;

            if (ldr.name && $('dropdownUserName')) $('dropdownUserName').textContent = ldr.name;
            if (ldr.title && $('dropdownUserRole')) $('dropdownUserRole').textContent = ldr.title;
            if (ldr.photo && $('headerUserProfilePic')) {
                $('headerUserProfilePic').src = ldr.photo;
                $('headerUserProfilePic').style.display = 'block';
                if ($('defaultAvatarSvg')) $('defaultAvatarSvg').style.display = 'none';
            }
            if (typeof EKPI_Session !== 'undefined' && typeof EKPI_Session.updateUserSession === 'function') {
                EKPI_Session.updateUserSession({
                    id: ldr.id,
                    name: ldr.name,
                    title: ldr.title,
                    profile_pic_url: ldr.photo || ''
                });
            }
        }

        function getThresholds() {
            if (dbThresholds && dbThresholds.gold > dbThresholds.silver && dbThresholds.silver > dbThresholds.bronze) {
                return dbThresholds;
            }
            return { gold: 85, silver: 75, bronze: 65 };
        }

        const inputOf = i => $('eval' + i), slideOf = i => $('slide' + i);

        function fieldError(v) {
            if (v === undefined) return 'Enter a number between 0 and 10.';
            if (v === null) return '';
            if (!Number.isFinite(v) || v < 0 || v > MAX_PER_CRITERION) return `Score must be between 0 and ${MAX_PER_CRITERION}.`;
            return '';
        }

        function readForm() {
            const values = {}, errors = {};
            KEYS.forEach((k, idx) => {
                const inp = inputOf(idx + 1);
                const raw = inp ? inp.value.trim() : '';
                const v = raw === '' ? null : (Number.isFinite(parseFloat(raw)) ? parseFloat(raw) : undefined);
                values[k] = v === undefined ? NaN : v;
                errors[k] = raw === '' ? '' : fieldError(v === undefined ? undefined : v);
            });
            const remark = ($('evalRemark')?.value || '').trim();
            return { values, errors, remark };
        }

        const hasErrors = errors => KEYS.some(k => errors[k]);
        const isComplete = v => KEYS.every(k => v[k] !== null && Number.isFinite(v[k]));
        const hasValidRemark = r => r.length >= MIN_REMARK_LEN;

        function isDirty() {
            if (!teamMembers.length) return false;
            const { values, remark } = readForm(), saved = member().eval;
            const scoreChanged = KEYS.some(k => (Number.isNaN(values[k]) ? 'x' : values[k]) !== saved[k]);
            const remarkChanged = remark !== (member().remark || '').trim();
            return scoreChanged || remarkChanged;
        }

        function paintSlider(i, v) {
            const s = slideOf(i);
            if (!s) return;
            const valid = v !== null && Number.isFinite(v) && v >= 0 && v <= MAX_PER_CRITERION;
            s.classList.toggle('unset', !valid);
            s.value = valid ? v : 0;
            s.style.setProperty('--progress', (valid ? v / MAX_PER_CRITERION * 100 : 0) + '%');
        }

        function renderScoreBreakdown(values) {
            const m = member();
            const w = getWeights();
            const rawLeader = round1(KEYS.reduce((a, k) => a + (Number.isFinite(values[k]) && values[k] >= 0 && values[k] <= MAX_PER_CRITERION ? values[k] : 0), 0));
            const weightedLeader = round1((rawLeader / 40.0) * w.leader);
            const overall = round1(m.taskScore + m.attendanceScore + weightedLeader);

            if ($('rawLeaderScore')) $('rawLeaderScore').textContent = rawLeader.toFixed(1);
            if ($('totalLeaderScore')) $('totalLeaderScore').textContent = weightedLeader.toFixed(1);
            const ov = $('overallScoreVal');
            if (ov) {
                const before = ov.textContent;
                ov.textContent = overall.toFixed(1) + '%';
                if (before !== ov.textContent) { ov.classList.remove('bump'); void ov.offsetWidth; ov.classList.add('bump'); }
            }

            const t = getThresholds(), tag = $('badgeIconTag');
            if (tag) {
                const tier = overall >= t.gold ? ['gold', 'Gold Qualifier'] : overall >= t.silver ? ['silver', 'Silver Qualifier'] : overall >= t.bronze ? ['bronze', 'Bronze Qualifier'] : ['none', 'Below Target'];
                const label = `${tier[1]}${isComplete(values) ? '' : ' (projected)'}`;
                if (tag.dataset.label !== label) {
                    tag.dataset.label = label; tag.className = 'badge-icon-tag ' + tier[0];
                    tag.innerHTML = (tier[0] === 'none' ? '' : icon('medal')) + `<span>${label}</span>`;
                }
            }

            const rest = Math.max(0, round1(100 - overall));
            if ($('stackBar')) {
                $('stackBar').style.gridTemplateColumns = [m.taskScore, m.attendanceScore, weightedLeader, rest].map(v => v + 'fr').join(' ');
                $('stackBar').setAttribute('aria-label', `Score composition: task ${m.taskScore}, attendance ${m.attendanceScore}, leader rating ${weightedLeader}, remaining ${rest} of 100`);
            }
            if ($('stackLegend')) {
                $('stackLegend').innerHTML = [['#e11d48', 'Task', m.taskScore], ['#0284c7', 'Attendance', m.attendanceScore], ['#3B3B3B', 'Leader', weightedLeader]]
                    .map(([c, n, v]) => `<span style="--c:${c}">${n} ${v.toFixed(1)}</span>`).join('');
            }
        }

        function renderStatusAndButtons() {
            const m = member(), noStaff = !teamMembers.length, locked = noStaff || m.status === 'SUBMITTED';
            const pill = $('evaluationStatus');
            const cfg = noStaff ? ['pending', 'NO STAFF', 'clock']
                : m.status === 'SUBMITTED' ? ['complete', 'FINAL SUBMITTED', 'lock']
                : m.status === 'DRAFT' ? ['draft', 'DRAFT SAVED', 'edit']
                : ['pending', 'PENDING EVALUATION', 'clock'];
            if (pill && pill.dataset.s !== cfg[1]) { pill.dataset.s = cfg[1]; pill.className = 'status-pill-sub ' + cfg[0]; pill.innerHTML = icon(cfg[2]) + cfg[1]; }

            if ($('lockNote')) $('lockNote').hidden = m.status !== 'SUBMITTED';
            if ($('lockNoteText') && m.status === 'SUBMITTED') $('lockNoteText').textContent = `Final evaluation submitted on ${m.submittedAt ? fmtDateTime(m.submittedAt) : '-'}. Fields are locked - use "Revise evaluation" to change it.`;
            KEYS.forEach((k, idx) => {
                const inp = inputOf(idx + 1), sld = slideOf(idx + 1);
                if (inp) {
                    inp.disabled = locked;
                    inp.closest('.input-score-box')?.classList.toggle('disabled', locked);
                }
                if (sld) {
                    sld.disabled = locked;
                    sld.tabIndex = locked ? -1 : 0;
                }
            });
            if ($('evalRemark')) $('evalRemark').disabled = locked;

            const { values, errors, remark } = readForm();
            const dirty = isDirty(), invalid = hasErrors(errors), complete = isComplete(values), remarkOk = hasValidRemark(remark);
            const save = $('btnSaveDraft'), submit = $('btnSubmitFinal'), hint = $('submitHint'), viewSlip = $('btnViewSlip');

            const counter = $('remarkCounter');
            if (counter) {
                counter.textContent = remarkOk ? `${remark.length} chars (Ready)` : `${remark.length} / ${MIN_REMARK_LEN} min chars`;
                counter.classList.toggle('ok', remarkOk);
            }

            if (viewSlip) viewSlip.hidden = m.status !== 'SUBMITTED';
            if (save) {
                save.hidden = locked;
                save.disabled = !dirty || invalid;
            }

            if (submit) {
                submit.classList.toggle('revise', m.status === 'SUBMITTED');
                if ($('submitLabel')) $('submitLabel').textContent = m.status === 'SUBMITTED' ? 'REVISE EVALUATION' : 'SUBMIT FINAL';
                if ($('submitIcon')) $('submitIcon').setAttribute('href', m.status === 'SUBMITTED' ? '#i-edit' : '#i-send');
                submit.disabled = noStaff ? true : (m.status === 'SUBMITTED' ? false : (!complete || invalid || !remarkOk));
            }

            if (hint) {
                hint.classList.toggle('ready', !locked && complete && !invalid && remarkOk);
                const scored = KEYS.filter(k => Number.isFinite(values[k])).length;
                hint.innerHTML = noStaff ? icon('info') + 'No staff found in this department.'
                    : m.status === 'SUBMITTED' ? icon('lock') + 'Locked after final submission'
                    : invalid ? icon('alert-circle') + 'Fix the highlighted scores to continue'
                    : !complete ? icon('info') + `${scored} of 4 criteria scored - score all 4 to submit`
                    : !remarkOk ? icon('alert-circle') + `Enter justification (${MIN_REMARK_LEN - remark.length} more chars required) to submit`
                    : icon('check') + 'Scores & justification complete - ready to submit';
            }
        }

        function renderRowErrors(errors) {
            KEYS.forEach((k, idx) => {
                const i = idx + 1, e = $('err' + i), inp = inputOf(i);
                if (!e || !inp) return;
                const box = inp.closest('.input-score-box');
                e.hidden = !errors[k]; e.innerHTML = errors[k] ? icon('alert-circle') + esc(errors[k]) : '';
                if (box) box.classList.toggle('invalid', !!errors[k]);
                inp.setAttribute('aria-invalid', String(!!errors[k]));
            });
        }

        function updateCalculations() {
            const { values, errors } = readForm();
            KEYS.forEach((k, idx) => paintSlider(idx + 1, errors[k] ? null : values[k]));
            renderRowErrors(errors);
            renderScoreBreakdown(values);
            renderStatusAndButtons();
        }

        window.syncCriterionFromSlider = function (idx, val) {
            const inp = inputOf(idx);
            if (inp && !inp.disabled) {
                inp.value = val;
            }
            updateCalculations();
        };

        window.syncCriterionFromInput = function (idx, val) {
            const sld = slideOf(idx);
            const num = parseFloat(val);
            if (sld && Number.isFinite(num) && num >= 0 && num <= MAX_PER_CRITERION) {
                sld.value = num;
            }
            updateCalculations();
        };

        function loadMemberData(id) {
            if (!teamMembers.length) {
                updateCalculations();
                return;
            }
            const w = getWeights();
            selectedMemberId = String(id);
            const m = member();
            selectedMemberId = m.id;
            if ($('memberSelect')) $('memberSelect').value = m.id;
            if ($('taskScoreVal')) $('taskScoreVal').textContent = m.taskScore.toFixed(1);
            if ($('attendanceScoreVal')) $('attendanceScoreVal').textContent = m.attendanceScore.toFixed(1);
            if ($('taskMeter')) $('taskMeter').style.setProperty('--p', Math.min(1, m.taskScore / Math.max(1, w.tasks)));
            if ($('attMeter')) $('attMeter').style.setProperty('--p', Math.min(1, m.attendanceScore / Math.max(1, w.attendance)));
            KEYS.forEach((k, idx) => {
                const inp = inputOf(idx + 1);
                if (inp) inp.value = m.eval[k] === null ? '' : m.eval[k];
            });
            if ($('evalRemark')) $('evalRemark').value = m.remark || '';
            const i = teamMembers.findIndex(x => x.id === m.id);
            if ($('memberPrev')) $('memberPrev').disabled = i <= 0;
            if ($('memberNext')) $('memberNext').disabled = i >= teamMembers.length - 1;
            updateCalculations();
            updateNextButton();
        }

        function showEvaluationSlip(receipt) {
            const c = receipt.criteria || {};
            const w = receipt.weights || getWeights();
            $('evalSlipBody').innerHTML = `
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
                    <div class="receipt-cell" style="background:#eff6ff;border-color:#bfdbfe;"><span>Final Total KPI Score</span><strong style="color:#1d4ed8;font-size:1.1rem;">${Number(receipt.totalScore).toFixed(1)}% (${esc(receipt.status)})</strong></div>
                </div>
                <div style="font-size:0.78rem;font-weight:700;color:#475569;text-transform:uppercase;">Leader Justification / Remarks:</div>
                <div class="receipt-remark-box">${esc(receipt.remark || 'No justification provided.')}</div>
                <div style="margin-top:12px;font-size:0.78rem;color:#64748b;display:flex;justify-content:space-between;">
                    <span>Evaluated by: <strong>${esc(receipt.evaluatedBy)}</strong></span>
                    <span>Submitted: ${esc(receipt.submittedAt)}</span>
                </div>
            `;
            $('evalSlipDialog').showModal();
        }

        function buildReceiptFromMember(m) {
            const w = getWeights();
            const rawSum = round1(KEYS.reduce((a, k) => a + (Number(m.eval[k]) || 0), 0));
            const weightedLeader = round1((rawSum / 40.0) * w.leader);
            const total = round1(m.taskScore + m.attendanceScore + weightedLeader);
            const t = getThresholds();
            const status = total >= t.gold ? 'EXCELLENCE' : (total >= t.silver ? 'GOOD' : 'ATTENTION');
            const monthName = new Date(seedPayload.evalYear || new Date().getFullYear(), (seedPayload.evalMonth || (new Date().getMonth() + 1)) - 1, 1)
                .toLocaleDateString('en-GB', { month: 'long', year: 'numeric' });
            return {
                workerId: m.id,
                staffName: m.name,
                designation: m.designation,
                period: monthName,
                criteria: m.eval,
                rawLeaderSum: rawSum,
                tasksScore: m.taskScore,
                attendanceScore: m.attendanceScore,
                leaderScore: weightedLeader,
                totalScore: total,
                weights: w,
                status,
                remark: m.remark,
                evaluatedBy: seedPayload.leader?.name || 'Team Leader',
                submittedAt: m.submittedAt ? fmtDateTime(m.submittedAt) : '-'
            };
        }

        function populateMemberDropdown() {
            const sel = $('memberSelect');
            if (!sel) return;
            if (!teamMembers.length) {
                sel.innerHTML = '<option value="">NO STAFF</option>';
                return;
            }
            sel.innerHTML = teamMembers.map(m => `<option value="${esc(m.id)}">${esc(m.name.toUpperCase())}${m.status === 'SUBMITTED' ? ' (submitted)' : ''}</option>`).join('');
            sel.value = selectedMemberId;
        }

        function updateNextButton() {
            const n = teamMembers.length;
            const next = nextToEvaluate();
            if ($('btnNext')) $('btnNext').disabled = !next;
            if ($('btnNextLabel')) $('btnNextLabel').textContent = next ? `NEXT: ${next.name.toUpperCase()}` : (n ? 'ALL SUBMITTED' : 'NO STAFF');
        }

        function renderTeamProgress() {
            const n = teamMembers.length, c = s => teamMembers.filter(m => m.status === s).length;
            const sub = c('SUBMITTED'), pct = n ? sub / n : 0;
            if ($('tpCount')) $('tpCount').textContent = `${sub} of ${n} submitted`;
            if ($('tpSubmitted')) $('tpSubmitted').textContent = sub;
            if ($('tpDraft')) $('tpDraft').textContent = c('DRAFT');
            if ($('tpPending')) $('tpPending').textContent = c('PENDING');
            if ($('tpBar')) $('tpBar').style.setProperty('--p', pct);
            if ($('tpTrack')) $('tpTrack').setAttribute('aria-valuenow', Math.round(pct * 100));
            populateMemberDropdown();
            updateNextButton();
        }

        function nextToEvaluate() {
            const i = teamMembers.findIndex(m => m.id === selectedMemberId), n = teamMembers.length;
            for (let step = 1; step <= n; step++) {
                const m = teamMembers[(i + step) % n];
                if (m && m.status !== 'SUBMITTED' && m.id !== selectedMemberId) return m;
            }
            return null;
        }

        function renderNotifications() {
            const todo = teamMembers.filter(m => m.status !== 'SUBMITTED'), list = $('notificationList'), badge = $('notifBadge');
            if (!list || !badge) return;
            if (!todo.length) { list.innerHTML = `<div class="no-notifications">${icon('check')}<p>No pending evaluations</p></div>`; badge.style.display = 'none'; return; }
            list.innerHTML = todo.map(m => `
                <div class="notification-item unread" data-member="${esc(m.id)}" role="button" tabindex="0">
                    <h4 class="notif-title">Evaluation ${m.status === 'DRAFT' ? 'Draft' : 'Pending'}</h4>
                    <p class="notif-desc">${esc(m.name.toUpperCase())} needs a final team leader evaluation.</p>
                    <span class="notif-time">Status: ${m.status}</span>
                </div>`).join('');
            badge.textContent = todo.length; badge.style.display = 'inline-block';
        }

        function refreshAll() { renderTeamProgress(); renderNotifications(); }

        async function switchMember(id) {
            id = String(id);
            if (id === selectedMemberId) return true;
            if (isDirty()) {
                const ok = await confirmDialog({
                    title: 'Discard unsaved changes?',
                    desc: `You have unsaved scores or remarks for ${member().name.toUpperCase()}. Switching now will discard them.`,
                    ok: 'Discard & switch', cancel: 'Keep editing', iconName: 'alert', warn: true
                });
                if (!ok) { $('memberSelect').value = selectedMemberId; return false; }
            }
            loadMemberData(id);
            return true;
        }

        function setBusy(btn, on) { if (!btn) return; btn.classList.toggle('loading', on); btn.disabled = on || btn.disabled; btn.setAttribute('aria-busy', String(on)); }

        async function postEvaluationToMySQL(workerId, evalValues, remarkText, action) {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const res = await fetch(ROUTES.save, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({
                    worker_id: workerId,
                    eval: evalValues,
                    remark: remarkText,
                    action: action
                })
            });
            const data = await res.json();
            if (!res.ok || data.status !== 'success') {
                throw new Error(data.message || 'Failed to save evaluation to database.');
            }
            if (data.payload) {
                seedPayload = data.payload;
                if (data.payload.thresholds) dbThresholds = data.payload.thresholds;
                teamMembers = normalizeMembers(data.payload.members);
            }
            return data;
        }

        async function saveEvaluation(isFinal) {
            const m = member();
            if (!m.id) return;
            if (m.status === 'SUBMITTED') return reviseEvaluation();

            const { values, errors, remark } = readForm();
            const w = getWeights();
            if (hasErrors(errors)) { renderRowErrors(errors); return; }
            if (isFinal && !isComplete(values)) { toast('Please score all 4 criteria before submitting.', 'error'); return; }
            if (isFinal && !hasValidRemark(remark)) {
                $('evalRemark').classList.add('invalid');
                $('errRemark').hidden = false;
                $('errRemark').innerHTML = icon('alert-circle') + `Please specify a justification of at least ${MIN_REMARK_LEN} characters.`;
                $('evalRemark').focus();
                return;
            }

            if (isFinal) {
                const rawLeader = KEYS.reduce((a, k) => a + values[k], 0);
                const weightedLeader = round1((rawLeader / 40.0) * w.leader);
                const total = round1(m.taskScore + m.attendanceScore + weightedLeader);
                const ok = await confirmDialog({
                    title: 'Submit final evaluation?',
                    desc: `${m.name.toUpperCase()} will be recorded with an overall score of ${total.toFixed(1)}% along with your justification remarks.`,
                    ok: 'Submit final'
                });
                if (!ok) return;
            }

            const btn = isFinal ? $('btnSubmitFinal') : $('btnSaveDraft');
            setBusy(btn, true);
            try {
                const data = await postEvaluationToMySQL(m.id, values, remark, isFinal ? 'submit' : 'draft');
                const next = nextToEvaluate();

                if (isFinal && data.receipt) {
                    showEvaluationSlip(data.receipt);
                }

                toast(
                    isFinal ? `Final evaluation & justification for ${m.name.toUpperCase()} submitted.` : `Draft for ${m.name.toUpperCase()} saved.`,
                    isFinal ? 'success' : 'info',
                    { duration: 5000, action: isFinal && next ? { label: `Next: ${next.name}`, onClick: () => { $('evalSlipDialog').close(); switchMember(next.id); } } : null }
                );
            } catch (err) {
                console.error(err);
                toast(err.message || 'Could not save the evaluation. Please try again.', 'error');
            } finally {
                if (btn) { btn.classList.remove('loading'); btn.removeAttribute('aria-busy'); }
                refreshAll(); loadMemberData(m.id);
            }
        }

        async function reviseEvaluation() {
            const m = member();
            const ok = await confirmDialog({
                title: 'Revise this evaluation?',
                desc: `${m.name.toUpperCase()}'s final evaluation will be unlocked and marked as draft until you submit it again.`,
                ok: 'Unlock & revise', iconName: 'edit', warn: true
            });
            if (!ok) return;

            const btn = $('btnSubmitFinal');
            setBusy(btn, true);
            try {
                await postEvaluationToMySQL(m.id, m.eval, m.remark, 'revise');
                toast('Evaluation unlocked for editing.', 'info');
            } catch (err) {
                console.error(err);
                toast(err.message || 'Could not unlock evaluation. Please try again.', 'error');
            } finally {
                if (btn) { btn.classList.remove('loading'); btn.removeAttribute('aria-busy'); }
                refreshAll(); loadMemberData(m.id);
                inputOf(1)?.focus();
            }
        }

        let lastSync = null, syncState = 'idle', firstLoad = true;

        function relTime(ts) {
            const s = Math.round((Date.now() - ts) / 1000);
            if (s < 45) return 'just now';
            const mn = Math.round(s / 60);
            return mn < 60 ? `${mn} min ago` : `${Math.round(mn / 60)} h ago`;
        }
        function renderSync() {
            const box = $('syncStatus'), text = $('syncText');
            if (!box || !text) return;
            box.classList.toggle('loading', syncState === 'loading');
            box.classList.toggle('error', syncState === 'error');
            text.textContent = syncState === 'loading' ? 'Syncing...'
                : syncState === 'error' ? (lastSync ? `Sync failed (last synced ${relTime(lastSync)})` : 'Sync failed')
                : `Synced ${lastSync ? relTime(lastSync) : 'just now'}`;
            $('syncBtn')?.setAttribute('aria-label', syncState === 'error' ? 'Retry sync' : 'Refresh data');
        }

        async function fetchTeamDataFromBackend() {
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
                    if (!response.ok) throw new Error('Failed to fetch team data');
                    const fresh = await response.json();
                    seedPayload = fresh;
                    if (fresh.thresholds) dbThresholds = fresh.thresholds;
                    teamMembers = normalizeMembers(fresh.members);
                }
                syncLeaderHeader();
                refreshAll();
                if (!isDirty()) loadMemberData(selectedMemberId);
                lastSync = Date.now(); syncState = 'ok';
                if (!firstLoad) toast('Department data synchronized.', 'success');
            } catch (err) {
                console.error('[Dept KPI] Sync error:', err);
                syncState = 'error';
                toast('Could not refresh department data. Please try again.', 'error');
            } finally {
                firstLoad = false; renderSync();
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            syncLeaderHeader();
            populateMemberDropdown();
            refreshAll();
            loadMemberData(selectedMemberId);

            $('memberSelect')?.addEventListener('change', e => switchMember(e.target.value));
            $('memberPrev')?.addEventListener('click', () => { const i = teamMembers.findIndex(m => m.id === selectedMemberId); if (i > 0) switchMember(teamMembers[i - 1].id); });
            $('memberNext')?.addEventListener('click', () => { const i = teamMembers.findIndex(m => m.id === selectedMemberId); if (i < teamMembers.length - 1) switchMember(teamMembers[i + 1].id); });
            $('btnNext')?.addEventListener('click', () => { const n = nextToEvaluate(); if (n) switchMember(n.id); });
            $('notificationList')?.addEventListener('click', e => { const it = e.target.closest('[data-member]'); if (it) { $('notificationDropdown')?.classList.remove('active'); switchMember(it.dataset.member); } });
            $('notificationList')?.addEventListener('keydown', e => { if (e.key === 'Enter') { const it = e.target.closest('[data-member]'); if (it) it.click(); } });

            KEYS.forEach((k, idx) => {
                const i = idx + 1;
                inputOf(i)?.addEventListener('blur', () => {
                    const v = parseFloat(inputOf(i).value);
                    if (Number.isFinite(v) && v >= 0 && v <= MAX_PER_CRITERION) { inputOf(i).value = Math.round(v * 2) / 2; updateCalculations(); }
                });
            });

            $('evalRemark')?.addEventListener('input', () => {
                $('evalRemark').classList.remove('invalid');
                $('errRemark').hidden = true;
                updateCalculations();
            });

            $('btnSaveDraft')?.addEventListener('click', () => saveEvaluation(false));
            $('btnSubmitFinal')?.addEventListener('click', () => saveEvaluation(true));
            $('btnViewSlip')?.addEventListener('click', () => showEvaluationSlip(buildReceiptFromMember(member())));
            $('slipCloseX')?.addEventListener('click', () => $('evalSlipDialog')?.close());
            $('slipCloseBtn')?.addEventListener('click', () => $('evalSlipDialog')?.close());
            $('btnPrintSlip')?.addEventListener('click', () => window.print());

            $('syncBtn')?.addEventListener('click', fetchTeamDataFromBackend);
            setInterval(renderSync, 30000);
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden && lastSync && Date.now() - lastSync > 5 * 60 * 1000) fetchTeamDataFromBackend();
            });

            document.addEventListener('keydown', e => {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') { e.preventDefault(); if (!$('btnSaveDraft').hidden && !$('btnSaveDraft').disabled) saveEvaluation(false); }
            });
            window.addEventListener('beforeunload', e => { if (isDirty()) { e.preventDefault(); e.returnValue = ''; } });

            fetchTeamDataFromBackend();
        });
    })();
    </script>
@endpush