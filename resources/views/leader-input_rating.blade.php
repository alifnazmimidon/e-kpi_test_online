@extends('layouts.app')

@section('title', 'Input Rating - E-KPI System')
@section('show_sync', true)

@php($sync = true)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/leader/input-rating.css') }}?v={{ filemtime(public_path('css/leader/input-rating.css')) }}">
@endpush

@section('content')
    <main class="ir-shell" id="main">
        {{-- HR Submission Lock / Unlock Banner --}}
        <div id="hrLockBannerWrap"></div>

        <div class="ir-grid">

            {{-- LEFT PANE: FLAT TEAM MEMBERS LIST --}}
            <aside class="ir-sidebar" aria-label="Team members">
                <div class="ir-sidebar-head">
                    <div class="ir-sidebar-title-row">
                        <h2>Team Members</h2>
                        <span class="ir-count-pill" id="progressBadge">0/0 Rated</span>
                    </div>
                    <div class="ir-search-wrap">
                        <svg class="ir-search-icon" viewBox="0 0 24 24" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                        </svg>
                        <input type="search" id="memberSearch" placeholder="Search member or ID..." aria-label="Search team member">
                    </div>
                </div>
                <div class="ir-member-list" id="memberList" role="listbox" aria-label="Team members"></div>
            </aside>

            {{-- RIGHT PANE: SINGLE CLEAN SURFACE --}}
            <section class="ir-panel" aria-live="polite">

                {{-- 1. TOP IDENTITY ROW --}}
                <header class="ir-identity-row">
                    <div class="ir-identity-left">
                        <div class="ir-avatar-lg" id="selectedAvatar"></div>
                        <div class="ir-identity-text">
                            <span class="ir-eyebrow">LEADER EVALUATION WORKSPACE</span>
                            <h1 id="selectedName">Loading team...</h1>
                            <p id="selectedMeta">{{ $seedData['deptName'] ?? 'DEPARTMENT' }}</p>
                        </div>
                    </div>

                    <div class="ir-identity-right">
                        <span class="ir-status-pill pending" id="evalStatusBadge">Pending</span>
                        <button type="button"
                                id="topReviseBtn"
                                class="ir-icon-tooltip-btn"
                                data-tooltip="Revise Evaluation"
                                aria-label="Revise Evaluation"
                                hidden>
                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 20h9"/>
                                <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/>
                            </svg>
                        </button>
                    </div>
                </header>

                {{-- 2. KEY METRICS SUMMARY STRIP (3-COL HAIRLINE) --}}
                <div class="ir-metrics-strip">
                    <div class="ir-metric-cell">
                        <div class="ir-metric-label">Tasks / E-Tracker (Auto)</div>
                        <div class="ir-metric-num">
                            <strong id="taskScoreVal">0.0</strong>
                            <span id="taskMaxLabel">/ {{ $seedData['weights']['tasks'] ?? 40 }}%</span>
                        </div>
                        <div class="ir-bar-track">
                            <div class="ir-bar-fill dark" id="taskProgressBar" style="width: 0%"></div>
                        </div>
                    </div>

                    <div class="ir-metric-cell">
                        <div class="ir-metric-label">Attendance Record (Auto)</div>
                        <div class="ir-metric-num">
                            <strong id="attScoreVal">0.0</strong>
                            <span id="attMaxLabel">/ {{ $seedData['weights']['attendance'] ?? 20 }}%</span>
                        </div>
                        <div class="ir-bar-track">
                            <div class="ir-bar-fill green" id="attProgressBar" style="width: 0%"></div>
                        </div>
                    </div>

                    <div class="ir-metric-cell ir-metric-total">
                        <div class="ir-metric-total-head">
                            <span class="ir-metric-label">Live Total KPI Score</span>
                            <span class="ir-tier-pill" id="tierPill">Below Target</span>
                        </div>
                        <div class="ir-metric-num hero">
                            <strong id="totalFinalScore">0.0%</strong>
                            <span>/ 100%</span>
                        </div>
                        <div class="ir-metric-sub" id="metricBreakdownLine">
                            Leader: 0.0/{{ $seedData['weights']['leader'] ?? 40 }}% &bull; Auto: 0.0/{{ round(($seedData['weights']['tasks'] ?? 40) + ($seedData['weights']['attendance'] ?? 20), 1) }}%
                        </div>
                    </div>
                </div>

                {{-- 3. INLINE MONTHLY TASK WORKLOAD BAND (2-COL HAIRLINE) --}}
                <div class="ir-section ir-workload-band" id="taskWorkloadEditor">
                    <div class="ir-workload-head">
                        <div class="ir-workload-title-group">
                            <h2>Monthly Task Workload</h2>
                            <div id="taskOverloadBadge"></div>
                        </div>
                        <div class="ir-workload-meta-group">
                            <span class="ir-workload-pts" id="taskPointsSummary">0 / 0 pts completed</span>
                            <button type="button" class="ir-text-btn" id="resetWorkloadBtn">Reset</button>
                            <button type="button" class="ir-btn ir-btn-dark ir-btn-sm" id="btnSaveTasks">
                                <svg class="btn-spinner" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12a9 9 0 1 1-6.2-8.6"/></svg>
                                <span>Save Workload</span>
                            </button>
                        </div>
                    </div>

                    <div class="ir-workload-grid">
                        {{-- Easy Tasks (1 pt) --}}
                        <div class="ir-workload-col">
                            <div class="ir-wl-col-head">
                                <div class="ir-wl-col-title">
                                    <strong>Easy Tasks</strong>
                                    <span class="ir-pt-tag">1 pt</span>
                                </div>
                                <span class="ir-wl-ratio" id="easyRatioText">0 done &bull; 0 left</span>
                            </div>

                            <div class="ir-stepper-grid">
                                <div class="ir-stepper-box">
                                    <label for="inpEasyDone">Done</label>
                                    <div class="ir-stepper-ctrl">
                                        <button type="button" class="ir-step-btn" data-target="inpEasyDone" data-delta="-1" aria-label="Decrease Easy Done">&minus;</button>
                                        <input type="number" id="inpEasyDone" min="0" max="100" value="0">
                                        <button type="button" class="ir-step-btn" data-target="inpEasyDone" data-delta="1" aria-label="Increase Easy Done">+</button>
                                    </div>
                                </div>
                                <div class="ir-stepper-box">
                                    <label for="inpEasyPending">Left</label>
                                    <div class="ir-stepper-ctrl">
                                        <button type="button" class="ir-step-btn" data-target="inpEasyPending" data-delta="-1" aria-label="Decrease Easy Remaining">&minus;</button>
                                        <input type="number" id="inpEasyPending" min="0" max="100" value="0">
                                        <button type="button" class="ir-step-btn" data-target="inpEasyPending" data-delta="1" aria-label="Increase Easy Remaining">+</button>
                                    </div>
                                </div>
                            </div>

                            <div class="ir-bar-track">
                                <div class="ir-bar-fill dark" id="easyProgressBar" style="width: 0%"></div>
                            </div>
                        </div>

                        {{-- Hard Tasks (2 pts) --}}
                        <div class="ir-workload-col">
                            <div class="ir-wl-col-head">
                                <div class="ir-wl-col-title">
                                    <strong>Hard Tasks</strong>
                                    <span class="ir-pt-tag">2 pts</span>
                                </div>
                                <span class="ir-wl-ratio" id="hardRatioText">0 done &bull; 0 left</span>
                            </div>

                            <div class="ir-stepper-grid">
                                <div class="ir-stepper-box">
                                    <label for="inpHardDone">Done</label>
                                    <div class="ir-stepper-ctrl">
                                        <button type="button" class="ir-step-btn" data-target="inpHardDone" data-delta="-1" aria-label="Decrease Hard Done">&minus;</button>
                                        <input type="number" id="inpHardDone" min="0" max="100" value="0">
                                        <button type="button" class="ir-step-btn" data-target="inpHardDone" data-delta="1" aria-label="Increase Hard Done">+</button>
                                    </div>
                                </div>
                                <div class="ir-stepper-box">
                                    <label for="inpHardPending">Left</label>
                                    <div class="ir-stepper-ctrl">
                                        <button type="button" class="ir-step-btn" data-target="inpHardPending" data-delta="-1" aria-label="Decrease Hard Remaining">&minus;</button>
                                        <input type="number" id="inpHardPending" min="0" max="100" value="0">
                                        <button type="button" class="ir-step-btn" data-target="inpHardPending" data-delta="1" aria-label="Increase Hard Remaining">+</button>
                                    </div>
                                </div>
                            </div>

                            <div class="ir-bar-track">
                                <div class="ir-bar-fill red" id="hardProgressBar" style="width: 0%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 4. SCALABLE VERTICAL RUBRIC LIST --}}
                <form id="ratingForm" novalidate>
                    <div class="ir-section ir-rubric-section">
                        <div class="ir-rubric-head">
                            <div>
                                <h2>Leader Qualitative Evaluation</h2>
                                <p id="criteriaHint">Score each criterion from 0 &ndash; 10 (synced from HR settings).</p>
                            </div>
                            <div class="ir-rubric-meta">
                                <strong id="leaderCalcScore">Weighted: 0.0 / {{ $seedData['weights']['leader'] ?? 40 }}%</strong>
                                <span class="ir-hr-lock-pill" title="Criteria are managed centrally by HR">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                    </svg>
                                    Configured by HR
                                </span>
                            </div>
                        </div>

                        <div class="ir-criteria-list" id="criteriaListContainer"></div>
                    </div>

                    {{-- 5. JUSTIFICATION & REMARKS --}}
                    <div class="ir-section ir-remarks-section">
                        <div class="ir-remarks-head">
                            <label for="leaderRemark">Evaluation Justification &amp; Remarks <span class="ir-req">*</span></label>
                            <span id="remarkCharCount">0 / 1000 &bull; min 15 chars required</span>
                        </div>
                        <textarea id="leaderRemark" rows="3" maxlength="1000" required
                                  placeholder="Provide objective remarks explaining these scores (required for HR audit)..."></textarea>
                    </div>

                    {{-- 6. STICKY BOTTOM ACTION BAR --}}
                    <div class="ir-action-bar" id="bottomActionBar">
                        <span class="ir-validation-hint" id="validationHint">Score all criteria and enter at least 15 characters in remarks to submit.</span>
                        <div class="ir-action-buttons" id="actionButtons"></div>
                    </div>
                </form>

            </section>
        </div>
    </main>
@endsection

@push('modals')
    {{-- CONFIRMATION DIALOG --}}
    <dialog class="ir-dialog" id="confirmDialog" aria-labelledby="confirmTitle" aria-describedby="confirmDesc">
        <form method="dialog">
            <div class="ir-confirm-body">
                <div class="ir-confirm-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/></svg>
                </div>
                <div>
                    <h3 id="confirmTitle">Confirm Action</h3>
                    <p id="confirmDesc"></p>
                </div>
            </div>
            <div class="ir-dialog-footer">
                <button type="submit" value="cancel" class="ir-btn ir-btn-secondary">Cancel</button>
                <button type="submit" value="confirm" class="ir-btn ir-btn-primary" id="confirmOk">Confirm</button>
            </div>
        </form>
    </dialog>

    {{-- SUBMISSION RECEIPT MODAL --}}
    <dialog class="ir-dialog ir-dialog-wide" id="receiptDialog" aria-labelledby="receiptTitle">
        <div id="receiptPrintable" class="ir-receipt-body">
            <div class="ir-receipt-head">
                <div>
                    <span class="ir-receipt-tag">OFFICIAL EVALUATION RECEIPT</span>
                    <h3 id="receiptTitle">KPI Evaluation Submitted</h3>
                    <p id="rcpPeriod"></p>
                </div>
                <span id="rcpEvalId" class="ir-receipt-ref"></span>
            </div>

            <div class="ir-receipt-staff">
                <div>
                    <strong id="rcpStaffName"></strong>
                    <span id="rcpStaffSub"></span>
                </div>
                <div class="ir-receipt-total">
                    <small>Final Total KPI</small>
                    <strong id="rcpTotalScore"></strong>
                </div>
            </div>

            <div class="ir-receipt-grid">
                <div><small id="rcpTaskLabel">Tasks</small><strong id="rcpTaskScore"></strong></div>
                <div><small id="rcpAttLabel">Attendance</small><strong id="rcpAttScore"></strong></div>
                <div><small id="rcpLeaderLabel">Leader</small><strong id="rcpLeaderScore"></strong></div>
            </div>

            <div class="ir-receipt-box">
                <div class="ir-receipt-box-title">Criteria Breakdown (<span id="rcpRawSum"></span>)</div>
                <div id="rcpCriteriaRows" class="ir-receipt-criteria"></div>
            </div>

            <div class="ir-receipt-remark">
                <small>Leader Justification</small>
                <div id="rcpRemark"></div>
            </div>

            <div class="ir-receipt-meta">
                <span>Evaluated by: <strong id="rcpEvaluator"></strong></span>
                <span id="rcpTimestamp"></span>
            </div>
        </div>

        <div class="ir-dialog-footer">
            <button type="button" class="ir-btn ir-btn-secondary" id="btnPrintReceipt">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                <span>Print Receipt</span>
            </button>
            <button type="button" class="ir-btn ir-btn-primary" id="btnCloseReceipt">Done</button>
        </div>
    </dialog>
@endpush

@push('scripts')
    <script type="application/json" id="laravelInputRatingSeed">
        @json($seedData ?? [])
    </script>

    <script>
    (function () {
        const $ = id => document.getElementById(id);
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));
        const round1 = n => Math.round(n * 10) / 10;

        const ROUTES = {
            data: @json(route('leader.kpi.data')),
            save: @json(route('leader.kpi.save')),
            tasks: @json(route('leader.kpi.tasks')),
            reports: @json(route('leader.reports'))
        };

        const getPhotoUrl = m => {
            const raw = m.photo || m.profile_photo || m.profile_pic_url || m.avatar || '';
            if (!raw) return '';
            if (/^(https?:|\/|data:)/i.test(raw)) return raw;
            return '/storage/' + raw.replace(/^\/+/, '');
        };

        const userIconSvg = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>';

        function renderAvatarInner(m) {
            const url = getPhotoUrl(m);
            if (!url) return `<span class="ir-avatar-fallback" aria-hidden="true">${userIconSvg}</span>`;
            return `<img src="${esc(url)}" alt="${esc(m.name)}" loading="lazy"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='inline-flex';">
                    <span class="ir-avatar-fallback" style="display:none;" aria-hidden="true">${userIconSvg}</span>`;
        }

        function getToastRegion() {
            let region = $('toastRegion');
            if (!region) {
                region = document.createElement('div');
                region.id = 'toastRegion';
                region.className = 'ir-toast-region';
                document.body.appendChild(region);
            }
            return region;
        }

        function toast(text, type = 'success', duration = 3400) {
            const el = document.createElement('div');
            el.className = 'ir-toast ' + type;
            el.innerHTML = `<span>${esc(text)}</span><button type="button" aria-label="Dismiss">&times;</button>`;
            const close = () => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(8px)';
                setTimeout(() => el.remove(), prefersReduced ? 0 : 200);
            };
            el.querySelector('button').addEventListener('click', close);
            getToastRegion().appendChild(el);
            setTimeout(close, duration);
        }

        let seedPayload = {};
        try {
            seedPayload = JSON.parse($('laravelInputRatingSeed')?.textContent || '{}');
        } catch (e) {
            console.error('Seed parse error:', e);
        }

        const getCriteriaList = () => (Array.isArray(seedPayload.criteriaList) && seedPayload.criteriaList.length)
            ? seedPayload.criteriaList
            : [
                { key: 'q1', label: 'Work Quality & Output Accuracy', is_custom: false },
                { key: 'q2', label: 'Problem Solving & Technical Skill', is_custom: false },
                { key: 'q3', label: 'Teamwork & Communication', is_custom: false },
                { key: 'q4', label: 'Initiative & Discipline', is_custom: false }
            ];

        const getWeights = () => {
            const w = seedPayload.weights || {};
            return {
                tasks: Number(w.tasks ?? 40),
                attendance: Number(w.attendance ?? 20),
                leader: Number(w.leader ?? 40)
            };
        };

        const getHrLockState = () => seedPayload.hrLockState || { isSubmitted: false, isLocked: false, lockStatus: 'OPEN', quarter: 'Q1' };

        function buildEmptyEval() {
            const obj = {};
            getCriteriaList().forEach(c => { obj[c.key] = null; });
            return obj;
        }

        const state = {
            selectedId: seedPayload.initialMemberId || (seedPayload.members?.[0]?.id ?? ''),
            search: '',
            saving: false,
            members: seedPayload.members || [],
            thresholds: seedPayload.thresholds || { gold: 85, silver: 75, bronze: 65 }
        };

        if (state.members.length && !state.members.some(m => m.id === state.selectedId)) {
            state.selectedId = state.members[0].id;
        }

        const current = () => state.members.find(m => m.id === state.selectedId) || state.members[0] || {
            id: '',
            name: 'No Staff Found',
            designation: 'Staff',
            taskScore: 0,
            taskBreakdown: { easy_done: 0, easy_pending: 0, hard_done: 0, hard_pending: 0, done_points: 0, assigned_points: 0, is_overloaded: false, overload_bonus: 0 },
            attendanceScore: 0,
            eval: buildEmptyEval(),
            remark: '',
            status: 'PENDING',
            submittedAt: null
        };

        const isSubmitted = m => m.status === 'SUBMITTED';
        const isHrLocked  = () => Boolean(getHrLockState().isLocked);
        const isLocked    = m => isHrLocked() || isSubmitted(m);
        const isComplete  = v => getCriteriaList().every(c => v[c.key] !== null && v[c.key] !== undefined);
        const rawSum      = v => getCriteriaList().reduce((s, c) => s + (Number(v[c.key]) || 0), 0);
        const leaderScore = v => {
            const w = getWeights();
            const maxRaw = Math.max(1, getCriteriaList().length * 10);
            return round1((rawSum(v) / maxRaw) * w.leader);
        };

        function tierOf(total) {
            const t = state.thresholds;
            if (total >= t.gold)   return { cls: 'gold',   label: 'Gold' };
            if (total >= t.silver) return { cls: 'silver', label: 'Silver' };
            if (total >= t.bronze) return { cls: 'bronze', label: 'Bronze' };
            return { cls: 'below', label: 'Attention' };
        }

        function renderHrLockBanner() {
            const wrap = $('hrLockBannerWrap');
            if (!wrap) return;
            const lock = getHrLockState();
            if (lock.isLocked) {
                const msg = lock.lockStatus === 'REQUESTED'
                    ? `${lock.quarter} Report is locked while HR reviews your unlock request.`
                    : `${lock.quarter} Report has been submitted to HR. All task & rating edits are locked.`;
                wrap.innerHTML = `<div class="ir-lock-banner">
                    <span>${esc(msg)}</span>
                    <a href="${ROUTES.reports}">View Report / Request Unlock &rarr;</a>
                </div>`;
            } else if (lock.lockStatus === 'UNLOCKED') {
                wrap.innerHTML = `<div class="ir-lock-banner unlocked">
                    <span>HR approved your unlock request for ${esc(lock.quarter)}. Update below, then re-submit on Reports.</span>
                    <a href="${ROUTES.reports}">Go to Reports &rarr;</a>
                </div>`;
            } else {
                wrap.innerHTML = '';
            }
        }

        function renderCriteriaRows() {
            const container = $('criteriaListContainer');
            if (!container) return;
            const criteria = getCriteriaList();

            container.innerHTML = criteria.map((c, idx) => `
                <div class="ir-crit-row">
                    <div class="ir-crit-label">
                        <span class="ir-crit-num">${idx + 1}.</span>
                        <div class="ir-crit-text">
                            <span id="lbl_${esc(c.key)}">${esc(c.label)}</span>
                            ${c.is_custom ? '<span class="ir-custom-tag">HR</span>' : ''}
                        </div>
                    </div>

                    <div class="ir-slider-wrap">
                        <input type="range" class="ir-slider" id="inp_${esc(c.key)}" data-key="${esc(c.key)}"
                               min="0" max="10" step="0.5" value="0" aria-labelledby="lbl_${esc(c.key)}">
                        <div class="ir-slider-ticks" aria-hidden="true"><span>0</span><span>5</span><span>10</span></div>
                    </div>

                    <div class="ir-crit-numbox">
                        <input type="number" class="ir-crit-input" id="num_${esc(c.key)}" data-key="${esc(c.key)}"
                               min="0" max="10" step="0.5" placeholder="0.0" aria-label="${esc(c.label)} score">
                        <span>/ 10</span>
                    </div>
                </div>
            `).join('');

            container.querySelectorAll('.ir-slider').forEach(slider => {
                slider.addEventListener('input', () => {
                    const m = current();
                    if (isLocked(m)) return;
                    const val = parseFloat(slider.value);
                    m.eval[slider.dataset.key] = val;
                    const num = $('num_' + slider.dataset.key);
                    if (num) num.value = val.toFixed(1);
                    renderScore();
                });
            });

            container.querySelectorAll('.ir-crit-input').forEach(numInput => {
                numInput.addEventListener('input', () => {
                    const m = current();
                    if (isLocked(m)) return;
                    const raw = numInput.value.trim();
                    if (raw === '') {
                        m.eval[numInput.dataset.key] = null;
                    } else {
                        const clamped = Math.max(0, Math.min(10, parseFloat(raw) || 0));
                        m.eval[numInput.dataset.key] = round1(clamped);
                        const slider = $('inp_' + numInput.dataset.key);
                        if (slider) slider.value = clamped;
                    }
                    renderScore();
                });
            });
        }

        function renderSidebar() {
            const q = state.search.trim().toLowerCase();
            const submitted = state.members.filter(isSubmitted).length;
            const badge = $('progressBadge');
            if (badge) {
                badge.textContent = `${submitted}/${state.members.length} Rated`;
                badge.classList.toggle('all-done', submitted === state.members.length && state.members.length > 0);
            }

            const filtered = state.members.filter(m => !q || m.name.toLowerCase().includes(q) || m.id.toLowerCase().includes(q) || (m.designation || '').toLowerCase().includes(q));
            const list = $('memberList');
            if (!list) return;

            if (!filtered.length) {
                list.innerHTML = `<div class="ir-empty-list">${state.members.length ? 'No matching staff found.' : 'No team members assigned to this department.'}</div>`;
                return;
            }

            list.innerHTML = filtered.map(m => {
                const sub = isSubmitted(m), draft = m.status === 'DRAFT', active = m.id === state.selectedId;
                const badgeCls = sub ? 'done' : draft ? 'draft' : 'pending';
                const badgeText = sub ? 'Submitted' : draft ? 'Draft' : 'Pending';
                return `<button type="button" class="ir-member-row ${active ? 'active' : ''}" data-id="${esc(m.id)}" role="option" aria-selected="${active}">
                    <div class="ir-avatar-sm">${renderAvatarInner(m)}</div>
                    <div class="ir-member-meta">
                        <div class="ir-member-name">${esc(m.name)}</div>
                        <div class="ir-member-sub">${esc(m.id)} &bull; ${esc(m.designation)}</div>
                        <span class="ir-row-tag ${badgeCls}">${badgeText}</span>
                    </div>
                </button>`;
            }).join('');
        }

        function renderScore() {
            const m = current();
            const w = getWeights();
            const criteria = getCriteriaList();

            criteria.forEach(c => {
                const k = c.key;
                const val = m.eval[k];
                const slider = $('inp_' + k);
                const num = $('num_' + k);
                if (!slider || !num) return;

                if (val === null || val === undefined) {
                    slider.value = 0;
                    slider.style.setProperty('--progress', '0%');
                    slider.classList.add('unset');
                    if (document.activeElement !== num) num.value = '';
                } else {
                    const pct = Math.max(0, Math.min(100, Number(val) * 10));
                    slider.value = val;
                    slider.style.setProperty('--progress', `${pct}%`);
                    slider.classList.remove('unset');
                    if (document.activeElement !== num) num.value = Number(val).toFixed(1);
                }
            });

            const auto   = round1((Number(m.taskScore) || 0) + (Number(m.attendanceScore) || 0));
            const leader = leaderScore(m.eval);
            const total  = round1(auto + leader);
            const tier   = tierOf(total);

            if ($('leaderCalcScore')) $('leaderCalcScore').textContent = `Weighted: ${leader.toFixed(1)} / ${w.leader}%`;
            if ($('metricBreakdownLine')) $('metricBreakdownLine').textContent = `Leader: ${leader.toFixed(1)}/${w.leader}% • Auto: ${auto.toFixed(1)}/${round1(w.tasks + w.attendance)}%`;
            if ($('totalFinalScore')) $('totalFinalScore').textContent = `${total.toFixed(1)}%`;

            const pill = $('tierPill');
            if (pill) {
                pill.textContent = tier.label;
                pill.className = 'ir-tier-pill ' + tier.cls;
            }

            const remarkLen = ($('leaderRemark')?.value || '').trim().length;
            const remarkValid = remarkLen >= 15;
            const charEl = $('remarkCharCount');
            if (charEl) {
                const rawLen = ($('leaderRemark')?.value || '').length;
                charEl.textContent = `${rawLen} / 1000 • ${remarkValid ? 'Ready' : 'min 15 chars required'}`;
                charEl.classList.toggle('ready', remarkValid);
            }

            const hint = $('validationHint');
            const submitBtn = $('btnSubmit');
            if (!isLocked(m)) {
                const ready = isComplete(m.eval) && remarkValid;
                if (submitBtn) submitBtn.disabled = state.saving || !ready;
                if (hint) {
                    hint.textContent = ready
                        ? 'Ready to submit evaluation and generate receipt.'
                        : !isComplete(m.eval)
                            ? 'Score all evaluation criteria before submitting.'
                            : 'Enter at least 15 characters in justification remarks to submit.';
                }
            } else if (hint) {
                hint.textContent = isHrLocked()
                    ? 'Locked after HR submission — request unlock on Reports page.'
                    : 'Submitted — click the edit icon above to revise evaluation.';
            }
        }

        function updateWorkloadBars() {
            const ed = Math.max(0, parseInt($('inpEasyDone')?.value || '0', 10) || 0);
            const ep = Math.max(0, parseInt($('inpEasyPending')?.value || '0', 10) || 0);
            const hd = Math.max(0, parseInt($('inpHardDone')?.value || '0', 10) || 0);
            const hp = Math.max(0, parseInt($('inpHardPending')?.value || '0', 10) || 0);

            const donePts = ed * 1 + hd * 2;
            const totalPts = (ed + ep) * 1 + (hd + hp) * 2;

            if ($('taskPointsSummary')) {
                $('taskPointsSummary').textContent = `${donePts} / ${totalPts} pts completed`;
            }
            if ($('easyRatioText')) $('easyRatioText').textContent = `${ed} done • ${ep} left`;
            if ($('hardRatioText')) $('hardRatioText').textContent = `${hd} done • ${hp} left`;
            if ($('easyProgressBar')) $('easyProgressBar').style.width = `${(ed + ep) > 0 ? Math.min(100, (ed / (ed + ep)) * 100) : 0}%`;
            if ($('hardProgressBar')) $('hardProgressBar').style.width = `${(hd + hp) > 0 ? Math.min(100, (hd / (hd + hp)) * 100) : 0}%`;
        }

        function renderTaskEditor(m) {
            const tb = m.taskBreakdown || {};
            const hrLocked = isHrLocked();

            ['inpEasyDone', 'inpEasyPending', 'inpHardDone', 'inpHardPending'].forEach(id => {
                const el = $(id);
                if (!el) return;
                const map = {
                    inpEasyDone: tb.easy_done ?? 0,
                    inpEasyPending: tb.easy_pending ?? 0,
                    inpHardDone: tb.hard_done ?? 0,
                    inpHardPending: tb.hard_pending ?? 0
                };
                el.value = map[id];
                el.disabled = hrLocked;
            });

            document.querySelectorAll('.ir-step-btn').forEach(b => { b.disabled = hrLocked; });
            if ($('btnSaveTasks')) $('btnSaveTasks').disabled = hrLocked;
            if ($('resetWorkloadBtn')) $('resetWorkloadBtn').disabled = hrLocked;

            if ($('taskOverloadBadge')) {
                $('taskOverloadBadge').innerHTML = tb.is_overloaded
                    ? `<span class="ir-overload-chip">Overload +${Number(tb.overload_bonus ?? 0).toFixed(2)}%</span>`
                    : '';
            }
            updateWorkloadBars();
        }

        function renderForm() {
            const m = current(), locked = isLocked(m), hrLocked = isHrLocked(), w = getWeights();
            const periodText = seedPayload.evalMonth
                ? new Date(seedPayload.evalYear, seedPayload.evalMonth - 1, 1).toLocaleString('en-US', { month: 'long', year: 'numeric' })
                : 'Current Period';
            const qMeta = seedPayload.quarterMeta || { quarter: 'Q1', dueDateLabel: '-' };

            if ($('selectedAvatar')) $('selectedAvatar').innerHTML = renderAvatarInner(m);
            if ($('selectedName')) $('selectedName').textContent = m.name;
            if ($('selectedMeta')) $('selectedMeta').textContent = `${m.id} • ${m.designation} • ${periodText} (${qMeta.quarter} Due: ${qMeta.dueDateLabel})`;

            if ($('taskScoreVal')) $('taskScoreVal').textContent = Number(m.taskScore || 0).toFixed(1);
            if ($('taskMaxLabel')) $('taskMaxLabel').textContent = `/ ${w.tasks}%`;
            if ($('taskProgressBar')) $('taskProgressBar').style.width = `${Math.min(100, (Number(m.taskScore || 0) / Math.max(1, w.tasks)) * 100)}%`;

            if ($('attScoreVal')) $('attScoreVal').textContent = Number(m.attendanceScore || 0).toFixed(1);
            if ($('attMaxLabel')) $('attMaxLabel').textContent = `/ ${w.attendance}%`;
            if ($('attProgressBar')) $('attProgressBar').style.width = `${Math.min(100, (Number(m.attendanceScore || 0) / Math.max(1, w.attendance)) * 100)}%`;

            renderTaskEditor(m);

            const remarkEl = $('leaderRemark');
            if (remarkEl) {
                remarkEl.value = m.remark || '';
                remarkEl.disabled = locked;
            }

            document.querySelectorAll('.ir-slider, .ir-crit-input').forEach(el => { el.disabled = locked; });

            const badge = $('evalStatusBadge');
            if (badge) {
                if (hrLocked) {
                    badge.className = 'ir-status-pill done';
                    badge.textContent = 'Locked (HR)';
                } else if (isSubmitted(m)) {
                    badge.className = 'ir-status-pill done';
                    badge.textContent = 'Submitted';
                } else if (m.status === 'DRAFT') {
                    badge.className = 'ir-status-pill draft';
                    badge.textContent = 'Draft';
                } else {
                    badge.className = 'ir-status-pill pending';
                    badge.textContent = 'Pending';
                }
            }

            const topRevise = $('topReviseBtn');
            if (topRevise) topRevise.hidden = hrLocked || !isSubmitted(m);

            const bottomBar = $('bottomActionBar');
            if (bottomBar) bottomBar.classList.toggle('sticky', !locked);

            const actions = $('actionButtons');
            if (actions) {
                const svgLoader = `<svg class="btn-spinner" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12a9 9 0 1 1-6.2-8.6"/></svg>`;
                if (locked) {
                    actions.innerHTML = '';
                } else {
                    actions.innerHTML = `
                        <button type="button" class="ir-btn ir-btn-secondary" id="btnDraft">${svgLoader}<span>Save Draft</span></button>
                        <button type="submit" class="ir-btn ir-btn-primary" id="btnSubmit">${svgLoader}<span>Submit Evaluation</span></button>
                    `;
                    $('btnDraft')?.addEventListener('click', () => save('draft'));
                }
            }

            renderScore();
        }

        function select(id) {
            state.selectedId = id;
            renderSidebar();
            renderForm();
            if (window.innerWidth <= 960) {
                document.querySelector('.ir-panel')?.scrollIntoView({ behavior: prefersReduced ? 'auto' : 'smooth', block: 'start' });
            }
        }

        function confirmAction({ title, desc, okText = 'Confirm' }) {
            const dlg = $('confirmDialog');
            if (!dlg || typeof dlg.showModal !== 'function') {
                return Promise.resolve(window.confirm(`${title}\n\n${desc}`));
            }
            $('confirmTitle').textContent = title;
            $('confirmDesc').textContent = desc;
            $('confirmOk').textContent = okText;
            return new Promise(resolve => {
                dlg.returnValue = '';
                dlg.addEventListener('close', () => resolve(dlg.returnValue === 'confirm'), { once: true });
                dlg.showModal();
            });
        }

        function showReceipt(receipt) {
            const dlg = $('receiptDialog');
            if (!dlg || !receipt) return;
            const setTxt = (id, val) => { const el = $(id); if (el) el.textContent = val; };

            setTxt('rcpPeriod', `${seedPayload.deptName || 'DEPT'} Department • ${receipt.period || ''}`);
            setTxt('rcpEvalId', `REF #KPI-${String(receipt.evaluationId || 0).padStart(4, '0')}`);
            setTxt('rcpStaffName', receipt.staffName || '');
            setTxt('rcpStaffSub', `${receipt.designation || 'Staff'} • ID: ${receipt.workerId || ''}`);
            setTxt('rcpTotalScore', `${Number(receipt.totalScore || 0).toFixed(1)}%`);

            const rw = receipt.weights || getWeights();
            setTxt('rcpTaskLabel', `Tasks (${rw.tasks}%)`);
            setTxt('rcpAttLabel', `Attendance (${rw.attendance}%)`);
            setTxt('rcpLeaderLabel', `Leader (${rw.leader}%)`);
            setTxt('rcpTaskScore', `${Number(receipt.tasksScore || 0).toFixed(1)}%`);
            setTxt('rcpAttScore', `${Number(receipt.attendanceScore || 0).toFixed(1)}%`);
            setTxt('rcpLeaderScore', `${Number(receipt.leaderScore || 0).toFixed(1)}%`);
            setTxt('rcpRawSum', `${Number(receipt.rawLeaderSum || 0).toFixed(1)} / ${receipt.maxRawSum || (getCriteriaList().length * 10)} pts`);

            const c = receipt.criteria || {};
            const cList = receipt.criteriaList || getCriteriaList();
            if ($('rcpCriteriaRows')) {
                $('rcpCriteriaRows').innerHTML = cList.map((item, idx) => `
                    <span>${idx + 1}. ${esc(item.label)}</span>
                    <strong>${Number(c[item.key] || 0).toFixed(1)} / 10</strong>
                `).join('');
            }

            setTxt('rcpRemark', receipt.remark || '-');
            setTxt('rcpEvaluator', receipt.evaluatedBy || (seedPayload.leader?.name ?? 'Team Leader'));
            setTxt('rcpTimestamp', receipt.submittedAt || '');

            if (typeof dlg.showModal === 'function') dlg.showModal();
        }

        function setBusy(btn, busy) {
            state.saving = busy;
            if (!btn) return;
            btn.classList.toggle('loading', busy);
            btn.disabled = busy;
            btn.setAttribute('aria-busy', String(busy));
        }

        async function saveTasks() {
            const m = current();
            if (!m.id || isHrLocked()) return;

            const btn = $('btnSaveTasks');
            if (btn) { btn.classList.add('loading'); btn.disabled = true; }

            try {
                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const response = await fetch(ROUTES.tasks, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({
                        worker_id: m.id,
                        easy_done: parseInt($('inpEasyDone')?.value || '0', 10) || 0,
                        easy_pending: parseInt($('inpEasyPending')?.value || '0', 10) || 0,
                        hard_done: parseInt($('inpHardDone')?.value || '0', 10) || 0,
                        hard_pending: parseInt($('inpHardPending')?.value || '0', 10) || 0,
                    })
                });
                const resData = await response.json();
                if (!response.ok || resData.status !== 'success') {
                    throw new Error(resData.message || 'Failed to update task workload.');
                }
                if (resData.payload) {
                    seedPayload = resData.payload;
                    state.members = resData.payload.members || state.members;
                }
                renderForm();
                toast(`Task workload updated for ${m.name}.`);
            } catch (err) {
                toast(err.message || 'Could not update task workload.', 'error');
            } finally {
                if (btn) { btn.classList.remove('loading'); btn.disabled = isHrLocked(); }
            }
        }

        async function save(kind) {
            const m = current();
            if (!m.id || isHrLocked()) return;
            const remarkText = ($('leaderRemark')?.value || '').trim();
            m.remark = remarkText;

            if (kind === 'submit') {
                if (!isComplete(m.eval)) return toast('Please score all evaluation criteria before submitting.', 'error');
                if (remarkText.length < 15) {
                    $('leaderRemark')?.focus();
                    return toast('Please enter a justification (minimum 15 characters).', 'error');
                }
                const ok = await confirmAction({
                    title: 'Submit Final Evaluation?',
                    desc: `Submit KPI evaluation for ${m.name} (${round1((Number(m.taskScore) || 0) + (Number(m.attendanceScore) || 0) + leaderScore(m.eval)).toFixed(1)}% total)?`,
                    okText: 'Submit Evaluation'
                });
                if (!ok) return;
            }

            const btn = $(kind === 'submit' ? 'btnSubmit' : 'btnDraft');
            setBusy(btn, true);

            try {
                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const response = await fetch(ROUTES.save, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({ worker_id: m.id, action: kind, eval: m.eval, remark: remarkText })
                });

                const resData = await response.json();
                if (!response.ok || resData.status !== 'success') {
                    throw new Error(resData.message || 'Could not save evaluation.');
                }

                if (resData.payload) {
                    seedPayload = resData.payload;
                    state.members = resData.payload.members || state.members;
                } else {
                    m.status = kind === 'submit' ? 'SUBMITTED' : 'DRAFT';
                }

                renderSidebar();
                renderForm();

                if (kind === 'submit') {
                    toast(`Evaluation submitted for ${m.name}.`);
                    if (resData.receipt) showReceipt(resData.receipt);
                } else {
                    toast(`Draft saved for ${m.name}.`, 'info');
                }
            } catch (err) {
                toast(err.message || 'Could not save. Please try again.', 'error');
            } finally {
                setBusy(btn, false);
                renderScore();
            }
        }

        async function revise() {
            const m = current();
            if (isHrLocked()) return toast('Report is locked after submission to HR.', 'error');

            const ok = await confirmAction({
                title: 'Revise Submitted Evaluation?',
                desc: `Unlock ${m.name}'s evaluation for editing? You will need to submit again to finalise changes.`,
                okText: 'Unlock Form'
            });
            if (!ok) return;

            try {
                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const response = await fetch(ROUTES.save, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({ worker_id: m.id, action: 'revise', eval: m.eval, remark: m.remark || '' })
                });
                const resData = await response.json();
                if (!response.ok || resData.status !== 'success') {
                    throw new Error(resData.message || 'Could not unlock evaluation.');
                }
                if (resData.payload) {
                    seedPayload = resData.payload;
                    state.members = resData.payload.members || state.members;
                } else {
                    m.status = 'DRAFT';
                }
                renderSidebar();
                renderForm();
                toast(`Unlocked ${m.name}'s evaluation for revision.`, 'info');
            } catch (err) {
                toast(err.message || 'Could not unlock evaluation.', 'error');
            }
        }

        let syncState = 'idle', firstLoad = true;
        function renderSync() {
            const box = $('syncStatus'), text = $('syncText');
            if (!box || !text) return;
            box.classList.toggle('loading', syncState === 'loading');
            box.classList.toggle('error', syncState === 'error');
            text.textContent = syncState === 'loading' ? 'Syncing...' : syncState === 'error' ? 'Sync failed' : 'Synced just now';
        }

        async function fetchInputRatingFromBackend() {
            if (syncState === 'loading') return;
            syncState = 'loading'; renderSync();
            try {
                if (!firstLoad) {
                    const response = await fetch(ROUTES.data, {
                        credentials: 'same-origin',
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (!response.ok) throw new Error('Failed to sync');
                    const fresh = await response.json();
                    seedPayload = fresh;
                    state.members = fresh.members || [];
                    if (fresh.thresholds) state.thresholds = fresh.thresholds;
                    if (state.members.length && !state.members.some(m => m.id === state.selectedId)) {
                        state.selectedId = state.members[0].id;
                    }
                }
                renderHrLockBanner();
                renderCriteriaRows();
                renderSidebar();
                renderForm();
                syncState = 'ok';
                if (!firstLoad) toast('Evaluation data synchronized.', 'success');
            } catch (err) {
                console.error(err);
                syncState = 'error';
                toast('Could not refresh evaluation data.', 'error');
            } finally {
                firstLoad = false;
                renderSync();
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            renderHrLockBanner();
            renderCriteriaRows();
            renderSidebar();
            renderForm();

            $('memberList')?.addEventListener('click', e => {
                const b = e.target.closest('.ir-member-row');
                if (b) select(b.dataset.id);
            });
            $('memberSearch')?.addEventListener('input', e => { state.search = e.target.value; renderSidebar(); });

            // Task steppers & live ratio update
            document.addEventListener('click', e => {
                const step = e.target.closest('.ir-step-btn');
                if (!step || step.disabled) return;
                const inp = $(step.dataset.target);
                if (!inp) return;
                const next = Math.max(0, Math.min(100, (parseInt(inp.value || '0', 10) || 0) + parseInt(step.dataset.delta, 10)));
                inp.value = next;
                updateWorkloadBars();
            });

            ['inpEasyDone', 'inpEasyPending', 'inpHardDone', 'inpHardPending'].forEach(id => {
                $(id)?.addEventListener('input', updateWorkloadBars);
            });

            $('resetWorkloadBtn')?.addEventListener('click', () => {
                renderTaskEditor(current());
                toast('Task workload reset to saved values.', 'info');
            });

            $('btnSaveTasks')?.addEventListener('click', saveTasks);
            $('topReviseBtn')?.addEventListener('click', revise);

            $('leaderRemark')?.addEventListener('input', e => {
                current().remark = e.target.value;
                renderScore();
            });

            $('ratingForm')?.addEventListener('submit', e => { e.preventDefault(); save('submit'); });

            $('btnCloseReceipt')?.addEventListener('click', () => $('receiptDialog')?.close());
            $('btnPrintReceipt')?.addEventListener('click', () => {
                const content = $('receiptPrintable')?.innerHTML || '';
                const win = window.open('', '_blank', 'width=680,height=760');
                if (!win) return window.print();
                win.document.write(`<!doctype html><html><head><title>KPI Evaluation Receipt</title><style>body{font-family:system-ui,-apple-system,sans-serif;padding:24px;color:#0f172a;}</style></head><body>${content}</body></html>`);
                win.document.close(); win.focus(); win.print(); win.close();
            });

            $('syncBtn')?.addEventListener('click', fetchInputRatingFromBackend);
            fetchInputRatingFromBackend();
        });
    })();
    </script>
@endpush