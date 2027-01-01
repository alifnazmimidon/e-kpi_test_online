@extends('layouts.app')

@section('title', 'Team Status & Reports - E-KPI System')
@php($sync = true)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/leader/team-status.css') }}">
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
            margin-bottom: 16px;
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
        .btn-unlock-req:hover { background: #fef3c7; }
        .btn-unlock-req:disabled { opacity: 0.65; cursor: not-allowed; }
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
        @keyframes spin { to { transform: rotate(360deg); } }
        .loading .btn-spinner {
            display: inline-block !important;
            animation: spin 0.8s linear infinite;
        }
        .print-staff-page {
            page-break-after: always;
            break-after: page;
        }
        .print-staff-page:last-child {
            page-break-after: auto;
            break-after: auto;
        }
        @page { size: A4 portrait; margin: 6mm; }
        @media print {
            :root, html, body {
                color-scheme: light only !important;
                background: #ffffff !important;
                color: #0f172a !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            body * { visibility: hidden; }
            #printSheet, #printSheet * { visibility: visible; color-scheme: light only !important; }
            #printSheet {
                position: static !important;
                width: 100% !important;
                background: #ffffff !important;
                color: #0f172a !important;
            }
            #printSheet .print-page,
            #printSheet .print-report,
            #printSheet .print-staff-page {
                display: block !important;
                background: #ffffff !important;
                color: #0f172a !important;
                width: 100% !important;
                height: auto !important;
                min-height: 0 !important;
                max-height: none !important;
                overflow: visible !important;
                box-shadow: none !important;
                margin: 0 !important;
                padding: 0 !important;
                page-break-after: always !important;
                break-after: page !important;
                page-break-inside: avoid !important;
                break-inside: avoid !important;
            }
            #printSheet .print-staff-page:last-child {
                page-break-after: auto !important;
                break-after: auto !important;
            }
            #printSheet h1, #printSheet h2, #printSheet h3,
            #printSheet .p-doc-title, #printSheet .p-eyebrow, #printSheet .p-doc-sub,
            #printSheet strong, #printSheet p, #printSheet span, #printSheet div {
                color: #0f172a !important;
            }
            #printSheet .p-kpi-card[style*="#0f172a"],
            #printSheet .p-kpi-card[style*="#0f172a"] span,
            #printSheet .p-kpi-card[style*="#0f172a"] strong {
                background-color: #0f172a !important;
                color: #ffffff !important;
            }
            #printSheet .p-kpi-card[style*="#0f172a"] span { color: #cbd5e1 !important; }
            #printSheet .p-badge {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            #printSheet table, #printSheet th, #printSheet td { border-color: #cbd5e1 !important; }
            #printSheet th { background-color: #f1f5f9 !important; color: #0f172a !important; }

            /* Rapatkan jarak supaya sampai bahagian sign muat 1 page A4 */
            #printSheet .p-doc-header {
                margin-bottom: 6px !important;
                padding-bottom: 6px !important;
            }
            #printSheet .p-logo {
                width: 44px !important;
            }
            #printSheet .p-doc-title {
                font-size: 14px !important;
            }
            #printSheet h3 {
                margin: 8px 0 3px !important;
                font-size: 8.5px !important;
            }
            #printSheet .p-kpis {
                margin-bottom: 2px !important;
            }
            #printSheet .p-kpi-card {
                padding: 4px 8px !important;
            }
            #printSheet .p-table {
                font-size: 9.5px !important;
                margin-bottom: 2px !important;
            }
            #printSheet .p-table th,
            #printSheet .p-table td {
                padding: 4px 6px !important;
            }
            #printSheet .p-sig-title {
                margin-bottom: 24px !important;
            }
            #printSheet .p-doc-footer {
                margin-top: 8px !important;
                padding-top: 4px !important;
            }
        }
    </style>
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
    <symbol id="i-printer" viewBox="0 0 24 24"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></symbol>
    <symbol id="i-send" viewBox="0 0 24 24"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></symbol>
    <symbol id="i-loader" viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-6.2-8.6"/></symbol>
    <symbol id="i-lock" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></symbol>
    <symbol id="i-unlock" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></symbol>
    <symbol id="i-edit" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/></symbol>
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

            <div class="breakdown-title-bar" style="flex-wrap:wrap;gap:12px;">
                <div class="title-meta">
                    <h1 class="page-title" id="pageTitle">{{ strtoupper($seedData['deptName'] ?? 'GENERAL') }} TEAM EVALUATION & REPORTS</h1>
                    <span class="subtitle">Real-time status overview, monthly reports, CSV export, PDF print, and HR submission.</span>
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
                            <th scope="col" style="width: 48px;">NO</th>
                            <th scope="col" aria-sort="none">
                                <button type="button" class="sort-btn" data-sort="name" style="white-space: nowrap;">
                                    <span>STAFF NAME</span>
                                    <svg class="icon sort-icon" aria-hidden="true"><use href="#i-sort"/></svg>
                                </button>
                            </th>
                            <th scope="col" aria-sort="none">
                                <button type="button" class="sort-btn" data-sort="tasks" style="white-space: nowrap;">
                                    <span>TASKS (/<span id="thTaskMax">{{ $seedData['weights']['tasks'] ?? 40 }}</span>)</span>
                                    <svg class="icon sort-icon" aria-hidden="true"><use href="#i-sort"/></svg>
                                </button>
                            </th>
                            <th scope="col" aria-sort="none">
                                <button type="button" class="sort-btn" data-sort="attendance" style="white-space: nowrap;">
                                    <span>ATTENDANCE (/<span id="thAttMax">{{ $seedData['weights']['attendance'] ?? 20 }}</span>)</span>
                                    <svg class="icon sort-icon" aria-hidden="true"><use href="#i-sort"/></svg>
                                </button>
                            </th>
                            <th scope="col" aria-sort="none">
                                <button type="button" class="sort-btn" data-sort="rating" style="white-space: nowrap;">
                                    <span>LEADER (/<span id="thLeaderMax">{{ $seedData['weights']['leader'] ?? 40 }}</span>)</span>
                                    <svg class="icon sort-icon" aria-hidden="true"><use href="#i-sort"/></svg>
                                </button>
                            </th>
                            <th scope="col" aria-sort="none">
                                <button type="button" class="sort-btn" data-sort="total" style="white-space: nowrap;">
                                    <span>TOTAL SCORE</span>
                                    <svg class="icon sort-icon" aria-hidden="true"><use href="#i-sort"/></svg>
                                </button>
                            </th>
                            <th scope="col">STATUS</th>
                            <th scope="col">ACTION</th>
                        </tr>
                    </thead>
                    <tbody id="breakdownTbody" aria-live="polite"></tbody>
                </table>
            </div>

            <!-- ACTION FOOTER (FROM REPORTS) -->
            <div class="report-footer" style="margin-top:16px;">
                <span class="submit-hint" id="submitHint" aria-live="polite"></span>
                <div class="footer-actions">
                    <button type="button" class="btn-unlock-req" id="btnRequestUnlock" hidden>
                        <svg class="icon" aria-hidden="true"><use href="#i-unlock"/></svg>
                        <span id="btnUnlockText">REQUEST UNLOCK FROM HR</span>
                    </button>
                    <button type="button" class="btn-action btn-export" id="btnExportCSV">
                        
                        <span>EXPORT CSV</span>
                    </button>
                    <button type="button" class="btn-action btn-submit-hr" id="btnSubmitHr">
                        
                        <svg class="icon btn-spinner" aria-hidden="true" style="display:none;"><use href="#i-loader"/></svg>
                        <span id="submitHrLabel">SUBMIT REPORT TO HR</span>
                    </button>
                    <button type="button" class="btn-action btn-print" id="btnPrintAllStaff">
                        
                        <span>PRINT FOR ALL STAFF</span>
                    </button>
                </div>
            </div>

        </section>
    </main>
    <div id="printSheet" aria-hidden="true"></div>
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
            <button type="button" class="btn-modal-secondary" id="dlgPrintSingle">
                <svg class="icon" aria-hidden="true"><use href="#i-printer"/></svg> Print PDF
            </button>
            <button type="button" class="btn-modal-secondary" id="dialogCloseBtn">Close</button>
            <a href="{{ route('leader.input_rating') }}" class="btn-modal-primary" id="dialogGoEval">
                <span id="dialogGoLabel">Evaluate Member</span>
                <svg class="icon" aria-hidden="true"><use href="#i-arrow-right"/></svg>
            </a>
        </div>
    </dialog>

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
                <button type="submit" value="cancel" class="btn-modal-secondary">Cancel & Review</button>
                <button type="submit" value="confirm" class="btn-modal-primary">Yes, Submit & Lock Report</button>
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
    <script>
    (function () {
        let SEED_PAYLOAD = {{ \Illuminate\Support\Js::from($seedData ?? ['members' => []]) }};
        const ROUTES = {
            data:          @json(route('leader.team_status.data')),
            submit:        @json(route('leader.reports.submit_hr')),
            unlockRequest: @json(route('leader.reports.unlock_request')),
            inputRating:   @json(route('leader.input_rating')),
            aiInsight:     @json(route('leader.reports.ai_insight'))
        };
        const PRINT_LOGO_URL = @json(asset('assets/ILMgroups-logo-4.png'));

        const byId = id => document.getElementById(id);
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const icon = (name, cls = '') => `<svg class="icon ${cls}" aria-hidden="true"><use href="#i-${name}"/></svg>`;
        const round1 = n => Math.round(n * 10) / 10;
        const pad = n => String(n).padStart(2, '0');
        const fmtDateTime = d => {
            if (!d) return '-';
            const dt = d instanceof Date ? d : new Date(d);
            if (isNaN(dt.getTime())) return '-';
            return `${pad(dt.getDate())}/${pad(dt.getMonth() + 1)}/${dt.getFullYear()}, ${pad(dt.getHours())}:${pad(dt.getMinutes())}`;
        };

        function esc(s) {
            if (s === null || s === undefined) return '';
            const d = document.createElement('div');
            d.textContent = String(s);
            return d.innerHTML.replace(/"/g, '&quot;').replace(/'/g, '&#39;');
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
            task:   Number(SEED_PAYLOAD.weights?.tasks ?? 40),
            att:    Number(SEED_PAYLOAD.weights?.attendance ?? 20),
            leader: Number(SEED_PAYLOAD.weights?.leader ?? 40)
        };
        let reportsMap   = SEED_PAYLOAD.months || {};
        let currentMonth = SEED_PAYLOAD.defaultMonth || (SEED_PAYLOAD.monthKeys?.[SEED_PAYLOAD.monthKeys.length - 1] || '');
        const DEPT       = SEED_PAYLOAD.deptLabel || 'WebTech';
        let dbThresholds = SEED_PAYLOAD.thresholds || { gold: 85, silver: 70, bronze: 50 };

        const currentReport = () => {
            const monthObj = reportsMap[currentMonth];
            const fallbackStaff = Array.isArray(SEED_PAYLOAD.members) ? SEED_PAYLOAD.members : [];

            if (monthObj) {
                return {
                    ...monthObj,
                    staff: (Array.isArray(monthObj.staff) && monthObj.staff.length > 0)
                        ? monthObj.staff
                        : fallbackStaff
                };
            }

            return {
                title: currentMonth ? currentMonth.replace(/_/g, ' ') : 'CURRENT MONTH',
                quarter: 'Q1',
                dueDateLabel: '-',
                daysLeft: 0,
                isOverdue: false,
                submittedAt: null,
                submittedBy: SEED_PAYLOAD.leaderName || 'Team Leader',
                lockStatus: 'OPEN',
                unlockReason: null,
                draftAt: null,
                staff: fallbackStaff
            };
        };

        let currentFilter = 'all', currentSearch = '', sort = { key: null, asc: true };
        let animateRows = true, flashId = null, dialogOrder = [], dialogId = null;

        const SORT_FIELD = { name: 'name', tasks: 'task', attendance: 'att', rating: 'leader', total: 'total' };

        function derived() {
            const list = currentReport().staff || [];
            const rows = list.map(d => {
                const pending = d.leader === null || d.leader === undefined;
                return {
                    ...d,
                    id: d.id || d.empId,
                    empId: d.empId || d.id,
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
            return total >= t.gold   ? ['gold', 'Gold tier']
                 : total >= t.silver ? ['silver', 'Silver tier']
                 : total >= t.bronze ? ['bronze', 'Bronze tier']
                 : ['none', 'Below badge range'];
        }

        function tierObj(total) {
            if (total === null) return { key: 'pending', label: 'PENDING', icon: 'clock' };
            const t = dbThresholds;
            if (total >= t.gold)   return { key: 'gold',   label: 'GOLD QUALIFIER',   icon: 'award' };
            if (total >= t.silver) return { key: 'silver', label: 'SILVER QUALIFIER', icon: 'award' };
            if (total >= t.bronze) return { key: 'bronze', label: 'BRONZE QUALIFIER', icon: 'award' };
            return { key: 'below', label: 'BELOW TARGET', icon: 'alert-circle' };
        }

        function renderQuarterBannerAndFooter() {
            const r = currentReport();
            const all = r.staff || [];
            const pend = all.filter(s => s.leader === null || s.leader === undefined).length;
            const lockStatus = (r.lockStatus || 'OPEN').toUpperCase();

            const banner = byId('quarterBanner');
            const pill = byId('bannerQuarterPill');
            const dueText = byId('bannerDeadlineText');
            const lockText = byId('bannerLockStateText');
            if (banner) {
                const isUrgent = !r.submittedAt && (r.isOverdue || Number(r.daysLeft) <= 3);
                banner.className = 'rpt-quarter-banner ' + (
                    lockStatus === 'UNLOCKED' ? 'unlocked' :
                    lockStatus === 'REQUESTED' ? 'requested' :
                    isUrgent ? 'overdue' : ''
                );
            }
            if (pill) pill.textContent = r.quarter || 'Q1';
            if (dueText) {
                const d = Number(r.daysLeft);
                const daysStr = d > 1
                    ? `(${d} days remaining)`
                    : d === 1
                        ? `(1 day remaining)`
                        : d === 0
                            ? `(Due today)`
                            : `(Overdue by ${Math.abs(d)} ${Math.abs(d) === 1 ? 'day' : 'days'})`;
                dueText.innerHTML = `HR Submission Due Date: <strong>${esc(r.dueDateLabel || '-')}</strong> ${r.submittedAt ? '' : daysStr}`;
            }
            if (lockText) {
                if (lockStatus === 'LOCKED') {
                    lockText.innerHTML = `<span class="banner-status-badge is-locked">${icon('lock')}<span>(Submitted to HR)</span></span>`;
                } else if (lockStatus === 'REQUESTED') {
                    lockText.innerHTML = `<span class="banner-status-badge is-requested">${icon('clock')}<span>Unlock Requested — Awaiting HR Approval</span></span>`;
                } else if (lockStatus === 'UNLOCKED') {
                    lockText.innerHTML = `<span class="banner-status-badge is-unlocked">${icon('edit')}<span>Unlocked by HR — Ready for Revision & Re-submission</span></span>`;
                } else {
                    lockText.innerHTML = `<span class="banner-status-badge is-open">${icon('check')}<span>Open for Evaluation</span></span>`;
                }
            }

            const btn = byId('btnSubmitHr'), hint = byId('submitHint'), unlockBtn = byId('btnRequestUnlock');
            const isLocked = r.submittedAt && (lockStatus === 'LOCKED' || lockStatus === 'REQUESTED');
            const isUnlocked = r.submittedAt && lockStatus === 'UNLOCKED';

            if (unlockBtn) {
                unlockBtn.hidden = !r.submittedAt || isUnlocked;
                unlockBtn.disabled = lockStatus === 'REQUESTED';
                if (byId('btnUnlockText')) {
                    byId('btnUnlockText').textContent = lockStatus === 'REQUESTED' ? 'UNLOCK REQUEST PENDING' : 'REQUEST UNLOCK FROM HR';
                }
            }
            if (btn) {
                btn.classList.toggle('done', !!isLocked);
                btn.disabled = isLocked || pend > 0 || all.length === 0;
            }
            if (byId('submitHrLabel')) {
                byId('submitHrLabel').textContent = isLocked ? 'SUBMITTED & LOCKED' : (isUnlocked ? 'RE-SUBMIT TO HR' : 'SUBMIT REPORT TO HR');
            }
            if (hint) {
                hint.classList.toggle('ready', !isLocked && pend === 0 && all.length > 0);
                hint.innerHTML = all.length === 0 ? icon('info') + 'No staff found in this department'
                    : lockStatus === 'REQUESTED' ? icon('clock') + 'Unlock request sent to HR — waiting for approval'
                    : isLocked ? icon('lock') + `Submitted to HR on ${fmtDateTime(r.submittedAt)}`
                    : isUnlocked ? icon('unlock') + 'Unlocked by HR — update scores in Input Rating, then click Re-submit to HR'
                    : pend > 0 ? icon('info') + `${pend} evaluation${pend > 1 ? 's' : ''} still pending — complete all to submit`
                    : icon('check') + 'All evaluations complete — ready to submit to HR';
            }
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
            if (byId('thTaskMax')) byId('thTaskMax').textContent = MAX.task;
            if (byId('thAttMax')) byId('thAttMax').textContent = MAX.att;
            if (byId('thLeaderMax')) byId('thLeaderMax').textContent = MAX.leader;
            renderQuarterBannerAndFooter();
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

            byId('dialogGoEval').href = `${ROUTES.inputRating}?worker_id=${encodeURIComponent(r.id)}`;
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
            const headers = ['NO', 'EMPLOYEE ID', 'STAFF NAME', `TASKS (/${MAX.task})`, `ATTENDANCE (/${MAX.att})`, `LEADER RATING (/${MAX.leader})`, 'TOTAL SCORE (%)', 'STATUS', 'REMARKS'];
            const lines = list.map((r, i) => [i + 1, r.empId || r.id, r.name, r.task.toFixed(1), r.att.toFixed(1), r.pending ? 'PENDING' : r.leader.toFixed(1), r.pending ? '' : r.total.toFixed(1), r.status, r.remark || ''].map(q).join(','));
            const blob = new Blob(['\ufeff' + [headers.map(q).join(','), ...lines].join('\r\n')], { type: 'text/csv;charset=utf-8' });
            const url = URL.createObjectURL(blob), a = document.createElement('a');
            a.href = url;
            a.download = `${DEPT}_KPI_${currentMonth || 'REPORT'}.csv`;
            document.body.appendChild(a); a.click(); a.remove();
            setTimeout(() => URL.revokeObjectURL(url), 1000);
            toast(`CSV downloaded (${list.length} ${list.length === 1 ? 'row' : 'rows'})`, 'success');
        }

        function buildSingleStaffHtml(s) {
            const w = MAX;
            const r = currentReport();
            const all = r.staff || [];
            const done = all.filter(x => x.leader !== null && x.leader !== undefined);
            const total = s.pending ? null : round1((Number(s.task) || 0) + (Number(s.att) || 0) + (Number(s.leader) || 0));
            const tier = tierObj(total);
            const fmtNum = v => v === null ? '—' : Number(v).toFixed(1);
            const pct = (val, max) => (val === null || !max) ? '—' : ((Number(val) / Number(max)) * 100).toFixed(0) + '%';
            const totalWeight = round1(w.task + w.att + w.leader);

            const deptTotals = done.map(x => round1(Number(x.task || 0) + Number(x.att || 0) + Number(x.leader || 0)));
            const deptAvg = deptTotals.length ? round1(deptTotals.reduce((a, b) => a + b, 0) / deptTotals.length) : null;
            const diff = (total !== null && deptAvg !== null) ? round1(total - deptAvg) : null;
            const diffText = diff === null ? 'N/A' : (diff >= 0 ? `+${diff.toFixed(1)}% above dept. avg` : `${diff.toFixed(1)}% below dept. avg`);

            const taskPct = w.task ? (Number(s.task || 0) / w.task) * 100 : 0;
            const attPct = w.att ? (Number(s.att || 0) / w.att) * 100 : 0;
            const aiText = s.aiSummary || (
                `Based on the evaluation data for ${esc(r.title)}, ${esc(s.name)} achieved an overall KPI score of ${total === null ? 'Pending' : total.toFixed(1) + '%'} (${esc(tier.label)}). ` +
                `Task completion stands at ${taskPct.toFixed(0)}% while attendance and discipline record stands at ${attPct.toFixed(0)}%. ` +
                (diff !== null ? `This performance is ${Math.abs(diff).toFixed(1)}% ${diff >= 0 ? 'above' : 'below'} the department average (${deptAvg.toFixed(1)}%).` : '')
            );

            const deptTitle = esc(DEPT);
            const generatedAt = fmtDateTime(new Date());
            const secHeadingStyle = 'font-size:9px; font-weight:800; text-transform:uppercase; letter-spacing:0.5px; color:#0f172a; margin:14px 0 5px; text-align:left;';

            return `
                <div class="print-page print-report print-staff-page" style="box-sizing:border-box;">
                    <header class="p-doc-header" style="align-items:center;margin-bottom:12px;padding-bottom:10px;">
                        <div class="p-brand-wrap" style="align-items:center;">
                            <img src="${esc(PRINT_LOGO_URL)}" alt="Logo" class="p-logo" style="width:56px;">
                            <div>
                                <div class="p-eyebrow">INFINITE LOOP MEDIA SDN BHD • E-KPI SYSTEM</div>
                                <h1 class="p-doc-title" style="font-size:16px;">INDIVIDUAL KPI EVALUATION REPORT</h1>
                                <p class="p-doc-sub">${deptTitle} • Period: <strong>${esc(r.title)}</strong> (${esc(r.quarter || 'Q4')})</p>
                            </div>
                        </div>
                        <div class="p-meta-box" style="padding:6px 10px;font-size:9.5px;min-width:175px;">
                            <div><span>Employee ID</span><strong>${esc(s.empId || s.id)}</strong></div>
                            <div><span>Status</span><strong>${esc(tier.label)}</strong></div>
                            <div><span>Generated On</span><strong>${esc(generatedAt)}</strong></div>
                            <div><span>Ref. Period</span><strong>${esc(r.quarter || 'Q4')}</strong></div>
                        </div>
                    </header>

                    <h3 style="${secHeadingStyle} margin-top:2px;">1. Executive Summary</h3>
                    <section style="margin-bottom:10px;padding:8px 12px;background:#f8fafc;border-left:3px solid #0f172a;font-size:9.5px;color:#334155;line-height:1.45;text-align:left;">
                        Official KPI performance report for <strong>${esc(s.name)}</strong> (${esc(s.empId || s.id)}) for the period of <strong>${esc(r.title)}</strong>.
                    </section>

                    <section class="p-kpis" style="margin-bottom:4px;">
                        <div class="p-kpi-card" style="padding:6px 10px;"><span>Task (/${w.task})</span><strong style="font-size:13px;">${fmtNum(s.task)}</strong></div>
                        <div class="p-kpi-card" style="padding:6px 10px;"><span>Attendance (/${w.att})</span><strong style="font-size:13px;">${fmtNum(s.att)}</strong></div>
                        <div class="p-kpi-card" style="padding:6px 10px;"><span>Leader (/${w.leader})</span><strong style="font-size:13px;">${fmtNum(s.leader)}</strong></div>
                        <div class="p-kpi-card" style="background:#0f172a;color:#fff;padding:6px 10px;"><span style="color:#cbd5e1;">Total KPI</span><strong style="color:#fff;font-size:13px;">${total === null ? '—' : total.toFixed(1) + '%'}</strong></div>
                    </section>

                    <h3 style="${secHeadingStyle}">2. Detailed KPI Breakdown</h3>
                    <table class="p-table" style="font-size:10.5px;margin-bottom:4px;border-collapse:collapse;">
                        <thead>
                            <tr>
                                <th class="p-center" style="width:36px;">#</th>
                                <th style="text-align:left;">Evaluation Component</th>
                                <th class="p-num" style="width:88px;">Weightage</th>
                                <th class="p-num" style="width:74px;">Score</th>
                                <th class="p-num" style="width:94px;">Achievement</th>
                                <th class="p-center" style="width:124px;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td class="p-center">1</td><td style="text-align:left;font-weight:600;">Task Completion & Delivery</td><td class="p-num">${w.task} pts</td><td class="p-num">${fmtNum(s.task)}</td><td class="p-num">${pct(s.task, w.task)}</td><td class="p-center">${taskPct >= 75 ? 'ON TARGET' : 'NEEDS FOCUS'}</td></tr>
                            <tr><td class="p-center">2</td><td style="text-align:left;font-weight:600;">Attendance & Discipline</td><td class="p-num">${w.att} pts</td><td class="p-num">${fmtNum(s.att)}</td><td class="p-num">${pct(s.att, w.att)}</td><td class="p-center">${attPct >= 80 ? 'EXCELLENT' : 'MONITOR'}</td></tr>
                            <tr><td class="p-center">3</td><td style="text-align:left;font-weight:600;">Leader Qualitative Evaluation</td><td class="p-num">${w.leader} pts</td><td class="p-num">${fmtNum(s.leader)}</td><td class="p-num">${pct(s.leader, w.leader)}</td><td class="p-center">${s.leader === null ? 'PENDING' : 'COMPLETED'}</td></tr>
                            <tr style="background:#f1f5f9;">
                                <td colspan="2" style="text-align:left;font-weight:700;">OVERALL KPI SCORE (${deptTitle} Avg: ${deptAvg === null ? '—' : deptAvg.toFixed(1) + '%'})</td>
                                <td class="p-num" style="font-weight:600;">${totalWeight} pts</td>
                                <td class="p-num" style="font-weight:700;">${total === null ? '—' : total.toFixed(1)}</td>
                                <td class="p-num" style="font-weight:700;">${total === null ? '—' : total.toFixed(1) + '%'}</td>
                                <td class="p-center"><span class="p-badge p-${esc(tier.key)}">${esc(tier.label)}</span></td>
                            </tr>
                        </tbody>
                    </table>

                    <h3 style="${secHeadingStyle}">3. Leader Justification & Remarks</h3>
                    <div style="border:1px solid #cbd5e1;border-left:3px solid #2563eb;background:#fff;padding:8px 12px;border-radius:4px;font-size:9.5px;color:#1e293b;text-align:left;line-height:1.5;min-height:28px;">
                        ${esc(s.remark || 'No additional remarks were recorded by the Team Leader for this period.')}
                    </div>

                    <h3 style="${secHeadingStyle}">4. Automated Performance Insights</h3>
                    <div style="border:1px solid #cbd5e1;background:#f8fafc;padding:8px 12px;border-radius:4px;font-size:9.5px;color:#334155;text-align:left;margin-bottom:12px;line-height:1.5;">
                        <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:9px;color:#475569;">
                            <strong>Comparison vs Department Average:</strong>
                            <strong style="color:#0f172a;">${esc(diffText)}</strong>
                        </div>
                        <p style="margin:0;text-align:justify;">${aiText}</p>
                    </div>

                    <div style="margin-top:10px;padding-top:8px;page-break-inside:avoid;">
                        <div class="p-sig-grid" style="margin-top:0;gap:36px;">
                            <div class="p-sig-box"><div class="p-sig-title" style="margin-bottom:32px;">Acknowledged By (Staff):</div><div class="p-sig-line"><strong>${esc(s.name)}</strong><span>${esc(s.empId || s.id)} • Date: ________________</span></div></div>
                            <div class="p-sig-box"><div class="p-sig-title" style="margin-bottom:32px;">Evaluated By (Team Leader):</div><div class="p-sig-line"><strong>${esc(r.submittedBy || SEED_PAYLOAD.leaderName || 'Team Leader')}</strong><span>${deptTitle} • Date: ________________</span></div></div>
                        </div>
                        <footer class="p-doc-footer" style="margin-top:14px;padding-top:6px;">
                            <div><strong>Report Period:</strong> ${esc(r.title)} (${esc(r.quarter || 'Q4')}) • Confidential HR Record</div>
                            <div>System Generated Individual Report</div>
                        </footer>
                    </div>
                </div>
            `;
        }

        let isPrinting = false;
        async function printStaffList(staffArray, triggerBtn = null) {
            if (isPrinting) return;
            const sheet = byId('printSheet');
            if (!sheet || !staffArray.length) {
                toast('Tiada rekod pekerja untuk dicetak.', 'error');
                return;
            }
            isPrinting = true;
            const originalTitle = document.title;
            const originalBtnHtml = triggerBtn ? triggerBtn.innerHTML : null;
            if (triggerBtn) {
                triggerBtn.disabled = true;
                triggerBtn.classList.add('loading');
                triggerBtn.innerHTML = `${icon('loader', 'btn-spinner')}<span>GENERATING AI...</span>`;
            }
            try {
                const r = currentReport();
                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const done = (r.staff || []).filter(x => x.leader !== null && x.leader !== undefined);
                const deptTotals = done.map(x => round1(Number(x.task || 0) + Number(x.att || 0) + Number(x.leader || 0)));
                const deptAvg = deptTotals.length ? round1(deptTotals.reduce((a, b) => a + b, 0) / deptTotals.length) : null;

                await Promise.all(staffArray.map(async (s) => {
                    if (s.aiSummary) return;
                    const controller = new AbortController();
                    const timer = setTimeout(() => controller.abort(), 8000);
                    try {
                        const res = await fetch(ROUTES.aiInsight, {
                            method: 'POST',
                            credentials: 'same-origin',
                            signal: controller.signal,
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                            body: JSON.stringify({
                                staff: { name: s.name, empId: s.empId || s.id, task: s.task, att: s.att, leader: s.leader, total: s.total, tier: tierObj(s.total).label, remark: s.remark || '' },
                                context: { periodTitle: r.title, deptName: DEPT, deptAvg, weights: { tasks: MAX.task, attendance: MAX.att, leader: MAX.leader } }
                            })
                        });
                        if (res.ok) {
                            const data = await res.json();
                            if (data.success && data.summary) s.aiSummary = data.summary;
                        }
                    } catch (e) {} finally { clearTimeout(timer); }
                }));

                document.title = staffArray.length === 1
                    ? `KPI Report - ${staffArray[0].name} - ${r.title}`
                    : `All Staff KPI Reports - ${DEPT} - ${r.title}`;
                sheet.innerHTML = staffArray.map(buildSingleStaffHtml).join('');
                window.addEventListener('afterprint', () => { sheet.innerHTML = ''; document.title = originalTitle; }, { once: true });
                window.print();
            } finally {
                isPrinting = false;
                if (triggerBtn && originalBtnHtml !== null) {
                    triggerBtn.disabled = false;
                    triggerBtn.classList.remove('loading');
                    triggerBtn.innerHTML = originalBtnHtml;
                }
            }
        }

        function confirmHrSubmission(r) {
            const dlg = byId('hrConfirmDialog');
            const done = (r.staff || []).filter(s => s.leader !== null && s.leader !== undefined);
            const avg = done.length ? round1(done.reduce((a, s) => a + Number(s.task || 0) + Number(s.att || 0) + Number(s.leader || 0), 0) / done.length) : 0;
            const gold = done.filter(s => (Number(s.task || 0) + Number(s.att || 0) + Number(s.leader || 0)) >= dbThresholds.gold).length;

            if (byId('hrConfirmDesc')) byId('hrConfirmDesc').textContent = `Please verify the summary below before submitting ${r.title} (${r.quarter}) to Human Resources:`;
            if (byId('hrConfirmGrid')) {
                byId('hrConfirmGrid').innerHTML = `
                    <div class="confirm-summary-cell"><span>Department</span><strong>${esc(DEPT)}</strong></div>
                    <div class="confirm-summary-cell"><span>Reporting Period</span><strong>${esc(r.title)} (${esc(r.quarter)})</strong></div>
                    <div class="confirm-summary-cell"><span>Department Avg KPI</span><strong>${avg.toFixed(1)}%</strong></div>
                    <div class="confirm-summary-cell"><span>Evaluated Staff</span><strong>${done.length} / ${(r.staff || []).length} (${gold} Gold)</strong></div>
                `;
            }
            if (!dlg || typeof dlg.showModal !== 'function') return Promise.resolve(window.confirm(`Submit ${r.title} (${avg.toFixed(1)}%) to HR?`));
            return new Promise(resolve => {
                dlg.returnValue = '';
                dlg.addEventListener('close', () => resolve(dlg.returnValue === 'confirm'), { once: true });
                dlg.showModal();
            });
        }

        async function submitToHr() {
            const r = currentReport();
            const lockStatus = (r.lockStatus || 'OPEN').toUpperCase();
            if (r.submittedAt && lockStatus !== 'UNLOCKED') return;
            if ((r.staff || []).some(s => s.leader === null || s.leader === undefined)) return;
            const ok = await confirmHrSubmission(r);
            if (!ok) return;

            const btn = byId('btnSubmitHr');
            btn.classList.add('loading'); btn.disabled = true;
            try {
                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const res = await fetch(ROUTES.submit, {
                    method: 'POST', credentials: 'same-origin',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ month: currentMonth })
                });
                const resData = await res.json();
                if (!res.ok || !resData.success) throw new Error(resData.message || 'Failed to submit report.');
                r.submittedAt = resData.submittedAt || new Date().toISOString();
                r.submittedBy = resData.submittedBy || SEED_PAYLOAD.leaderName || 'Team Leader';
                r.lockStatus = resData.lockStatus || 'LOCKED';
                toast(`Report (${r.title}) submitted to HR and locked.`, 'success');
            } catch (err) {
                toast(err.message || 'Could not submit the report.', 'error');
            } finally {
                btn.classList.remove('loading');
                renderQuarterBannerAndFooter();
            }
        }

        let lastSync = Date.now(), syncState = 'ok';
        function relTime(ts) { const s = Math.round((Date.now() - ts) / 1000); if (s < 45) return 'just now'; const m = Math.round(s / 60); return m < 60 ? `${m} min ago` : `${Math.round(m / 60)} h ago`; }
        function renderSync() {
            const box = byId('syncStatus'), text = byId('syncText'), btn = byId('syncBtn');
            if (!box || !text) return;
            box.classList.toggle('loading', syncState === 'loading');
            box.classList.toggle('error', syncState === 'error');
            text.textContent = syncState === 'loading' ? 'Syncing...' : syncState === 'error' ? 'Sync failed' : `Synced ${relTime(lastSync)}`;
            if (btn) btn.setAttribute('aria-label', syncState === 'error' ? 'Retry sync' : 'Refresh data');
        }

        async function syncTeamStatus() {
            if (syncState === 'loading') return;
            syncState = 'loading'; renderSync();
            try {
                const res = await fetch(ROUTES.data, { credentials: 'same-origin', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                if (!res.ok) throw new Error('HTTP ' + res.status);
                const payload = await res.json();
                SEED_PAYLOAD = payload;
                reportsMap = payload.months || reportsMap;
                if (payload.thresholds) dbThresholds = payload.thresholds;
                if (payload.weights) {
                    MAX = { task: Number(payload.weights.tasks ?? 40), att: Number(payload.weights.attendance ?? 20), leader: Number(payload.weights.leader ?? 40) };
                }
                animateRows = true;
                renderAll();
                lastSync = Date.now(); syncState = 'ok';
                toast('Team status & reports synced.', 'success');
            } catch (err) {
                syncState = 'error';
                toast('Sync failed. Please try again.', 'error');
            } finally { renderSync(); }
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
                syncBtn.addEventListener('click', () => {
                    const box = byId('syncStatus'), text = byId('syncText');
                    if (box) box.classList.add('loading');
                    if (text) text.textContent = 'Syncing...';
                    window.location.reload();
                });
            }
            setInterval(renderSync, 30000);

            byId('monthSelect')?.addEventListener('change', e => {
                currentMonth = e.target.value;
                animateRows = true;
                renderAll();
            });

            const search = byId('searchInput');
            if (search) {
                search.addEventListener('input', () => setSearch(search.value.trim()));
                search.addEventListener('keydown', e => { if (e.key === 'Escape' && search.value) { e.stopPropagation(); setSearch(''); } });
            }
            byId('searchClear')?.addEventListener('click', () => { setSearch(''); search.focus(); });

            document.addEventListener('keydown', e => {
                if (e.key === '/' && !/^(INPUT|TEXTAREA|SELECT)$/.test(document.activeElement.tagName) && !byId('detailDialog').open) {
                    e.preventDefault(); search?.focus();
                }
            });

            document.querySelectorAll('.pill-btn').forEach(b => b.addEventListener('click', () => {
                currentFilter = b.dataset.filter; animateRows = true; renderTable();
            }));
            byId('cardPending')?.addEventListener('click', () => {
                currentFilter = 'pending'; animateRows = true; renderTable();
                byId('breakdownTable').scrollIntoView({ behavior: prefersReduced ? 'auto' : 'smooth', block: 'center' });
            });
            byId('cardTop')?.addEventListener('click', () => { const t = derived().top; if (t) openDetailModal(t.id); });

            document.querySelectorAll('.sort-btn').forEach(b => b.addEventListener('click', () => {
                const k = b.dataset.sort;
                if (sort.key !== k) sort = { key: k, asc: true };
                else if (sort.asc) sort.asc = false;
                else sort = { key: null, asc: true };
                animateRows = true; renderTable();
            }));

            byId('breakdownTbody')?.addEventListener('click', e => {
                const row = e.target.closest('tr[data-id]');
                if (row) openDetailModal(row.dataset.id);
            });

            byId('btnExportCSV')?.addEventListener('click', exportToCSV);
            byId('btnPrintAllStaff')?.addEventListener('click', e => printStaffList(visibleRows(), e.currentTarget));
            byId('btnSubmitHr')?.addEventListener('click', submitToHr);

            byId('btnRequestUnlock')?.addEventListener('click', () => {
                byId('unlockReasonInput').value = '';
                byId('unlockRequestDialog')?.showModal();
            });
            byId('btnCancelUnlockReq')?.addEventListener('click', () => byId('unlockRequestDialog')?.close());
            byId('unlockRequestForm')?.addEventListener('submit', async e => {
                e.preventDefault();
                const reason = (byId('unlockReasonInput')?.value || '').trim();
                if (reason.length < 10) { toast('Sila masukkan sebab sekurang-kurangnya 10 aksara.', 'error'); return; }
                const btn = byId('btnSendUnlockReq'); btn.disabled = true;
                try {
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                    const res = await fetch(ROUTES.unlockRequest, {
                        method: 'POST', credentials: 'same-origin',
                        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                        body: JSON.stringify({ month: currentMonth, reason })
                    });
                    const data = await res.json();
                    if (!res.ok || !data.success) throw new Error(data.message || 'Gagal menghantar permohonan.');
                    currentReport().lockStatus = 'REQUESTED';
                    currentReport().unlockReason = reason;
                    byId('unlockRequestDialog')?.close();
                    renderQuarterBannerAndFooter();
                    toast(data.message || 'Permohonan buka kunci telah dihantar kepada HR.', 'success');
                } catch (err) {
                    toast(err.message || 'Gagal menghantar permohonan.', 'error');
                } finally { btn.disabled = false; }
            });

            const dlg = byId('detailDialog');
            byId('dialogCloseX')?.addEventListener('click', () => dlg.close());
            byId('dialogCloseBtn')?.addEventListener('click', () => dlg.close());
            byId('dlgPrintSingle')?.addEventListener('click', e => {
                const s = derived().rows.find(x => String(x.id) === String(dialogId));
                if (s) printStaffList([s], e.currentTarget);
            });
            dlg?.addEventListener('click', e => { if (e.target === dlg) dlg.close(); });
            byId('dlgPrev')?.addEventListener('click', () => stepDialog(-1));
            byId('dlgNext')?.addEventListener('click', () => stepDialog(1));
            dlg?.addEventListener('keydown', e => { if (e.key === 'ArrowLeft') stepDialog(-1); if (e.key === 'ArrowRight') stepDialog(1); });

            renderAll();
            renderSync();
        }

        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
        else init();
    })();
    </script>
@endpush