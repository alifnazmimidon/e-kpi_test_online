@extends('layouts.app')

@section('title', 'Input Rating - E-KPI System')

@php($sync = true)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/leader/input-rating.css') }}">
    <style>
        /* Sembunyikan spinner kecuali ketika .loading aktif */
        .btn-spinner {
            display: none !important;
        }
        .loading .btn-spinner {
            display: inline-block !important;
            animation: spin 0.8s linear infinite;
        }
        .loading .btn-icon {
            display: none !important;
        }

        /* Gaya ikon butang biasa */
        .btn-icon {
            display: inline-block;
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.1;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        .btn-secondary,
        .btn-modal-secondary,
        .btn-primary,
        .btn-modal-primary {
            padding-left: 16px !important;
            padding-right: 16px !important;
            gap: 8px !important;
        }
        /* =========================================================
           UNIFIED E-KPI BUTTON & ICON SYSTEM
           ========================================================= */
        .btn-primary,
        .btn-secondary,
        .ux-task-save-btn,
        .btn-modal-primary,
        .btn-modal-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 40px;
            padding: 0 18px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 0.84rem;
            font-weight: 700;
            line-height: 1;
            cursor: pointer;
            transition: all 0.16s ease;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-primary,
        .ux-task-save-btn,
        .btn-modal-primary {
            background: #dc2626;
            color: #ffffff;
            border: 1.5px solid #dc2626;
            box-shadow: 0 2px 6px rgba(220, 38, 38, 0.22);
        }
        .btn-primary:hover:not(:disabled),
        .ux-task-save-btn:hover:not(:disabled),
        .btn-modal-primary:hover:not(:disabled) {
            background: #b91c1c;
            border-color: #b91c1c;
            box-shadow: 0 4px 12px rgba(185, 28, 28, 0.28);
            transform: translateY(-1px);
        }

        .btn-secondary,
        .btn-modal-secondary {
            background: #ffffff;
            color: #0f172a;
            border: 1.5px solid #cbd5e1;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .btn-secondary:hover:not(:disabled),
        .btn-modal-secondary:hover:not(:disabled) {
            background: #f8fafc;
            border-color: #94a3b8;
            color: #0f172a;
        }

        .btn-primary:disabled,
        .btn-secondary:disabled,
        .ux-task-save-btn:disabled,
        .btn-modal-primary:disabled,
        .btn-modal-secondary:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .btn-primary .icon,
        .btn-secondary .icon,
        .btn-modal-primary .icon,
        .btn-modal-secondary .icon,
        .btn-icon {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.1;
            flex-shrink: 0;
        }

        .btn-spinner { display: none; width: 16px; height: 16px; stroke: currentColor; fill: none; stroke-width: 2.1; }
        .loading .btn-spinner { display: inline-block; animation: spin 0.8s linear infinite; }
        .loading .btn-icon { display: none; }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* =========================================================
           BALANCED, BREATHABLE WORKSPACE LAYOUT
           ========================================================= */
        .main-container {
            max-width: 1360px;
            margin: 20px auto 48px;
            padding: 0 20px;
        }
        .rating-layout {
            display: grid;
            grid-template-columns: 290px 1fr;
            gap: 20px;
            align-items: start;
        }
        @media (max-width: 960px) {
            .rating-layout { grid-template-columns: 1fr; }
        }

        .team-sidebar, .rating-panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }

        .sidebar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }
        .sidebar-header h3 {
            margin: 0;
            font-size: 0.96rem;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 7px;
        }
        .sidebar-header .icon,
        .form-section-title .icon,
        .status-badge .icon,
        .member-search .icon {
            width: 16px;
            height: 16px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
        }
        .progress-badge {
            font-size: 0.72rem;
            font-weight: 800;
            padding: 3px 9px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #334155;
        }
        .progress-badge.all-done { background: #dcfce7; color: #166534; }

        .member-search { position: relative; margin-bottom: 10px; }
        .member-search .icon {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }
        .member-search input {
            width: 100%;
            height: 38px;
            padding: 0 12px 0 34px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 0.84rem;
            color: #0f172a;
            box-sizing: border-box;
        }

        .member-list { display: flex; flex-direction: column; gap: 8px; }
        .member-item {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            text-align: left;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 12px;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .member-item:hover { border-color: #cbd5e1; background: #f1f5f9; }
        .member-item.active { background: #fff1f2; border-color: #dc2626; }
        .member-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50% !important;
            background-color: #4a4a4a !important;
            border: 1.5px solid rgba(255, 255, 255, 0.65) !important;
            color: #ffffff !important;
            padding: 0 !important;
            font-weight: 800;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
            box-sizing: border-box;
        }
        .member-item.active .member-avatar {
            background-color: #4a4a4a !important;
            border: 1.5px solid rgba(255, 255, 255, 0.65) !important;
            color: #ffffff !important;
        }
        .member-details { min-width: 0; flex: 1; }
        .member-name {
            font-size: 0.85rem;
            font-weight: 700;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .member-role { font-size: 0.73rem; color: #64748b; margin: 2px 0 5px; }
        .status-tag {
            display: inline-block;
            font-size: 0.64rem;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 999px;
        }
        .status-tag.done { background: #dcfce7; color: #166534; }
        .status-tag.draft { background: #fef3c7; color: #92400e; }
        .status-tag.pending { background: #e2e8f0; color: #475569; }

        /* MEMBER HEADER */
        .member-header-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 14px;
            padding-bottom: 16px;
            margin-bottom: 18px;
            border-bottom: 1px solid #e2e8f0;
        }
        .selected-user-info { display: flex; align-items: center; gap: 13px; }
        .large-avatar {
            width: 46px;
            height: 46px;
            border-radius: 50% !important;
            background-color: #4a4a4a !important;
            border: 1.5px solid rgba(255, 255, 255, 0.65) !important;
            color: #ffffff !important;
            padding: 0 !important;
            font-size: 0.98rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
            box-sizing: border-box;
        }
        .member-avatar img,
        .large-avatar img {
            width: 100%;
            height: 100%;
            border-radius: 50% !important;
            object-fit: cover;
            display: block;
        }
        .member-avatar svg.default-user-icon {
            width: 22px !important;
            height: 22px !important;
            display: block;
        }
        .large-avatar svg.default-user-icon {
            width: 26px !important;
            height: 26px !important;
            display: block;
        }
        .member-avatar.has-photo,
        .member-item.active .member-avatar.has-photo,
        .large-avatar.has-photo {
            background: #f1f5f9 !important;
            border: 1px solid #cbd5e1 !important;
        }
        .user-text-group {
            min-width: 0;
            flex: 1 1 260px;
        }
        .user-text-group h2 { margin: 0; font-size: 1.12rem; font-weight: 800; color: #0f172a; }
        .user-text-group p { margin: 3px 0 0; font-size: 0.8rem; color: #64748b; }
        .status-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 32px;
            padding: 0 14px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 0.02em;
            line-height: 1;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .status-badge .icon {
            width: 14px;
            height: 14px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.2;
            flex-shrink: 0;
        }
        .status-badge.done {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
        .status-badge.draft {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fde68a;
        }
        .status-badge.pending {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        /* ROW 1: 2 AUTO METRIC CARDS (TASKS & ATTENDANCE) */
        .auto-metrics-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
            margin-bottom: 14px;
        }
        @media (max-width: 640px) {
            .auto-metrics-grid { grid-template-columns: 1fr; }
        }
        .metric-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 13px 16px;
        }
        .metric-label {
            display: block;
            font-size: 0.72rem;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
        }
        .metric-val-group { margin: 5px 0 7px; display: flex; align-items: baseline; gap: 4px; }
        .metric-val { font-size: 1.4rem; font-weight: 800; color: #0f172a; }
        .metric-max { font-size: 0.82rem; font-weight: 700; color: #64748b; }
        .mini-progress-bg { height: 6px; background: #e2e8f0; border-radius: 999px; overflow: hidden; }
        .mini-progress-fill { height: 100%; border-radius: 999px; }
        .mini-progress-fill.blue { background: #2563eb; }
        .mini-progress-fill.green { background: #16a34a; }

        /* ROW 2: DEDICATED FULL-WIDTH TASK WORKLOAD SECTION */
        .ux-task-editor {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 18px;
        }
        .ux-task-editor-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 10px;
        }
        .ux-task-editor-head h4 {
            margin: 0;
            font-size: 0.8rem;
            font-weight: 800;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .ux-task-editor-meta { font-size: 0.76rem; font-weight: 700; color: #475569; }
        .ux-task-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }
        @media (max-width: 720px) {
            .ux-task-grid { grid-template-columns: repeat(2, 1fr); }
        }
        .ux-task-field {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            padding: 8px 11px;
        }
        .ux-task-field label {
            display: block;
            font-size: 0.68rem;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            margin-bottom: 2px;
        }
        .ux-task-field input {
            width: 100%;
            border: none;
            font-size: 1rem;
            font-weight: 800;
            color: #0f172a;
            background: transparent;
            padding: 0;
        }
        .ux-task-field input:focus { outline: none; }
        .ux-task-field.easy-done { border-left: 3.5px solid #16a34a; }
        .ux-task-field.easy-left { border-left: 3.5px solid #f59e0b; }
        .ux-task-field.hard-done { border-left: 3.5px solid #2563eb; }
        .ux-task-field.hard-left { border-left: 3.5px solid #dc2626; }
        .ux-task-actions {
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }
        .ux-task-actions .ux-task-save-btn {
            height: 36px;
            padding: 0 14px;
            font-size: 0.8rem;
        }
        .ux-overload-chip {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            background: #fef3c7;
            color: #92400e;
            font-size: 0.72rem;
            font-weight: 800;
        }

        /* =========================================================
           ROW 3: DYNAMIC CRITERIA SLIDERS + STICKY LIVE SCORECARD
           ========================================================= */
        .criteria-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 12px;
        }
        .form-section-title {
            margin: 0;
            font-size: 0.95rem;
            font-weight: 800;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 7px;
        }
        .criteria-hint { font-size: 0.76rem; color: #64748b; font-weight: 600; }

        .eval-split-workspace {
            display: grid;
            grid-template-columns: 1.75fr 1fr;
            gap: 16px;
            align-items: start;
        }
        @media (max-width: 1080px) {
            .eval-split-workspace { grid-template-columns: 1fr; }
        }

        /* 2-column grid adapts automatically when HR adds 5th, 6th, etc. criteria */
        #criteriaListContainer {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }
        @media (max-width: 680px) {
            #criteriaListContainer { grid-template-columns: 1fr; }
        }
        .criterion-row {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 13px 14px;
            margin-bottom: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: border-color 0.16s ease, box-shadow 0.16s ease;
        }
        .criterion-row:hover {
            border-color: #cbd5e1;
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
        }
        .criterion-label {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 10px;
            font-size: 0.82rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.35;
        }
        .score-pill {
            font-size: 0.72rem;
            font-weight: 800;
            padding: 3px 9px;
            border-radius: 999px;
            background: #fee2e2;
            color: #b91c1c;
            white-space: nowrap;
            flex-shrink: 0;
            font-variant-numeric: tabular-nums;
        }
        .score-pill.empty {
            background: #e2e8f0;
            color: #64748b;
        }

        /* Unified Custom Range Slider (sepadan dengan .eval-slider) */
        .slider-wrap {
            display: flex;
            flex-direction: column;
        }
        .score-slider {
            --progress: 0%;
            width: 100%;
            height: 8px;
            margin: 2px 0 0;
            padding: 0;
            appearance: none;
            -webkit-appearance: none;
            border-radius: 999px;
            cursor: pointer;
            background: linear-gradient(
                to right,
                #dc2626 0%,
                #dc2626 var(--progress, 0%),
                #e2e8f0 var(--progress, 0%),
                #e2e8f0 100%
            );
            transition: opacity 0.16s ease;
        }
        .score-slider.unset {
            background: #e2e8f0;
        }
        .score-slider::-webkit-slider-thumb {
            appearance: none;
            -webkit-appearance: none;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #ffffff;
            border: 3px solid #dc2626;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.16);
            cursor: pointer;
            transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
        }
        .score-slider.unset::-webkit-slider-thumb {
            border-color: #94a3b8;
        }
        .score-slider:hover:not(:disabled)::-webkit-slider-thumb {
            transform: scale(1.12);
        }
        .score-slider:active:not(:disabled)::-webkit-slider-thumb {
            transform: scale(1.2);
            box-shadow: 0 0 0 6px rgba(220, 38, 38, 0.14);
        }
        .score-slider:focus-visible {
            outline: 2px solid #dc2626;
            outline-offset: 4px;
        }
        .score-slider:disabled {
            cursor: not-allowed;
            opacity: 0.55;
        }

        .score-slider::-moz-range-track {
            height: 8px;
            border-radius: 999px;
            background: transparent;
        }
        .score-slider::-moz-range-thumb {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background: #ffffff;
            border: 3px solid #dc2626;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.16);
            cursor: pointer;
        }
        .score-slider.unset::-moz-range-thumb {
            border-color: #94a3b8;
        }

        .slider-ticks {
            display: flex;
            justify-content: space-between;
            font-size: 0.68rem;
            font-weight: 600;
            color: #64748b;
            margin-top: 6px;
            font-variant-numeric: tabular-nums;
            padding: 0 2px;
        }

        /* Dark mode track & ticks */
        :is([data-theme="dark"], .dark) .score-slider {
            background: linear-gradient(
                to right,
                #ef4444 0%,
                #ef4444 var(--progress, 0%),
                #334155 var(--progress, 0%),
                #334155 100%
            );
        }
        :is([data-theme="dark"], .dark) .score-slider.unset {
            background: #334155;
        }
        :is([data-theme="dark"], .dark) .score-slider::-webkit-slider-thumb {
            background: #0f172a;
            border-color: #ef4444;
        }
        :is([data-theme="dark"], .dark) .slider-ticks {
            color: #94a3b8;
        }

        /* RIGHT STICKY LIVE SCORECARD */
        .live-scorecard-box {
            background: linear-gradient(180deg, #fff1f2 0%, #ffffff 42%);
            border: 1.5px solid #fecdd3;
            border-radius: 14px;
            padding: 15px 16px;
            position: sticky;
            top: 18px;
        }
        .scorecard-title {
            font-size: 0.74rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #9f1239;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
        }
        .scorecard-total-hero {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 8px;
            padding-bottom: 11px;
            margin-bottom: 11px;
            border-bottom: 1px dashed #fda4af;
        }
        .scorecard-total-hero strong {
            font-size: 1.9rem;
            font-weight: 900;
            color: #dc2626;
            line-height: 1;
        }
        .tier-pill {
            font-size: 0.7rem;
            font-weight: 800;
            padding: 4px 10px;
            border-radius: 999px;
            background: #e2e8f0;
            color: #334155;
            text-transform: uppercase;
        }
        .tier-pill.gold { background: #fef3c7; color: #92400e; }
        .tier-pill.silver { background: #e2e8f0; color: #1e293b; }
        .tier-pill.bronze { background: #ffedd5; color: #9a3412; }

        .scorecard-breakdown {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .scorecard-line {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.8rem;
            color: #475569;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 8px 10px;
        }
        .scorecard-line strong { color: #0f172a; font-weight: 800; }

        /* ROW 4: FULL-WIDTH JUSTIFICATION TEXTAREA + ACTION BUTTONS */
        .remarks-box {
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid #e2e8f0;
        }
        .remarks-box label {
            display: block;
            font-size: 0.84rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }
        .remarks-box textarea {
            width: 100%;
            min-height: 88px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 10px 13px;
            font-family: inherit;
            font-size: 0.86rem;
            line-height: 1.5;
            box-sizing: border-box;
            resize: vertical;
        }
        .remarks-box textarea:focus {
            outline: none;
            border-color: #dc2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.12);
        }
        .form-submit-row {
            margin-top: 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .form-submit-hint {
            font-size: 0.78rem;
            color: #64748b;
        }
        .action-buttons {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* CONFIRMATION DIALOG & ICONS */
        .dept-dialog {
            border: none;
            border-radius: 16px;
            padding: 0;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.22);
            max-width: 440px;
            width: 92%;
        }
        .dept-dialog::backdrop {
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(2px);
        }
        .confirm-body {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 22px 24px 18px;
        }
        .confirm-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #fee2e2;
            color: #dc2626;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .confirm-icon .icon {
            width: 22px;
            height: 22px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2.2;
        }
        .confirm-body h3 { margin: 0 0 6px; font-size: 1.05rem; font-weight: 800; color: #0f172a; }
        .confirm-body p { margin: 0; font-size: 0.86rem; line-height: 1.5; color: #475569; }
        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 14px 24px 18px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
        }

        /* HR LOCK / UNLOCK BANNER */
        .hr-lock-banner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            padding: 11px 16px;
            border-radius: 12px;
            margin-bottom: 14px;
            font-size: 0.84rem;
            font-weight: 600;
            background: #fef2f2;
            border: 1.5px solid #fecaca;
            color: #991b1b;
        }
        .hr-lock-banner.unlocked {
            background: #f0fdf4;
            border-color: #bbf7d0;
            color: #166534;
        }
        .hr-lock-banner a {
            background: #dc2626;
            color: #ffffff;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.76rem;
            font-weight: 700;
        }
        .hr-lock-banner.unlocked a { background: #16a34a; }

        /* =========================================================
        DARK MODE COMPATIBILITY OVERRIDES
        ========================================================= */
        [data-theme="dark"] .team-sidebar,
        [data-theme="dark"] .rating-panel,
        .dark .team-sidebar,
        .dark .rating-panel {
            background: #161b26;
            border-color: #262f40;
        }

        [data-theme="dark"] .member-item,
        [data-theme="dark"] .metric-box,
        [data-theme="dark"] .ux-task-editor,
        [data-theme="dark"] .criterion-row,
        [data-theme="dark"] .scorecard-line,
        .dark .member-item,
        .dark .metric-box,
        .dark .ux-task-editor,
        .dark .criterion-row,
        .dark .scorecard-line {
            background: #1e2534;
            border-color: #2d3748;
        }

        [data-theme="dark"] .member-avatar.has-photo,
        [data-theme="dark"] .member-item.active .member-avatar.has-photo,
        [data-theme="dark"] .large-avatar.has-photo,
        .dark .member-avatar.has-photo,
        .dark .member-item.active .member-avatar.has-photo,
        .dark .large-avatar.has-photo {
            background: #1e2534 !important;
            border-color: #334155 !important;
        }

        [data-theme="dark"] .ux-task-field,
        [data-theme="dark"] .remarks-box textarea,
        [data-theme="dark"] .member-search input,
        .dark .ux-task-field,
        .dark .remarks-box textarea,
        .dark .member-search input {
            background: #111622;
            border-color: #334155;
            color: #f1f5f9;
        }

        [data-theme="dark"] .live-scorecard-box,
        .dark .live-scorecard-box {
            background: linear-gradient(180deg, #2b1620 0%, #1e2534 55%);
            border-color: #7f1d1d;
        }

        [data-theme="dark"] .scorecard-title,
        .dark .scorecard-title {
            color: #fda4af;
        }

        [data-theme="dark"] .scorecard-total-hero,
        .dark .scorecard-total-hero {
            border-bottom-color: #7f1d1d;
        }

        [data-theme="dark"] .member-name,
        [data-theme="dark"] .user-text-group h2,
        [data-theme="dark"] .metric-val,
        [data-theme="dark"] .ux-task-field input,
        [data-theme="dark"] .criterion-label,
        [data-theme="dark"] .scorecard-line strong,
        [data-theme="dark"] .form-section-title,
        [data-theme="dark"] .sidebar-header h3,
        [data-theme="dark"] .remarks-box label,
        .dark .member-name,
        .dark .user-text-group h2,
        .dark .metric-val,
        .dark .ux-task-field input,
        .dark .criterion-label,
        .dark .scorecard-line strong,
        .dark .form-section-title,
        .dark .sidebar-header h3,
        .dark .remarks-box label {
            color: #f8fafc;
        }

        [data-theme="dark"] .btn-secondary,
        [data-theme="dark"] .btn-modal-secondary,
        .dark .btn-secondary,
        .dark .btn-modal-secondary {
            background: #1e2534;
            border-color: #334155;
            color: #f1f5f9;
        }

        [data-theme="dark"] .btn-secondary:hover:not(:disabled),
        [data-theme="dark"] .btn-modal-secondary:hover:not(:disabled),
        .dark .btn-secondary:hover:not(:disabled),
        .dark .btn-modal-secondary:hover:not(:disabled) {
            background: #283144;
            border-color: #475569;
        }

        /* =========================================================
        PREVENT DARK MODE WHITE FLASH ON CLICK / RE-RENDER
        ========================================================= */
        [data-theme="dark"] .member-item,
        [data-theme="dark"] .btn-primary,
        [data-theme="dark"] .btn-secondary,
        [data-theme="dark"] .ux-task-save-btn,
        .dark .member-item,
        .dark .btn-primary,
        .dark .btn-secondary,
        .dark .ux-task-save-btn {
            transition: border-color 0.15s ease, transform 0.12s ease, box-shadow 0.15s ease !important;
        }

        [data-theme="dark"] .member-item.active,
        .dark .member-item.active {
            background: #2b1620 !important;
            border-color: #dc2626 !important;
        }

        [data-theme="dark"] .member-item:hover:not(.active),
        .dark .member-item:hover:not(.active) {
            background: #252e40 !important;
            border-color: #3b475e !important;
        }

        /* Pastikan latar belakang asal semasa fokus/aktif tidak bertukar cerah */
        [data-theme="dark"] .rating-panel,
        [data-theme="dark"] .team-sidebar,
        [data-theme="dark"] .member-item:focus,
        [data-theme="dark"] .member-item:active,
        .dark .rating-panel,
        .dark .team-sidebar,
        .dark .member-item:focus,
        .dark .member-item:active {
            background-color: #1e2534 !important;
            outline: none;
        }

        [data-theme="dark"] .rating-panel,
        [data-theme="dark"] .team-sidebar,
        .dark .rating-panel,
        .dark .team-sidebar {
            background-color: #161b26 !important;
        }

    </style>
@endpush

@section('content')
    <main class="main-container" id="main">
        <!-- HR SUBMISSION LOCK / UNLOCK BANNER -->
        <div id="hrLockBannerWrap"></div>

        <div class="rating-layout">

            <!-- LEFT SIDEBAR -->
            <aside class="team-sidebar reveal" style="--i:2">
                <div class="sidebar-header">
                    <h3><svg class="icon" aria-hidden="true"><use href="#i-users"/></svg> Team Members</h3>
                    <span class="progress-badge" id="progressBadge">0/0 Rated</span>
                </div>
                <div class="member-search">
                    <svg class="icon" aria-hidden="true"><use href="#i-search"/></svg>
                    <input type="search" id="memberSearch" placeholder="Search member or ID..." aria-label="Search team member">
                </div>
                <div class="member-list" id="memberList" role="listbox" aria-label="Team members"></div>
            </aside>

            <!-- RIGHT EVALUATION FORM -->
            <section class="rating-panel reveal" style="--i:3" aria-live="polite">

                <!-- 1. SELECTED MEMBER INFO -->
                <div class="member-header-card">
                    <div class="selected-user-info">
                        <div class="large-avatar" id="selectedAvatar"><svg class="default-user-icon" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg></div>
                        <div class="user-text-group">
                            <h2 id="selectedName">Loading team...</h2>
                            <p id="selectedMeta">{{ $seedData['deptName'] ?? 'DEPARTMENT' }} • {{ date('F Y', mktime(0, 0, 0, $seedData['evalMonth'] ?? (int) date('n'), 1, $seedData['evalYear'] ?? (int) date('Y'))) }}</p>
                        </div>
                    </div>
                    <div class="status-badge pending" id="evalStatusBadge">
                        <svg class="icon" aria-hidden="true"><use href="#i-clock"/></svg><span>Pending Evaluation</span>
                    </div>
                </div>

                <!-- 2. COMPACT TOP METRICS + MONTHLY TASK WORKLOAD -->
                <div class="auto-metrics-grid">
                    <div class="metric-box">
                        <span class="metric-label">Tasks / E-Tracker (Auto)</span>
                        <div class="metric-val-group">
                            <strong class="metric-val" id="taskScoreVal">0.0</strong>
                            <span class="metric-max" id="taskMaxLabel">/ {{ $seedData['weights']['tasks'] ?? 40 }}%</span>
                        </div>
                        <div class="mini-progress-bg"><div class="mini-progress-fill blue" id="taskProgressBar" style="width: 0%"></div></div>
                    </div>

                    <div class="metric-box">
                        <span class="metric-label">Attendance Record (Auto)</span>
                        <div class="metric-val-group">
                            <strong class="metric-val" id="attScoreVal">0.0</strong>
                            <span class="metric-max" id="attMaxLabel">/ {{ $seedData['weights']['attendance'] ?? 20 }}%</span>
                        </div>
                        <div class="mini-progress-bg"><div class="mini-progress-fill green" id="attProgressBar" style="width: 0%"></div></div>
                    </div>
                </div>

                <!-- 3. ROW 2: DEDICATED FULL-WIDTH MONTHLY TASK WORKLOAD -->
                <div class="ux-task-editor" id="taskWorkloadEditor">
                    <div class="ux-task-editor-head">
                        <h4><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/>Monthly Task Workload (Easy = 1 pt • Hard = 2 pts)</h4>
                        <span class="ux-task-editor-meta" id="taskPointsSummary">0 / 0 pts completed</span>
                    </div>
                    <div class="ux-task-grid">
                        <div class="ux-task-field easy-done">
                            <label for="inpEasyDone">Easy Completed</label>
                            <input type="number" id="inpEasyDone" min="0" max="100" value="0">
                        </div>
                        <div class="ux-task-field easy-left">
                            <label for="inpEasyPending">Easy Remaining</label>
                            <input type="number" id="inpEasyPending" min="0" max="100" value="0">
                        </div>
                        <div class="ux-task-field hard-done">
                            <label for="inpHardDone">Hard Completed</label>
                            <input type="number" id="inpHardDone" min="0" max="100" value="0">
                        </div>
                        <div class="ux-task-field hard-left">
                            <label for="inpHardPending">Hard Remaining</label>
                            <input type="number" id="inpHardPending" min="0" max="100" value="0">
                        </div>
                    </div>
                    <div class="ux-task-actions">
                        <div id="taskOverloadBadge"></div>
                        <button type="button" class="ux-task-save-btn" id="btnSaveTasks">Update Task Workload</button>
                    </div>
                </div>

                <!-- 4. ROW 3: DYNAMIC CRITERIA SLIDERS + STICKY LIVE SCORECARD -->
                <form class="criteria-form" id="ratingForm" novalidate>
                    <div class="criteria-header">
                        <h3 class="form-section-title"><svg class="icon" aria-hidden="true"><use href="#i-star"/></svg> Leader Qualitative Evaluation</h3>
                        <span class="criteria-hint" id="criteriaHint">Score each criterion from 0 – 10</span>
                    </div>

                    <div class="eval-split-workspace">
                        <!-- LEFT: DYNAMIC 2-COLUMN SLIDERS -->
                        <div id="criteriaListContainer"></div>

                        <!-- RIGHT: STICKY LIVE KPI SCORECARD -->
                        <aside class="live-scorecard-box" aria-label="Live KPI Calculation">
                            <div class="scorecard-title">
                                <span>Live Total KPI Score</span>
                                <span class="tier-pill" id="tierPill">Below Target</span>
                            </div>
                            <div class="scorecard-total-hero">
                                <strong id="totalFinalScore">0.0%</strong>
                                <span style="font-size:0.76rem;color:#64748b;font-weight:700;">/ 100.0%</span>
                            </div>
                            <div class="scorecard-breakdown">
                                <div class="scorecard-line">
                                    <span>Leader Evaluation</span>
                                    <strong id="leaderCalcScore">0.0 / {{ $seedData['weights']['leader'] ?? 40 }}%</strong>
                                </div>
                                <div class="scorecard-line">
                                    <span>Auto Metrics (Tasks + Att.)</span>
                                    <strong id="autoCalcScore">0.0 / {{ round(($seedData['weights']['tasks'] ?? 40) + ($seedData['weights']['attendance'] ?? 20), 1) }}%</strong>
                                </div>
                            </div>
                        </aside>
                    </div>

                    <!-- 5. ROW 4: FULL-WIDTH JUSTIFICATION TEXTAREA + ACTION BAR -->
                    <div class="remarks-box">
                        <label for="leaderRemark">Evaluation Justification &amp; Remarks <span style="color:#dc2626">*</span></label>
                        <textarea id="leaderRemark" rows="3" maxlength="1000" required
                                  placeholder="Explain why you gave these ratings (e.g., key deliverables achieved, collaboration, quality of output, or areas needing improvement)..."></textarea>
                        <div class="form-submit-row">
                            <span class="form-submit-hint">Minimum 15 characters required before submitting • <strong id="remarkCharCount">0 / 1000</strong></span>
                            <div class="action-buttons" id="actionButtons">
                                <button type="button" class="btn-secondary" id="btnDraft">
                                    <svg class="btn-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>
                                    <svg class="btn-spinner" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12a9 9 0 1 1-6.2-8.6"/></svg>
                                    <span>Save Draft</span>
                                </button>
                                <button type="submit" class="btn-primary" id="btnSubmit">
                                    <svg class="btn-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                                    <svg class="btn-spinner" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12a9 9 0 1 1-6.2-8.6"/></svg>
                                    <span>Submit Evaluation</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>

            </section>

        </div>
    </main>
@endsection

@push('modals')
    <!-- CONFIRMATION DIALOG -->
    <dialog class="dept-dialog" id="confirmDialog" aria-labelledby="confirmTitle" aria-describedby="confirmDesc">
        <form method="dialog">
            <div class="confirm-body">
                <div class="confirm-icon"><svg class="icon" aria-hidden="true"><use href="#i-alert"/></svg></div>
                <div>
                    <h3 id="confirmTitle">Confirm Action</h3>
                    <p id="confirmDesc"></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" value="cancel" class="btn-modal-secondary">Cancel</button>
                <button type="submit" value="confirm" class="btn-modal-primary" id="confirmOk">Confirm</button>
            </div>
        </form>
    </dialog>

    <!-- SUBMISSION RECEIPT MODAL -->
    <dialog class="dept-dialog" id="receiptDialog" aria-labelledby="receiptTitle" style="max-width:540px;width:92%;">
        <div id="receiptPrintable" style="padding:22px 24px;font-family:inherit;color:#0f172a;">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;border-bottom:1px solid #e2e8f0;padding-bottom:14px;margin-bottom:16px;">
                <div>
                    <span style="display:inline-block;background:#dcfce7;color:#166534;font-size:0.72rem;font-weight:700;padding:3px 10px;border-radius:999px;letter-spacing:0.04em;">OFFICIAL EVALUATION RECEIPT</span>
                    <h3 id="receiptTitle" style="margin:6px 0 2px;font-size:1.15rem;font-weight:700;">KPI Evaluation Submitted</h3>
                    <p id="rcpPeriod" style="margin:0;font-size:0.82rem;color:#64748b;"></p>
                </div>
                <span id="rcpEvalId" style="font-size:0.78rem;font-weight:600;color:#64748b;background:#f1f5f9;padding:4px 9px;border-radius:6px;"></span>
            </div>

            <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:12px 14px;margin-bottom:14px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
                <div>
                    <div id="rcpStaffName" style="font-weight:700;font-size:1rem;"></div>
                    <div id="rcpStaffSub" style="font-size:0.8rem;color:#64748b;"></div>
                </div>
                <div style="text-align:right;">
                    <div style="font-size:0.72rem;color:#64748b;text-transform:uppercase;">Final Total KPI</div>
                    <div id="rcpTotalScore" style="font-size:1.35rem;font-weight:800;color:#2563eb;"></div>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;margin-bottom:14px;">
                <div style="border:1px solid #e2e8f0;border-radius:8px;padding:8px 10px;text-align:center;">
                    <div id="rcpTaskLabel" style="font-size:0.72rem;color:#64748b;">Tasks</div>
                    <strong id="rcpTaskScore" style="font-size:0.95rem;"></strong>
                </div>
                <div style="border:1px solid #e2e8f0;border-radius:8px;padding:8px 10px;text-align:center;">
                    <div id="rcpAttLabel" style="font-size:0.72rem;color:#64748b;">Attendance</div>
                    <strong id="rcpAttScore" style="font-size:0.95rem;"></strong>
                </div>
                <div style="border:1px solid #e2e8f0;border-radius:8px;padding:8px 10px;text-align:center;">
                    <div id="rcpLeaderLabel" style="font-size:0.72rem;color:#64748b;">Leader</div>
                    <strong id="rcpLeaderScore" style="font-size:0.95rem;"></strong>
                </div>
            </div>

            <div style="border:1px solid #e2e8f0;border-radius:8px;padding:10px 12px;margin-bottom:12px;font-size:0.84rem;">
                <div style="font-weight:700;margin-bottom:6px;color:#334155;">Criteria Breakdown (<span id="rcpRawSum"></span>)</div>
                <div id="rcpCriteriaRows" style="display:grid;grid-template-columns:1fr auto;gap:4px 12px;color:#475569;"></div>
            </div>

            <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:8px;padding:10px 12px;margin-bottom:12px;">
                <div style="font-size:0.74rem;font-weight:700;color:#92400e;text-transform:uppercase;margin-bottom:4px;">Leader Justification</div>
                <div id="rcpRemark" style="font-size:0.85rem;color:#1e293b;line-height:1.45;white-space:pre-wrap;"></div>
            </div>

            <div style="display:flex;justify-content:space-between;font-size:0.76rem;color:#64748b;">
                <span>Evaluated by: <strong id="rcpEvaluator"></strong></span>
                <span id="rcpTimestamp"></span>
            </div>
        </div>

        <div class="modal-footer" style="padding:12px 24px 18px;">
            <button type="button" class="btn-modal-secondary" id="btnPrintReceipt">
                <svg class="btn-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                <span>Print Receipt</span>
            </button>
            <button type="button" class="btn-modal-primary" id="btnCloseReceipt">Done</button>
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
        const icon = (name, cls = '') => `<svg class="icon ${cls}" aria-hidden="true"><use href="#i-${name}"/></svg>`;
        const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        }[c]));
        const round1 = n => Math.round(n * 10) / 10;

        const DEFAULT_USER_SVG = `<svg class="default-user-icon" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>`;

        const isValidPhoto = url => {
            const s = String(url || '').trim();
            if (!s) return false;
            const lower = s.toLowerCase();
            return lower.startsWith('http://') ||
                   lower.startsWith('https://') ||
                   s.startsWith('/') ||
                   lower.startsWith('data:image/');
        };

        const renderAvatarContent = m => {
            const photo = String(m?.photo || '').trim();
            if (isValidPhoto(photo)) {
                return `<img src="${esc(photo)}" alt="${esc(m?.name || 'Staff')}">`;
            }
            return DEFAULT_USER_SVG;
        };

        const ROUTES = {
            data: @json(route('leader.kpi.data')),
            save: @json(route('leader.kpi.save')),
            tasks: @json(route('leader.kpi.tasks')),
            reports: @json(route('leader.reports'))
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

        function toast(text, type = 'success', { duration = 3400 } = {}) {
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
            seedPayload = JSON.parse($('laravelInputRatingSeed')?.textContent || '{}');
        } catch (e) {
            console.error('Seed parse error:', e);
        }

        function getCriteriaList() {
            return Array.isArray(seedPayload.criteriaList) && seedPayload.criteriaList.length
                ? seedPayload.criteriaList
                : [
                    { key: 'q1', label: 'Work Quality & Output Accuracy', is_custom: false },
                    { key: 'q2', label: 'Problem Solving & Technical Skill', is_custom: false },
                    { key: 'q3', label: 'Teamwork & Communication', is_custom: false },
                    { key: 'q4', label: 'Initiative & Discipline', is_custom: false }
                ];
        }

        function getWeights() {
            const w = seedPayload.weights || {};
            return {
                tasks: Number(w.tasks ?? 40),
                attendance: Number(w.attendance ?? 20),
                leader: Number(w.leader ?? 40)
            };
        }

        function getHrLockState() {
            return seedPayload.hrLockState || { isSubmitted: false, isLocked: false, lockStatus: 'OPEN', quarter: 'Q1' };
        }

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
            photo: '',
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
            if (total >= t.gold)   return { cls: 'gold',   label: 'Gold Tier' };
            if (total >= t.silver) return { cls: 'silver', label: 'Silver Tier' };
            if (total >= t.bronze) return { cls: 'bronze', label: 'Bronze Tier' };
            return { cls: 'below', label: 'Below Target' };
        }

        function renderHrLockBanner() {
            const wrap = $('hrLockBannerWrap');
            if (!wrap) return;
            const lock = getHrLockState();
            const svgLock = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-2px;margin-right:6px;"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>';
            const svgUnlock = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-2px;margin-right:6px;"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/></svg>';
            if (lock.isLocked) {
                const msg = lock.lockStatus === 'REQUESTED'
                    ? `${svgLock}${lock.quarter} Report is locked while HR reviews your unlock request.`
                    : `${svgLock}${lock.quarter} Report has been submitted to HR. All task & rating edits are locked.`;
                wrap.innerHTML = `<div class="hr-lock-banner">
                    <span>${msg}</span>
                    <a href="${ROUTES.reports}">View Report / Request Unlock &rarr;</a>
                </div>`;
            } else if (lock.lockStatus === 'UNLOCKED') {
                wrap.innerHTML = `<div class="hr-lock-banner unlocked">
                    <span>${svgUnlock}HR approved your unlock request for ${lock.quarter}. Make your updates below, then re-submit on the Reports page.</span>
                    <a href="${ROUTES.reports}">Go to Reports to Re-submit &rarr;</a>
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
                <div class="criterion-row">
                    <div class="criterion-label">
                        <label id="lbl_${esc(c.key)}" for="inp_${esc(c.key)}">
                            ${idx + 1}. ${esc(c.label)}
                            ${c.is_custom ? '<span style="margin-left:6px;font-size:0.66rem;background:#fef3c7;color:#92400e;padding:2px 7px;border-radius:999px;font-weight:700;vertical-align:middle;">HR COMPONENT</span>' : ''}
                        </label>
                        <output class="score-pill empty" id="pill_${esc(c.key)}" for="inp_${esc(c.key)}">— / 10</output>
                    </div>
                    <div class="slider-wrap">
                        <input type="range" class="score-slider" id="inp_${esc(c.key)}" data-key="${esc(c.key)}"
                               min="0" max="10" step="0.5" value="0" aria-labelledby="lbl_${esc(c.key)}" style="--progress:0%">
                        <div class="slider-ticks" aria-hidden="true"><span>0</span><span>2.5</span><span>5</span><span>7.5</span><span>10</span></div>
                    </div>
                </div>
            `).join('');

            container.querySelectorAll('.score-slider').forEach(slider => {
                slider.addEventListener('input', () => {
                    const m = current();
                    if (isLocked(m)) return;
                    m.eval[slider.dataset.key] = parseFloat(slider.value);
                    renderScore();
                    renderSidebar();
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

            const filtered = state.members.filter(m => !q || m.name.toLowerCase().includes(q) || m.id.toLowerCase().includes(q));
            const list = $('memberList');
            if (!list) return;

            if (!filtered.length) {
                list.innerHTML = `<div class="empty-list">${state.members.length ? 'No members match your search.' : 'No team members assigned to this department.'}</div>`;
                return;
            }

            list.innerHTML = filtered.map(m => {
                const sub = isSubmitted(m), draft = m.status === 'DRAFT', active = m.id === state.selectedId;
                const badgeText = sub ? 'SUBMITTED' : draft ? 'DRAFT' : 'PENDING';
                const hasPhoto = isValidPhoto(m.photo);
                return `<button type="button" class="member-item ${active ? 'active' : ''}" data-id="${esc(m.id)}" role="option" aria-selected="${active}">
                    <div class="member-avatar ${hasPhoto ? 'has-photo' : ''}">${renderAvatarContent(m)}</div>
                    <div class="member-details">
                        <div class="member-name">${esc(m.name)}</div>
                        <div class="member-role">${esc(m.designation)} • ${esc(m.id)}</div>
                        <span class="status-tag ${sub ? 'done' : draft ? 'draft' : 'pending'}">${badgeText}</span>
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
                const pill   = $('pill_' + k);
                if (!slider || !pill) return;

                if (val === null || val === undefined) {
                    slider.value = 0;
                    slider.style.setProperty('--progress', '0%');
                    slider.classList.add('unset');
                    pill.textContent = '— / 10';
                    pill.classList.add('empty');
                } else {
                    const pct = Math.max(0, Math.min(100, Number(val) * 10));
                    slider.value = val;
                    slider.style.setProperty('--progress', `${pct}%`);
                    slider.classList.remove('unset');
                    pill.textContent = `${Number(val).toFixed(1)} / 10`;
                    pill.classList.remove('empty');
                }
            });

            const auto   = round1((Number(m.taskScore) || 0) + (Number(m.attendanceScore) || 0));
            const leader = leaderScore(m.eval);
            const total  = round1(auto + leader);
            const tier   = tierOf(total);

            if ($('leaderCalcScore')) $('leaderCalcScore').textContent = `${leader.toFixed(1)} / ${w.leader}%`;
            if ($('autoCalcScore')) $('autoCalcScore').textContent = `${auto.toFixed(1)} / ${round1(w.tasks + w.attendance)}%`;
            if ($('totalFinalScore')) $('totalFinalScore').textContent = `${total.toFixed(1)}%`;

            const pill = $('tierPill');
            if (pill) {
                pill.textContent = tier.label;
                pill.className = 'tier-pill ' + tier.cls;
            }

            if ($('btnSubmit') && !isLocked(m)) {
                const remarkLen = ($('leaderRemark')?.value || '').trim().length;
                $('btnSubmit').disabled = state.saving || !isComplete(m.eval) || remarkLen < 15;
            }
        }

      function renderTaskEditor(m) {
            const tb = m.taskBreakdown || {};
            const hrLocked = isHrLocked();

            const easyDone = Number(tb.easy_done ?? 0);
            const easyPending = Number(tb.easy_pending ?? 0);
            const hardDone = Number(tb.hard_done ?? 0);
            const hardPending = Number(tb.hard_pending ?? 0);

            if ($('inpEasyDone')) {
                $('inpEasyDone').value = easyDone;
                $('inpEasyDone').disabled = hrLocked;
            }
            if ($('inpEasyPending')) {
                $('inpEasyPending').value = easyPending;
                $('inpEasyPending').disabled = hrLocked;
                $('inpEasyPending').dataset.totalEasy = easyDone + easyPending;
            }
            if ($('inpHardDone')) {
                $('inpHardDone').value = hardDone;
                $('inpHardDone').disabled = hrLocked;
            }
            if ($('inpHardPending')) {
                $('inpHardPending').value = hardPending;
                $('inpHardPending').disabled = hrLocked;
                $('inpHardPending').dataset.totalHard = hardDone + hardPending;
            }
            if ($('btnSaveTasks'))   { $('btnSaveTasks').disabled = hrLocked; }

            if ($('taskPointsSummary')) {
                $('taskPointsSummary').textContent = `${tb.done_points ?? 0} / ${tb.assigned_points ?? 0} pts completed`;
            }
            if ($('taskOverloadBadge')) {
                $('taskOverloadBadge').innerHTML = tb.is_overloaded
                    ? `<span class="ux-overload-chip"><svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-2px;"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>Overload Detected (+${Number(tb.overload_bonus ?? 0).toFixed(2)}% Bonus)</span>`
                    : `<span style="font-size:0.75rem;color:#64748b;">Standard monthly workload</span>`;
            }
        }
        function renderForm() {
            const m = current(), locked = isLocked(m), hrLocked = isHrLocked(), w = getWeights();
            const periodText = `${seedPayload.evalMonth ? new Date(seedPayload.evalYear, seedPayload.evalMonth - 1, 1).toLocaleString('en-US', { month: 'long', year: 'numeric' }) : 'Current Period'}`;
            const qMeta = seedPayload.quarterMeta || { quarter: 'Q1', dueDateLabel: '-' };

            const avatarEl = $('selectedAvatar');
            if (avatarEl) {
                const hasPhoto = isValidPhoto(m.photo);
                avatarEl.classList.toggle('has-photo', hasPhoto);
                avatarEl.innerHTML = renderAvatarContent(m);
                const imgEl = avatarEl.querySelector('img');
                if (imgEl) {
                    imgEl.addEventListener('error', () => {
                        avatarEl.classList.remove('has-photo');
                        avatarEl.innerHTML = DEFAULT_USER_SVG;
                    }, { once: true });
                }
            }
            if ($('selectedName')) $('selectedName').textContent = m.name;
            if ($('selectedMeta')) $('selectedMeta').textContent = `${seedPayload.deptName || 'DEPT'} • ${m.designation} • ID: ${m.id} • ${periodText} (${qMeta.quarter} Due: ${qMeta.dueDateLabel})`;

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
                if ($('remarkCharCount')) $('remarkCharCount').textContent = `${remarkEl.value.length} / 1000`;
            }

            document.querySelectorAll('.score-slider').forEach(s => { s.disabled = locked; });

            const icoLock    = `<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>`;
            const icoCheck   = `<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>`;
            const icoDraft   = `<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>`;
            const icoPending = `<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>`;

            const badge = $('evalStatusBadge');
            if (badge) {
                if (hrLocked) {
                    badge.className = 'status-badge done';
                    badge.innerHTML = `${icoLock}<span>Locked (Submitted to HR)</span>`;
                } else if (isSubmitted(m)) {
                    badge.className = 'status-badge done';
                    badge.innerHTML = `${icoCheck}<span>Submitted</span>`;
                } else if (m.status === 'DRAFT') {
                    badge.className = 'status-badge draft';
                    badge.innerHTML = `${icoDraft}<span>Draft Saved</span>`;
                } else {
                    badge.className = 'status-badge pending';
                    badge.innerHTML = `${icoPending}<span>Pending Evaluation</span>`;
                }
            }

            if ($('criteriaHint')) {
                $('criteriaHint').textContent = hrLocked
                    ? 'Locked after HR submission — request unlock on Reports page to edit'
                    : isSubmitted(m)
                        ? 'Submitted — click Revise Evaluation to unlock'
                        : 'Score each criterion from 0 – 10';
            }

            const svgEdit   = `<svg class="btn-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>`;
            const svgSave   = `<svg class="btn-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>`;
            const svgSend   = `<svg class="btn-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>`;
            const svgLoader = `<svg class="btn-spinner" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12a9 9 0 1 1-6.2-8.6"/></svg>`;

            const actions = $('actionButtons');
            if (actions) {
                actions.innerHTML = hrLocked
                    ? `<button type="button" class="btn-secondary" disabled>Locked by HR Submission</button>`
                    : isSubmitted(m)
                        ? `<button type="button" class="btn-secondary" id="btnRevise">${svgEdit}<span>Revise Evaluation</span></button>`
                        : `<button type="button" class="btn-secondary" id="btnDraft">${svgSave}${svgLoader}<span>Save Draft</span></button>
                           <button type="submit" class="btn-primary" id="btnSubmit">${svgSend}${svgLoader}<span>Submit Evaluation</span></button>`;

                $('btnDraft')?.addEventListener('click', () => save('draft'));
                $('btnRevise')?.addEventListener('click', revise);
            }

            renderScore();
        }

        function select(id) {
            state.selectedId = id;
            renderSidebar();
            renderForm();
            if (window.innerWidth <= 900) {
                document.querySelector('.rating-panel')?.scrollIntoView({ behavior: prefersReduced ? 'auto' : 'smooth', block: 'start' });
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

            const setTxt = (id, val) => {
                const el = $(id);
                if (el) el.textContent = val;
            };

            setTxt('rcpPeriod', `${seedPayload.deptName || 'DEPT'} Department • ${receipt.period || ''}`);
            setTxt('rcpEvalId', `REF #KPI-${String(receipt.evaluationId || 0).padStart(4, '0')}`);
            setTxt('rcpStaffName', receipt.staffName || '');
            setTxt('rcpStaffSub', `${receipt.designation || 'Staff'} • Staff ID: ${receipt.workerId || ''}`);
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
            const rowsEl = $('rcpCriteriaRows');
            if (rowsEl) {
                rowsEl.innerHTML = cList.map((item, idx) => `
                    <span>${idx + 1}. ${esc(item.label)}</span>
                    <strong>${Number(c[item.key] || 0).toFixed(1)} / 10</strong>
                `).join('');
            }

            setTxt('rcpRemark', receipt.remark || '-');
            setTxt('rcpEvaluator', receipt.evaluatedBy || (seedPayload.leader?.name ?? 'Team Leader'));
            setTxt('rcpTimestamp', receipt.submittedAt || '');

            if (typeof dlg.showModal === 'function') {
                dlg.showModal();
            }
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
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Saving...';
            }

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
                toast(`Task workload updated for ${m.name} (${resData.breakdown?.score ?? 0}%).`);
            } catch (err) {
                toast(err.message || 'Could not update task workload.', 'error');
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btn.textContent = 'Update Task Workload';
                }
            }
        }

        async function save(kind) {
            const m = current();
            if (!m.id || isHrLocked()) return;
            const remarkText = ($('leaderRemark')?.value || '').trim();
            m.remark = remarkText;

            if (kind === 'submit') {
                if (!isComplete(m.eval)) {
                    return toast('Please score all evaluation criteria before submitting.', 'error');
                }
                if (remarkText.length < 15) {
                    $('leaderRemark')?.focus();
                    return toast('Please enter a justification (minimum 15 characters) explaining why this rating was given.', 'error');
                }
            }

            if (kind === 'submit') {
                const ok = await confirmAction({
                    title: 'Submit Final Evaluation?',
                    desc: `Submit KPI evaluation for ${m.name} (${round1((Number(m.taskScore) || 0) + (Number(m.attendanceScore) || 0) + leaderScore(m.eval)).toFixed(1)}% total)? An official receipt will be generated.`,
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
                    body: JSON.stringify({
                        worker_id: m.id,
                        action: kind,
                        eval: m.eval,
                        remark: remarkText
                    })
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
            if (isHrLocked()) {
                return toast('Report is locked after submission to HR. Request unlock on the Reports page first.', 'error');
            }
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
                    body: JSON.stringify({
                        worker_id: m.id,
                        action: 'revise',
                        eval: m.eval,
                        remark: m.remark || ''
                    })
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
                    m.submittedAt = null;
                }

                renderSidebar();
                renderForm();
                toast(`Unlocked ${m.name}'s evaluation for revision.`, 'info');
            } catch (err) {
                toast(err.message || 'Could not unlock evaluation.', 'error');
            }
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

        async function fetchInputRatingFromBackend() {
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
                lastSync = Date.now(); syncState = 'ok';
                if (!firstLoad) toast('Evaluation data synchronized.', 'success');
            } catch (err) {
                console.error(err);
                syncState = 'error'; toast('Could not refresh evaluation data.', 'error');
            } finally {
                firstLoad = false; renderSync();
            }
        }

     document.addEventListener('DOMContentLoaded', () => {
            renderHrLockBanner();
            renderCriteriaRows();
            renderSidebar();
            renderForm();

            $('memberList')?.addEventListener('click', e => { const b = e.target.closest('.member-item'); if (b) select(b.dataset.id); });
            $('memberList')?.addEventListener('error', e => {
                if (e.target && e.target.tagName === 'IMG') {
                    const box = e.target.closest('.member-avatar');
                    if (box) {
                        box.classList.remove('has-photo');
                        box.innerHTML = DEFAULT_USER_SVG;
                    }
                }
            }, true);
            $('memberSearch')?.addEventListener('input', e => { state.search = e.target.value; renderSidebar(); });
            $('btnSaveTasks')?.addEventListener('click', saveTasks);

       
            $('inpEasyDone')?.addEventListener('input', e => {
                const doneVal = Math.max(0, parseInt(e.target.value || '0', 10) || 0);
                const pendingEl = $('inpEasyPending');
                if (!pendingEl) return;

                const totalEasy = parseInt(pendingEl.dataset.totalEasy || '0', 10) || 0;
                pendingEl.value = Math.max(0, totalEasy - doneVal);
            });

      
            $('inpEasyPending')?.addEventListener('input', e => {
                const pendingVal = Math.max(0, parseInt(e.target.value || '0', 10) || 0);
                const doneVal = Math.max(0, parseInt($('inpEasyDone')?.value || '0', 10) || 0);
                e.target.dataset.totalEasy = doneVal + pendingVal;
            });

      
            $('inpHardDone')?.addEventListener('input', e => {
                const doneVal = Math.max(0, parseInt(e.target.value || '0', 10) || 0);
                const pendingEl = $('inpHardPending');
                if (!pendingEl) return;

                const totalHard = parseInt(pendingEl.dataset.totalHard || '0', 10) || 0;
                pendingEl.value = Math.max(0, totalHard - doneVal);
            });

  
            $('inpHardPending')?.addEventListener('input', e => {
                const pendingVal = Math.max(0, parseInt(e.target.value || '0', 10) || 0);
                const doneVal = Math.max(0, parseInt($('inpHardDone')?.value || '0', 10) || 0);
                e.target.dataset.totalHard = doneVal + pendingVal;
            });

            $('leaderRemark')?.addEventListener('input', e => {
                const m = current();
                m.remark = e.target.value;
                if ($('remarkCharCount')) $('remarkCharCount').textContent = `${e.target.value.length} / 1000`;
                renderScore();
            });

            $('ratingForm')?.addEventListener('submit', e => { e.preventDefault(); save('submit'); });

            $('btnCloseReceipt')?.addEventListener('click', () => $('receiptDialog')?.close());
            $('btnPrintReceipt')?.addEventListener('click', () => {
                const content = $('receiptPrintable')?.innerHTML || '';
                const win = window.open('', '_blank', 'width=680,height=760');
                if (!win) return window.print();
                win.document.write(`<!doctype html><html><head><title>KPI Evaluation Receipt</title><style>body{font-family:system-ui,-apple-system,sans-serif;padding:24px;color:#0f172a;}</style></head><body>${content}</body></html>`);
                win.document.close();
                win.focus();
                win.print();
                win.close();
            });

            $('syncBtn')?.addEventListener('click', fetchInputRatingFromBackend);
            setInterval(renderSync, 30000);
            fetchInputRatingFromBackend();
        });
    })();
    </script>
@endpush