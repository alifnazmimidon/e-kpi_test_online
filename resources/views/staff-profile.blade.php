@extends('layouts.app')

@section('title', 'E-KPI System - Staff Profile')
@section('hide_nav', true)
@section('show_sync', true)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/staff/dashboard.css') }}">
    <style>
        /* Context bar & breadcrumb */
        .profile-context-bar {
            width: 82%;
            max-width: 1350px;
            margin: 14px auto 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }
        .profile-breadcrumb {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.82rem;
            font-weight: 600;
            color: #64748b;
        }
        .profile-breadcrumb a {
            color: #334155;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 8px;
            border-radius: 7px;
            transition: background 0.18s ease, color 0.18s ease;
        }
        .profile-breadcrumb a:hover {
            background: #fee2e2;
            color: #991b1b;
        }
        .profile-meta-note {
            font-size: 0.78rem;
            color: #64748b;
            font-weight: 500;
        }

        /* Sentuhan warna kad profil kiri */
        .profile-card {
            position: relative;
            overflow: hidden;
            padding-top: 34px;
            background: linear-gradient(180deg, #fff5f5 0%, #ffffff 135px);
            border-color: #e4d4d6;
        }

        .profile-card::before {
            content: "";
            position: absolute;
            inset: 0 0 auto 0;
            height: 108px;
            background: linear-gradient(135deg, #5c1115 0%, #991b1b 55%, #e31b23 100%);
            pointer-events: none;
        }

        .profile-card > * {
            position: relative;
            z-index: 1;
        }

        .profile-image {
            background: linear-gradient(145deg, #ffffff, #ffe4e6);
            border: 4px solid #ffffff;
            box-shadow: 0 0 0 2px rgba(227, 27, 35, 0.25), 0 10px 24px rgba(127, 29, 29, 0.18);
        }

        .worker-name {
            color: #18181b;
            margin-bottom: 18px;
        }

        .worker-subtitle {
            margin: -10px 0 10px;
            color: #7f1d1d;
            font-weight: 700;
        }

        /* Kad Positions vs Staff ID */
        .worker-info:nth-of-type(2) .worker-card-header {
            background: linear-gradient(90deg, #7f1d1d 0%, #b91c1c 100%);
        }

        .worker-card-body--copyable {
            background: linear-gradient(180deg, #ffffff 0%, #fafafa 100%);
        }

        #workerId {
            color: #7f1d1d;
            background: #fff1f2;
            border: 1px solid #fecdd3;
            padding: 4px 10px;
            border-radius: 8px;
        }

        /* Metadata bawah */
        .worker-meta-list {
            background: #fff8f8;
            border: 1px solid #fecdd3;
            border-left: 3.5px solid var(--ilm-red, #e31b23);
        }

        .worker-meta-row strong {
            color: #7f1d1d;
        }

        /* Butang Edit Profile lebih berdimensi */
        .edit-profile-button {
            background: linear-gradient(135deg, #b91c1c 0%, #e31b23 100%);
            box-shadow: 0 6px 16px rgba(227, 27, 35, 0.22);
        }

        /* Dark Mode */
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .profile-card {
            background: linear-gradient(180deg, #1f1418 0%, #0f172a 140px);
            border-color: #3f262c;
        }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .worker-subtitle {
            color: #fda4af;
        }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) #workerId {
            color: #fecdd3;
            background: rgba(225, 29, 72, 0.16);
            border-color: rgba(251, 113, 133, 0.35);
        }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .worker-meta-list {
            background: #1a1216;
            border-color: #3f262c;
            border-left-color: #fb7185;
        }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .worker-meta-row strong {
            color: #fda4af;
        }

        /* Identity extras on left card */
        .worker-subtitle {
            margin: -22px 0 10px;
            font-size: 0.84rem;
            font-weight: 600;
            color: #64748b;
            text-align: center;
        }
        .worker-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.74rem;
            font-weight: 700;
            margin-bottom: 22px;
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }
        .worker-status-pill.warn {
            background: #fff1f2;
            color: #be123c;
            border-color: #fecdd3;
        }
        .worker-status-pill.good {
            background: #dcfce7;
            color: #15803d;
            border-color: #bbf7d0;
        }
        .worker-meta-list {
            width: 100%;
            display: grid;
            grid-template-columns: 1fr;
            gap: 8px;
            margin: 4px 0 18px;
            padding: 12px 14px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 0.8rem;
        }
        .worker-meta-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .worker-meta-row span { color: #64748b; font-weight: 500; }
        .worker-meta-row strong { color: #0f172a; font-weight: 700; text-align: right; }

        .worker-card-body--copyable {
            position: relative;
            padding-bottom: 20px;
        }

        .copy-feedback {
            position: absolute;
            left: 50%;
            bottom: 2px;
            transform: translate(-50%, 8px);
            margin-top: 0;
            min-height: 0;
            padding: 1px 8px;
            border-radius: 999px;
            font-size: 0.71rem;
            font-weight: 700;
            line-height: 1.35;
            color: #15803d;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            white-space: nowrap;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.2s ease, transform 0.26s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .copy-feedback.is-visible {
            opacity: 1;
            transform: translate(-50%, 0);
        }

        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .copy-feedback {
            color: #4ade80;
            background: rgba(22, 163, 74, 0.18);
            border-color: rgba(74, 222, 128, 0.35);
        }

        /* KPI context hint & dynamic bar colors */
        .kpi-context-note {
            font-size: 0.78rem;
            color: #64748b;
            font-weight: 500;
        }
        .kpi-score.is-low, .task-progress-pct.is-low { color: #e11d48; }
        .kpi-score.is-mid, .task-progress-pct.is-mid { color: #d97706; }
        .kpi-score.is-high, .task-progress-pct.is-high { color: #16a34a; }

        .progress-bar.is-low { background: linear-gradient(90deg, #e11d48, #fb7185); }
        .progress-bar.is-mid { background: linear-gradient(90deg, #d97706, #fbbf24); }
        .progress-bar.is-high { background: linear-gradient(90deg, #16a34a, #22c55e); }

        .task-empty-hint {
            margin: 0 24px 16px;
            padding: 10px 14px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            font-size: 0.8rem;
            color: #475569;
            display: none;
        }
        .task-empty-hint.visible { display: block; }

        /* Chart point value labels */
        .worker-plot-label {
            position: absolute;
            transform: translate(-50%, -135%);
            font-size: 10.5px;
            font-weight: 700;
            color: #334155;
            background: rgba(255, 255, 255, 0.9);
            padding: 1px 6px;
            border-radius: 999px;
            border: 1px solid #e2e8f0;
            pointer-events: none;
            white-space: nowrap;
        }

        .worker-plot-dot:hover + .worker-plot-label,
        .worker-plot-dot:focus-visible + .worker-plot-label {
            opacity: 0;
            transition: opacity 0.15s ease;
        }

        /* Emergency Leave Button & Modal */
        .emergency-leave-trigger-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            margin-top: 10px;
            padding: 11px 16px;
            border-radius: 10px;
            border: 1.5px solid #8b0000;
            background: #ffffff;
            color: #8b0000;
            font-weight: 600;
            font-size: 0.92rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .emergency-leave-trigger-btn:hover {
            background: #fff5f5;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(139, 0, 0, 0.12);
        }
        .el-pending-pill {
            background: #fef3c7;
            color: #92400e;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
            border: 1px solid #f59e0b;
        }
        .el-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(3px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            z-index: 9999;
        }
        .el-modal-backdrop.active { display: flex; }
        .el-modal-card {
            background: #ffffff;
            width: 100%;
            max-width: 560px;
            max-height: 92vh;
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.25);
            animation: elPopIn 0.2s ease-out;
        }
        @keyframes elPopIn {
            from { opacity: 0; transform: scale(0.96) translateY(8px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }
        .el-modal-header {
            background: linear-gradient(135deg, #7f0000, #991b1b);
            color: #ffffff;
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .el-modal-header h3 {
            margin: 0;
            font-size: 1.08rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .el-modal-close {
            background: rgba(255, 255, 255, 0.15);
            border: none;
            color: #ffffff;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            cursor: pointer;
            display: grid;
            place-items: center;
        }
        .el-modal-close:hover { background: rgba(255, 255, 255, 0.28); }
        .el-modal-tabs {
            display: flex;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
            padding: 0 20px;
            gap: 16px;
        }
        .el-tab-btn {
            padding: 11px 4px;
            border: none;
            background: transparent;
            font-weight: 600;
            font-size: 0.88rem;
            color: #64748b;
            border-bottom: 2.5px solid transparent;
            cursor: pointer;
        }
        .el-tab-btn.active {
            color: #8b0000;
            border-bottom-color: #8b0000;
        }
        .el-modal-body { padding: 20px; overflow-y: auto; }
        .el-form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 14px;
        }
        .el-form-group { margin-bottom: 14px; }
        .el-form-group label {
            display: block;
            font-size: 0.83rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        .el-input, .el-select, .el-textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.9rem;
            color: #0f172a;
            background: #ffffff;
            box-sizing: border-box;
        }
        .el-input[readonly] {
            background: #f1f5f9;
            color: #475569;
            cursor: not-allowed;
        }
        .el-input:focus, .el-select:focus, .el-textarea:focus {
            outline: none;
            border-color: #8b0000;
            box-shadow: 0 0 0 3px rgba(139, 0, 0, 0.1);
        }
        .el-notes-wrapper {
            overflow: hidden;
            max-height: 0;
            opacity: 0;
            transition: max-height 0.25s ease, opacity 0.2s ease, margin 0.2s ease;
            margin-bottom: 0;
        }
        .el-notes-wrapper.open {
            max-height: 180px;
            opacity: 1;
            margin-bottom: 14px;
        }
        .el-char-count {
            text-align: right;
            font-size: 0.75rem;
            color: #64748b;
            margin-top: 4px;
        }
        .el-modal-footer {
            padding: 14px 20px;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        .el-btn-cancel {
            padding: 9px 16px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #475569;
            font-weight: 600;
            cursor: pointer;
        }
        .el-btn-submit {
            padding: 9px 18px;
            border-radius: 8px;
            border: none;
            background: #8b0000;
            color: #ffffff;
            font-weight: 600;
            cursor: pointer;
        }
        .el-btn-submit:hover { background: #700000; }
        .el-btn-submit:disabled { opacity: 0.6; cursor: not-allowed; }

        /* Dark Mode support */
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .profile-breadcrumb { color: #94a3b8; }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .profile-breadcrumb a { color: #e2e8f0; }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .profile-breadcrumb a:hover { background: rgba(225, 29, 72, 0.2); color: #fda4af; }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .worker-subtitle,
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .profile-meta-note,
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .kpi-context-note { color: #94a3b8; }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .worker-meta-list,
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .task-empty-hint {
            background: #0f172a;
            border-color: #334155;
            color: #cbd5e1;
        }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .worker-meta-row strong { color: #f8fafc; }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .worker-status-pill {
            background: #1e293b;
            color: #cbd5e1;
            border-color: #334155;
        }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .worker-plot-label {
            background: rgba(15, 23, 42, 0.92);
            color: #f8fafc;
            border-color: #334155;
        }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-modal-card {
            background: #1e293b;
            color: #f1f5f9;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.55);
        }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-modal-body { background: #1e293b; }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-summary-text { color: #cbd5e1; }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-filter-select,
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-table-wrap,
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-table {
            background: #0f172a;
            color: #f1f5f9;
            border-color: #334155;
        }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-table th {
            background: #1e293b;
            color: #e2e8f0;
            border-bottom-color: #334155;
        }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-table td {
            color: #e2e8f0;
            border-bottom-color: #1e293b;
        }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-modal-footer {
            background: #0f172a;
            border-top-color: #334155;
        }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-modal-footer .el-btn-cancel {
            background: #1e293b;
            color: #e2e8f0;
            border-color: #475569;
        }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-modal-footer .el-btn-cancel:hover { background: #334155; }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-score-pill,
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-delta-pill.up {
            background: rgba(22, 163, 74, 0.2);
            color: #4ade80;
        }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-delta-pill.down {
            background: rgba(225, 29, 72, 0.22);
            color: #fda4af;
        }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-delta-pill.flat {
            background: #334155;
            color: #cbd5e1;
        }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .kpi-past-records-btn:hover {
            background: #ffffff;
            color: rgb(107, 0, 0);
        }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-table tbody tr { background: #0f172a; }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-table tbody tr:hover,
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-table tbody tr:hover td {
            background: #1e293b !important;
            color: #f8fafc;
        }
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-table td.empty-cell,
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .pr-table tbody tr:hover td.empty-cell {
            background: #0f172a !important;
            color: #94a3b8;
        }

        /* Hover & focus Edit Profile */
        .edit-profile-button:hover,
        .edit-profile-button:focus-visible {
            background: linear-gradient(135deg, #7f1d1d 0%, #b91c1c 100%);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(127, 29, 29, 0.35);
        }

        /* Dark Mode: Staff ID & kad salinan */
        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .worker-card-body--copyable {
            background: #0f172a;
        }

        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) #workerId {
            color: #ffffff;
            background: #881337;
            border-color: #fb7185;
        }

        :is(body.dark-mode, body.dark, [data-theme="dark"], .dark-theme) .copy-btn {
            background: #1e293b;
            color: #f8fafc;
            border-color: #475569;
        }
    </style>
@endpush

@push('svg_symbols')
    <symbol id="i-star" viewBox="0 0 24 24"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></symbol>
    <symbol id="i-history" viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5M12 7v5l4 2"/></symbol>
    <symbol id="i-copy" viewBox="0 0 24 24"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></symbol>
    <symbol id="i-tick" viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"/></symbol>
    <symbol id="i-x" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
    <symbol id="i-arrow-up" viewBox="0 0 24 24"><path d="M12 19V5M5 12l7-7 7 7"/></symbol>
    <symbol id="i-arrow-down" viewBox="0 0 24 24"><path d="M12 5v14M19 12l-7 7-7-7"/></symbol>
    <symbol id="i-arrow-left" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></symbol>
    <symbol id="i-minus" viewBox="0 0 24 24"><path d="M5 12h14"/></symbol>
    <symbol id="i-medal" viewBox="0 0 24 24"><path d="M7.2 15 2.7 7.1a2 2 0 0 1 .1-2.2L4.4 2.8A2 2 0 0 1 6 2h12a2 2 0 0 1 1.6.8l1.6 2.1a2 2 0 0 1 .1 2.2L16.8 15"/><path d="M11 12 5.1 2.2M13 12l5.9-9.8M8 7h8"/><circle cx="12" cy="17" r="5"/></symbol>
    <symbol id="i-edit" viewBox="0 0 24 24"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></symbol>
    <symbol id="i-briefcase" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></symbol>
    <symbol id="i-id" viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="8" cy="11" r="2"/><path d="M14 10h4M14 14h4M5 16c.5-1.5 1.5-2 3-2s2.5.5 3 2"/></symbol>
    <symbol id="i-chart" viewBox="0 0 24 24"><path d="M3 3v18h18"/><path d="M8 17v-4M13 17V8M18 17v-7"/></symbol>
    <symbol id="i-list" viewBox="0 0 24 24"><rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2M9 12h6M9 16h4"/></symbol>
    <symbol id="i-alert-circle" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></symbol>
@endpush

@section('content')
    @php
        $currentUser = $user ?? Auth::user();
        $roleSource  = $navUser ?? $currentUser;
        $navRole     = strtoupper(trim($roleSource->role ?? 'STAFF'));
        $deptLabel   = $currentUser->department->department_name ?? ($currentUser->department_name ?? 'Management');

        $dashboardRoute = match($navRole) {
            'HR'     => Route::has('hr.dashboard') ? route('hr.dashboard') : null,
            'LEADER' => Route::has('leader.dashboard') ? route('leader.dashboard') : null,
            default  => null,
        };
    @endphp

    <div class="profile-context-bar reveal" style="--i:1">
        <nav class="profile-breadcrumb" aria-label="Breadcrumb">
            @if ($dashboardRoute)
                <a href="{{ $dashboardRoute }}">
                    <svg class="icon" aria-hidden="true"><use href="#i-arrow-left"/></svg>
                    Dashboard
                </a>
                <span aria-hidden="true">/</span>
            @endif
            <span>Staff Profile</span>
        </nav>
        <span class="profile-meta-note">Department: <strong>{{ $deptLabel }}</strong></span>
    </div>

    <h1 class="page-title reveal" style="--i:2">STAFF PROFILE</h1>

    <!-- ============================== MAIN CONTENT ============================== -->
    <main class="content" id="main">

        <!-- ========== LEFT PROFILE CARD ========== -->
        <section class="profile-card reveal" style="--i:3" aria-label="Worker profile">
            <div class="profile-image" id="profileImageWrapper" style="cursor: pointer;" title="Click to change profile picture" onclick="document.getElementById('workerPhotoInput').click()">
                <svg id="cardDefaultAvatarSvg" width="55" height="55" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
                <img id="cardUserProfilePic" alt="Worker profile picture" class="card-avatar-img" style="display: none;" onerror="showCardAvatarFallback()">
                <input type="file" id="workerPhotoInput" accept="image/png,image/jpeg,image/webp" style="display: none;">
            </div>

            <h2 class="worker-name" id="workerName">{{ $currentUser->full_name ?? $currentUser->name ?? 'Worker Name' }}</h2>
            <p class="worker-subtitle" id="workerDeptSubtitle">{{ $deptLabel }} Department</p>
            <div class="worker-status-pill" id="workerTierPill">Evaluating KPI</div>

            <div class="worker-info">
                <div class="worker-card">
                    <div class="worker-card-header">
                        <svg class="icon" aria-hidden="true"><use href="#i-briefcase"/></svg>
                        <strong>Positions</strong>
                    </div>
                    <div class="worker-card-body" id="positionsContainer"></div>
                </div>
            </div>

            <div class="worker-info">
                <div class="worker-card">
                    <div class="worker-card-header">
                        <svg class="icon" aria-hidden="true"><use href="#i-id"/></svg>
                        <strong>Staff ID</strong>
                    </div>
                    <div class="worker-card-body worker-card-body--copyable">
                        <div class="id-row">
                            <span id="workerId">{{ $currentUser->worker_id ?? 'ILM1234' }}</span>
                            <button type="button" class="copy-btn" id="copyIdBtn" aria-label="Copy Staff ID" title="Copy Staff ID">
                                <svg class="icon" aria-hidden="true"><use href="#i-copy"/></svg>
                            </button>
                        </div>
                        <div class="copy-feedback" id="copyFeedback" role="status" aria-live="polite"></div>
                    </div>
                </div>
            </div>

            <div class="worker-meta-list" aria-label="Profile metadata">
                <div class="worker-meta-row">
                    <span>Department</span>
                    <strong>{{ $deptLabel }}</strong>
                </div>
                <div class="worker-meta-row">
                    <span>Evaluation Cycle</span>
                    <strong id="metaCycleLabel">{{ date('Y') }} (Q1–Q4)</strong>
                </div>
            </div>

            <a href="{{ Route::has('profile.edit') ? route('profile.edit') : url('/profile') }}" class="edit-profile-button">
                <svg class="icon" aria-hidden="true"><use href="#i-edit"/></svg>Edit Profile
            </a>
        </section>

        <!-- ========== RIGHT CONTENT (UNIFIED & STANDARDIZED) ========== -->
        <section class="right-content">

            <!-- 1. UNIFIED KPI PERFORMANCE (SCORES + QUARTERLY TREND) -->
            <div class="kpi-section reveal" style="--i:4" aria-labelledby="kpiPerfHeading">
                <h2 class="section-heading section-heading--split" id="kpiPerfHeading">
                    <span class="section-heading-title">
                        <svg class="icon" aria-hidden="true"><use href="#i-chart"/></svg>KPI Performance
                    </span>
                    <button type="button" class="kpi-past-records-btn" id="openPastRecordsModalBtn" aria-label="See Past Records">
                        <svg class="icon" aria-hidden="true"><use href="#i-history"/></svg>
                        <span>See Past Records</span>
                    </button>
                </h2>

                <div class="kpi-content">
                    <div class="kpi-card">
                        <div class="kpi-title">Current KPI Score</div>
                        <div class="kpi-score" id="kpiCurrentVal">{{ round($kpiScores->user_score ?? 0) }}%</div>
                        <div class="progress-track" role="progressbar" aria-label="Current KPI score" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ round($kpiScores->user_score ?? 0) }}" id="kpiCurrentTrack">
                            <div class="progress-bar" id="kpiCurrentBar"></div>
                        </div>
                        <span class="kpi-chip" id="kpiCurrentChip" hidden></span>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-title">Department KPI Score</div>
                        <div class="kpi-score" id="kpiDeptVal">{{ round($kpiScores->dept_score ?? 0) }}%</div>
                        <div class="progress-track" role="progressbar" aria-label="Department KPI score" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ round($kpiScores->dept_score ?? 0) }}" id="kpiDeptTrack">
                            <div class="progress-bar" id="kpiDeptBar"></div>
                        </div>
                        <span class="kpi-chip" id="kpiDeptChip" hidden></span>
                    </div>

                    <div class="kpi-card">
                        <div class="kpi-title">Company KPI Score</div>
                        <div class="kpi-score" id="kpiCompanyVal">{{ round($kpiScores->company_score ?? 0) }}%</div>
                        <div class="progress-track" role="progressbar" aria-label="Company KPI score" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ round($kpiScores->company_score ?? 0) }}" id="kpiCompanyTrack">
                            <div class="progress-bar" id="kpiCompanyBar"></div>
                        </div>
                        <span class="kpi-chip" id="kpiCompanyChip" hidden></span>
                    </div>
                </div>

                <!-- Embedded Quarterly Trend -->
                <div class="kpi-trend-body kpi-trend-embedded">
                    <div class="kpi-trend-header-row">
                        <div>
                            <h3>Quarterly KPI Trend (Q1–Q4)</h3>
                            <span class="kpi-context-note">Hover or focus each quarter point for exact score</span>
                        </div>
                        <div class="kpi-trend-legend">
                            <span><i></i> KPI Progress (%)</span>
                        </div>
                    </div>

                    <div class="worker-line-chart">
                        <div class="worker-y-axis" aria-hidden="true">
                            <span style="--p:0%">100</span>
                            <span style="--p:20%">80</span>
                            <span style="--p:40%">60</span>
                            <span style="--p:60%">40</span>
                            <span style="--p:80%">20</span>
                            <span style="--p:100%">0</span>
                        </div>

                        <div class="worker-chart-area" id="workerTrendChart" role="group" aria-label="Quarterly KPI progress">
                            <div class="worker-grid-line g-100"></div>
                            <div class="worker-grid-line g-80"></div>
                            <div class="worker-grid-line g-60"></div>
                            <div class="worker-grid-line g-40"></div>
                            <div class="worker-grid-line g-20"></div>
                            <div class="worker-grid-line g-0"></div>

                            <svg class="worker-trend-svg" viewBox="0 0 400 160" preserveAspectRatio="none" aria-hidden="true">
                                <defs>
                                    <linearGradient id="workerTrendFill" x1="0" y1="0" x2="0" y2="1">
                                        <stop offset="0" stop-color="#e11d48" stop-opacity="0.18"/>
                                        <stop offset="1" stop-color="#e11d48" stop-opacity="0"/>
                                    </linearGradient>
                                </defs>
                                <path id="workerTrendArea" d="" fill="url(#workerTrendFill)"/>
                                <polyline id="workerTrendPolyline" points="" fill="none" stroke="#e11d48" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/>
                            </svg>

                            <div id="workerTrendDots"></div>

                            <div class="worker-x-axis" aria-hidden="true">
                                <span style="left:5%">Q1</span>
                                <span style="left:35%">Q2</span>
                                <span style="left:65%">Q3</span>
                                <span style="left:95%">Q4</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. TASK OVERVIEW -->
            <div class="job-report reveal" style="--i:5" aria-labelledby="taskOverviewHeading">
                <h2 class="section-heading" id="taskOverviewHeading">
                    <span class="section-heading-title">
                        <svg class="icon" aria-hidden="true"><use href="#i-list"/></svg>Task Overview
                    </span>
                </h2>

                <div class="job-summary-grid" id="jobSummaryGrid" aria-label="Task summary">
                    <div class="job-stat-card complete">
                        <div class="job-stat-top">
                            <span>Completed Tasks</span>
                            <span class="job-stat-dot" aria-hidden="true"></span>
                        </div>
                        <div class="job-stat-num" id="statTaskComplete">0</div>
                        <div class="job-stat-sub" id="statTaskCompleteSub">0% of 0 total tasks</div>
                    </div>

                    <div class="job-stat-card incomplete">
                        <div class="job-stat-top">
                            <span>Incomplete Tasks</span>
                            <span class="job-stat-dot" aria-hidden="true"></span>
                        </div>
                        <div class="job-stat-num" id="statTaskIncomplete">0</div>
                        <div class="job-stat-sub" id="statTaskIncompleteSub">In Progress &amp; Pending</div>
                    </div>

                    <div class="job-stat-card easy">
                        <div class="job-stat-top">
                            <span>Easy Tasks</span>
                            <span class="job-stat-dot" aria-hidden="true"></span>
                        </div>
                        <div class="job-stat-num" id="statTaskEasy">0</div>
                        <div class="job-stat-sub" id="statTaskEasySub">Standard complexity</div>
                    </div>

                    <div class="job-stat-card hard">
                        <div class="job-stat-top">
                            <span>Hard Tasks</span>
                            <span class="job-stat-dot" aria-hidden="true"></span>
                        </div>
                        <div class="job-stat-num" id="statTaskHard">0</div>
                        <div class="job-stat-sub" id="statTaskHardSub">High complexity</div>
                    </div>
                </div>

                <p class="task-empty-hint" id="taskEmptyHint">
                    No tasks are assigned for this cycle yet. Current KPI score reflects leader/system evaluation independently from task counts.
                </p>

                <!-- Overall Completion Bar -->
                <div class="task-progress-footer">
                    <div class="task-progress-meta">
                        <span class="task-progress-label">Overall Completion Rate</span>
                        <span class="task-progress-pct" id="taskOverallPct">0%</span>
                    </div>
                    <div class="progress-track task-progress-track" role="progressbar" aria-label="Overall task completion rate" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="taskOverallTrack">
                        <div class="progress-bar" id="taskOverallBar" style="--w:0%"></div>
                    </div>
                </div>
            </div>

        </section>
    </main>
@endsection

@push('modals')
    <!-- ==================== EMERGENCY LEAVE POPUP MODAL ==================== -->
    <div class="el-modal-backdrop" id="emergencyLeaveModal" role="dialog" aria-modal="true" aria-labelledby="elModalTitle">
        <div class="el-modal-card">
            <div class="el-modal-header">
                <h3 id="elModalTitle">
                    <svg class="icon" aria-hidden="true"><use href="#i-alert-circle"/></svg>
                    Emergency Leave Request
                </h3>
                <button type="button" class="el-modal-close" id="closeEmergencyLeaveModalBtn" aria-label="Close modal">
                    <svg class="icon" aria-hidden="true"><use href="#i-x"/></svg>
                </button>
            </div>

            <div class="el-modal-tabs">
                <button type="button" class="el-tab-btn active" data-el-tab="form">New Request</button>
                <button type="button" class="el-tab-btn" data-el-tab="history">
                    My History (<span id="elHistoryCount">0</span>)
                </button>
            </div>

            <!-- TAB 1: NEW REQUEST -->
            <form id="emergencyLeaveForm" style="display: flex; flex-direction: column; overflow: hidden;">
                <div class="el-modal-body">
                    <div class="el-form-row">
                        <div class="el-form-group" style="margin-bottom: 0;">
                            <label for="elWorkerName">Worker Name</label>
                            <input type="text" id="elWorkerName" class="el-input" value="{{ (($user ?? Auth::user())->full_name ?? ($user ?? Auth::user())->name ?? 'Worker Name') }} ({{ ($user ?? Auth::user())->worker_id ?? 'ILM1234' }})" readonly>
                        </div>
                        <div class="el-form-group" style="margin-bottom: 0;">
                            <label for="elDepartment">Department</label>
                            <input type="text" id="elDepartment" class="el-input" value="{{ ($user ?? Auth::user())->department->department_name ?? (($user ?? Auth::user())->department_name ?? 'General') }}" readonly>
                        </div>
                    </div>

                    <div class="el-form-group">
                        <label for="elLeaveDate">Emergency Leave Date <span style="color:#dc2626;">*</span></label>
                        <input type="date" id="elLeaveDate" name="leave_date" class="el-input" max="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="el-form-group">
                        <label for="elReason">Emergency Reason <span style="color:#dc2626;">*</span></label>
                        <select id="elReason" name="reason" class="el-select" required>
                            <option value="" disabled selected>-- Select emergency reason --</option>
                            <option value="Medical / Hospitalization">Medical / Hospitalization</option>
                            <option value="Family Emergency">Family Emergency</option>
                            <option value="Accident / Vehicle Breakdown">Accident / Vehicle Breakdown</option>
                            <option value="Natural Disaster">Natural Disaster</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>

                    <div class="el-notes-wrapper" id="elNotesWrapper">
                        <label for="elNotes" style="display:block; font-size:0.83rem; font-weight:600; color:#334155; margin-bottom:6px;">
                            Additional Notes <span style="color:#dc2626;">*</span>
                        </label>
                        <textarea id="elNotes" name="notes" class="el-textarea" rows="3" maxlength="200" placeholder="Please specify details (max 200 characters)..."></textarea>
                        <div class="el-char-count"><span id="elNotesCount">0</span> / 200</div>
                    </div>
                </div>

                <div class="el-modal-footer">
                    <button type="button" class="el-btn-cancel" id="cancelEmergencyLeaveBtn">Cancel</button>
                    <button type="submit" class="el-btn-submit" id="submitEmergencyLeaveBtn">Submit to HR</button>
                </div>
            </form>

            <!-- TAB 2: HISTORY -->
            <div id="emergencyLeaveHistoryPane" style="display: none; flex-direction: column; overflow: hidden;">
                <div class="el-modal-body">
                    <div class="el-history-list" id="elHistoryList">
                        <div style="text-align:center; color:#64748b; padding:24px;">No emergency leave records yet.</div>
                    </div>
                </div>
                <div class="el-modal-footer">
                    <button type="button" class="el-btn-cancel" id="closeHistoryPaneBtn">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== PAST PERFORMANCE RECORDS POPUP MODAL ==================== -->
    <div class="pr-modal-backdrop" id="pastRecordsModal" role="dialog" aria-modal="true" aria-labelledby="prModalTitle">
        <div class="pr-modal-card">
            <div class="pr-modal-header">
                <h3 id="prModalTitle">
                    <svg class="icon" aria-hidden="true"><use href="#i-history"/></svg>
                    Past Performance Records
                </h3>
                <button type="button" class="pr-modal-close" id="closePastRecordsModalBtn" aria-label="Close modal">
                    <svg class="icon" aria-hidden="true"><use href="#i-x"/></svg>
                </button>
            </div>

            <div class="pr-modal-body">
                <div class="pr-toolbar">
                    <span class="pr-summary-text" id="prSummaryText">Historical KPI evaluations</span>
                    <select id="prPeriodFilter" class="pr-filter-select" aria-label="Filter past performance period">
                        <option value="all">All Periods</option>
                    </select>
                </div>

                <div class="pr-table-wrap">
                    <table class="pr-table" aria-label="Past performance records">
                        <thead>
                            <tr>
                                <th>Period</th>
                                <th>KPI Score</th>
                                <th>Change</th>
                                <th>Tasks Completed</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody id="prHistoryTbody">
                            <tr>
                                <td colspan="5" class="empty-cell">No past performance records found.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="pr-modal-footer">
                <button type="button" class="el-btn-cancel" id="closePastRecordsFooterBtn">Close</button>
            </div>
        </div>
    </div>
@endpush

@push('scripts')
    <script>

        function scoreToneClass(val, bronze = 80) {
            if (val >= bronze) return 'is-high';
            if (val >= 50) return 'is-mid';
            return 'is-low';
        }

        (() => {
            const SEED = {{ \Illuminate\Support\Js::from([
                'user'             => $user ?? Auth::user(),
                'kpiScores'        => $kpiScores ?? null,
                'kpiTrend'         => $kpiTrend ?? null,
                'setting'          => $setting ?? null,
                'jobs'             => $jobs ?? [],
                'emergencyLeaves'  => $emergencyLeaves ?? [],
                'pastRecords'      => $performanceHistory ?? ($kpiHistory ?? ($previousPerformance ?? [])),
                'assetBase'        => asset(''),
                'storageBase'      => asset('storage') . '/',
            ]) }};

            const $ = id => document.getElementById(id);
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const icon = (name, cls = '') => `<svg class="icon ${cls}" aria-hidden="true"><use href="#i-${name}"/></svg>`;
            const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            }[c]));

            function resolvePhotoUrl(raw) {
                if (!raw) return '';
                const s = String(raw).trim();
                if (!s) return '';
                if (
                    s.startsWith('http://') ||
                    s.startsWith('https://') ||
                    s.startsWith('/') ||
                    s.startsWith('data:image/') ||
                    s.startsWith('blob:')
                ) {
                    return s;
                }
                const clean = s.replace(/^\/+/, '');
                if (clean.startsWith('uploads/') || clean.startsWith('assets/') || clean.startsWith('storage/')) {
                    return SEED.assetBase + clean;
                }
                return SEED.storageBase + clean;
            }

            function resolvePositions(u) {
                if (!u) return [];
                let list = [];
                if (Array.isArray(u.positions)) {
                    list = u.positions;
                } else if (typeof u.positions === 'string' && u.positions.trim() !== '') {
                    try {
                        const parsed = JSON.parse(u.positions);
                        list = Array.isArray(parsed) ? parsed : [u.positions];
                    } catch {
                        list = [u.positions];
                    }
                }
                list = list.filter(p => typeof p === 'string' && p.trim() !== '' && p.trim() !== '[]');
                if (!list.length) {
                    const fallback = u.designation || u.position || '';
                    if (fallback) list = [fallback];
                }
                return list;
            }

            function applyProfilePhoto(url) {
                const cardImg = $('cardUserProfilePic');
                const cardSvg = $('cardDefaultAvatarSvg');
                if (cardImg && url) {
                    cardImg.src = url;
                    cardImg.style.display = 'block';
                    if (cardSvg) cardSvg.style.display = 'none';
                } else {
                    if (cardImg) cardImg.style.display = 'none';
                    if (cardSvg) cardSvg.style.display = '';
                }
            }

            window.showCardAvatarFallback = function () {
                applyProfilePhoto('');
            };

            function fmtDate(iso) {
                if (!iso || !String(iso).includes('-')) return iso || '-';
                const [y, m, d] = String(iso).slice(0, 10).split('-');
                return d && m && y ? `${d}/${m}/${y}` : iso;
            }

            function animateCount(el, to, { suffix = '%', duration = 900 } = {}) {
                if (!el) return;
                const from = parseFloat(el.dataset.val) || 0;
                el.dataset.val = to;
                if (prefersReduced || from === to) {
                    el.textContent = Math.round(to) + suffix;
                    return;
                }
                const start = performance.now();
                const step = now => {
                    const p = Math.min((now - start) / duration, 1);
                    el.textContent = Math.round(from + (to - from) * (1 - Math.pow(1 - p, 3))) + suffix;
                    if (p < 1) requestAnimationFrame(step);
                };
                requestAnimationFrame(step);
            }

            function toast(text, type = 'success') {
                const region = $('toastRegion');
                if (!region) return;
                const el = document.createElement('div');
                el.className = 'toast ' + type;
                el.innerHTML = `${icon(type === 'success' ? 'check' : 'alert-circle')}<span>${esc(text)}</span>
                                <button type="button" aria-label="Dismiss notification">${icon('x')}</button>`;
                const close = () => { el.classList.add('out'); setTimeout(() => el.remove(), prefersReduced ? 0 : 220); };
                el.querySelector('button').addEventListener('click', close);
                region.appendChild(el);
                setTimeout(close, 3500);
            }

            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') {
                    closeElModal();
                    closePrModal();
                }
            });

            // COPY STAFF ID
            let copyFeedbackTimer = null;

            $('copyIdBtn')?.addEventListener('click', async () => {
                const btn = $('copyIdBtn');
                const code = $('workerId')?.textContent?.trim() || '';
                if (!code) return;
                try {
                    await navigator.clipboard.writeText(code);
                    btn.classList.add('copied');
                    btn.innerHTML = icon('tick');

                    const fb = $('copyFeedback');
                    if (fb) {
                        clearTimeout(copyFeedbackTimer);
                        fb.textContent = 'Copied!';
                        fb.classList.remove('is-visible');
                        void fb.offsetWidth; // reset transisi supaya animasi naik-turun main semula
                        fb.classList.add('is-visible');

                        copyFeedbackTimer = setTimeout(() => {
                            fb.classList.remove('is-visible');
                            setTimeout(() => {
                                if (!fb.classList.contains('is-visible')) fb.textContent = '';
                            }, 260);
                        }, 1500);
                    }

                    toast(`Staff ID "${code}" copied to clipboard`);
                    setTimeout(() => {
                        btn.classList.remove('copied');
                        btn.innerHTML = icon('copy');
                    }, 1800);
                } catch {
                    toast('Unable to copy Staff ID', 'error');
                }
            });

            // PROFILE PHOTO UPLOAD
            $('workerPhotoInput')?.addEventListener('change', async e => {
                const file = e.target.files?.[0];
                if (!file) return;
                if (file.size > 3 * 1024 * 1024) {
                    toast('Image must be smaller than 3MB', 'error');
                    return;
                }
                const reader = new FileReader();
                reader.onload = ev => {
                    const url = ev.target.result;
                    applyProfilePhoto(url);
                    const headImg = $('headerUserProfilePic'), headSvg = $('defaultAvatarSvg');
                    if (headImg) { headImg.src = url; headImg.style.display = 'block'; }
                    if (headSvg) headSvg.style.display = 'none';
                };
                reader.readAsDataURL(file);

                const formData = new FormData();
                formData.append('profile_photo', file);
                try {
                    const res = await fetch('/staff/profile/photo', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
                        body: formData
                    });
                    if (res.ok) {
                        toast('Profile picture updated successfully');
                    } else {
                        toast('Preview updated (save via Edit Profile to persist)');
                    }
                } catch {
                    toast('Preview updated (save via Edit Profile to persist)');
                }
            });

            // RENDER POSITIONS
            function renderPositions(positions = []) {
                const container = $('positionsContainer');
                if (!container) return;
                if (!positions.length) {
                    container.innerHTML = `<span class="no-pos-text">No position assigned</span>`;
                    return;
                }
                const lastIdx = positions.length - 1;
                container.innerHTML = positions.map((pos, idx) => {
                    const isLatest = idx === lastIdx;
                    return `<div class="position-badge-item ${isLatest ? 'latest' : ''}" style="--i:${idx}">
                        <span class="pos-icon">${icon(isLatest ? 'star' : 'history')}</span>
                        <span>${esc(pos)}</span>
                        ${isLatest ? '<span class="pos-tag">Latest</span>' : ''}
                    </div>`;
                }).join('');
            }

            // RENDER KPI SCORES & CHIPS
            let BRONZE_THRESHOLD = 80;

            function renderKpiScores(kpi = {}, thresholds = {}) {
                const cur = Math.max(0, Math.min(100, Number(kpi.current || 0)));
                const dept = Math.max(0, Math.min(100, Number(kpi.department || 0)));
                const comp = Math.max(0, Math.min(100, Number(kpi.company || 0)));

                const gold = Number(thresholds?.gold_threshold ?? 90);
                const silver = Number(thresholds?.silver_threshold ?? 85);
                const bronze = Number(thresholds?.bronze_threshold ?? 80);
                BRONZE_THRESHOLD = bronze;

                animateCount($('kpiCurrentVal'), cur);
                animateCount($('kpiDeptVal'), dept);
                animateCount($('kpiCompanyVal'), comp);

                const curTone = scoreToneClass(cur, bronze);
                const deptTone = scoreToneClass(dept, bronze);
                const compTone = scoreToneClass(comp, bronze);

                $('kpiCurrentVal')?.classList.remove('is-low', 'is-mid', 'is-high');
                $('kpiDeptVal')?.classList.remove('is-low', 'is-mid', 'is-high');
                $('kpiCompanyVal')?.classList.remove('is-low', 'is-mid', 'is-high');
                $('kpiCurrentVal')?.classList.add(curTone);
                $('kpiDeptVal')?.classList.add(deptTone);
                $('kpiCompanyVal')?.classList.add(compTone);

                const setBar = (barId, trackId, val, delay, tone) => {
                    const bar = $(barId), track = $(trackId);
                    if (bar) {
                        bar.classList.remove('is-low', 'is-mid', 'is-high');
                        bar.classList.add(tone);
                        bar.style.setProperty('--w', `${val}%`);
                        bar.style.setProperty('--d', `${delay}ms`);
                    }
                    if (track) track.setAttribute('aria-valuenow', Math.round(val));
                };
                setBar('kpiCurrentBar', 'kpiCurrentTrack', cur, 80, curTone);
                setBar('kpiDeptBar', 'kpiDeptTrack', dept, 180, deptTone);
                setBar('kpiCompanyBar', 'kpiCompanyTrack', comp, 280, compTone);

                const tierPill = $('workerTierPill');
                if (tierPill) {
                    tierPill.classList.remove('good', 'warn');
                    if (cur >= gold) { tierPill.textContent = 'Gold Tier'; tierPill.classList.add('good'); }
                    else if (cur >= silver) { tierPill.textContent = 'Silver Tier'; tierPill.classList.add('good'); }
                    else if (cur >= bronze) { tierPill.textContent = 'Bronze Tier'; tierPill.classList.add('good'); }
                    else { tierPill.textContent = 'Below Badge Range'; tierPill.classList.add('warn'); }
                }

                const curChip = $('kpiCurrentChip');
                if (curChip) {
                    curChip.hidden = false;
                    if (cur >= gold) {
                        curChip.className = 'kpi-chip gold';
                        curChip.innerHTML = `${icon('medal')} Gold tier`;
                    } else if (cur >= silver) {
                        curChip.className = 'kpi-chip silver';
                        curChip.innerHTML = `${icon('medal')} Silver tier`;
                    } else if (cur >= bronze) {
                        curChip.className = 'kpi-chip bronze';
                        curChip.innerHTML = `${icon('medal')} Bronze tier`;
                    } else {
                        curChip.className = 'kpi-chip';
                        curChip.innerHTML = `${icon('minus')} Below badge range`;
                    }
                }

                const setDiffChip = (elId, base, target, label) => {
                    const el = $(elId);
                    if (!el) return;
                    const diff = Math.round(base - target);
                    el.hidden = false;
                    if (diff > 0) {
                        el.className = 'kpi-chip up';
                        el.innerHTML = `${icon('arrow-up')} You: ${diff} pts above`;
                    } else if (diff < 0) {
                        el.className = 'kpi-chip down';
                        el.innerHTML = `${icon('arrow-down')} You: ${Math.abs(diff)} pts below`;
                    } else {
                        el.className = 'kpi-chip';
                        el.innerHTML = `${icon('minus')} On par with ${label}`;
                    }
                };
                setDiffChip('kpiDeptChip', cur, dept, 'dept');
                setDiffChip('kpiCompanyChip', cur, comp, 'company');
            }

            // RENDER QUARTERLY KPI TREND CHART
            function renderKpiTrend(trend = [0, 0, 0, 0]) {
                const poly = $('workerTrendPolyline');
                const area = $('workerTrendArea');
                const dotsWrap = $('workerTrendDots');
                if (!poly || !area || !dotsWrap) return;

                const xs = [20, 140, 260, 380];
                const xPcts = [5, 35, 65, 95];
                const labels = ['Q1', 'Q2', 'Q3', 'Q4'];
                const vals = (Array.isArray(trend) && trend.length === 4 ? trend : [0, 0, 0, 0])
                    .map(v => Math.max(0, Math.min(100, Number(v || 0))));

                const pts = vals.map((v, i) => {
                    const y = 160 - (v / 100) * 160;
                    return `${xs[i]},${y.toFixed(1)}`;
                });

                poly.setAttribute('points', pts.join(' '));
                area.setAttribute('d', `M ${xs[0]},160 L ${pts.join(' L ')} L ${xs[3]},160 Z`);

                dotsWrap.innerHTML = vals.map((v, i) => {
                    const topPct = (100 - v).toFixed(1);
                    const valText = `${Math.round(v)}%`;
                    return `<button type="button" class="worker-plot-dot" style="left:${xPcts[i]}%; top:${topPct}%; --i:${i}"
                            data-tip="${labels[i]}: ${valText}" aria-label="${labels[i]} KPI score ${valText}"></button>
                            <span class="worker-plot-label" style="left:${xPcts[i]}%; top:${topPct}%;">${valText}</span>`;
                }).join('');
            }

            // RENDER TASK OVERVIEW
            function renderTaskOverview(jobs = []) {
                const list = Array.isArray(jobs) ? jobs : [];
                const total = list.length;
                let completed = 0, incomplete = 0, easy = 0, hard = 0;

                list.forEach(j => {
                    const st = String(j.status || '').toLowerCase();
                    if (st.includes('complete') || st === 'done') completed++;
                    else incomplete++;

                    const df = String(j.difficulty || j.level || j.task_difficulty || j.complexity || '').toLowerCase();
                    if (df.includes('hard') || df.includes('high') || df.includes('susah') || df.includes('complex')) hard++;
                    else easy++;
                });

                const pct = total > 0 ? Math.round((completed / total) * 100) : 0;

                const hint = $('taskEmptyHint');
                if (hint) hint.classList.toggle('visible', total === 0);

                const overallPctEl = $('taskOverallPct');
                if (overallPctEl) {
                    overallPctEl.textContent = `${pct}%`;
                    overallPctEl.classList.remove('is-low', 'is-mid', 'is-high');
                    overallPctEl.classList.add(scoreToneClass(pct, BRONZE_THRESHOLD));
                }

                animateCount($('statTaskComplete'), completed, { suffix: '', duration: 700 });
                animateCount($('statTaskIncomplete'), incomplete, { suffix: '', duration: 700 });
                animateCount($('statTaskEasy'), easy, { suffix: '', duration: 700 });
                animateCount($('statTaskHard'), hard, { suffix: '', duration: 700 });

                if ($('statTaskCompleteSub')) $('statTaskCompleteSub').textContent = `${pct}% of ${total} total tasks`;
                if ($('taskOverallBar')) $('taskOverallBar').style.setProperty('--w', `${pct}%`);
                if ($('taskOverallTrack')) $('taskOverallTrack').setAttribute('aria-valuenow', pct);
            }

            // EMERGENCY LEAVE MODAL & HISTORY
            let leaveHistory = [];
            const elModal = $('emergencyLeaveModal');
            const elForm = $('emergencyLeaveForm');
            const elHistoryPane = $('emergencyLeaveHistoryPane');
            const elReason = $('elReason');
            const elNotesWrap = $('elNotesWrapper');
            const elNotes = $('elNotes');

            function openElModal() { elModal?.classList.add('active'); }
            function closeElModal() { elModal?.classList.remove('active'); }

            $('openEmergencyLeaveModalBtn')?.addEventListener('click', openElModal);
            $('closeEmergencyLeaveModalBtn')?.addEventListener('click', closeElModal);
            $('cancelEmergencyLeaveBtn')?.addEventListener('click', closeElModal);
            $('closeHistoryPaneBtn')?.addEventListener('click', closeElModal);
            elModal?.addEventListener('click', e => { if (e.target === elModal) closeElModal(); });

            document.querySelectorAll('.el-tab-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.el-tab-btn').forEach(b => b.classList.remove('active'));
                    btn.classList.add('active');
                    const tab = btn.dataset.elTab;
                    if (elForm) elForm.style.display = tab === 'form' ? 'flex' : 'none';
                    if (elHistoryPane) elHistoryPane.style.display = tab === 'history' ? 'flex' : 'none';
                });
            });

            elReason?.addEventListener('change', () => {
                const isOther = elReason.value === 'Other';
                elNotesWrap?.classList.toggle('open', isOther);
                if (elNotes) elNotes.required = isOther;
            });

            elNotes?.addEventListener('input', () => {
                if ($('elNotesCount')) $('elNotesCount').textContent = elNotes.value.length;
            });

            function renderLeaveHistory(list = []) {
                leaveHistory = Array.isArray(list) ? list : [];
                if ($('elHistoryCount')) $('elHistoryCount').textContent = leaveHistory.length;

                const pendingCount = leaveHistory.filter(i => String(i.status || '').toLowerCase() === 'pending').length;
                const badge = $('elPendingBadge');
                if (badge) {
                    badge.textContent = `${pendingCount} Pending`;
                    badge.style.display = pendingCount > 0 ? 'inline-block' : 'none';
                }

                const container = $('elHistoryList');
                if (!container) return;
                if (!leaveHistory.length) {
                    container.innerHTML = `<div style="text-align:center; color:#64748b; padding:24px;">No emergency leave records yet.</div>`;
                    return;
                }

                container.innerHTML = leaveHistory.map(item => {
                    const st = String(item.status || 'Pending').toLowerCase();
                    const badgeCls = st === 'approved' ? 'approved' : (st === 'rejected' ? 'rejected' : 'pending');
                    const statusLabel = st.charAt(0).toUpperCase() + st.slice(1);
                    const notesHtml = item.notes ? `<div class="el-hi-notes">${esc(item.notes)}</div>` : '';
                    return `
                        <div class="el-history-item">
                            <div class="el-hi-top">
                                <div>
                                    <p class="el-hi-reason">${esc(item.reason || 'Emergency Leave')}</p>
                                    <span class="el-hi-date">Date: ${esc(fmtDate(item.leave_date))}</span>
                                </div>
                                <span class="el-badge ${badgeCls}">${esc(statusLabel)}</span>
                            </div>
                            ${notesHtml}
                            <div class="el-hi-footer">
                                <span class="el-hi-impact-label">HR Review Status</span>
                                <span class="el-hi-impact-val">${esc(statusLabel)}</span>
                            </div>
                        </div>`;
                }).join('');
            }

            elForm?.addEventListener('submit', async e => {
                e.preventDefault();
                const submitBtn = $('submitEmergencyLeaveBtn');
                if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = 'Submitting...'; }

                const payload = {
                    leave_date: $('elLeaveDate')?.value,
                    reason: elReason?.value,
                    notes: elNotes?.value || ''
                };

                try {
                    const res = await fetch('/staff/emergency-leave', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });

                    if (res.ok) {
                        const data = await res.json().catch(() => ({}));
                        leaveHistory.unshift(data.leave || { ...payload, status: 'Pending' });
                        renderLeaveHistory(leaveHistory);
                        elForm.reset();
                        elNotesWrap?.classList.remove('open');
                        if ($('elNotesCount')) $('elNotesCount').textContent = '0';
                        toast('Emergency leave request submitted to HR');
                        closeElModal();
                    } else {
                        toast('Failed to submit request. Please try again.', 'error');
                    }
                } catch {
                    toast('Network error. Please try again.', 'error');
                } finally {
                    if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = 'Submit to HR'; }
                }
            });

            // PAST PERFORMANCE RECORDS POPUP MODAL
            let pastRecordsList = [];
            const prModal = $('pastRecordsModal');

            function openPrModal() { prModal?.classList.add('active'); }
            function closePrModal() { prModal?.classList.remove('active'); }

            $('openPastRecordsModalBtn')?.addEventListener('click', openPrModal);
            $('closePastRecordsModalBtn')?.addEventListener('click', closePrModal);
            $('closePastRecordsFooterBtn')?.addEventListener('click', closePrModal);
            prModal?.addEventListener('click', e => {
                if (e.target === prModal) closePrModal();
            });

            function normalizePastRecords(rawRecords, trendArr) {
                const list = Array.isArray(rawRecords) ? rawRecords : [];
                if (list.length) {
                    return list.map(r => ({
                        period: r.period ?? r.label ?? r.quarter ?? '-',
                        score: Math.round((Number(r.score ?? r.kpi_score ?? r.user_score ?? 0)) * 10) / 10,
                        tasks_completed: r.tasks_completed ?? r.completed_tasks ?? '-',
                        remarks: r.remarks ?? r.note ?? r.status ?? '-',
                    }));
                }
                const yr = new Date().getFullYear();
                return ['Q1', 'Q2', 'Q3', 'Q4'].map((q, idx) => ({
                    period: `${q} ${yr}`,
                    score: Math.round((Number(trendArr[idx] || 0)) * 10) / 10,
                    tasks_completed: '-',
                    remarks: 'Quarterly Record',
                }));
            }

            function renderPastRecords(records = [], selectedPeriod = 'all') {
                pastRecordsList = Array.isArray(records) ? records : [];
                const tbody = $('prHistoryTbody');
                const select = $('prPeriodFilter');
                const summary = $('prSummaryText');
                if (!tbody) return;

                if (select) {
                    const prevVal = selectedPeriod || select.value || 'all';
                    const uniquePeriods = [...new Set(pastRecordsList.map(r => String(r.period || '')).filter(Boolean))];
                    select.innerHTML = `<option value="all">All Periods</option>` +
                        uniquePeriods.map(p => `<option value="${esc(p)}">${esc(p)}</option>`).join('');
                    select.value = uniquePeriods.includes(prevVal) ? prevVal : 'all';
                }

                const activeFilter = select ? select.value : 'all';
                const rows = activeFilter === 'all'
                    ? pastRecordsList
                    : pastRecordsList.filter(r => String(r.period || '') === activeFilter);

                if (summary) {
                    summary.textContent = rows.length
                        ? `Showing ${rows.length} past record${rows.length > 1 ? 's' : ''}`
                        : 'No past performance records found';
                }

                if (!rows.length) {
                    tbody.innerHTML = `<tr><td colspan="5" class="empty-cell">No past performance records found.</td></tr>`;
                    return;
                }

                tbody.innerHTML = rows.map((item, idx) => {
                    const score = Math.max(0, Math.min(100, Number(item.score || 0)));
                    const prevItem = rows[idx + 1];
                    let deltaHtml = `<span class="pr-delta-pill flat">${icon('minus')} Baseline</span>`;

                    if (prevItem !== undefined) {
                        const prevScore = Math.max(0, Math.min(100, Number(prevItem.score || 0)));
                        const diff = Math.round((score - prevScore) * 10) / 10;
                        if (diff > 0) {
                            deltaHtml = `<span class="pr-delta-pill up">${icon('arrow-up')} +${diff}%</span>`;
                        } else if (diff < 0) {
                            deltaHtml = `<span class="pr-delta-pill down">${icon('arrow-down')} ${diff}%</span>`;
                        } else {
                            deltaHtml = `<span class="pr-delta-pill flat">${icon('minus')} 0%</span>`;
                        }
                    }

                    return `<tr>
                        <td><strong>${esc(item.period || '-')}</strong></td>
                        <td><span class="pr-score-pill">${score}%</span></td>
                        <td>${deltaHtml}</td>
                        <td>${esc(item.tasks_completed ?? '-')}</td>
                        <td>${esc(item.remarks || '-')}</td>
                    </tr>`;
                }).join('');
            }

            $('prPeriodFilter')?.addEventListener('change', e => {
                renderPastRecords(pastRecordsList, e.target.value);
            });

            // HYDRATE ALL
            function hydrateAll() {
                const u = SEED.user || {};
                const kpiObj = SEED.kpiScores || {};
                const curScore = Number(kpiObj.user_score || 0);
                const trendArr = (Array.isArray(SEED.kpiTrend) && SEED.kpiTrend.length === 4)
                    ? SEED.kpiTrend.map(v => Math.round(Number(v || 0) * 10) / 10)
                    : [
                        Math.max(0, Math.min(100, Math.round(curScore * 0.75 * 10) / 10)),
                        Math.max(0, Math.min(100, Math.round(curScore * 0.85 * 10) / 10)),
                        Math.max(0, Math.min(100, Math.round(curScore * 0.93 * 10) / 10)),
                        Math.max(0, Math.min(100, Math.round(curScore * 10) / 10)),
                    ];

                applyProfilePhoto(resolvePhotoUrl(u.profile_photo || u.profile_pic_url || ''));
                renderPositions(resolvePositions(u));
                renderKpiScores({
                    current: curScore,
                    department: Number(kpiObj.dept_score || 0),
                    company: Number(kpiObj.company_score || 0),
                }, SEED.setting || {});
                renderKpiTrend(trendArr);
                renderTaskOverview(SEED.jobs || []);
                renderLeaveHistory(SEED.emergencyLeaves || []);
                renderPastRecords(normalizePastRecords(SEED.pastRecords, trendArr), $('prPeriodFilter')?.value || 'all');
            }

            $('syncBtn')?.addEventListener('click', () => {
                const statusEl = $('syncStatus');
                const textEl = $('syncText');
                statusEl?.classList.add('loading');
                if (textEl) textEl.textContent = 'Syncing...';

                setTimeout(() => {
                    hydrateAll();
                    statusEl?.classList.remove('loading');
                    if (textEl) textEl.textContent = 'Synced just now';
                    toast('Data refreshed successfully');
                }, 600);
            });

            hydrateAll();
        })();
    </script>
@endpush