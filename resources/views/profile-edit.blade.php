@extends('layouts.app')

@section('title', 'Profile Settings - E-KPI System')
@section('hide_nav', true)
@section('hide_notifications', true)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush

@push('svg_symbols')
    <symbol id="i-camera" viewBox="0 0 24 24"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></symbol>
    <symbol id="i-lock" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></symbol>
    <symbol id="i-star" viewBox="0 0 24 24"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21l1.2-6.8-5-4.9 6.9-1z"/></symbol>
    <symbol id="i-history" viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5M12 7v5l4 2"/></symbol>
    <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
    <symbol id="i-x" viewBox="0 0 24 24"><path d="M18 6 6 18M6 6l12 12"/></symbol>
    <symbol id="i-alert-circle" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></symbol>
    <symbol id="i-alert" viewBox="0 0 24 24"><path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/></symbol>
    <symbol id="i-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></symbol>
    <symbol id="i-save" viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><path d="M17 21v-8H7v8M7 3v5h8"/></symbol>
    <symbol id="i-loader" viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-6.2-8.6"/></symbol>
    <symbol id="i-arrow-left" viewBox="0 0 24 24"><path d="M19 12H5M12 19l-7-7 7-7"/></symbol>
    <symbol id="i-briefcase" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></symbol>
    <symbol id="i-building" viewBox="0 0 24 24"><rect x="4" y="2" width="16" height="20" rx="2"/><path d="M9 22v-4h6v4M8 6h.01M12 6h.01M16 6h.01M8 10h.01M12 10h.01M16 10h.01M8 14h.01M12 14h.01M16 14h.01"/></symbol>
    <symbol id="i-crop" viewBox="0 0 24 24"><path d="M6 2v14a2 2 0 0 0 2 2h14"/><path d="M18 22V8a2 2 0 0 0-2-2H2"/></symbol>
    <symbol id="i-zoom-in" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3M11 8v6M8 11h6"/></symbol>
    <symbol id="i-zoom-out" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3M8 11h6"/></symbol>
    <symbol id="i-rotate-cw" viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-9-9c2.52 0 4.93 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/></symbol>
@endpush

@section('content')
    <!-- ============================== MAIN CONTAINER ============================== -->
    <main class="profile-container" id="main">
        <div class="profile-card reveal" style="--i:1">

            <!-- BANNER -->
            <div class="profile-banner">
                <div class="avatar-upload-container" id="avatarDrop">
                    <div class="avatar-preview">
                        <svg id="bannerDefaultAvatarSvg" width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <img id="avatarPreview" alt="Profile picture" style="display: none;">
                        <span class="avatar-drop-hint" aria-hidden="true">Drop image</span>
                        <span class="avatar-busy" id="avatarBusy" hidden aria-hidden="true"><svg class="icon"><use href="#i-loader"/></svg></span>
                    </div>
                    <input type="file" id="imageUpload" accept="image/png, image/jpeg, image/webp">
                    <label for="imageUpload" class="upload-badge-btn" title="Upload new picture">
                        <svg class="icon" aria-hidden="true"><use href="#i-camera"/></svg>
                        <span class="sr-only">Upload new profile picture</span>
                    </label>
                    <button type="button" class="remove-photo-btn" id="removePhotoBtn" aria-label="Remove profile picture" title="Remove picture" hidden>
                        <svg class="icon" aria-hidden="true"><use href="#i-x"/></svg>
                    </button>
                    <button type="button" class="crop-photo-btn" id="cropPhotoBtn" aria-label="Adjust image crop" title="Adjust crop" hidden>
                        <svg class="icon" aria-hidden="true"><use href="#i-crop"/></svg>
                    </button>
                </div>

                <div class="user-header-info">
                    <h2 id="displayUserName">{{ ($user ?? Auth::user())->full_name ?? ($user ?? Auth::user())->name ?? 'User' }}</h2>
                    <p><svg class="icon" aria-hidden="true"><use href="#i-briefcase"/></svg><span id="displayPrimaryRole">-</span></p>
                    <span class="dept-tag"><svg class="icon" aria-hidden="true"><use href="#i-building"/></svg><span id="displayDepartment">{{ ($user ?? Auth::user())->department->department_name ?? (($user ?? Auth::user())->department_name ?? 'No Department') }}</span></span>
                </div>

                <div class="completeness" aria-live="polite">
                    <div class="completeness-top"><span>Profile completeness</span><strong id="completeVal">0%</strong></div>
                    <div class="completeness-track" role="progressbar" aria-label="Profile completeness" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" id="completeTrack">
                        <div class="completeness-bar" id="completeBar"></div>
                    </div>
                    <div class="completeness-hint" id="completeHint"></div>
                </div>
            </div>

            <p class="field-error" id="avatarError" role="alert" hidden style="margin: 12px 32px 0"></p>

            <!-- FORM -->
            <form id="profileForm" class="profile-form" novalidate>
                <div class="form-grid">

                    <div class="form-section-label">Personal &amp; Account Details</div>

                    <div class="form-group reveal" style="--i:2">
                        <label for="full_name">Full Name<span class="req" aria-hidden="true">*</span></label>
                        <input type="text" id="full_name" name="full_name" value="{{ ($user ?? Auth::user())->full_name ?? ($user ?? Auth::user())->name ?? 'User' }}" required autocomplete="name" aria-describedby="nameError">
                        <span class="field-error" id="nameError" role="alert" hidden></span>
                    </div>

                    <div class="form-group reveal" style="--i:3">
                        <label for="worker_id">Worker ID</label>
                        <div class="input-wrap">
                            <input type="text" id="worker_id" value="{{ ($user ?? Auth::user())->worker_id ?? (($user ?? Auth::user())->id ?? 'ILM0001') }}" readonly class="readonly-input" title="Managed by HR system" aria-readonly="true">
                            <svg class="icon lock" aria-hidden="true"><use href="#i-lock"/></svg>
                        </div>
                    </div>

                    <div class="form-group reveal" style="--i:4">
                        <label for="email">Email Address<span class="req" aria-hidden="true">*</span></label>
                        <input type="email" id="email" name="email" value="{{ ($user ?? Auth::user())->email ?? '' }}" required autocomplete="email" aria-describedby="emailError">
                        <span class="field-error" id="emailError" role="alert" hidden></span>
                    </div>

                    <div class="form-group reveal" style="--i:5">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" value="{{ ($user ?? Auth::user())->phone ?? ($user ?? Auth::user())->phone_number ?? '' }}" autocomplete="tel" aria-describedby="phoneError">
                        <span class="field-error" id="phoneError" role="alert" hidden></span>
                    </div>

                    <div class="form-group reveal" style="--i:6">
                        <label for="department">Department</label>
                        <div class="input-wrap">
                            <input type="text" id="department" value="{{ ($user ?? Auth::user())->department->department_name ?? (($user ?? Auth::user())->department_name ?? 'No Department') }}" readonly class="readonly-input" title="Managed by HR system" aria-readonly="true">
                            <svg class="icon lock" aria-hidden="true"><use href="#i-lock"/></svg>
                        </div>
                    </div>

                    <!-- POSITIONS -->
                    <div class="form-group full-width reveal" style="--i:7">
                        <label for="newPositionInput">Job Positions (Historical & Current)</label>
                        <div class="position-input-group">
                            <div class="input-wrap">
                                <input type="text" id="newPositionInput" maxlength="60" placeholder="Enter new position title (e.g. Talent Acquisition Specialist)..." aria-describedby="positionError positionHint" autocomplete="off">
                            </div>
                            <button type="button" class="btn-add-position" id="addPositionBtn">
                                <svg class="icon" aria-hidden="true"><use href="#i-plus"/></svg>Add Position
                            </button>
                        </div>
                        <div class="position-meta-row">
                            <span class="field-error" id="positionError" role="alert" hidden></span>
                            <span class="char-count" id="positionCount" aria-hidden="true">0 / 60</span>
                        </div>
                        <p class="field-hint" id="positionHint">
                            <svg class="icon" aria-hidden="true"><use href="#i-info"/></svg>
                            <span>Saved positions are kept permanently in your service record and cannot be removed. Positions you add now can still be removed until you save.</span>
                        </p>
                        <div class="positions-badges-container" id="positionsContainer" aria-live="polite"></div>
                    </div>

                </div>

                <div class="form-actions">
                    <button type="submit" class="save-profile-btn" id="saveProfileBtn" disabled>
                        <svg class="icon btn-icon" aria-hidden="true"><use href="#i-save"/></svg>
                        <svg class="icon btn-spinner" aria-hidden="true"><use href="#i-loader"/></svg>
                        <span>Save Changes</span>
                    </button>
                    <button type="button" class="cancel-btn" id="backBtn">
                        <svg class="icon" aria-hidden="true"><use href="#i-arrow-left"/></svg>Back to Dashboard
                    </button>
                    <span class="unsaved-pill" id="unsavedPill" hidden>Unsaved changes</span>
                    <button type="button" class="link-btn" id="resetBtn" hidden>Discard changes</button>
                    <p id="profileMessage" class="form-message" role="status"></p>
                </div>
            </form>

        </div>
    </main>
@endsection

@push('modals')
    <!-- CONFIRM DIALOG -->
    <dialog class="confirm-dialog" id="confirmDialog" aria-labelledby="confirmTitle" aria-describedby="confirmDesc">
        <form method="dialog">
            <div class="confirm-body">
                <div class="confirm-icon"><svg class="icon" aria-hidden="true"><use href="#i-alert"/></svg></div>
                <div>
                    <h3 id="confirmTitle"></h3>
                    <p id="confirmDesc"></p>
                </div>
            </div>
            <div class="confirm-actions">
                <button type="submit" value="cancel" class="btn-secondary" id="confirmCancel">Cancel</button>
                <button type="submit" value="confirm" class="btn-primary" id="confirmOk">Confirm</button>
            </div>
        </form>
    </dialog>

    <!-- CROP IMAGE DIALOG -->
    <dialog class="confirm-dialog crop-dialog" id="cropDialog" aria-labelledby="cropTitle">
        <div class="crop-header">
            <h3><svg class="icon" aria-hidden="true"><use href="#i-crop"/></svg><span id="cropTitle">Crop Profile Picture</span></h3>
            <button type="button" class="crop-close-btn" id="cropCloseBtn" aria-label="Close crop dialog">
                <svg class="icon" aria-hidden="true"><use href="#i-x"/></svg>
            </button>
        </div>

        <div class="crop-body">
            <p class="crop-instruction">Drag the image to reposition and use the slider to zoom.</p>

            <div class="crop-stage" id="cropStage">
                <canvas id="cropCanvas"></canvas>
                <div class="crop-circle-mask" aria-hidden="true"></div>
            </div>

            <div class="crop-controls">
                <button type="button" class="crop-tool-btn" id="cropZoomOut" aria-label="Zoom out" title="Zoom out">
                    <svg class="icon" aria-hidden="true"><use href="#i-zoom-out"/></svg>
                </button>
                <input type="range" id="cropZoomRange" class="crop-slider" min="1" max="3" step="0.02" value="1" aria-label="Zoom level">
                <button type="button" class="crop-tool-btn" id="cropZoomIn" aria-label="Zoom in" title="Zoom in">
                    <svg class="icon" aria-hidden="true"><use href="#i-zoom-in"/></svg>
                </button>
                <span class="crop-zoom-val" id="cropZoomLabel">100%</span>
            </div>

            <div class="crop-secondary-actions">
                <button type="button" class="crop-pill-btn" id="cropRotateBtn">
                    <svg class="icon" aria-hidden="true"><use href="#i-rotate-cw"/></svg>Rotate 90°
                </button>
                <button type="button" class="crop-pill-btn" id="cropResetBtn">Reset Position</button>
            </div>
        </div>

        <div class="confirm-actions">
            <button type="button" class="btn-secondary" id="cropCancelBtn">Cancel</button>
            <button type="button" class="btn-primary" id="cropApplyBtn">
                <svg class="icon" aria-hidden="true"><use href="#i-check"/></svg>Apply Crop
            </button>
        </div>
    </dialog>
@endpush

@push('scripts')
    <script>
    (function () {
        const RAW = {{ \Illuminate\Support\Js::from([
            'user'        => $user ?? Auth::user(),
            'updateUrl'   => route('profile.update'),
            'hrUrl'       => \Illuminate\Support\Facades\Route::has('hr.dashboard') ? route('hr.dashboard') : url('/hr'),
            'leaderUrl'   => \Illuminate\Support\Facades\Route::has('leader.dashboard') ? route('leader.dashboard') : url('/leader'),
            'staffUrl'    => \Illuminate\Support\Facades\Route::has('staff.profile') ? route('staff.profile') : url('/staff/profile'),
            'assetBase'   => asset(''),
            'storageBase' => asset('storage') . '/',
        ]) }};

        const u = RAW.user || {};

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
                return RAW.assetBase + clean;
            }
            return RAW.storageBase + clean;
        }

        function resolvePositions(usr) {
            let list = [];
            if (Array.isArray(usr.positions)) {
                list = usr.positions;
            } else if (typeof usr.positions === 'string' && usr.positions.trim() !== '') {
                try {
                    const parsed = JSON.parse(usr.positions);
                    list = Array.isArray(parsed) ? parsed : [usr.positions];
                } catch {
                    list = [usr.positions];
                }
            }
            list = list.filter(p => typeof p === 'string' && p.trim() !== '' && p.trim() !== '[]');
            if (!list.length) {
                const fallback = usr.designation || usr.position || '';
                if (fallback) list = [fallback];
            }
            return list;
        }

        const role = String(u.role || '').trim().toUpperCase();
        const dashboardUrl = role === 'HR'
            ? RAW.hrUrl
            : (['TEAM LEADER', 'TEAM_LEADER', 'LEADER'].includes(role) ? RAW.leaderUrl : RAW.staffUrl);

        const SEED = {
            workerId: u.worker_id || u.id || 'ILM0001',
            fullName: u.full_name || u.name || 'User',
            email: u.email || '',
            phone: u.phone || u.phone_number || '',
            department: (u.department && u.department.department_name) || u.department_name || 'No Department',
            positions: resolvePositions(u),
            profile_pic_url: resolvePhotoUrl(u.profile_photo || u.profile_pic_url || ''),
            updateUrl: RAW.updateUrl,
            dashboardUrl: dashboardUrl,
        };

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
        const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        function toast(text, type = 'success') {
            const el = document.createElement('div');
            el.className = 'toast ' + type;
            el.innerHTML = `${icon(type === 'success' ? 'check' : 'alert-circle')}<span>${esc(text)}</span>
                            <button type="button" aria-label="Dismiss notification">${icon('x')}</button>`;
            const close = () => { el.classList.add('out'); setTimeout(() => el.remove(), prefersReduced ? 0 : 220); };
            el.querySelector('button').addEventListener('click', close);
            $('toastRegion').appendChild(el);
            setTimeout(close, 3800);
        }

        function setError(fieldId, errId, message) {
            const f = $(fieldId), e = $(errId);
            if (f) f.setAttribute('aria-invalid', String(!!message));
            e.hidden = !message;
            e.innerHTML = message ? icon('alert-circle') + esc(message) : '';
        }

        function confirmDialog({ title, desc, ok = 'Confirm', cancel = 'Cancel' }) {
            const dlg = $('confirmDialog');
            if (typeof dlg.showModal !== 'function') return Promise.resolve(window.confirm(`${title}\n\n${desc}`));
            $('confirmTitle').textContent = title; $('confirmDesc').textContent = desc;
            $('confirmOk').textContent = ok; $('confirmCancel').textContent = cancel;
            return new Promise(resolve => {
                dlg.returnValue = '';
                dlg.addEventListener('close', () => resolve(dlg.returnValue === 'confirm'), { once: true });
                dlg.showModal();
            });
        }

        const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const PHONE_CHARS = /^\+?[0-9\s\-()]+$/;

        let snapshot = { name: SEED.fullName, email: SEED.email, phone: SEED.phone };
        let savedPositions = Array.isArray(SEED.positions) ? [...SEED.positions] : [];
        let pendingPositions = [];
        let savedPic = SEED.profile_pic_url || '';
        let pendingPic;
        let allowLeave = false;

        const allPositions = () => [...savedPositions, ...pendingPositions];
        const currentPic = () => pendingPic !== undefined ? pendingPic : savedPic;

        function formValues() {
            return { name: $('full_name').value.trim(), email: $('email').value.trim(), phone: $('phone').value.trim() };
        }
        function isDirty() {
            const v = formValues();
            return v.name !== snapshot.name || v.email !== snapshot.email || v.phone !== snapshot.phone
                || pendingPositions.length > 0 || pendingPic !== undefined;
        }

        const nameError  = v => v.length < 2 ? 'Please enter your full name (at least 2 characters).' : '';
        const emailError = v => !v ? 'Email address is required.' : !EMAIL_RE.test(v) ? 'Please enter a valid email address.' : '';
        function phoneError(v) {
            if (!v) return '';
            const digits = v.replace(/\D/g, '').length;
            return (!PHONE_CHARS.test(v) || digits < 8 || digits > 15) ? 'Enter a valid phone number (8–15 digits, e.g. +60 12-345 6789).' : '';
        }

        function validateForm() {
            const v = formValues();
            const checks = [
                ['full_name', 'nameError', nameError(v.name)],
                ['email', 'emailError', emailError(v.email)],
                ['phone', 'phoneError', phoneError(v.phone)]
            ];
            checks.forEach(([f, e, msg]) => setError(f, e, msg));
            const bad = checks.find(c => c[2]);
            if (bad) $(bad[0]).focus();
            return !bad;
        }

        function updateCompleteness() {
            const v = formValues();
            const items = [
                ['name', !nameError(v.name)],
                ['email', !emailError(v.email)],
                ['phone', !!v.phone && !phoneError(v.phone)],
                ['photo', !!currentPic()],
                ['position', allPositions().length > 0]
            ];
            const pct = Math.round(items.filter(i => i[1]).length / items.length * 100);
            const missing = items.filter(i => !i[1]).map(i => i[0]);
            $('completeVal').textContent = pct + '%';
            $('completeTrack').setAttribute('aria-valuenow', pct);
            $('completeBar').style.setProperty('--p', pct / 100);
            $('completeBar').classList.toggle('done', pct === 100);
            $('completeHint').textContent = missing.length ? `Add: ${missing.join(', ')}` : 'Your profile is complete.';
        }

        function syncUI() {
            const dirty = isDirty();
            $('saveProfileBtn').disabled = !dirty;
            $('unsavedPill').hidden = !dirty;
            $('resetBtn').hidden = !dirty;
            const name = $('full_name').value.trim();
            $('displayUserName').textContent = name || snapshot.name;
            $('displayDepartment').textContent = $('department').value;
            updateCompleteness();
        }

        const ALLOWED = ['image/png', 'image/jpeg', 'image/webp'];

        function applyAvatar(src) {
            const resolved = resolvePhotoUrl(src);
            const has = !!resolved;
            [['avatarPreview', 'bannerDefaultAvatarSvg'], ['headerUserProfilePic', 'defaultAvatarSvg']].forEach(([img, svg]) => {
                const i = $(img), s = $(svg);
                if (!i) return;
                if (has) {
                    i.onerror = () => {
                        i.removeAttribute('src');
                        i.style.display = 'none';
                        if (s) s.style.display = 'block';
                    };
                    i.src = resolved;
                    i.style.display = 'block';
                    if (s) s.style.display = 'none';
                } else {
                    i.onerror = null;
                    i.removeAttribute('src');
                    i.style.display = 'none';
                    if (s) s.style.display = 'block';
                }
            });
            $('removePhotoBtn').hidden = !has;
        }

        let lastRawImageUrl = '';
        const CROP_VIEW_SIZE = 260;
        const CROP_EXPORT_SIZE = 256;

        const cropState = {
            img: null,
            baseScale: 1,
            zoom: 1,
            rotation: 0,
            offsetX: 0,
            offsetY: 0,
            dragging: false,
            startX: 0,
            startY: 0
        };

        function loadImageElement(src) {
            return new Promise((resolve, reject) => {
                const img = new Image();
                img.onload = () => resolve(img);
                img.onerror = () => reject(new Error('decode'));
                img.src = src;
            });
        }

        function getEffectiveDimensions() {
            const swapped = (cropState.rotation % 180) !== 0;
            return {
                w: swapped ? cropState.img.naturalHeight : cropState.img.naturalWidth,
                h: swapped ? cropState.img.naturalWidth : cropState.img.naturalHeight
            };
        }

        function clampCropOffsets() {
            if (!cropState.img) return;
            const { w, h } = getEffectiveDimensions();
            cropState.baseScale = Math.max(CROP_VIEW_SIZE / w, CROP_VIEW_SIZE / h);
            const scale = cropState.baseScale * cropState.zoom;
            const maxX = Math.max(0, (w * scale - CROP_VIEW_SIZE) / 2);
            const maxY = Math.max(0, (h * scale - CROP_VIEW_SIZE) / 2);
            cropState.offsetX = Math.min(maxX, Math.max(-maxX, cropState.offsetX));
            cropState.offsetY = Math.min(maxY, Math.max(-maxY, cropState.offsetY));
        }

        function drawCropCanvas() {
            const canvas = $('cropCanvas');
            if (!canvas || !cropState.img) return;
            const dpr = window.devicePixelRatio || 1;
            canvas.width = CROP_VIEW_SIZE * dpr;
            canvas.height = CROP_VIEW_SIZE * dpr;

            const ctx = canvas.getContext('2d');
            ctx.save();
            ctx.scale(dpr, dpr);
            ctx.fillStyle = '#0f172a';
            ctx.fillRect(0, 0, CROP_VIEW_SIZE, CROP_VIEW_SIZE);

            clampCropOffsets();
            const scale = cropState.baseScale * cropState.zoom;

            ctx.translate(CROP_VIEW_SIZE / 2 + cropState.offsetX, CROP_VIEW_SIZE / 2 + cropState.offsetY);
            ctx.rotate((cropState.rotation * Math.PI) / 180);
            ctx.drawImage(
                cropState.img,
                (-cropState.img.naturalWidth * scale) / 2,
                (-cropState.img.naturalHeight * scale) / 2,
                cropState.img.naturalWidth * scale,
                cropState.img.naturalHeight * scale
            );
            ctx.restore();

            $('cropZoomRange').value = cropState.zoom.toFixed(2);
            $('cropZoomLabel').textContent = Math.round(cropState.zoom * 100) + '%';
        }

        function exportCroppedDataUrl() {
            const out = document.createElement('canvas');
            out.width = CROP_EXPORT_SIZE;
            out.height = CROP_EXPORT_SIZE;
            const ctx = out.getContext('2d');

            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, CROP_EXPORT_SIZE, CROP_EXPORT_SIZE);

            clampCropOffsets();
            const ratio = CROP_EXPORT_SIZE / CROP_VIEW_SIZE;
            const scale = cropState.baseScale * cropState.zoom * ratio;

            ctx.save();
            ctx.translate(
                CROP_EXPORT_SIZE / 2 + cropState.offsetX * ratio,
                CROP_EXPORT_SIZE / 2 + cropState.offsetY * ratio
            );
            ctx.rotate((cropState.rotation * Math.PI) / 180);
            ctx.drawImage(
                cropState.img,
                (-cropState.img.naturalWidth * scale) / 2,
                (-cropState.img.naturalHeight * scale) / 2,
                cropState.img.naturalWidth * scale,
                cropState.img.naturalHeight * scale
            );
            ctx.restore();

            return out.toDataURL('image/jpeg', 0.88);
        }

        async function openCropModal(imageSrc) {
            const dlg = $('cropDialog');
            const img = await loadImageElement(imageSrc);
            cropState.img = img;
            cropState.zoom = 1;
            cropState.rotation = 0;
            cropState.offsetX = 0;
            cropState.offsetY = 0;
            cropState.dragging = false;

            if (typeof dlg.showModal === 'function') {
                if (!dlg.open) dlg.showModal();
            } else {
                dlg.setAttribute('open', '');
            }
            drawCropCanvas();
        }

        function closeCropModal() {
            const dlg = $('cropDialog');
            if (typeof dlg.close === 'function' && dlg.open) dlg.close();
            else dlg.removeAttribute('open');
        }

        function initCropperControls() {
            const stage = $('cropStage');
            const zoomRange = $('cropZoomRange');

            const setZoom = val => {
                cropState.zoom = Math.min(3, Math.max(1, Number(val) || 1));
                drawCropCanvas();
            };

            zoomRange.addEventListener('input', e => setZoom(e.target.value));
            $('cropZoomIn').addEventListener('click', () => setZoom(cropState.zoom + 0.15));
            $('cropZoomOut').addEventListener('click', () => setZoom(cropState.zoom - 0.15));

            stage.addEventListener('wheel', e => {
                e.preventDefault();
                const delta = e.deltaY < 0 ? 0.12 : -0.12;
                setZoom(cropState.zoom + delta);
            }, { passive: false });

            stage.addEventListener('pointerdown', e => {
                cropState.dragging = true;
                cropState.startX = e.clientX - cropState.offsetX;
                cropState.startY = e.clientY - cropState.offsetY;
                stage.setPointerCapture(e.pointerId);
                stage.classList.add('dragging');
            });

            stage.addEventListener('pointermove', e => {
                if (!cropState.dragging) return;
                cropState.offsetX = e.clientX - cropState.startX;
                cropState.offsetY = e.clientY - cropState.startY;
                drawCropCanvas();
            });

            const stopDrag = e => {
                if (!cropState.dragging) return;
                cropState.dragging = false;
                stage.classList.remove('dragging');
                if (e.pointerId !== undefined && stage.hasPointerCapture(e.pointerId)) {
                    stage.releasePointerCapture(e.pointerId);
                }
            };
            stage.addEventListener('pointerup', stopDrag);
            stage.addEventListener('pointercancel', stopDrag);

            $('cropRotateBtn').addEventListener('click', () => {
                cropState.rotation = (cropState.rotation + 90) % 360;
                cropState.offsetX = 0;
                cropState.offsetY = 0;
                drawCropCanvas();
            });

            $('cropResetBtn').addEventListener('click', () => {
                cropState.zoom = 1;
                cropState.rotation = 0;
                cropState.offsetX = 0;
                cropState.offsetY = 0;
                drawCropCanvas();
            });

            $('cropCancelBtn').addEventListener('click', closeCropModal);
            $('cropCloseBtn').addEventListener('click', closeCropModal);

            $('cropApplyBtn').addEventListener('click', () => {
                if (!cropState.img) return;
                pendingPic = exportCroppedDataUrl();
                applyAvatar(pendingPic);
                $('cropPhotoBtn').hidden = !lastRawImageUrl;
                syncUI();
                closeCropModal();
            });
        }

        async function handleImageFile(file) {
            const err = $('avatarError');
            err.hidden = true;
            if (!file) return;
            if (!ALLOWED.includes(file.type)) {
                err.hidden = false;
                err.innerHTML = icon('alert-circle') + 'Please choose a PNG, JPG or WEBP image.';
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                err.hidden = false;
                err.innerHTML = icon('alert-circle') + 'Image is larger than 5 MB. Please choose a smaller file.';
                return;
            }

            $('avatarBusy').hidden = false;
            try {
                const dataUrl = await new Promise((resolve, reject) => {
                    const reader = new FileReader();
                    reader.onload = () => resolve(reader.result);
                    reader.onerror = () => reject(new Error('read'));
                    reader.readAsDataURL(file);
                });
                lastRawImageUrl = dataUrl;
                await openCropModal(dataUrl);
            } catch {
                err.hidden = false;
                err.innerHTML = icon('alert-circle') + 'That image could not be read. Please try another file.';
            } finally {
                $('avatarBusy').hidden = true;
                $('imageUpload').value = '';
            }
        }
        function previewProfileImage(event) { handleImageFile(event.target.files[0]); }

        function initAvatar() {
            initCropperControls();
            $('imageUpload').addEventListener('change', previewProfileImage);
            $('removePhotoBtn').addEventListener('click', () => {
                pendingPic = '';
                lastRawImageUrl = '';
                $('cropPhotoBtn').hidden = true;
                applyAvatar('');
                syncUI();
            });
            $('cropPhotoBtn').addEventListener('click', () => {
                if (lastRawImageUrl) openCropModal(lastRawImageUrl);
            });

            const drop = $('avatarDrop');
            ['dragenter', 'dragover'].forEach(t => drop.addEventListener(t, e => { e.preventDefault(); drop.classList.add('dragover'); }));
            ['dragleave', 'drop'].forEach(t => drop.addEventListener(t, e => { e.preventDefault(); drop.classList.remove('dragover'); }));
            drop.addEventListener('drop', e => handleImageFile(e.dataTransfer.files[0]));
            ['dragover', 'drop'].forEach(t => window.addEventListener(t, e => e.preventDefault()));
        }

        function renderPositions() {
            const box = $('positionsContainer'), list = allPositions();
            if (!list.length) {
                box.innerHTML = '<span class="no-positions">No positions recorded.</span>';
                $('displayPrimaryRole').textContent = '-';
                return;
            }

            $('displayPrimaryRole').textContent = list[list.length - 1];
            box.innerHTML = list.map((t, i) => ({ t, i })).reverse().map(({ t, i }, n) => {
                const current = i === list.length - 1, pending = i >= savedPositions.length;
                return `
                    <div class="position-badge ${current ? 'current' : ''} ${pending ? 'pending' : ''}" style="--i:${n}" data-title="${esc(t)}">
                        <span class="pos-icon">${icon(current ? 'star' : 'history')}</span>
                        <span class="pos-title">${esc(t)}</span>
                        ${current ? '<span class="current-tag">Current</span>' : ''}
                        ${pending
                            ? `<span class="new-tag">Unsaved</span><button type="button" class="pos-remove" data-remove="${esc(t)}" aria-label="Remove ${esc(t)}" title="Remove (not saved yet)">${icon('x')}</button>`
                            : `<span class="lock-icon" title="Permanent record (cannot be removed)">${icon('lock')}</span>`}
                    </div>`;
            }).join('');
        }

        function addNewPosition() {
            const input = $('newPositionInput'), title = input.value.trim().replace(/\s+/g, ' ');
            if (!title) return setError('newPositionInput', 'positionError', 'Please type a position title before adding.'), input.focus();
            if (title.length < 2) return setError('newPositionInput', 'positionError', 'Position title is too short.'), input.focus();
            if (allPositions().some(p => p.toLowerCase() === title.toLowerCase()))
                return setError('newPositionInput', 'positionError', 'This position is already in your profile record.'), input.focus();

            setError('newPositionInput', 'positionError', '');
            pendingPositions.push(title);
            input.value = ''; $('positionCount').textContent = '0 / 60';
            renderPositions(); syncUI();
            input.focus();
        }

        function removePending(title) {
            const badge = [...document.querySelectorAll('.position-badge')].find(b => b.dataset.title === title);
            const done = () => { pendingPositions = pendingPositions.filter(p => p !== title); renderPositions(); syncUI(); };
            if (badge && !prefersReduced) { badge.classList.add('leaving'); setTimeout(done, 200); } else done();
        }

        async function updateProfileDetails() {
            if (!validateForm()) return;

            if (pendingPositions.length) {
                const ok = await confirmDialog({
                    title: 'Save permanent positions?',
                    desc: `${pendingPositions.length === 1 ? 'This position' : 'These positions'} will be added to your service record and cannot be removed afterwards: ${pendingPositions.join(', ')}.`,
                    ok: 'Save permanently'
                });
                if (!ok) return;
            }

            const btn = $('saveProfileBtn'), msg = $('profileMessage'), v = formValues();
            const payload = {
                name: v.name,
                email: v.email,
                phone: v.phone,
                positions: allPositions()
            };
            if (pendingPic !== undefined) {
                payload.profile_pic_url = pendingPic;
            }

            btn.classList.add('loading'); btn.disabled = true; btn.setAttribute('aria-busy', 'true');
            try {
                const response = await fetch(SEED.updateUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken(),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        ...payload,
                        name: payload.name || payload.full_name,
                        full_name: payload.name || payload.full_name
                    })
                });

                const resData = await response.json().catch(() => ({}));

                if (!response.ok) {
                    if (response.status === 422 && resData.errors) {
                        if (resData.errors.name) setError('full_name', 'nameError', resData.errors.name[0]);
                        if (resData.errors.email) setError('email', 'emailError', resData.errors.email[0]);
                        if (resData.errors.phone) setError('phone', 'phoneError', resData.errors.phone[0]);
                        if (resData.errors.positions) setError('newPositionInput', 'positionError', resData.errors.positions[0]);
                        if (resData.errors.profile_pic_url) {
                            const err = $('avatarError');
                            err.hidden = false;
                            err.innerHTML = icon('alert-circle') + esc(resData.errors.profile_pic_url[0]);
                        }
                        throw new Error('Please check the highlighted fields.');
                    }
                    throw new Error(resData.message || 'Failed to save profile');
                }

                const finalPositions = Array.isArray(resData.positions) ? resData.positions : allPositions();
                const finalPhoto = resData.profile_pic_url !== undefined ? resData.profile_pic_url : currentPic();

                snapshot = { name: v.name, email: v.email, phone: v.phone };
                savedPositions = finalPositions;
                pendingPositions = [];
                if (pendingPic !== undefined) {
                    savedPic = finalPhoto;
                    pendingPic = undefined;
                    applyAvatar(savedPic);
                }
                renderPositions();

                if (typeof EKPI_Session !== 'undefined' && typeof EKPI_Session.updateUserSession === 'function') {
                    EKPI_Session.updateUserSession({
                        id: SEED.workerId,
                        name: v.name,
                        title: finalPositions.length ? finalPositions[finalPositions.length - 1] : '',
                        department: SEED.department,
                        profile_pic_url: savedPic,
                        positions: finalPositions
                    });
                }

                msg.innerHTML = icon('check') + (resData.message || 'Profile details updated and saved!');
                msg.className = 'form-message success';
                toast('Profile saved to database.');
            } catch (err) {
                console.error(err);
                msg.innerHTML = icon('alert-circle') + esc(err.message || 'Could not save your profile. Please try again.');
                msg.className = 'form-message error';
                toast(err.message || 'Could not save your profile.', 'error');
            } finally {
                btn.classList.remove('loading'); btn.removeAttribute('aria-busy');
                syncUI();
            }
            clearTimeout(msg._t);
            msg._t = setTimeout(() => { msg.className = 'form-message'; }, 3500);
        }

        function resetChanges() {
            $('full_name').value = snapshot.name; $('email').value = snapshot.email; $('phone').value = snapshot.phone;
            pendingPositions = []; pendingPic = undefined;
            applyAvatar(savedPic);
            ['full_name:nameError', 'email:emailError', 'phone:phoneError', 'newPositionInput:positionError'].forEach(p => { const [f, e] = p.split(':'); setError(f, e, ''); });
            $('newPositionInput').value = ''; $('positionCount').textContent = '0 / 60';
            renderPositions(); syncUI();
        }

        async function goBack() {
            if (isDirty() && !(await confirmDialog({
                title: 'Discard unsaved changes?',
                desc: 'You have changes that have not been saved. If you leave now they will be lost.',
                ok: 'Discard & leave',
                cancel: 'Keep editing'
            }))) return;
            allowLeave = true;
            window.location.href = SEED.dashboardUrl;
        }

        document.addEventListener('DOMContentLoaded', () => {
            $('profileForm').addEventListener('submit', e => { e.preventDefault(); updateProfileDetails(); });
            $('addPositionBtn').addEventListener('click', addNewPosition);
            $('resetBtn').addEventListener('click', resetChanges);
            $('backBtn').addEventListener('click', goBack);

            $('newPositionInput').addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); addNewPosition(); } });
            $('newPositionInput').addEventListener('input', e => {
                $('positionCount').textContent = `${e.target.value.length} / 60`;
                if (e.target.value.trim()) setError('newPositionInput', 'positionError', '');
            });
            $('positionsContainer').addEventListener('click', e => {
                const b = e.target.closest('[data-remove]'); if (b) removePending(b.dataset.remove);
            });

            [['full_name', 'nameError', nameError], ['email', 'emailError', emailError], ['phone', 'phoneError', phoneError]].forEach(([f, e, fn]) => {
                $(f).addEventListener('input', () => { if ($(f).getAttribute('aria-invalid') === 'true' && !fn($(f).value.trim())) setError(f, e, ''); syncUI(); });
                $(f).addEventListener('blur', () => setError(f, e, fn($(f).value.trim())));
            });

            window.addEventListener('beforeunload', e => { if (!allowLeave && isDirty()) { e.preventDefault(); e.returnValue = ''; } });
            document.addEventListener('keydown', e => {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') { e.preventDefault(); if (!$('saveProfileBtn').disabled) $('profileForm').requestSubmit(); }
            });

            if (typeof EKPI_Session !== 'undefined' && typeof EKPI_Session.updateUserSession === 'function') {
                EKPI_Session.updateUserSession({
                    id: SEED.workerId,
                    name: snapshot.name,
                    title: savedPositions.length ? savedPositions[savedPositions.length - 1] : '',
                    department: SEED.department,
                    profile_pic_url: savedPic,
                    positions: savedPositions
                });
            }

            initAvatar();
            applyAvatar(savedPic);
            renderPositions();
            syncUI();
        });
    })();
    </script>
@endpush