<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'E-KPI System')</title>

    {{-- Global Reset & Layout CSS --}}
    <link rel="stylesheet" href="{{ asset('css/reset.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}?v=nav2">

    <script>
    (() => {
        try {
            const saved = localStorage.getItem('ekpi_theme_mode') || localStorage.getItem('theme') || 'system';
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            const isDark = saved === 'dark' || (saved === 'system' && prefersDark);
            const root = document.documentElement;
            root.dataset.theme = isDark ? 'dark' : 'light';
            root.classList.toggle('ekpi-is-dark', isDark);
        } catch (_) {}
    })();
    </script>

    {{-- Page-Specific CSS --}}
    @stack('styles')

    {{-- Dark Mode & Global Session --}}
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    <script src="{{ asset('js/theme.js') }}"></script>
    <script src="{{ asset('js/session.js') }}?v=8"></script>

    <style>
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
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #dc2626;
            margin-top: 6px;
            flex-shrink: 0;
        }
        .global-notif-item:not(.unread) .global-notif-dot { background: #cbd5e1; }
        .global-notif-body { flex: 1; min-width: 0; }
        .global-notif-title { font-size: 0.84rem; font-weight: 700; color: #111827; margin-bottom: 2px; }
        .global-notif-meta { font-size: 0.78rem; color: #475569; line-height: 1.35; }
        .global-notif-time { font-size: 0.72rem; color: #94a3b8; margin-top: 4px; display: block; }
    </style>
</head>
<body class="@yield('body_class')">

    <a class="skip-link" href="#main">Skip to main content</a>

    {{-- Global SVG Icon Sprite (Shared + Page Specific) --}}
    <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
        <symbol id="i-user" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></symbol>
        <symbol id="i-dashboard" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></symbol>
        <symbol id="i-logout" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></symbol>
        <symbol id="i-refresh" viewBox="0 0 24 24"><path d="M21 12a9 9 0 0 0-15-6.7L3 8"/><path d="M3 3v5h5M3 12a9 9 0 0 0 15 6.7L21 16"/><path d="M16 16h5v5"/></symbol>
        <symbol id="i-check" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></symbol>
        @stack('svg_symbols')
    </svg>

    {{-- SHARED HEADER --}}
    @include('partials.header')

    {{-- SHARED NAVIGATION BAR (Optional per page, e.g., hidden on profile-edit) --}}
    @hasSection('hide_nav')
    @else
        @include('partials.navigation')
    @endif

    {{-- MAIN PAGE CONTENT --}}
    @yield('content')

    {{-- TOAST REGION --}}
    <div class="toast-region" id="toastRegion" aria-live="polite"></div>

    {{-- PAGE MODALS --}}
    @stack('modals')

    {{-- SHARED HEADER, DROPDOWN & GLOBAL NOTIFICATION SCRIPT --}}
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

        const getSeenIds = () => {
            try { return JSON.parse(localStorage.getItem(SEEN_KEY) || '[]').map(String); }
            catch { return []; }
        };
        const saveSeenIds = (ids) => {
            localStorage.setItem(SEEN_KEY, JSON.stringify([...new Set(ids.map(String))]));
        };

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
                list.innerHTML = `
                    <div class="no-notifications" id="emptyState">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                        </svg>
                        <p>No new notifications</p>
                    </div>`;
                return;
            }

            list.innerHTML = cachedNotifs.map(it => {
                const isUnread = it.unread && !seen.includes(String(it.id));
                const href = it.url && it.url !== '#' ? escHtml(it.url) : 'javascript:void(0)';
                return `
                    <a href="${href}" class="global-notif-item ${isUnread ? 'unread' : ''}" data-nid="${escHtml(it.id)}">
                        <span class="global-notif-dot" aria-hidden="true"></span>
                        <div class="global-notif-body">
                            <div class="global-notif-title">${escHtml(it.title)}</div>
                            <div class="global-notif-meta">${escHtml(it.meta)}</div>
                            <span class="global-notif-time">${escHtml(it.timeAgo)}</span>
                        </div>
                    </a>`;
            }).join('');

            list.querySelectorAll('.global-notif-item').forEach(el => {
                el.addEventListener('click', () => {
                    saveSeenIds([...getSeenIds(), el.dataset.nid]);
                });
            });
        }

        async function loadGlobalNotifications() {
            if (window.SKIP_GLOBAL_NOTIF_POLL) return;
            try {
                const res = await fetch(FEED_URL, {
                    credentials: 'same-origin',
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!res.ok) return;
                const data = await res.json();
                if (data.status === 'success') {
                    renderGlobalNotifs(data.items || []);
                }
            } catch (e) {
                console.warn('Global notif fetch warning:', e);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            [['notificationBtn', 'notificationDropdown'], ['profileBtn', 'profileDropdown']].forEach(([b, d]) => {
                const btn = document.getElementById(b), dd = document.getElementById(d);
                if (!btn || !dd) return;
                new MutationObserver(() => btn.setAttribute('aria-expanded', dd.classList.contains('active')))
                    .observe(dd, { attributes: true, attributeFilter: ['class'] });
            });

            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') {
                    document.querySelectorAll('.notification-dropdown.active, .profile-dropdown.active')
                        .forEach(d => d.classList.remove('active'));
                }
            });

            document.getElementById('markAllRead')?.addEventListener('click', async () => {
                saveSeenIds([...getSeenIds(), ...cachedNotifs.map(i => String(i.id))]);
                renderGlobalNotifs(cachedNotifs);
                try {
                    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                    await fetch(READ_URL, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' }
                    });
                } catch {}
            });

            setTimeout(loadGlobalNotifications, 150);
            setInterval(loadGlobalNotifications, 30000);
        });
    })();
    </script>

    <style>
        /* Sembunyikan butang hamburger di desktop */
        .mobile-menu-btn {
            display: none;
        }

        @media (max-width: 768px) {
            html, body {
                max-width: 100%;
                overflow-x: hidden;
            }

            .header {
                width: calc(100% - 28px) !important;
                margin: 14px auto 0 !important;
                padding: 0 14px !important;
                height: 60px !important;
            }

            .header-left { gap: 10px !important; min-width: 0; }
            .ilm-logo { width: 36px !important; height: 40px !important; }
            .system-title { font-size: 12.5px !important; white-space: nowrap; }
            .header-right { gap: 4px !important; }

            .mobile-menu-btn {
                display: flex !important;
                background: transparent !important;
            }
            .mobile-menu-btn:hover,
            .mobile-menu-btn:focus {
                background: rgba(255, 255, 255, 0.12) !important;
            }

            .navigation {
                width: calc(100% - 28px) !important;
                margin: 8px auto 16px !important;
                height: auto !important;
                min-height: 0 !important;
                overflow: visible !important;
                flex-direction: column !important;
                align-items: stretch !important;
                gap: 4px !important;
                background: var(--ekpi-surface, #ffffff);
                border: 1px solid var(--ekpi-border, #e2e8f0);
                border-radius: 14px;
                padding: 10px;
                box-shadow: 0 12px 28px rgba(15, 23, 42, 0.10);
                display: none !important;
                transform-origin: top center;
            }

            .navigation.mobile-open {
                display: flex !important;
                opacity: 1 !important;
                transform: translateY(0) scaleY(1) !important;
                animation: ekpiNavDrop 240ms cubic-bezier(0.22, 1, 0.36, 1) both;
            }

            .navigation .nav-link {
                width: 100%;
                height: 40px !important;
                justify-content: flex-start !important;
                padding: 0 14px !important;
                border-radius: 9px;
                font-size: 13.5px !important;
            }

            .navigation .nav-link::after { display: none !important; }

            .navigation .nav-link.active {
                background: var(--ekpi-active-tint, #fff1f2);
                color: var(--ekpi-brand, #e11d48) !important;
                font-weight: 700;
            }

            .navigation .sync-status {
                margin-left: 0 !important;
                margin-top: 6px;
                padding: 10px 6px 2px;
                border-top: 1px solid var(--ekpi-border, #e2e8f0);
                justify-content: space-between;
                width: 100%;
                font-size: 12.5px !important;
            }

            .notification-dropdown {
                position: fixed !important;
                top: 80px !important;
                left: 14px !important;
                right: 14px !important;
                width: auto !important;
                max-width: none !important;
                z-index: 3500 !important;
            }

            .profile-dropdown {
                position: fixed !important;
                top: 80px !important;
                right: 14px !important;
                left: auto !important;
                width: 210px !important;
                z-index: 3500 !important;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const menuBtn = document.getElementById('mobileMenuBtn');
            const navEl   = document.getElementById('mainNavigation');

            if (menuBtn && navEl) {
                menuBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isOpen = navEl.classList.toggle('mobile-open');
                    menuBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

                    // Tutup dropdown notifikasi/profil jika terbuka
                    document.querySelectorAll('.notification-dropdown.active, .profile-dropdown.active')
                        .forEach(d => d.classList.remove('active'));
                });

                document.addEventListener('click', (e) => {
                    if (navEl.classList.contains('mobile-open') &&
                        !navEl.contains(e.target) &&
                        !menuBtn.contains(e.target)) {
                        navEl.classList.remove('mobile-open');
                        menuBtn.setAttribute('aria-expanded', 'false');
                    }
                });

                window.addEventListener('resize', () => {
                if (window.innerWidth > 768 && navEl.classList.contains('mobile-open')) {
                    navEl.classList.remove('mobile-open');
                    menuBtn.setAttribute('aria-expanded', 'false');
                }
            });
            }
        });
    </script>

    {{-- Page-Specific Scripts --}}
    @stack('scripts')

    {{-- Dark Mode Switcher --}}
    @include('partials.themeswitcher')
</body>
</html>