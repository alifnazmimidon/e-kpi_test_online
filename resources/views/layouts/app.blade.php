<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'E-KPI System')</title>

    {{-- Google Font: Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Global Reset & Layout CSS --}}
    <link rel="stylesheet" href="{{ asset('css/reset.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">

    {{-- Page-Specific CSS --}}
    @stack('styles')

    {{-- Dark Mode & Global Session --}}
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
    <script src="{{ asset('js/session.js') }}?v=8"></script>

    <style>
        /* Override Font Global ke Plus Jakarta Sans */
        body, button, input, select, textarea {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', sans-serif !important;
        }

        /* =====================================================
           SLIM MATTE-BLACK SIDEBAR RAIL LAYOUT
        ===================================================== */
        :root {
            --rail-w: 76px;
            --rail-bg: #0a0a0a;
            --rail-border: #262626;
            --topbar-h: 58px;
        }

        body.has-slim-rail {
            margin: 0;
            background: #f6f6f7;
            min-height: 100vh;
        }

        html[data-theme="dark"] body.has-slim-rail {
            background: #0b1120 !important;
        }

        /* Slim Rail */
        .slim-rail {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--rail-w);
            background: var(--rail-bg);
            border-right: 1px solid var(--rail-border);
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 14px 0;
            z-index: 2500;
            color: #e4e4e7;
        }

        .rail-brand {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: #171717;
            border: 1px solid #2a2a2a;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            overflow: hidden;
            text-decoration: none;
        }
        .rail-brand img {
            width: 30px;
            height: 30px;
            object-fit: contain;
        }

        .rail-nav {
            display: flex;
            flex-direction: column;
            gap: 6px;
            width: 100%;
            align-items: center;
            flex: 1;
        }

        .rail-link {
            position: relative;
            width: 48px;
            height: 48px;
            border-radius: 10px;
            color: #a1a1aa;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 3px;
            transition: background 150ms ease, color 150ms ease;
        }
        .rail-link svg {
            width: 20px;
            height: 20px;
            stroke: currentColor;
            fill: none;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .rail-link span {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 0.02em;
            line-height: 1;
            display: none;
        }
        .rail-link:hover {
            background: #1c1c1e;
            color: #ffffff;
        }
        .rail-link.active {
            background: rgba(220, 38, 38, 0.16);
            color: #ef4444;
        }
        .rail-link.active::before {
            content: "";
            position: absolute;
            left: -14px;
            top: 10px;
            bottom: 10px;
            width: 3px;
            border-radius: 0 3px 3px 0;
            background: #dc2626;
        }

        /* Tooltip ringkas di desktop */
        @media (min-width: 769px) {
            .rail-link::after {
                content: attr(data-label);
                position: absolute;
                left: calc(100% + 12px);
                top: 50%;
                transform: translateY(-50%) translateX(-4px);
                background: #0a0a0a;
                color: #ffffff;
                border: 1px solid #2a2a2a;
                font-size: 11.5px;
                font-weight: 700;
                padding: 5px 10px;
                border-radius: 6px;
                white-space: nowrap;
                opacity: 0;
                pointer-events: none;
                transition: opacity 140ms ease, transform 140ms ease;
                z-index: 3000;
            }
            .rail-link:hover::after {
                opacity: 1;
                transform: translateY(-50%) translateX(0);
            }
        }

        .rail-bottom {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding-top: 12px;
            border-top: 1px solid #1f1f23;
        }

        /* Sync btn dalam rail */
        .rail-sync-btn {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: 1px solid #2a2a2a;
            background: #141416;
            color: #d4d4d8;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            position: relative;
            transition: border-color 150ms ease, color 150ms ease;
        }
        .rail-sync-btn:hover { border-color: #dc2626; color: #ffffff; }
        .rail-sync-dot {
            position: absolute;
            top: 7px;
            right: 7px;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #22c55e;
        }
        .sync-status.loading .rail-sync-dot { background: #f59e0b; }
        .sync-status.error .rail-sync-dot { background: #ef4444; }
        .sync-status.loading .rail-sync-btn svg { animation: spin 0.8s linear infinite; }

        /* Theme dock disepadukan ke dalam rail bawah */
        body.has-slim-rail .ekpi-theme-dock {
            position: static !important;
            left: auto !important;
            bottom: auto !important;
        }
        body.has-slim-rail .ekpi-theme-trigger {
            width: 40px;
            height: 40px;
            padding: 0;
            justify-content: center;
            border-radius: 10px;
            background: #141416;
            border: 1px solid #2a2a2a;
            color: #e4e4e7;
            box-shadow: none;
        }
        body.has-slim-rail .ekpi-theme-trigger:hover {
            border-color: #dc2626;
            transform: none;
        }
        body.has-slim-rail #ekpiThemeLabel { display: none; }
        body.has-slim-rail .ekpi-theme-popover {
            left: calc(var(--rail-w) + 8px);
            bottom: 14px;
            transform-origin: bottom left;
        }

        /* Wrapper kandungan utama di sebelah kanan rail */
        .app-main-area {
            margin-left: var(--rail-w);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Slim Top Utility Bar */
        .header.slim-header {
            width: 100% !important;
            max-width: none !important;
            height: var(--topbar-h) !important;
            margin: 0 !important;
            padding: 0 28px !important;
            border: none !important;
            border-bottom: 1px solid #e4e4e7 !important;
            border-radius: 0 !important;
            background: #ffffff !important;
            color: #0a0a0a !important;
            box-shadow: none !important;
            position: sticky;
            top: 0;
            z-index: 2000;
        }
        html[data-theme="dark"] .header.slim-header {
            background: #0f172a !important;
            border-bottom-color: #1e293b !important;
            color: #f8fafc !important;
        }
        .header.slim-header:hover { box-shadow: none !important; }
        .header.slim-header .system-title {
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.08em;
            color: #0a0a0a;
        }
        html[data-theme="dark"] .header.slim-header .system-title { color: #f8fafc; }
        .header.slim-header .header-right { gap: 10px; }
        .header.slim-header .header-icon:hover { background: #f4f4f5; transform: none; }
        html[data-theme="dark"] .header.slim-header .header-icon:hover { background: #1e293b; }
        .header.slim-header .profile-avatar-wrapper {
            background: #0a0a0a;
            border-color: #e4e4e7;
        }

        /* Sync text inline dalam topbar */
        .topbar-sync-label {
            font-size: 12px;
            font-weight: 600;
            color: #71717a;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-right: 6px;
        }
        .topbar-sync-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #22c55e;
        }

        /* Notification item styles */
        .global-notif-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            border-bottom: 1px solid #f1f5f9;
            text-decoration: none;
            color: #0f172a;
            transition: background 0.15s ease;
            cursor: pointer;
        }
        .global-notif-item:hover { background: #fff5f5; }
        .global-notif-item.unread { background: #fef2f2; }
        .global-notif-dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: #dc2626; margin-top: 6px; flex-shrink: 0;
        }
        .global-notif-item:not(.unread) .global-notif-dot { background: #cbd5e1; }
        .global-notif-body { flex: 1; min-width: 0; }
        .global-notif-title { font-size: 0.84rem; font-weight: 700; color: #111827; margin-bottom: 2px; }
        .global-notif-meta { font-size: 0.78rem; color: #475569; line-height: 1.35; }
        .global-notif-time { font-size: 0.72rem; color: #94a3b8; margin-top: 4px; display: block; }

        /* Mobile Hamburger & Responsive Rail */
        .mobile-menu-btn { display: none; }

        @media (max-width: 768px) {
            .app-main-area { margin-left: 0; }
            .header.slim-header { padding: 0 14px !important; }
            .topbar-sync-label { display: none; }
            .mobile-menu-btn {
                display: flex !important;
                color: #0a0a0a;
            }
            html[data-theme="dark"] .mobile-menu-btn { color: #f8fafc; }

            .slim-rail {
                transform: translateX(-100%);
                transition: transform 240ms cubic-bezier(0.22, 1, 0.36, 1);
                width: 220px;
                align-items: stretch;
                padding: 16px 14px;
            }
            .slim-rail.mobile-open {
                transform: translateX(0);
                box-shadow: 12px 0 36px rgba(0, 0, 0, 0.35);
            }
            .rail-brand { width: 100%; justify-content: flex-start; padding: 0 12px; gap: 10px; }
            .rail-nav { align-items: stretch; }
            .rail-link {
                width: 100%;
                height: 44px;
                flex-direction: row;
                justify-content: flex-start;
                padding: 0 12px;
                gap: 12px;
            }
            .rail-link span { display: inline; font-size: 13px; }
            .rail-link.active::before { left: -14px; }
            .rail-bottom { flex-direction: row; justify-content: space-between; padding: 12px 4px 0; }
            body.has-slim-rail .ekpi-theme-trigger { width: auto; padding: 0 12px; gap: 8px; }
            body.has-slim-rail #ekpiThemeLabel { display: inline; }
            body.has-slim-rail .ekpi-theme-popover { left: 14px; bottom: 68px; }
            .rail-backdrop {
                position: fixed;
                inset: 0;
                background: rgba(10, 10, 10, 0.45);
                z-index: 2400;
                display: none;
            }
            .rail-backdrop.open { display: block; }
        }
    </style>
</head>
<body class="@yield('body_class') {{ View::hasSection('hide_nav') ? '' : 'has-slim-rail' }}">

    <a class="skip-link" href="#main">Skip to main content</a>

    {{-- Global SVG Icon Sprite --}}
    <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
        <symbol id="i-user" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></symbol>
        <symbol id="i-dashboard" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></symbol>
        <symbol id="i-logout" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></symbol>
        <symbol id="i-refresh" viewBox="0 0 24 24"><path d="M21 12a9 9 0 0 0-15-6.7L3 8"/><path d="M3 3v5h5M3 12a9 9 0 0 0 15 6.7L21 16"/><path d="M16 16h5v5"/></symbol>
        <symbol id="i-check" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></symbol>
        @stack('svg_symbols')
    </svg>

    @hasSection('hide_nav')
        @include('partials.header')
        @yield('content')
    @else
        <div class="rail-backdrop" id="railBackdrop"></div>
        @include('partials.navigation')
        <div class="app-main-area">
            @include('partials.header')
            @yield('content')
        </div>
    @endif

    {{-- TOAST REGION --}}
    <div class="toast-region" id="toastRegion" aria-live="polite"></div>

    {{-- PAGE MODALS --}}
    @stack('modals')

    {{-- GLOBAL NOTIFICATION & RAIL SCRIPTS --}}
    <script>
    if (typeof window.showAvatarFallback !== 'function') {
        window.showAvatarFallback = function () {
            const img = document.getElementById('headerUserProfilePic');
            const svg = document.getElementById('defaultAvatarSvg');
            if (img) img.style.display = 'none';
            if (svg) svg.style.display = '';
        };
    }

    (() => {
        const FEED_URL = @json(route('notifications.feed'));
        const READ_URL = @json(route('notifications.read_all'));
        const SEEN_KEY = 'ekpi_seen_notifs_{{ Auth::id() ?? "guest" }}';
        const escHtml  = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
        const getSeenIds = () => { try { return JSON.parse(localStorage.getItem(SEEN_KEY) || '[]').map(String); } catch { return []; } };
        const saveSeenIds = ids => localStorage.setItem(SEEN_KEY, JSON.stringify([...new Set(ids.map(String))]));
        let cachedNotifs = [];

        function renderGlobalNotifs(items) {
            cachedNotifs = Array.isArray(items) ? items : [];
            const badge = document.getElementById('notifBadge');
            const list  = document.getElementById('notificationList');
            if (!badge || !list) return;
            const seen = getSeenIds();
            const unreadCount = cachedNotifs.filter(it => it.unread && !seen.includes(String(it.id))).length;
            if (unreadCount > 0) {
                badge.textContent = unreadCount > 9 ? '9+' : String(unreadCount);
                badge.style.setProperty('display', 'flex', 'important');
            } else {
                badge.style.display = 'none';
            }
            if (!cachedNotifs.length) {
                list.innerHTML = `<div class="no-notifications" id="emptyState"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg><p>No new notifications</p></div>`;
                return;
            }
            list.innerHTML = cachedNotifs.map(it => {
                const isUnread = it.unread && !seen.includes(String(it.id));
                const href = it.url && it.url !== '#' ? escHtml(it.url) : 'javascript:void(0)';
                return `<a href="${href}" class="global-notif-item ${isUnread ? 'unread' : ''}" data-nid="${escHtml(it.id)}"><span class="global-notif-dot"></span><div class="global-notif-body"><div class="global-notif-title">${escHtml(it.title)}</div><div class="global-notif-meta">${escHtml(it.meta)}</div><span class="global-notif-time">${escHtml(it.timeAgo)}</span></div></a>`;
            }).join('');
            list.querySelectorAll('.global-notif-item').forEach(el => {
                el.addEventListener('click', () => saveSeenIds([...getSeenIds(), el.dataset.nid]));
            });
        }

        async function loadGlobalNotifications() {
            if (window.SKIP_GLOBAL_NOTIF_POLL) return;
            try {
                const res = await fetch(FEED_URL, { credentials: 'same-origin', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                if (!res.ok) return;
                const data = await res.json();
                if (data.status === 'success') renderGlobalNotifs(data.items || []);
            } catch (e) {}
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Mobile rail toggle
            const menuBtn = document.getElementById('mobileMenuBtn');
            const navEl   = document.getElementById('mainNavigation');
            const backEl  = document.getElementById('railBackdrop');
            const closeRail = () => {
                navEl?.classList.remove('mobile-open');
                backEl?.classList.remove('open');
                menuBtn?.setAttribute('aria-expanded', 'false');
            };
            menuBtn?.addEventListener('click', e => {
                e.stopPropagation();
                const open = navEl?.classList.toggle('mobile-open');
                backEl?.classList.toggle('open', open);
                menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
            backEl?.addEventListener('click', closeRail);

            // Dropdown accessibility
            [['notificationBtn', 'notificationDropdown'], ['profileBtn', 'profileDropdown']].forEach(([b, d]) => {
                const btn = document.getElementById(b), dd = document.getElementById(d);
                if (!btn || !dd) return;
                new MutationObserver(() => btn.setAttribute('aria-expanded', dd.classList.contains('active')))
                    .observe(dd, { attributes: true, attributeFilter: ['class'] });
            });
            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') {
                    closeRail();
                    document.querySelectorAll('.notification-dropdown.active, .profile-dropdown.active').forEach(d => d.classList.remove('active'));
                }
            });
            document.getElementById('markAllRead')?.addEventListener('click', async () => {
                saveSeenIds([...getSeenIds(), ...cachedNotifs.map(i => String(i.id))]);
                renderGlobalNotifs(cachedNotifs);
                try {
                    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                    await fetch(READ_URL, { method: 'POST', headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' } });
                } catch {}
            });

            // Move floating theme dock cleanly into rail bottom
            const dock = document.getElementById('ekpiThemeDock');
            const slot = document.getElementById('railThemeSlot');
            if (dock && slot) slot.appendChild(dock);

            setTimeout(loadGlobalNotifications, 150);
            setInterval(loadGlobalNotifications, 30000);
        });
    })();
    </script>

    {{-- Page-Specific Scripts --}}
    @stack('scripts')

    {{-- Dark Mode Switcher --}}
    @include('partials.themeswitcher')
</body>
</html>