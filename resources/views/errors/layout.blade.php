<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('code') - @yield('title') | E-KPI System</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            color: #0f172a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .error-card {
            background: #ffffff;
            width: 100%;
            max-width: 460px;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.12);
            text-align: center;
            animation: popIn 0.25s ease-out;
        }
        @keyframes popIn {
            from { opacity: 0; transform: translateY(12px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        .error-header {
            background: linear-gradient(135deg, #7f0000 0%, #991b1b 100%);
            padding: 36px 24px 28px;
            color: #ffffff;
        }
        .error-badge {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            background: rgba(255, 255, 255, 0.18);
            padding: 5px 14px;
            border-radius: 999px;
            margin-bottom: 12px;
        }
        .error-code {
            font-size: 4.5rem;
            font-weight: 800;
            line-height: 1;
            letter-spacing: -2px;
        }
        .error-body {
            padding: 32px 28px 36px;
        }
        .error-title {
            font-size: 1.35rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 10px;
        }
        .error-message {
            font-size: 0.95rem;
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 28px;
        }
        .btn-group {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 22px;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
        }
        .btn-primary {
            background: #8b0000;
            color: #ffffff;
        }
        .btn-primary:hover {
            background: #700000;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(139, 0, 0, 0.25);
        }
        .btn-secondary {
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #cbd5e1;
        }
        .btn-secondary:hover {
            background: #e2e8f0;
        }
        .error-footer {
            padding: 14px 20px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            font-size: 0.78rem;
            color: #94a3b8;
        }
        @media (prefers-color-scheme: dark) {
            body {
                background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
                color: #f8fafc;
            }
            .error-card {
                background: #1e293b;
                box-shadow: 0 20px 45px rgba(0, 0, 0, 0.45);
            }
            .error-title { color: #f1f5f9; }
            .error-message { color: #94a3b8; }
            .btn-secondary {
                background: #334155;
                color: #f1f5f9;
                border-color: #475569;
            }
            .btn-secondary:hover { background: #475569; }
            .error-footer {
                background: #0f172a;
                border-top-color: #334155;
                color: #64748b;
            }
        }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-header">
            <span class="error-badge">E-KPI System</span>
            <div class="error-code">@yield('code')</div>
        </div>
        <div class="error-body">
            <h1 class="error-title">@yield('title')</h1>
            <p class="error-message">@yield('message')</p>
            <div class="btn-group">
                @hasSection('action')
                    @yield('action')
                @else
                    <a href="javascript:history.back()" class="btn btn-secondary">Go Back</a>
                    <a href="{{ url('/') }}" class="btn btn-primary">Back to Home</a>
                @endif
            </div>
        </div>
        <div class="error-footer">
            &copy; {{ date('Y') }} E-KPI System &bull; Performance Management Portal
        </div>
    </div>
</body>
</html>