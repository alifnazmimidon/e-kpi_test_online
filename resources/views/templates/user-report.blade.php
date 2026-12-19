<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Individual KPI Report - {{ $user->full_name }} ({{ $user->worker_id }})</title>
    <style>
        /* Guna gaya korporat selaras dengan leader-reports */
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 12px;
            color: #0f172a;
            background: #f1f5f9;
            margin: 0;
            padding: 20px;
        }
        .no-print {
            max-width: 210mm;
            margin: 0 auto 14px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        .btn-print {
            background: #0f172a;
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
        }
        .btn-back {
            background: #fff;
            color: #0f172a;
            border: 1px solid #cbd5e1;
            padding: 10px 16px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
            text-decoration: none;
        }

        /* Kertas A4 */
        .print-page {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            background: #fff;
            padding: 16mm;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.08);
            display: flex;
            flex-direction: column;
        }

        /* Header */
        .p-doc-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2.5px solid #0f172a;
            padding-bottom: 14px;
            margin-bottom: 18px;
            gap: 16px;
        }
        .p-brand-wrap {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .p-logo {
            width: 64px;
            height: auto;
            object-fit: contain;
        }
        .p-eyebrow {
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.08em;
            color: #475569;
        }
        .p-doc-title {
            font-size: 18px;
            font-weight: 800;
            margin: 2px 0 4px;
            color: #0f172a;
        }
        .p-doc-sub {
            margin: 0;
            font-size: 11px;
            color: #334155;
        }
        .p-meta-box {
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 10.5px;
            min-width: 190px;
        }
        .p-meta-box div {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 3px;
        }
        .p-meta-box div:last-child { margin-bottom: 0; }
        .p-meta-box span { color: #64748b; }

        /* Profil Staf */
        .p-section-title {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #0f172a;
            margin: 0 0 8px;
        }
        .p-profile-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px 20px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 18px;
        }
        .p-profile-item {
            display: flex;
            font-size: 11.5px;
        }
        .p-profile-item span {
            width: 110px;
            color: #64748b;
            font-weight: 600;
        }
        .p-profile-item strong { color: #0f172a; }

        /* Kad Ringkasan KPI */
        .p-kpis {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 18px;
        }
        .p-kpi-card {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 10px 12px;
            text-align: center;
        }
        .p-kpi-card.highlight {
            background: #0f172a;
            color: #fff;
            border-color: #0f172a;
        }
        .p-kpi-card span {
            display: block;
            font-size: 9.5px;
            text-transform: uppercase;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 4px;
        }
        .p-kpi-card.highlight span { color: #cbd5e1; }
        .p-kpi-card strong { font-size: 16px; }

        /* Jadual */
        .p-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
            font-size: 11px;
        }
        .p-table th {
            background: #0f172a;
            color: #fff;
            padding: 8px 10px;
            text-align: left;
            font-weight: 700;
        }
        .p-table td {
            border-bottom: 1px solid #cbd5e1;
            border-left: 1px solid #e2e8f0;
            border-right: 1px solid #e2e8f0;
            padding: 8px 10px;
        }
        .p-table tbody tr:nth-child(even) { background: #f8fafc; }
        .p-center { text-align: center !important; }
        .p-num { text-align: right !important; }

        /* Kotak Ulasan Leader */
        .p-remark-box {
            border: 1px solid #cbd5e1;
            border-left: 4px solid #0f172a;
            background: #f8fafc;
            padding: 10px 14px;
            border-radius: 4px;
            margin-bottom: 24px;
            font-size: 11.5px;
        }

        /* Tandatangan */
        .p-sig-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: auto;
            padding-top: 28px;
            page-break-inside: avoid;
        }
        .p-sig-box { font-size: 10.5px; }
        .p-sig-title {
            font-weight: 700;
            color: #334155;
            margin-bottom: 42px;
        }
        .p-sig-line {
            border-top: 1px solid #0f172a;
            padding-top: 6px;
        }
        .p-sig-line strong { display: block; color: #0f172a; }
        .p-sig-line span { color: #64748b; font-size: 9.5px; }

        /* Footer */
        .p-doc-footer {
            border-top: 1px solid #cbd5e1;
            margin-top: 18px;
            padding-top: 8px;
            display: flex;
            justify-content: space-between;
            font-size: 9.5px;
            color: #64748b;
        }

        /* Print Media */
        @media print {
            body { background: #fff; padding: 0; }
            .no-print { display: none; }
            .print-page {
                width: 100%;
                min-height: auto;
                box-shadow: none;
                padding: 0;
            }
            @page {
                size: A4 portrait;
                margin: 14mm;
            }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <a href="javascript:history.back()" class="btn-back">Kembali</a>
        <button type="button" class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <div class="print-page">
        <!-- HEADER -->
        <header class="p-doc-header">
            <div class="p-brand-wrap">
                <img src="{{ asset('ILMgroups-logo-4.png') }}" alt="Infinite Loop Media Sdn Bhd Logo" class="p-logo">
                <div>
                    <div class="p-eyebrow">E-KPI PERFORMANCE MANAGEMENT SYSTEM</div>
                    <h1 class="p-doc-title">INDIVIDUAL KPI EVALUATION REPORT</h1>
                    <p class="p-doc-sub">Infinite Loop Media Sdn Bhd &bull; Period: <strong>{{ $period ?? 'MARCH 2026' }}</strong></p>
                </div>
            </div>
            <div class="p-meta-box">
                <div><span>Worker ID</span><strong>{{ $user->worker_id }}</strong></div>
                <div><span>Status</span><strong>{{ $tierLabel ?? 'PENDING' }}</strong></div>
                <div><span>Generated</span><strong>{{ now()->format('d/m/Y, H:i') }}</strong></div>
            </div>
        </header>

        <!-- MAKLUMAT PENGGUNA (dari User Model) -->
        <h2 class="p-section-title">Staff Information</h2>
        <div class="p-profile-grid">
            <div class="p-profile-item"><span>Full Name</span><strong>: {{ $user->full_name }}</strong></div>
            <div class="p-profile-item"><span>Worker ID</span><strong>: {{ $user->worker_id }}</strong></div>
            <div class="p-profile-item"><span>Department</span><strong>: {{ $user->department->name ?? '-' }}</strong></div>
            <div class="p-profile-item"><span>Designation</span><strong>: {{ $user->designation ?? '-' }}</strong></div>
            <div class="p-profile-item"><span>Email</span><strong>: {{ $user->email }}</strong></div>
            <div class="p-profile-item"><span>Phone</span><strong>: {{ $user->phone ?? '-' }}</strong></div>
        </div>

        <!-- RINGKASAN SKOR KPI -->
        <h2 class="p-section-title">KPI Score Summary</h2>
        <div class="p-kpis">
            <div class="p-kpi-card">
                <span>Task (/{{ $weights['tasks'] ?? 40 }})</span>
                <strong>{{ number_format($taskScore ?? 0, 1) }}</strong>
            </div>
            <div class="p-kpi-card">
                <span>Attendance (/{{ $weights['attendance'] ?? 20 }})</span>
                <strong>{{ number_format($attScore ?? 0, 1) }}</strong>
            </div>
            <div class="p-kpi-card">
                <span>Leader (/{{ $weights['leader'] ?? 40 }})</span>
                <strong>{{ isset($leaderScore) ? number_format($leaderScore, 1) : '—' }}</strong>
            </div>
            <div class="p-kpi-card highlight">
                <span>Total KPI</span>
                <strong>{{ isset($totalScore) ? number_format($totalScore, 1) . '%' : '—' }}</strong>
            </div>
        </div>

        <!-- PECAHAN TUGASAN / KPI -->
        <h2 class="p-section-title">Evaluation Breakdown</h2>
        <table class="p-table">
            <thead>
                <tr>
                    <th class="p-center" style="width: 45px;">#</th>
                    <th>Component / Task</th>
                    <th class="p-center" style="width: 110px;">Status</th>
                    <th class="p-num" style="width: 100px;">Score / Weight</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks ?? [] as $idx => $task)
                    <tr>
                        <td class="p-center">{{ $idx + 1 }}</td>
                        <td><strong>{{ $task->title ?? $task['title'] ?? '-' }}</strong></td>
                        <td class="p-center">{{ $task->status ?? $task['status'] ?? 'COMPLETED' }}</td>
                        <td class="p-num">{{ number_format($task->score ?? $task['score'] ?? 0, 1) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-center" style="color: #64748b;">No task breakdown records for this period.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- ULASAN LEADER -->
        <div class="p-remark-box">
            <strong>Leader Justification / Remarks:</strong><br>
            {{ $remark ?: 'Tiada ulasan tambahan direkodkan.' }}
        </div>

        <!-- TANDATANGAN -->
        <div class="p-sig-grid">
            <div class="p-sig-box">
                <div class="p-sig-title">Acknowledged By (Staff):</div>
                <div class="p-sig-line">
                    <strong>{{ $user->full_name }}</strong>
                    <span>{{ $user->worker_id }} &bull; Date: _____________</span>
                </div>
            </div>
            <div class="p-sig-box">
                <div class="p-sig-title">Evaluated By (Team Leader):</div>
                <div class="p-sig-line">
                    <strong>{{ $leaderName ?? 'Team Leader' }}</strong>
                    <span>{{ $user->department->name ?? '' }} &bull; Date: _____________</span>
                </div>
            </div>
            <div class="p-sig-box">
                <div class="p-sig-title">Verified By (Human Resources):</div>
                <div class="p-sig-line">
                    <strong>Human Resources Dept.</strong>
                    <span>Authorized Sign &bull; Date: _____________</span>
                </div>
            </div>
        </div>

        <footer class="p-doc-footer">
            <div>Generated by ILM Groups E-KPI System &bull; Confidential Employee Record</div>
            <div>Worker ID: {{ $user->worker_id }}</div>
        </footer>
    </div>

</body>
</html>