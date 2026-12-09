<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'E-KPI System')</title>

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
            // Jika halaman mempunyai custom notification renderer tersendiri (contoh: leader-input_rating), hormati jika list sudah diisi secara khusus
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
            // Accessibility Escape & aria-expanded sync untuk dropdown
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

    {{-- Page-Specific Scripts --}}
    @stack('scripts')

    {{-- Dark Mode Switcher --}}
    @include('partials.themeswitcher')
</body>
</html>