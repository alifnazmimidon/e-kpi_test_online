@extends('layouts.app')

@section('title', 'Reports - E-KPI System')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/hr/report.css') }}">
@endpush

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/hr/report.css') }}">
    <style>
        /* Sembunyikan printSheet masa paparan skrin biasa */
        #printSheet { display: none; }

        /* Gaya asas dokumen cetak (ikut template Leader) */
        .print-page {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            background: #ffffff;
            color: #0f172a;
            width: 100%;
            min-height: auto;
            display: flex;
            flex-direction: column;
            box-sizing: border-box;
        }
        .p-doc-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 10px;
            margin-bottom: 12px;
            gap: 14px;
        }
        .p-brand-wrap { display: flex; align-items: center; gap: 12px; }
        .p-logo { width: 50px; height: auto; object-fit: contain; }
        .p-eyebrow { font-size: 9.5px; font-weight: 700; letter-spacing: 0.5px; color: #475569; text-transform: uppercase; }
        .p-doc-title { font-size: 15px; font-weight: 700; color: #0f172a; margin: 2px 0; }
        .p-doc-sub { font-size: 11px; color: #475569; margin: 0; }
        .p-meta-box {
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            border-radius: 5px;
            padding: 7px 10px;
            font-size: 10.5px;
            min-width: 190px;
            display: flex;
            flex-direction: column;
            gap: 3px;
        }
        .p-meta-box div { display: flex; justify-content: space-between; gap: 12px; }
        .p-meta-box span { color: #64748b; }
        .p-meta-box strong { color: #0f172a; font-weight: 700; }

        .p-kpis {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 8px;
            margin-bottom: 12px;
        }
        .p-kpi-card {
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            padding: 7px 10px;
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .p-kpi-card span { font-size: 9px; font-weight: 700; text-transform: uppercase; color: #64748b; }
        .p-kpi-card strong { font-size: 13px; font-weight: 700; color: #0f172a; }
        .p-kpi-card.dark { background: #0f172a !important; border-color: #0f172a !important; }
        .p-kpi-card.dark span { color: #cbd5e1 !important; }
        .p-kpi-card.dark strong { color: #ffffff !important; }

        .p-sec-heading {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            color: #0f172a;
            margin: 12px 0 6px;
        }
        .p-summary-note {
            padding: 8px 11px;
            background: #f8fafc;
            border-left: 3px solid #0f172a;
            font-size: 11px;
            color: #334155;
            line-height: 1.45;
            margin-bottom: 10px;
        }

        .p-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            margin-bottom: 12px;
            table-layout: fixed;
        }
        .p-table th, .p-table td {
            padding: 6px 6px;
            vertical-align: middle;
            line-height: 1.3;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .p-table th {
            background: #0f172a !important;
            color: #ffffff !important;
            font-weight: 700;
            font-size: 10px;
            letter-spacing: 0.2px;
            white-space: nowrap;
            border-color: #0f172a;
        }
        .p-table tbody tr:nth-child(even) {
            background: #f8fafc !important;
        }
        .p-table td {
            border-left: none;
            border-right: none;
            border-bottom: 1px solid #e2e8f0;
        }
        .p-table td.col-dept {
            font-weight: 700;
            color: #0f172a;
            text-align: left;
            white-space: nowrap;
        }
        .p-table td.col-nowrap {
            text-align: center;
            white-space: normal;
        }
        .trend-up { color: #16a34a !important; font-weight: 700; }
        .trend-down { color: #dc2626 !important; font-weight: 700; }
        .trend-flat { color: #64748b !important; font-weight: 600; }

        .p-ai-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-top: 6px;
        }
        .p-ai-card {
            border: 1px solid #e2e8f0;
            border-left: 3px solid #0f172a;
            background: #f8fafc;
            border-radius: 4px;
            padding: 8px 10px;
            font-size: 10.5px;
            line-height: 1.35;
            color: #334155;
            break-inside: avoid;
        }
        .p-ai-card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3px;
            gap: 6px;
        }
        .p-ai-card-top strong {
            font-size: 11px;
            color: #0f172a;
            font-weight: 700;
        }
        .p-ai-meta {
            font-size: 10.5px;
            color: #334155;
            margin-bottom: 2px;
        }
        .p-ai-action {
            font-size: 10px;
            color: #475569;
            margin: 0;
        }

        .p-badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 999px;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.2px;
        }
        .p-badge.ok   { background: #dcfce7 !important; color: #166534 !important; }
        .p-badge.info { background: #dbeafe !important; color: #1d4ed8 !important; }
        .p-badge.warn { background: #fef3c7 !important; color: #92400e !important; }
        .p-badge.bad  { background: #ffe4e6 !important; color: #9f1239 !important; }

        .p-sig-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 36px;
            margin-top: 28px;
            page-break-inside: avoid;
        }
        .p-sig-title {
            font-size: 10px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 44px;
        }
        .p-sig-line {
            border-top: 1px solid #0f172a;
            padding-top: 5px;
            display: flex;
            flex-direction: column;
            gap: 2px;
            font-size: 10px;
        }
        .p-sig-line span {
            font-size: 9px;
            color: #64748b;
        }

        .p-doc-footer {
            margin-top: auto;
            padding-top: 8px;
            border-top: 1px solid #cbd5e1;
            display: flex;
            justify-content: space-between;
            font-size: 9.5px;
            color: #64748b;
        }

        /* ============================================================
           FIX PDF PRINT: A4 PORTRAIT + 1 PAGE + NO OVERLAP
           ============================================================ */
        @page {
        size: A4 portrait;
        margin: 6mm;
    }
    @media print {
        :root, html, body {
            color-scheme: light only !important;
            background: #ffffff !important;
            color: #0f172a !important;
            margin: 0 !important;
            padding: 0 !important;
            height: auto !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        body > *:not(#printSheet) {
            display: none !important;
        }
        #printSheet {
            display: block !important;
            position: static !important;
            width: 100% !important;
            background: #ffffff !important;
        }
        #printSheet .print-page {
            display: block !important;
            width: 100% !important;
            min-height: 0 !important;
            height: auto !important;
            margin: 0 !important;
            padding: 0 !important;
            font-size: 9px !important;
            line-height: 1.25 !important;
            page-break-after: always !important;
            break-after: page !important;
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }
        #printSheet .print-page:last-child {
            page-break-after: auto !important;
            break-after: auto !important;
        }

        /* Header & KPI lebih padat */
        #printSheet .p-doc-header {
            margin-bottom: 6px !important;
            padding-bottom: 5px !important;
            border-bottom-color: #0f172a !important;
        }
        #printSheet .p-logo { width: 42px !important; }
        #printSheet .p-doc-title { font-size: 13px !important; color: #0f172a !important; }
        #printSheet .p-doc-sub { font-size: 9px !important; }
        #printSheet .p-meta-box {
            padding: 4px 8px !important;
            font-size: 8.5px !important;
            min-width: 145px !important;
        }
        #printSheet .p-sec-heading {
            font-size: 9px !important;
            margin: 7px 0 3px !important;
            color: #0f172a !important;
        }
        #printSheet .p-summary-note {
            padding: 5px 8px !important;
            font-size: 8.5px !important;
            margin-bottom: 6px !important;
            border-left-color: #0f172a !important;
            color: #334155 !important;
        }
        #printSheet .p-kpis {
            gap: 5px !important;
            margin-bottom: 6px !important;
        }
        #printSheet .p-kpi-card {
            padding: 4px 7px !important;
        }
        #printSheet .p-kpi-card span { font-size: 7.5px !important; }
        #printSheet .p-kpi-card strong { font-size: 11px !important; }

        /* Jadual tidak terpotong di skrin kecil / Safari iOS */
        #printSheet .p-table {
            width: 100% !important;
            table-layout: fixed !important;
            font-size: 8.2px !important;
            margin-bottom: 6px !important;
        }
        #printSheet .p-table thead { display: table-header-group; }
        #printSheet .p-table tr { break-inside: avoid; page-break-inside: avoid; }
        #printSheet .p-table th,
        #printSheet .p-table td {
            padding: 4px 4px !important;
            white-space: normal !important;
            word-wrap: break-word !important;
            overflow-wrap: break-word !important;
        }
        #printSheet .p-table th { font-size: 7.8px !important; }
        #printSheet .p-badge { font-size: 7.2px !important; padding: 1px 5px !important; }

        /* Kad AI Overview & HR Notes supaya muat 1 page */
        #printSheet .p-ai-grid {
            gap: 5px !important;
            margin-top: 3px !important;
        }
        #printSheet .p-ai-card {
            padding: 5px 7px !important;
            font-size: 8px !important;
            line-height: 1.25 !important;
            min-height: 0 !important;
        }
        #printSheet .p-ai-card-top strong { font-size: 8.5px !important; }
        #printSheet .p-ai-meta { font-size: 8px !important; }
        #printSheet .p-ai-action { font-size: 7.5px !important; }

        /* Ruangan Tandatangan */
        #printSheet .p-sig-grid {
            margin-top: 14px !important;
            gap: 24px !important;
        }
        #printSheet .p-sig-title {
            font-size: 8.5px !important;
            margin-bottom: 24px !important;
            color: #0f172a !important;
        }
        #printSheet .p-sig-line strong { font-size: 8.5px !important; color: #0f172a !important; }
        #printSheet .p-sig-line span { font-size: 7.5px !important; }
    }
    </style>
@endpush

@push('svg_symbols')
    <symbol id="i-file" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></symbol>
    <symbol id="i-download" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m7 10 5 5 5-5M12 15V3"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></symbol>
    <symbol id="i-zap" viewBox="0 0 24 24"><path d="M13 2 3 14h9l-1 8 10-12h-9z"/></symbol>
    <symbol id="i-loader" viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-6.2-8.6"/></symbol>
    <symbol id="i-folder" viewBox="0 0 24 24"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></symbol>
    <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></symbol>
    <symbol id="i-eye" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></symbol>
    <symbol id="i-trash" viewBox="0 0 24 24"><path d="M3 6h18M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></symbol>
    <symbol id="i-x" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
    <symbol id="i-stop" viewBox="0 0 24 24"><rect x="6" y="6" width="12" height="12" rx="2"/></symbol>
    <symbol id="i-reset" viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></symbol>
    <symbol id="i-alert-circle" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></symbol>
    <symbol id="i-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></symbol>
    <symbol id="i-inbox" viewBox="0 0 24 24"><path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.5 5.1 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.5-6.9A2 2 0 0 0 16.7 4H7.3a2 2 0 0 0-1.8 1.1z"/></symbol>
@endpush

@section('content')
    <main class="report-main-container" id="main">

        @include('partials.top-section', [
    'eyebrow'  => 'HR Analytics & Exports',
    'title'    => 'Reports Generation Center',
    'subtitle' => 'Generate, preview, and download official PDF, CSV, and XLSX performance reports from live records.',
    ])
        <!-- METRIC SUMMARY STRIP -->
        <section class="report-stats-grid" aria-label="Report statistics">
            <div class="report-stat-card reveal" style="--i:2">
                <div class="stat-icon-wrapper blue"><svg class="icon" aria-hidden="true"><use href="#i-file"/></svg></div>
                <div class="stat-info">
                    <span class="stat-label">Total Reports Generated</span>
                    <strong class="stat-number" id="totalReportCount">{{ $totalGenerated ?? 0 }}</strong>
                </div>
            </div>
            <div class="report-stat-card reveal" style="--i:3">
                <div class="stat-icon-wrapper green"><svg class="icon" aria-hidden="true"><use href="#i-download"/></svg></div>
                <div class="stat-info">
                    <span class="stat-label">Archive Storage Used</span>
                    <strong class="stat-number" id="storageUsed">0 KB</strong>
                </div>
            </div>
            <div class="report-stat-card reveal" style="--i:4">
                <div class="stat-icon-wrapper red"><svg class="icon" aria-hidden="true"><use href="#i-clock"/></svg></div>
                <div class="stat-info">
                    <span class="stat-label">Last Generated</span>
                    <strong class="stat-number" id="lastGeneratedTime">-</strong>
                </div>
            </div>
        </section>

        <!-- MAIN REPORT GENERATOR PANEL -->
        <div class="report-card reveal" style="--i:5">

            <div class="report-card-header">
                <div class="title-with-icon">
                    <h2>REPORTS GENERATION CENTER</h2>
                </div>
                <div class="format-group">
                    <label for="exportFormat">FORMAT :</label>
                    <select id="exportFormat" class="select-pill">
                        <option value="pdf">PDF (Printable Document)</option>
                        <option value="csv">CSV (Raw Data Sheet)</option>
                        <option value="xlsx">XLSX (Formatted Spreadsheet)</option>
                    </select>
                </div>
            </div>

            <div class="filter-bar">
                <span class="filter-label">FILTER BAR :</span>

                <div class="filter-item">
                    <label for="reportType">REPORT TYPE :</label>
                    <select id="reportType" class="select-pill">
                        <option value="dept_summary">Quarterly Department Performance Summary</option>
                        <option value="individual_audit">Employee Individual KPI Evaluation Audit</option>
                        <option value="attendance_impact">Emergency Leave & Attendance Impact</option>
                        <option value="workload_health">At-Risk & Workload Health Analysis</option>
                    </select>
                </div>

                <div class="filter-item">
                    <label for="quarterSelect">QUARTER :</label>
                    <select id="quarterSelect" class="select-pill">
                        @php
                            $currentYear = now()->year;
                            $years = [$currentYear, $currentYear - 1];
                        @endphp
                        @foreach($years as $yr)
                            @for($q = 4; $q >= 1; $q--)
                                <option value="Q{{ $q }}-{{ $yr }}" @selected($yr === $currentYear && $q === now()->quarter)>
                                    Q{{ $q }} {{ $yr }}
                                </option>
                            @endfor
                        @endforeach
                    </select>
                </div>

                <div class="filter-item">
                    <label for="departmentSelect">DEPARTMENT :</label>
                    <select id="departmentSelect" class="select-pill">
                    <option value="ALL">ALL DEPARTMENTS</option>
                    <option value="WEBTECH">WebTech</option>
                    <option value="PRODUCTION TEAM">Production Team</option>
                    <option value="CREATIVE MEDIA">Creative Media</option>
                    <option value="MARKETING">Marketing</option>
                    <option value="BUSINESS DEVELOPMENT">Business Development</option>
                    <option value="MANAGEMENT">Management</option>
                </select>
                </div>

                <button type="button" class="reset-filters" id="resetFilters"><svg class="icon" aria-hidden="true"><use href="#i-reset"/></svg>Reset</button>
            </div>

            <div class="live-preview-chip" id="previewChip">
                <span class="chip-dot" aria-hidden="true"></span>
                <span class="chip-text" id="livePreviewSummary" aria-live="polite"></span>
            </div>

            <!-- GENERATE ACTION BOX -->
            <div class="generate-box-wrapper">
                <div class="generate-box" id="generateBox">
                    <div class="report-icon-bg" id="reportIconBg"><svg class="icon" aria-hidden="true"><use href="#i-file"/></svg></div>

                    <div class="generate-actions">
                        <button type="button" class="btn-generate" id="btnGenerate">
                            <svg class="icon btn-icon" aria-hidden="true"><use href="#i-zap"/></svg>
                            <svg class="icon btn-spinner" aria-hidden="true"><use href="#i-loader"/></svg>
                            <span id="btnGenerateLabel">GENERATE NEW REPORT</span>
                        </button>
                        <button type="button" class="btn-cancel" id="btnCancel" hidden>
                            <svg class="icon fill" aria-hidden="true"><use href="#i-stop"/></svg>Cancel
                        </button>
                    </div>

                    <div id="progressWrap" hidden style="width:100%;display:flex;flex-direction:column;align-items:center;gap:6px">
                        <div class="progress-bar-container" role="progressbar" aria-label="Report generation progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="progressTrack">
                            <div class="progress-bar-fill" id="progressBarFill"></div>
                        </div>
                        <span class="progress-pct" id="progressPct">0%</span>
                    </div>

                    <p id="reportStatus" class="report-status-msg" role="status" aria-live="polite">Click above to fetch database records and build your file.</p>
                </div>
            </div>

            <!-- ARCHIVE -->
            <div class="archive-section">
                <div class="archive-header-row">
                    <div class="archive-title">
                        <svg class="icon" aria-hidden="true"><use href="#i-folder"/></svg>
                        <h3 style="font:inherit;letter-spacing:inherit">RECENTLY GENERATED REPORTS (SAVED ARCHIVE)</h3>
                    </div>

                    <div class="archive-tools">
                        <div class="archive-search-box">
                            <svg class="icon" aria-hidden="true"><use href="#i-search"/></svg>
                            <input type="search" id="archiveSearchInput" placeholder="Filter saved reports..." aria-label="Filter saved reports" autocomplete="off">
                            <button type="button" class="search-clear" id="searchClear" aria-label="Clear search" hidden><svg class="icon" aria-hidden="true"><use href="#i-x"/></svg></button>
                        </div>
                        <div class="filter-group" role="group" aria-label="Filter by file format">
                            <button type="button" class="filter-btn" data-format="all" aria-pressed="true">All <span id="cntAll">0</span></button>
                            <button type="button" class="filter-btn" data-format="PDF" aria-pressed="false">PDF <span id="cntPdf">0</span></button>
                            <button type="button" class="filter-btn" data-format="CSV" aria-pressed="false">CSV <span id="cntCsv">0</span></button>
                            <button type="button" class="filter-btn" data-format="XLSX" aria-pressed="false">XLSX <span id="cntXlsx">0</span></button>
                        </div>
                        <select id="archiveSort" class="select-pill" aria-label="Sort saved reports">
                            <option value="new">Newest first</option>
                            <option value="old">Oldest first</option>
                            <option value="name">Name (A-Z)</option>
                            <option value="size">Largest first</option>
                        </select>
                    </div>
                </div>

                <div class="archive-meta" id="archiveMeta" aria-live="polite"></div>
                <div class="archive-grid" id="archiveGrid"></div>
            </div>

        </div>
    </main>
    <div id="printSheet" aria-hidden="true"></div>
@endsection

@push('modals')
    <!-- PREVIEW DIALOG -->
    <dialog class="preview-dialog" id="previewDialog" aria-labelledby="modalReportTitle">
        <div class="modal-header">
            <div class="modal-title-group">
                <svg class="icon" aria-hidden="true"><use href="#i-eye"/></svg>
                <h3 id="modalReportTitle">Report File Preview</h3>
            </div>
            <button type="button" class="modal-close-btn" id="modalCloseX" aria-label="Close preview"><svg class="icon" aria-hidden="true"><use href="#i-x"/></svg></button>
        </div>
        <div class="modal-body" id="modalReportContent"></div>
        <div class="modal-footer">
            <button type="button" class="btn-modal-secondary" id="modalCloseBtn">Close Preview</button>
            <button type="button" class="btn-modal-primary" id="modalDownloadBtn"><svg class="icon" aria-hidden="true"><use href="#i-download"/></svg>Download File</button>
        </div>
    </dialog>
@endpush

@push('scripts')
@include('partials.report-print-templates')
    <!-- LARAVEL SEED DATA -->
    <script type="application/json" id="laravelReportSeed">
        <?php echo json_encode([
            'archives'        => $archives ?? [],
            'totalGenerated'  => $totalGenerated ?? 0,
            'storageBytes'    => $storageBytes ?? 0,
            'lastGeneratedAt' => $lastGeneratedAt ?? null,
        ], JSON_HEX_TAG); ?>
    </script>

    <script>
    const REPORT_ROUTES = {
        generate: @json(route('hr.report.generate')),
        deleteTemplate: @json(route('hr.report.delete', ['id' => '__ID__'])),
    };
    const PRINT_LOGO_URL = @json(asset('assets/ILMgroups-logo-4.png'));
    const $ = id => document.getElementById(id);
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const icon = (name, cls = '') => `<svg class="icon ${cls}" aria-hidden="true"><use href="#i-${name}"/></svg>`;
    const esc = s => {
        const d = document.createElement('div');
        d.textContent = String(s ?? '');
        return d.innerHTML;
    };
    const pad = n => String(n).padStart(2, '0');
    const fmtDate = d => `${pad(d.getDate())}/${pad(d.getMonth() + 1)}/${d.getFullYear()}`;
    const fmtBytes = b => b <= 0 ? '0 KB' : (b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB');

    function sleep(ms, signal) {
        return new Promise((resolve, reject) => {
            if (signal && signal.aborted) return reject(new DOMException('Aborted', 'AbortError'));
            const t = setTimeout(resolve, prefersReduced ? 0 : ms);
            if (signal) signal.addEventListener('abort', () => { clearTimeout(t); reject(new DOMException('Aborted', 'AbortError')); }, { once: true });
        });
    }

    function animateNumber(el, to, fmt) {
        if (!el) return;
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

    function showToast(message, type = 'info', { action = null, duration = 3500 } = {}) {
        const el = document.createElement('div');
        el.className = 'toast ' + type;
        const ic = type === 'success' ? 'check' : type === 'error' ? 'alert-circle' : 'info';
        el.innerHTML = `${icon(ic)}<span>${esc(message)}</span>
            ${action ? `<button type="button" class="toast-action">${esc(action.label)}</button>` : ''}
            <button type="button" class="toast-close" aria-label="Dismiss notification">${icon('x')}</button>`;
        const close = () => { el.classList.add('out'); setTimeout(() => el.remove(), prefersReduced ? 0 : 220); };
        el.querySelector('.toast-close').addEventListener('click', close);
        if (action) el.querySelector('.toast-action').addEventListener('click', () => { action.onClick(); close(); });
        $('toastRegion').appendChild(el);
        setTimeout(close, duration);
    }

    let seed = { archives: [], totalGenerated: 0, storageBytes: 0, lastGeneratedAt: null };
    try {
        const raw = $('laravelReportSeed')?.textContent?.trim();
        if (raw) seed = JSON.parse(raw);
    } catch (e) {
        console.warn('Seed parse warning:', e);
    }

    let archives = Array.isArray(seed.archives) ? seed.archives.map(a => ({
        ...a,
        createdAt: new Date(a.createdAt)
    })) : [];
    let totalGenerated = Number(seed.totalGenerated || 0);
    let storageBytes = Number(seed.storageBytes || 0);
    let lastGeneratedAt = seed.lastGeneratedAt ? new Date(seed.lastGeneratedAt) : null;

    let isGenerating = false, genController = null;
    let search = '', formatFilter = 'all', sortKey = 'new', newId = null, animateAll = true;
    const quarterEl = document.getElementById('quarterSelect');
    const currentQuarterFallback = `Q${Math.ceil((new Date().getMonth() + 1) / 3)}-${new Date().getFullYear()}`;

    const DEFAULTS = {
    exportFormat: 'pdf',
    reportType: 'dept_summary',
    quarterSelect: currentQuarterFallback,
    departmentSelect: 'ALL'
};
    const pendingDeletes = new Map();

    function relTime(d) {
        if (!d || isNaN(d.getTime())) return '-';
        const s = Math.round((Date.now() - d.getTime()) / 1000);
        if (s < 45) return 'Just now';
        const m = Math.round(s / 60);
        if (m < 60) return `${m} min ago`;
        const now = new Date();
        const time = d.toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' });
        if (d.toDateString() === now.toDateString()) return `Today, ${time}`;
        const y = new Date(now); y.setDate(now.getDate() - 1);
        return d.toDateString() === y.toDateString() ? `Yesterday, ${time}` : fmtDate(d);
    }
    function renderStats() {
        animateNumber($('totalReportCount'), totalGenerated, v => Math.round(v));
        animateNumber($('storageUsed'), storageBytes, v => fmtBytes(v));
        $('lastGeneratedTime').textContent = relTime(lastGeneratedAt);
    }

    const optText = id => { const s = $(id); return s.options[s.selectedIndex].text; };

    function updateLivePreview() {
        const chip = $('livePreviewSummary');
        chip.textContent = `Target Payload: ${optText('reportType')} | ${optText('quarterSelect')} | ${optText('departmentSelect')} | ${$('exportFormat').value.toUpperCase()}`;
        const box = $('previewChip');
        box.classList.remove('flash'); void box.offsetWidth; box.classList.add('flash');
    }
    function resetFilters() {
        Object.entries(DEFAULTS).forEach(([id, v]) => { $(id).value = v; });
        updateLivePreview();
    }

    const STEPS = [
        { pct: 15, msg: 'Connecting to database & gathering metrics...' },
        { pct: 45, msg: 'Formatting document layout & calculating KPI weights...' },
        { pct: 75, msg: 'Finalizing file export stream...' },
        { pct: 100, msg: 'Report ready.' }
    ];

    function setProgress(pct) {
        $('progressBarFill').style.transform = `scaleX(${pct / 100})`;
        $('progressTrack').setAttribute('aria-valuenow', pct);
        $('progressPct').textContent = pct + '%';
    }
    function setStatus(html, cls) { const s = $('reportStatus'); s.innerHTML = html; s.className = 'report-status-msg ' + (cls || ''); }

    function setGenerating(on) {
        isGenerating = on;
        const btn = $('btnGenerate');
        btn.disabled = on; btn.classList.toggle('loading', on); btn.setAttribute('aria-busy', String(on));
        $('btnGenerateLabel').textContent = on ? 'GENERATING...' : 'GENERATE NEW REPORT';
        $('btnCancel').hidden = !on;
        $('progressWrap').hidden = !on;
        $('reportIconBg').classList.toggle('pulse-anim', on);
        $('generateBox').classList.toggle('busy', on);
        ['exportFormat', 'reportType', 'quarterSelect', 'departmentSelect', 'resetFilters'].forEach(id => { $(id).disabled = on; });
        if (on) setProgress(0);
    }

    async function generateReport() {
        if (isGenerating) return;

        const type = $('reportType').value, quarterKey = $('quarterSelect').value, dept = $('departmentSelect').value, fmt = $('exportFormat').value;
        const cfg = { reportType: type, quarter: quarterKey, dept, format: fmt };

        genController = new AbortController();
        setGenerating(true);

        try {
            const fetchPromise = fetch(REPORT_ROUTES.generate, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(cfg),
                signal: genController.signal
            });

            for (const step of STEPS) {
                setStatus(icon('loader') + esc(step.msg), 'processing');
                setProgress(step.pct);
                await sleep(step.pct === 100 ? 250 : 380, genController.signal);
            }

            const response = await fetchPromise;
            if (!response.ok) {
                const errText = await response.text();
                throw new Error(`HTTP ${response.status}: ${errText.slice(0, 120)}`);
            }
            const result = await response.json();

            const record = {
                ...result.record,
                createdAt: new Date(result.record.createdAt)
            };

            archives.unshift(record);
            totalGenerated = result.totalGenerated;
            storageBytes = result.storageBytes;
            lastGeneratedAt = record.createdAt;
            search = ''; $('archiveSearchInput').value = ''; $('searchClear').hidden = true;
            formatFilter = 'all'; newId = record.id; animateAll = false;
            renderArchive(); renderStats();

            setStatus(icon('check') + `Success! Report generated and added to archive. (${esc(record.title)})`, 'success');
            showToast(`Report '${record.title}' created successfully.`, 'success', { action: { label: 'Preview', onClick: () => openPreviewModal(record.id) }, duration: 5000 });
        } catch (err) {
            if (err.name === 'AbortError') {
                setStatus(icon('info') + 'Generation cancelled. Nothing was added to the archive.', '');
                showToast('Report generation cancelled.', 'info');
            } else {
                console.error('Report generation error:', err);
                setStatus(icon('alert-circle') + 'Error generating report. Please check server connection.', 'error');
                showToast('Failed to generate report file.', 'error');
            }
        } finally {
            genController = null;
            setGenerating(false);
        }
    }

    function visibleArchives() {
        const q = search.trim().toLowerCase();
        let list = archives.filter(a =>
            (formatFilter === 'all' || a.format === formatFilter) &&
            (!q || [a.title, a.typeName, a.dept, a.deptLabel, a.quarter, a.format].some(v => String(v).toLowerCase().includes(q))));
        const by = {
            new: (a, b) => b.createdAt - a.createdAt, old: (a, b) => a.createdAt - b.createdAt,
            name: (a, b) => a.title.localeCompare(b.title), size: (a, b) => b.bytes - a.bytes
        }[sortKey];
        return list.sort(by);
    }

    function renderArchive() {
        const grid = $('archiveGrid'), list = visibleArchives();
        const count = f => archives.filter(a => a.format === f).length;
        $('cntAll').textContent = archives.length; $('cntPdf').textContent = count('PDF');
        $('cntCsv').textContent = count('CSV'); $('cntXlsx').textContent = count('XLSX');
        document.querySelectorAll('[data-format]').forEach(b => b.setAttribute('aria-pressed', String(b.dataset.format === formatFilter)));
        $('archiveMeta').textContent = archives.length ? `Showing ${list.length} of ${archives.length} saved ${archives.length === 1 ? 'report' : 'reports'}` : '';

        if (!list.length) {
            grid.innerHTML = `<div class="no-archive">${icon('inbox')}<p>${archives.length ? 'No matching report files found in archive.' : 'The archive is empty. Generate a report to see it here.'}</p></div>`;
            return;
        }

        grid.innerHTML = list.map((a, i) => {
            const cls = a.format.toLowerCase() + '-badge';
            return `
                <div class="archive-card ${a.id === newId ? 'new' : animateAll ? 'enter' : ''}" style="--i:${i}" data-id="${a.id}">
                    <div class="archive-card-top">
                        <span class="format-tag ${cls}">${icon('file')}${esc(a.format)}</span>
                        <span class="archive-date">${fmtDate(a.createdAt)}</span>
                    </div>
                    <div class="archive-card-details">
                        <strong title="${esc(a.title)}">${esc(a.title)}</strong>
                        <span>${esc(a.typeName)} (${fmtBytes(a.bytes)})</span>
                    </div>
                    <div class="archive-actions">
                        <button type="button" class="btn-archive-act view-btn" data-action="preview" aria-label="Preview ${esc(a.title)}">${icon('eye')}<span>Preview</span></button>
                        <button type="button" class="btn-archive-act dl-btn icon-only" data-action="download" aria-label="Download ${esc(a.title)}" title="Download file">${icon('download')}</button>
                        <button type="button" class="btn-archive-act delete-btn icon-only" data-action="delete" aria-label="Delete ${esc(a.title)}" title="Delete archive entry">${icon('trash')}</button>
                    </div>
                </div>`;
        }).join('');
        newId = null; animateAll = false;
    }

    async function deleteArchiveItem(id) {
        const item = archives.find(a => a.id === id);
        if (!item) return;

        const deleteUrl = REPORT_ROUTES.deleteTemplate.replace('__ID__', encodeURIComponent(id));

        const timerId = setTimeout(() => {
            pendingDeletes.delete(id);

            fetch(deleteUrl, {
                method: 'DELETE',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                }
            }).catch(() => {});
        }, 6200);

        pendingDeletes.set(id, timerId);

        const card = document.querySelector(`.archive-card[data-id="${id}"]`);
        const done = () => {
            archives = archives.filter(a => a.id !== id);
            storageBytes = Math.max(0, storageBytes - item.bytes);
            renderArchive(); renderStats();
            showToast(`Removed '${item.title}'.`, 'info', {
                duration: 6000,
                action: {
                    label: 'Undo',
                    onClick: () => {
                        clearTimeout(pendingDeletes.get(id));
                        pendingDeletes.delete(id);
                        archives.push(item);
                        storageBytes += item.bytes;
                        newId = item.id;
                        renderArchive();
                        renderStats();
                    }
                }
            });
        };
        if (card && !prefersReduced) { card.classList.remove('enter', 'new'); card.classList.add('leaving'); setTimeout(done, 220); } else done();
    }

    const ST = {
        PASSED: ['ok', 'check'],
        NORMAL: ['ok', 'check'],
        APPROVED: ['ok', 'check'],
        GOOD: ['info', 'info'],
        WATCH: ['warn', 'alert-circle'],
        RISK: ['bad', 'alert-circle'],
        'AT-RISK': ['bad', 'alert-circle'],
        DEDUCTED: ['bad', 'alert-circle']
    };

    function getSnapshot(item) {
        if (item.snapshot && Array.isArray(item.snapshot.headers) && Array.isArray(item.snapshot.rows)) {
            return item.snapshot;
        }
        return { headers: ['Info'], rows: [['No database records available.']] };
    }

    function openPreviewModal(id) {
        const item = archives.find(a => a.id === id);
        if (!item) return;
        const snap = getSnapshot(item);
        $('modalReportTitle').textContent = item.title;

        const cell = (v, h) => {
            if (h === 'Status' && ST[v]) return `<span class="st ${ST[v][0]}">${icon(ST[v][1])}${esc(v)}</span>`;
            return esc(v);
        };
        $('modalReportContent').innerHTML = `
            <div class="preview-summary-box">
                <div class="preview-row"><strong>Document Type:</strong> <span>${esc(item.typeName)}</span></div>
                <div class="preview-row"><strong>Target Quarter:</strong> <span>${esc(item.quarter)}</span></div>
                <div class="preview-row"><strong>Department Filter:</strong> <span>${esc(item.deptLabel || item.dept)}</span></div>
                <div class="preview-row"><strong>Export Format:</strong> <span>${esc(item.format)}</span></div>
                <div class="preview-row"><strong>File Size:</strong> <span>${fmtBytes(item.bytes)}</span></div>
                <div class="preview-row"><strong>Generated Date:</strong> <span>${fmtDate(item.createdAt)}</span></div>
            </div>
            <div class="preview-sample-table">
                <h4>Document Data Summary Snapshot</h4>
                <div class="table-scroll"><table>
                    <thead><tr>${snap.headers.map(h => `<th scope="col">${esc(h)}</th>`).join('')}</tr></thead>
                    <tbody>${snap.rows.length ? snap.rows.map((r, i) => `<tr style="--i:${i}">${r.map((v, c) => `<td>${cell(v, snap.headers[c])}</td>`).join('')}</tr>`).join('')
                        : `<tr><td colspan="${snap.headers.length}">No records for this selection.</td></tr>`}</tbody>
                </table></div>
            </div>`;

        $('modalDownloadBtn').onclick = () => { downloadArchive(item.id); $('previewDialog').close(); };
        $('previewDialog').showModal();
    }

    function toCSV(snap) {
        const q = v => `"${String(v).replace(/"/g, '""')}"`;
        return '\ufeff' + [snap.headers, ...snap.rows].map(r => r.map(q).join(',')).join('\r\n');
    }

    function buildPdfBlob(item, snap) {
        const clean = s => String(s ?? '').replace(/[^\x20-\x7E]/g, ' ').replace(/\\/g, '\\\\').replace(/\(/g, '\\(').replace(/\)/g, '\\)');
        const trunc = (s, max) => s.length > max ? s.slice(0, Math.max(1, max - 2)) + '..' : s;

        // A4 Landscape untuk elak teks terpotong
        const pageW = 842, pageH = 595, margin = 40;
        const usableW = pageW - margin * 2;
        const cols = Math.max(1, snap.headers.length);

        // Kira kelebaran lajur secara dinamik mengikut kandungan terpanjang
        const rawWeights = snap.headers.map((h, c) => {
            let maxLen = String(h).length;
            snap.rows.forEach(r => {
                const len = String(r[c] ?? '').length;
                if (len > maxLen) maxLen = len;
            });
            return Math.min(Math.max(maxLen, 8), 38);
        });
        const totalWeight = rawWeights.reduce((a, b) => a + b, 0) || 1;
        const colWidths = rawWeights.map(w => (w / totalWeight) * usableW);
        const colOffsets = [];
        let accX = margin;
        colWidths.forEach(w => { colOffsets.push(accX); accX += w; });

        const rowsPerPage = 16;
        const chunks = [];
        const totalRows = Math.max(1, snap.rows.length);
        for (let i = 0; i < totalRows; i += rowsPerPage) {
            chunks.push(snap.rows.slice(i, i + rowsPerPage));
        }

        const pageStreams = chunks.map((pageRows, pIdx) => {
            const ops = [];
            const isLastPage = pIdx === chunks.length - 1;

            // Header / Letterhead Korporat (Navy Slate)
            ops.push('0.06 0.09 0.16 rg');
            ops.push(`${margin} ${pageH - 70} ${usableW} 2.5 re f`);
            ops.push('0.35 0.40 0.47 rg');
            ops.push(`BT /F2 8 Tf ${margin} ${pageH - 36} Td (E-KPI PERFORMANCE MANAGEMENT SYSTEM  |  CONFIDENTIAL HR REPORT) Tj ET`);
            ops.push('0.06 0.09 0.16 rg');
            ops.push(`BT /F2 16 Tf ${margin} ${pageH - 56} Td (${clean(item.typeName.toUpperCase())}) Tj ET`);

            // Kotak Meta Laporan
            ops.push('0.97 0.98 0.99 rg');
            ops.push(`${margin} ${pageH - 102} ${usableW} 22 re f`);
            ops.push('0.80 0.84 0.88 RG 0.5 w');
            ops.push(`${margin} ${pageH - 102} ${usableW} 22 re S`);
            ops.push('0.20 0.25 0.33 rg');
            const metaText = `File: ${item.title}    |    Period: ${item.quarter}    |    Department: ${item.deptLabel || item.dept}    |    Generated: ${fmtDate(item.createdAt)}`;
            ops.push(`BT /F1 8.5 Tf ${margin + 8} ${pageH - 94} Td (${clean(metaText)}) Tj ET`);

            // Table Header
            let y = pageH - 134;
            const rowH = 22;
            ops.push('0.06 0.09 0.16 rg');
            ops.push(`${margin} ${y} ${usableW} ${rowH} re f`);
            ops.push('1 1 1 rg');
            snap.headers.forEach((h, c) => {
                const maxC = Math.max(8, Math.floor((colWidths[c] - 10) / 4.8));
                ops.push(`BT /F2 8.5 Tf ${(colOffsets[c] + 6).toFixed(1)} ${y + 7} Td (${clean(trunc(String(h), maxC))}) Tj ET`);
            });

            // Table Rows
            pageRows.forEach((r, rIdx) => {
                y -= rowH;
                if (rIdx % 2 === 1) {
                    ops.push('0.97 0.98 0.99 rg');
                    ops.push(`${margin} ${y} ${usableW} ${rowH} re f`);
                }
                ops.push('0.80 0.84 0.88 RG 0.4 w');
                ops.push(`${margin} ${y} m ${margin + usableW} ${y} l S`);
                ops.push('0.06 0.09 0.16 rg');
                r.forEach((val, c) => {
                    const maxC = Math.max(8, Math.floor((colWidths[c] - 10) / 4.6));
                    const isStatus = snap.headers[c] === 'Status';
                    ops.push(`BT ${isStatus ? '/F2' : '/F1'} 8.5 Tf ${(colOffsets[c] + 6).toFixed(1)} ${y + 7} Td (${clean(trunc(String(val ?? ''), maxC))}) Tj ET`);
                });
            });

            // Garis bawah & tepi luar jadual
            const tableTop = pageH - 134 + rowH;
            const tableH = tableTop - y;
            ops.push('0.80 0.84 0.88 RG 0.6 w');
            ops.push(`${margin} ${y} ${usableW} ${tableH} re S`);

            // Ruangan Tandatangan Rasmi (Muka surat terakhir sahaja)
            if (isLastPage) {
                const sigY = Math.max(82, y - 62);
                ops.push('0.28 0.33 0.41 rg');
                ops.push(`BT /F2 8 Tf ${margin} ${sigY + 34} Td (PREPARED BY (HUMAN RESOURCES):) Tj ET`);
                ops.push(`BT /F2 8 Tf ${margin + 320} ${sigY + 34} Td (VERIFIED & APPROVED BY (MANAGEMENT):) Tj ET`);

                ops.push('0.06 0.09 0.16 RG 0.7 w');
                ops.push(`${margin} ${sigY} m ${margin + 210} ${sigY} l S`);
                ops.push(`${margin + 320} ${sigY} m ${margin + 530} ${sigY} l S`);

                ops.push('0.39 0.45 0.55 rg');
                ops.push(`BT /F1 8 Tf ${margin} ${sigY - 12} Td (Name / Designation  |  Date: ____________) Tj ET`);
                ops.push(`BT /F1 8 Tf ${margin + 320} ${sigY - 12} Td (Name / Designation  |  Date: ____________) Tj ET`);
            }

            // Footer Dokumen
            ops.push('0.80 0.84 0.88 RG 0.5 w');
            ops.push(`${margin} 38 m ${margin + usableW} 38 l S`);
            ops.push('0.39 0.45 0.55 rg');
            ops.push(`BT /F1 8 Tf ${margin} 26 Td (Generated by ILM Groups E-KPI System  |  Official Confidential Record) Tj ET`);
            ops.push(`BT /F1 8 Tf ${pageW - margin - 58} 26 Td (Page ${pIdx + 1} of ${chunks.length}) Tj ET`);
            return ops.join('\n');
        });

        const objects = [];
        objects[1] = '<< /Type /Catalog /Pages 2 0 R >>';
        const pageIds = pageStreams.map((_, i) => 5 + i * 2);
        objects[2] = `<< /Type /Pages /Kids [${pageIds.map(id => `${id} 0 R`).join(' ')}] /Count ${pageIds.length} >>`;
        objects[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>';
        objects[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold >>';

        pageStreams.forEach((stream, i) => {
            const pId = 5 + i * 2;
            const cId = pId + 1;
            objects[pId] = `<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ${pageW} ${pageH}] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents ${cId} 0 R >>`;
            objects[cId] = `<< /Length ${stream.length} >>\nstream\n${stream}\nendstream`;
        });

        let pdf = '%PDF-1.4\n';
        const offsets = [0];
        for (let id = 1; id < objects.length; id++) {
            offsets[id] = pdf.length;
            pdf += `${id} 0 obj\n${objects[id]}\nendobj\n`;
        }
        const xrefPos = pdf.length;
        pdf += `xref\n0 ${objects.length}\n0000000000 65535 f \n`;
        for (let id = 1; id < objects.length; id++) {
            pdf += `${String(offsets[id]).padStart(10, '0')} 00000 n \n`;
        }
        pdf += `trailer\n<< /Size ${objects.length} /Root 1 0 R >>\nstartxref\n${xrefPos}\n%%EOF`;

        return new Blob([pdf], { type: 'application/pdf' });
    }
    
    function buildXlsxBlob(item, snap) {
        const xmlEsc = s => String(s ?? '').replace(/[&<>"']/g, ch => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&apos;'
        }[ch]));
        const XML_DECL = '<' + '?xml version="1.0" encoding="UTF-8" standalone="yes"?' + '>';

        const colName = idx => {
            let s = '';
            for (let n = idx + 1; n > 0; n = Math.floor((n - 1) / 26)) {
                s = String.fromCharCode(65 + ((n - 1) % 26)) + s;
            }
            return s;
        };

        const headers = Array.isArray(snap.headers) ? snap.headers : [];
        const rows = Array.isArray(snap.rows) ? snap.rows : [];
        const statusIdx = headers.findIndex(h => String(h).toLowerCase() === 'status');
        const colCount = Math.max(1, headers.length);
        const lastCol = colName(colCount - 1);

        // Kira lebar lajur secara automatik supaya teks tak terpotong
        const colsXml = headers.map((h, cIdx) => {
            let maxLen = String(h ?? '').length;
            rows.forEach(r => {
                const len = String(r[cIdx] ?? '').length;
                if (len > maxLen) maxLen = len;
            });
            const width = Math.min(Math.max(maxLen + 4, 12), 45);
            return `<col min="${cIdx + 1}" max="${cIdx + 1}" width="${width}" customWidth="1"/>`;
        }).join('');

        // Indeks style merujuk kepada xl/styles.xml di bawah:
        // 0: default | 1: Title | 2: Subtitle | 3: Header | 4: Body Left | 5: Body Center
        // 6: Status OK (Hijau) | 7: Status WARN (Kuning) | 8: Status BAD (Merah)
        const statusStyle = v => {
            const s = String(v || '').toUpperCase();
            if (['ON TRACK', 'PASSED', 'OPTIMAL', 'NORMAL', 'APPROVED'].includes(s)) return 6;
            if (['WATCH', 'GOOD', 'BRONZE'].includes(s)) return 7;
            if (['AT-RISK', 'RISK', 'DEDUCTED', 'ACTION NEEDED'].includes(s)) return 8;
            return 5;
        };

        const makeCell = (ref, val, styleId) =>
            `<c r="${ref}" t="inlineStr" s="${styleId}"><is><t>${xmlEsc(val)}</t></is></c>`;

        const title = `${item.typeName} (${item.quarter} - ${item.deptLabel || item.dept})`;
        const subtitle = `Generated On: ${fmtDate(item.createdAt)}  |  Total Records: ${rows.length}`;

        const sheetRows = [];
        sheetRows.push(`<row r="1" ht="24" customHeight="1">${makeCell('A1', title, 1)}</row>`);
        sheetRows.push(`<row r="2" ht="18" customHeight="1">${makeCell('A2', subtitle, 2)}</row>`);
        sheetRows.push(`<row r="3" ht="8" customHeight="1"></row>`);

        const headerCells = headers.map((h, cIdx) => makeCell(`${colName(cIdx)}4`, h, 3)).join('');
        sheetRows.push(`<row r="4" ht="22" customHeight="1">${headerCells}</row>`);

        rows.forEach((row, rIdx) => {
            const rNum = rIdx + 5;
            const cells = row.map((val, cIdx) => {
                const ref = `${colName(cIdx)}${rNum}`;
                if (cIdx === statusIdx) return makeCell(ref, val, statusStyle(val));
                return makeCell(ref, val, cIdx === 0 ? 4 : 5);
            }).join('');
            sheetRows.push(`<row r="${rNum}" ht="19" customHeight="1">${cells}</row>`);
        });

        const stylesXml = `${XML_DECL}
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <fonts count="7">
    <font><sz val="10"/><name val="Calibri"/></font>
    <font><b/><sz val="13"/><color rgb="FF0F172A"/><name val="Calibri"/></font>
    <font><sz val="9.5"/><color rgb="FF475569"/><name val="Calibri"/></font>
    <font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>
    <font><b/><sz val="9.5"/><color rgb="FF166534"/><name val="Calibri"/></font>
    <font><b/><sz val="9.5"/><color rgb="FF92400E"/><name val="Calibri"/></font>
    <font><b/><sz val="9.5"/><color rgb="FF9F1239"/><name val="Calibri"/></font>
  </fonts>
  <fills count="6">
    <fill><patternFill patternType="none"/></fill>
    <fill><patternFill patternType="gray125"/></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FF0F172A"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFDCFCE7"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFFEF3C7"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFFFE4E6"/></patternFill></fill>
  </fills>
  <borders count="2">
    <border><left/><right/><top/><bottom/><diagonal/></border>
    <border>
      <left style="thin"><color rgb="FFCBD5E1"/></left>
      <right style="thin"><color rgb="FFCBD5E1"/></right>
      <top style="thin"><color rgb="FFCBD5E1"/></top>
      <bottom style="thin"><color rgb="FFCBD5E1"/></bottom>
      <diagonal/>
    </border>
  </borders>
  <cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>
  <cellXfs count="9">
    <xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>
    <xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment vertical="center"/></xf>
    <xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment vertical="center"/></xf>
    <xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>
    <xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>
    <xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>
    <xf numFmtId="0" fontId="4" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>
    <xf numFmtId="0" fontId="5" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>
    <xf numFmtId="0" fontId="6" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>
  </cellXfs>
</styleSheet>`;

        const files = [
            {
                name: '[Content_Types].xml',
                data: `${XML_DECL}<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>`
            },
            {
                name: '_rels/.rels',
                data: `${XML_DECL}<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>`
            },
            {
                name: 'xl/workbook.xml',
                data: `${XML_DECL}<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="KPI Report" sheetId="1" r:id="rId1"/></sheets></workbook>`
            },
            {
                name: 'xl/_rels/workbook.xml.rels',
                data: `${XML_DECL}<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>`
            },
            {
                name: 'xl/styles.xml',
                data: stylesXml
            },
            {
                name: 'xl/worksheets/sheet1.xml',
                data: `${XML_DECL}<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><cols>${colsXml}</cols><sheetData>${sheetRows.join('')}</sheetData><mergeCells count="2"><mergeCell ref="A1:${lastCol}1"/><mergeCell ref="A2:${lastCol}2"/></mergeCells></worksheet>`
            }
        ];

        const crcTable = new Uint32Array(256);
        for (let i = 0; i < 256; i++) {
            let c = i;
            for (let k = 0; k < 8; k++) c = (c & 1) ? (0xEDB88320 ^ (c >>> 1)) : (c >>> 1);
            crcTable[i] = c;
        }
        const crc32 = bytes => {
            let c = 0xFFFFFFFF;
            for (let i = 0; i < bytes.length; i++) c = crcTable[(c ^ bytes[i]) & 0xFF] ^ (c >>> 8);
            return (c ^ 0xFFFFFFFF) >>> 0;
        };

        const enc = new TextEncoder();
        const localParts = [], centralParts = [];
        let offset = 0;

        files.forEach(f => {
            const nameBytes = enc.encode(f.name);
            const dataBytes = enc.encode(f.data);
            const crc = crc32(dataBytes);

            const local = new Uint8Array(30 + nameBytes.length + dataBytes.length);
            const lv = new DataView(local.buffer);
            lv.setUint32(0, 0x04034b50, true);
            lv.setUint16(4, 20, true);
            lv.setUint32(14, crc, true);
            lv.setUint32(18, dataBytes.length, true);
            lv.setUint32(22, dataBytes.length, true);
            lv.setUint16(26, nameBytes.length, true);
            local.set(nameBytes, 30);
            local.set(dataBytes, 30 + nameBytes.length);
            localParts.push(local);

            const central = new Uint8Array(46 + nameBytes.length);
            const cv = new DataView(central.buffer);
            cv.setUint32(0, 0x02014b50, true);
            cv.setUint16(4, 20, true);
            cv.setUint16(6, 20, true);
            cv.setUint32(16, crc, true);
            cv.setUint32(20, dataBytes.length, true);
            cv.setUint32(24, dataBytes.length, true);
            cv.setUint16(28, nameBytes.length, true);
            cv.setUint32(42, offset, true);
            central.set(nameBytes, 46);
            centralParts.push(central);

            offset += local.length;
        });

        const centralSize = centralParts.reduce((s, p) => s + p.length, 0);
        const eocd = new Uint8Array(22);
        const ev = new DataView(eocd.buffer);
        ev.setUint32(0, 0x06054b50, true);
        ev.setUint16(8, files.length, true);
        ev.setUint16(10, files.length, true);
        ev.setUint32(12, centralSize, true);
        ev.setUint32(16, offset, true);

        return new Blob([...localParts, ...centralParts, eocd], {
            type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        });
    }

    function triggerDownload(blob, filename) {
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        a.remove();
        setTimeout(() => URL.revokeObjectURL(url), 1500);
    }

    function buildHrPrintHtml(item, snap) {
        const type = String(item.reportType || item.type || '').toLowerCase();
        const titleLower = String(item.title || '').toLowerCase();

        if (type === 'individual_audit' || titleLower.includes('individual_audit')) {
            return window.HR_REPORT_TEMPLATES.individual_audit(item, snap, PRINT_LOGO_URL);
        }
        if (type === 'attendance_impact' || titleLower.includes('attendance_impact')) {
            return window.HR_REPORT_TEMPLATES.rich_report(item, snap, PRINT_LOGO_URL, {
                shortLabel: 'Attendance Impact',
                tableTitle: 'Emergency Leave & Attendance Impact Breakdown',
                summary: `Detailed review of emergency leave, attendance compliance, and KPI impact deductions for <strong>${esc(item.quarter)}</strong> across <strong>${esc(item.deptLabel || item.dept)}</strong>.`,
                okLabel: 'Optimal / Normal',
                warnLabel: 'Deducted / Watch',
                recommendation: 'Coordinate with Department Leads for staff with repeated emergency leaves or deductions to review workload support and attendance policy compliance.'
            });
        }
        if (type === 'workload_health' || titleLower.includes('workload_health')) {
            return window.HR_REPORT_TEMPLATES.rich_report(item, snap, PRINT_LOGO_URL, {
                shortLabel: 'Workload Health',
                tableTitle: 'At-Risk & Workload Health Analysis',
                summary: `Early-warning analysis identifying potential burnout risks, workload imbalances, and performance dips for <strong>${esc(item.quarter)}</strong> across <strong>${esc(item.deptLabel || item.dept)}</strong>.`,
                okLabel: 'Healthy / Optimal',
                warnLabel: 'At-Risk / Watch',
                recommendation: 'Prioritize 1-on-1 wellbeing check-ins and task redistribution for any department or employee flagged under Watch / At-Risk to prevent sustained performance decline.'
            });
        }

        const rows = Array.isArray(snap.rows) ? snap.rows : [];
        const headers = Array.isArray(snap.headers) ? snap.headers : [];
        const details = Array.isArray(snap.details) ? snap.details : [];
        const statusIdx = headers.findIndex(h => String(h).toLowerCase() === 'status');

        const badgeClass = v => {
            const s = String(v || '').toUpperCase();
            if (['ON TRACK', 'PASSED', 'OPTIMAL', 'NORMAL', 'APPROVED'].includes(s)) return 'ok';
            if (['WATCH', 'GOOD', 'BRONZE'].includes(s)) return 'warn';
            if (['AT-RISK', 'RISK', 'DEDUCTED', 'ACTION NEEDED'].includes(s)) return 'bad';
            return 'info';
        };

        const totalRecords = rows.length;
        let okCount = 0, watchRiskCount = 0;
        if (details.length) {
            details.forEach(d => {
                const diff = Number(d.avgKpi) - Number(d.target);
                if (diff >= 0) okCount++;
                else watchRiskCount++;
            });
        } else {
            rows.forEach(r => {
                const st = statusIdx >= 0 ? String(r[statusIdx] || '').toUpperCase() : '';
                if (['ON TRACK', 'PASSED', 'OPTIMAL'].includes(st)) okCount++;
                if (['WATCH', 'AT-RISK', 'RISK', 'DEDUCTED'].includes(st)) watchRiskCount++;
            });
        }

        const trendIdx = headers.findIndex(h => String(h).toLowerCase() === 'trend');
        const overviewRowsHtml = rows.length
            ? rows.map((r, idx) => `
                <tr>
                    <td class="p-center" style="width:28px; color:#64748b;">${idx + 1}</td>
                    ${r.map((val, cIdx) => {
                        if (cIdx === 0) return `<td class="col-dept">${esc(val)}</td>`;
                        if (cIdx === statusIdx) {
                            const d = details[idx];
                            let label = String(val || '').toUpperCase();
                            if (d) {
                                const diff = Number(d.avgKpi) - Number(d.target);
                                label = diff >= 0 ? 'ON TRACK' : (diff >= -15 ? 'WATCH' : 'AT-RISK');
                            }
                            return `<td class="p-center"><span class="p-badge ${badgeClass(label)}">${esc(label)}</span></td>`;
                        }
                        if (cIdx === trendIdx) {
                            const s = String(val || '');
                            const cls = s.startsWith('+') ? 'trend-up' : (s.startsWith('-') ? 'trend-down' : 'trend-flat');
                            return `<td class="col-nowrap ${cls}">${esc(val)}</td>`;
                        }
                        return `<td class="col-nowrap">${esc(val)}</td>`;
                    }).join('')}
                </tr>
            `).join('')
            : `<tr><td colspan="${headers.length + 1}" class="p-center">No records available.</td></tr>`;

        const aiOverviewCards = details.map(d => {
            const isNoData = Number(d.avgKpi) === 0;
            const isHit = d.avgKpi >= d.target;
            const gap = Math.abs(d.target - d.avgKpi).toFixed(1);
            const cardCls = isNoData ? 'pending' : (d.diff > 0 ? 'up' : (d.diff < 0 ? 'down' : ''));
            const trendBadge = d.diff > 0
                ? `<span class="trend-up">▲ +${d.diff}%</span>`
                : (d.diff < 0 ? `<span class="trend-down">▼ ${d.diff}%</span>` : `<span class="trend-flat">0.0%</span>`);
            const action = isNoData
                ? `No KPI records submitted yet. Follow up for ${Number(d.target).toFixed(1)}% target.`
                : (isHit
                    ? `Target met (${Number(d.target).toFixed(1)}%). Maintain current momentum.`
                    : `${gap}% below target (${Number(d.target).toFixed(1)}%). Schedule focused review.`);

            return `
                <div class="p-ai-card ${cardCls}">
                    <div class="p-ai-card-top">
                        <strong>${esc(d.department)}</strong>
                        ${trendBadge}
                    </div>
                    <div class="p-ai-meta">
                        Avg: <strong>${Number(d.avgKpi).toFixed(1)}%</strong> &bull; vs ${esc(d.prevQuarter)} (${Number(d.prevAvg).toFixed(1)}%)
                    </div>
                    <p class="p-ai-action">${action}</p>
                </div>
            `;
        }).join('');

        // Halaman 1: Ringkasan Semua Jabatan + AI Overview
        let html = `
            <div class="print-page">
                <header class="p-doc-header" style="margin-bottom: 10px; padding-bottom: 8px;">
                    <div class="p-brand-wrap">
                        <img src="${esc(PRINT_LOGO_URL)}" alt="Infinite Loop Media Sdn Bhd Logo" class="p-logo" style="width: 50px;">
                        <div>
                            <div class="p-eyebrow">INFINITE LOOP MEDIA SDN BHD &bull; E-KPI SYSTEM</div>
                            <h1 class="p-doc-title" style="font-size: 15.5px;">${esc(String(item.typeName || 'HR REPORT').toUpperCase())}</h1>
                            <p class="p-doc-sub">Department: <strong>${esc(item.deptLabel || item.dept)}</strong> &bull; Period: <strong>${esc(item.quarter)}</strong></p>
                        </div>
                    </div>
                    <div class="p-meta-box" style="padding: 6px 10px; min-width: 170px;">
                        <div><span>Period</span><strong>${esc(item.quarter)}</strong></div>
                        <div><span>Total Depts</span><strong>${totalRecords}</strong></div>
                        <div><span>Generated On</span><strong>${fmtDate(item.createdAt)}</strong></div>
                    </div>
                </header>

                <h3 class="p-sec-heading" style="margin-top: 4px;">1. Executive Summary &amp; Quarter Comparison</h3>
                <div class="p-summary-note" style="padding: 7px 10px; margin-bottom: 10px;">
                    Official overview comparing performance across all selected departments for <strong>${esc(item.quarter)}</strong> against the previous quarter. Detailed department-by-department breakdowns follow on the next pages.
                </div>

                <section class="p-kpis" style="margin-bottom: 10px;">
                    <div class="p-kpi-card" style="padding: 6px 10px;"><span>Departments</span><strong>${totalRecords}</strong></div>
                    <div class="p-kpi-card" style="padding: 6px 10px;"><span>On Track / Passed</span><strong>${okCount}</strong></div>
                    <div class="p-kpi-card" style="padding: 6px 10px;"><span>Watch / At-Risk</span><strong>${watchRiskCount}</strong></div>
                    <div class="p-kpi-card dark" style="padding: 6px 10px;"><span>Report Period</span><strong>${esc(item.quarter)}</strong></div>
                </section>
               <div style="margin: 4px 0 8px; padding: 4px 8px; border: 1px solid #cbd5e1; border-left: 3px solid #0f172a; border-radius: 5px; background: #f8fafc;">
                    <div style="font-size: 7px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; color: #475569; margin-bottom: 3px;">
                        Status Indicator Guide
                    </div>
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 6px;">
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 4px; padding: 3px 6px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1px;">
                                <span class="p-badge ok" style="font-size: 7px; padding: 1px 5px;">ON TRACK</span>
                                <span style="font-size: 7px; font-weight: 700; color: #0f172a;">&ge; Target</span>
                            </div>
                            <div style="font-size: 6.5px; color: #64748b; line-height: 1.2;">Meets or exceeds target</div>
                        </div>
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 4px; padding: 3px 6px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1px;">
                                <span class="p-badge warn" style="font-size: 7px; padding: 1px 5px;">WATCH</span>
                                <span style="font-size: 7px; font-weight: 700; color: #0f172a;">-0.1% to -15%</span>
                            </div>
                            <div style="font-size: 6.5px; color: #64748b; line-height: 1.2;">Below target; follow-up check-in</div>
                        </div>
                        <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 4px; padding: 3px 6px;">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1px;">
                                <span class="p-badge bad" style="font-size: 7px; padding: 1px 5px;">AT-RISK</span>
                                <span style="font-size: 7px; font-weight: 700; color: #0f172a;">&lt; -15%</span>
                            </div>
                            <div style="font-size: 6.5px; color: #64748b; line-height: 1.2;">Significantly below; HR coaching / PIP</div>
                        </div>
                    </div>
                </div>
                <h3 class="p-sec-heading">2. Overall Department Performance Table</h3>
                <table class="p-table">
                    <colgroup>
                        <col style="width: 4%;">
                        <col style="width: 24%;">
                        <col style="width: 9%;">
                        <col style="width: 9%;">
                        <col style="width: 9%;">
                        <col style="width: 10%;">
                        <col style="width: 22%;">
                        <col style="width: 13%;">
                    </colgroup>
                    <thead>
                        <tr>
                            <th class="p-center" style="width:28px;">#</th>
                            ${headers.map((h, cIdx) => `<th class="${cIdx === 0 ? '' : 'p-center'}">${esc(h)}</th>`).join('')}
                        </tr>
                    </thead>
                    <tbody>${overviewRowsHtml}</tbody>
                </table>

                ${details.length ? `
                <h3 class="p-sec-heading">3. AI Department Performance Overview &amp; Recommendations</h3>
                <div class="p-ai-grid">${aiOverviewCards}</div>` : ''}
            </div>
        `;

        // Halaman 2..N: 1 Halaman Penuh Untuk Setiap Jabatan (HR View + Footer Bawah)
        details.forEach((d, idx) => {
            const staffList = Array.isArray(d.staff) ? d.staff : [];
            const targetVal = Number(d.target || 0);
            const avgVal = Number(d.avgKpi || 0);
            const variance = (avgVal - targetVal).toFixed(1);
            const varianceLabel = (avgVal - targetVal) >= 0 ? `+${variance}%` : `${variance}%`;

            // Kira agihan prestasi untuk HR (tanpa sentuh skor Leader)
            let onTrackCount = 0;
            let watchCount = 0;
            let pipCount = 0;

            const staffRows = staffList.length
                ? staffList.map((st, sIdx) => {
                    const score = Number(st.score || 0);
                    const gap = (score - targetVal).toFixed(1);
                    const gapStr = (score - targetVal) >= 0 ? `+${gap}%` : `${gap}%`;
                    const gapCls = (score - targetVal) >= 0 ? 'trend-up' : 'trend-down';

                    let hrStatus = 'ON TRACK';
                    let hrBadge = 'ok';
                    let hrAction = 'Maintain performance';
                    if (score >= targetVal) {
                        onTrackCount++;
                    } else if (score >= targetVal - 15) {
                        watchCount++;
                        hrStatus = 'WATCH';
                        hrBadge = 'warn';
                        hrAction = 'Follow-up check-in';
                    } else {
                        pipCount++;
                        hrStatus = 'AT-RISK';
                        hrBadge = 'bad';
                        hrAction = 'HR coaching / PIP review';
                    }

                    return `
                        <tr>
                            <td class="col-nowrap" style="color:#64748b;">${sIdx + 1}</td>
                            <td class="col-dept" style="white-space: normal; word-break: break-word;">${esc(st.name)}</td>
                            <td class="col-nowrap">${esc(st.role)}</td>
                            <td class="col-nowrap"><strong>${score.toFixed(1)}%</strong></td>
                            <td class="col-nowrap ${gapCls}">${gapStr}</td>
                            <td class="col-nowrap"><span class="p-badge ${hrBadge}">${hrStatus}</span></td>
                            <td style="font-size:10px; color:#475569;">${hrAction}</td>
                        </tr>
                    `;
                }).join('')
                : `<tr><td colspan="7" class="col-nowrap">No staff records found for this department.</td></tr>`;

            // Kira julat skor tertinggi & terendah untuk rujukan HR
            const scores = staffList.map(s => Number(s.score || 0));
            const highestScore = scores.length ? Math.max(...scores).toFixed(1) + '%' : '-';
            const lowestScore = scores.length ? Math.min(...scores).toFixed(1) + '%' : '-';

            html += `
                <div class="print-page" style="page-break-before: always; break-before: page;">
                    <header class="p-doc-header">
                        <div class="p-brand-wrap">
                            <img src="${esc(PRINT_LOGO_URL)}" alt="Infinite Loop Media Sdn Bhd Logo" class="p-logo">
                            <div>
                                <div class="p-eyebrow">DEPARTMENT PERFORMANCE BREAKDOWN &bull; ${esc(item.quarter)}</div>
                                <h1 class="p-doc-title">${esc(d.department.toUpperCase())}</h1>
                                <p class="p-doc-sub">Comparison vs ${esc(d.prevQuarter)} &bull; Monthly Submissions: <strong>${esc(d.subSummary)}</strong></p>
                            </div>
                        </div>
                        <div class="p-meta-box">
                            <div><span>Status</span><strong><span class="p-badge ${badgeClass(d.status)}">${esc(d.status)}</span></strong></div>
                            <div><span>Total Staff</span><strong>${esc(d.staffCount)}</strong></div>
                            <div><span>Period</span><strong>${esc(item.quarter)}</strong></div>
                        </div>
                    </header>

                    <section class="p-kpis">
                        <div class="p-kpi-card"><span>Target Score</span><strong>${targetVal.toFixed(1)}%</strong></div>
                        <div class="p-kpi-card"><span>${esc(item.quarter)} Average</span><strong>${avgVal.toFixed(1)}%</strong></div>
                        <div class="p-kpi-card"><span>${esc(d.prevQuarter)} Avg</span><strong>${Number(d.prevAvg).toFixed(1)}%</strong></div>
                        <div class="p-kpi-card dark"><span>Quarter Trend</span><strong>${esc(d.trendStr)}</strong></div>
                    </section>

                    <h3 class="p-sec-heading">1. AI Performance Analysis &amp; Feedback</h3>
                    <div class="p-summary-note">
                        ${esc(d.feedback)}
                    </div>

                    <h3 class="p-sec-heading">2. HR Workforce &amp; Compliance Summary</h3>
                    <section class="p-kpis" style="margin-bottom: 12px;">
                        <div class="p-kpi-card"><span>On Track</span><strong style="color:#166534;">${onTrackCount} Staff</strong></div>
                        <div class="p-kpi-card"><span>Watch</span><strong style="color:#92400e;">${watchCount} Staff</strong></div>
                        <div class="p-kpi-card"><span>At-Risk</span><strong style="color:#9f1239;">${pipCount} Staff</strong></div>
                        <div class="p-kpi-card"><span>Score Range</span><strong>${lowestScore} – ${highestScore}</strong></div>
                    </section>

                    <h3 class="p-sec-heading">3. Department Staff KPI &amp; HR Action Breakdown</h3>
                    <table class="p-table">
                        <colgroup>
                            <col style="width: 5%;">
                            <col style="width: 26%;">
                            <col style="width: 9%;">
                            <col style="width: 10%;">
                            <col style="width: 10%;">
                            <col style="width: 17%;">
                            <col style="width: 23%;">
                        </colgroup>
                        <thead>
                            <tr>
                                <th class="col-nowrap">#</th>
                                <th>Staff Name</th>
                                <th class="col-nowrap">Role</th>
                                <th class="col-nowrap">Score</th>
                                <th class="col-nowrap">vs Target</th>
                                <th class="col-nowrap">HR Status</th>
                                <th>Recommended Action</th>
                            </tr>
                        </thead>
                        <tbody>${staffRows}</tbody>
                    </table>

                    <h3 class="p-sec-heading">4. HR Notes &amp; Next-Quarter Follow-Up</h3>
                    <div class="p-ai-card" style="padding: 10px 12px; min-height: 75px;">
                        <div style="margin-bottom: 6px; color:#0f172a;"><strong>Department Variance vs Target:</strong> ${varianceLabel} &nbsp;|&nbsp; <strong>Submission Compliance:</strong> ${esc(d.subSummary)}</div>
                        <div style="color:#475569; margin-bottom: 10px;">
                            ${pipCount > 0
                                ? `Priority: Schedule HR &amp; Department Lead alignment meeting for <strong>${pipCount} staff</strong> flagged under Action Needed.`
                                : 'All staff records are within acceptable threshold. Continue standard quarterly monitoring.'}
                        </div>
                        <div style="border-top: 1px dashed #cbd5e1; padding-top: 6px; color:#64748b; font-size: 9.5px;">
                            HR Remarks: ___________________________________________________________________________________________
                        </div>
                    </div>

                    ${idx === details.length - 1 ? `
                    <div class="p-sig-grid" style="margin-top: 22px;">
                        <div class="p-sig-box">
                            <div class="p-sig-title">Prepared By (Human Resources):</div>
                            <div class="p-sig-line"><strong>Human Resources Department</strong><span>Authorized HR Representative &bull; Date: ________________</span></div>
                        </div>
                        <div class="p-sig-box">
                            <div class="p-sig-title">Verified &amp; Approved By (Management):</div>
                            <div class="p-sig-line"><strong>Management</strong><span>Infinite Loop Media Sdn Bhd &bull; Date: ________________</span></div>
                        </div>
                    </div>` : ''}

                </div>
            `;
        });

        return html;
    }

    function downloadArchive(id) {
        const item = archives.find(a => a.id === id);
        if (!item) return;
        const snap = getSnapshot(item);

        if (item.format === 'CSV') {
            triggerDownload(new Blob([toCSV(snap)], { type: 'text/csv;charset=utf-8' }), item.title);
            showToast(`Downloading ${item.title}`, 'success');
        } else if (item.format === 'XLSX') {
            triggerDownload(buildXlsxBlob(item, snap), item.title);
            showToast(`Downloading ${item.title}`, 'success');
        } else {
            const sheet = $('printSheet');
            const originalTitle = document.title;
            document.title = item.title.replace(/\.pdf$/i, '');
            sheet.innerHTML = buildHrPrintHtml(item, snap);

            const imgs = Array.from(sheet.querySelectorAll('img'));
            const waitImgs = imgs.map(img => img.complete
                ? Promise.resolve()
                : new Promise(res => { img.onload = img.onerror = res; })
            );

            Promise.all(waitImgs).then(() => {
                window.addEventListener('afterprint', () => {
                    sheet.innerHTML = '';
                    document.title = originalTitle;
                }, { once: true });
                window.print();
            });
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        ['exportFormat', 'reportType', 'quarterSelect', 'departmentSelect'].forEach(id => $(id).addEventListener('change', updateLivePreview));
        $('resetFilters').addEventListener('click', resetFilters);
        $('btnGenerate').addEventListener('click', generateReport);
        $('btnCancel').addEventListener('click', () => genController && genController.abort());

        const input = $('archiveSearchInput');
        input.addEventListener('input', () => { search = input.value; $('searchClear').hidden = !search; renderArchive(); });
        input.addEventListener('keydown', e => { if (e.key === 'Escape' && input.value) { input.value = ''; search = ''; $('searchClear').hidden = true; renderArchive(); } });
        $('searchClear').addEventListener('click', () => { input.value = ''; search = ''; $('searchClear').hidden = true; renderArchive(); input.focus(); });
        document.querySelectorAll('[data-format]').forEach(b => b.addEventListener('click', () => { formatFilter = b.dataset.format; animateAll = true; renderArchive(); }));
        $('archiveSort').addEventListener('change', e => { sortKey = e.target.value; animateAll = true; renderArchive(); });

        $('archiveGrid').addEventListener('click', e => {
            const btn = e.target.closest('[data-action]');
            if (!btn) return;
            const id = Number(btn.closest('.archive-card').dataset.id);
            ({ preview: openPreviewModal, download: downloadArchive, delete: deleteArchiveItem })[btn.dataset.action](id);
        });

        const dlg = $('previewDialog');
        $('modalCloseX').addEventListener('click', () => dlg.close());
        $('modalCloseBtn').addEventListener('click', () => dlg.close());
        dlg.addEventListener('click', e => { if (e.target === dlg) dlg.close(); });

        window.addEventListener('beforeunload', e => { if (isGenerating) { e.preventDefault(); e.returnValue = ''; } });
        setInterval(() => { $('lastGeneratedTime').textContent = relTime(lastGeneratedAt); }, 30000);

        updateLivePreview();
        renderArchive();
        renderStats();
    });
    </script>
@endpush