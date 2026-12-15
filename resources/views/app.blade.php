<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Outdoor Semarang — Sewa perlengkapan hiking &amp; camping</title>
    <meta name="description" content="Sewa tenda, carrier, matras, dan alat masak untuk hiking dan camping di sekitar Semarang. Sewa harian, ambil di toko atau minta diantar.">
    <meta name="theme-color" content="#292b31">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/site.css">
    @vite('resources/css/app.css')
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <button class="brand" onclick="showView('catalog')" aria-label="Rental Outdoor Semarang, kembali ke katalog">
                <span class="brand-logo" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <path d="M3 25.5 12 9l5.4 9.6L20.6 14 29 25.5H3Z" fill="currentColor"></path>
                        <circle cx="23.5" cy="8" r="3" fill="currentColor"></circle>
                    </svg>
                </span>
                <span class="brand-text">
                    <span class="brand-name">Rental Outdoor</span>
                    <span class="brand-place">Semarang</span>
                </span>
            </button>

            <nav class="topnav" aria-label="Navigasi utama">
                <button type="button" onclick="goToSection('catalogSection')">Katalog</button>
                <button type="button" onclick="goToSection('datesSection')">Cara booking</button>
                <button type="button" onclick="goToSection('siteFoot')">Kontak</button>
            </nav>

            <div class="head-actions">
                <button id="btnAdmin" onclick="showView('admin')" class="btn btn-quiet hidden">Admin</button>
                <button id="btnAuth" onclick="handleAuthClick()" class="btn btn-quiet">Masuk</button>
                <button id="btnLogout" onclick="logout()" class="btn btn-quiet hidden">Keluar</button>
                <button onclick="toggleCart(true)" class="btn btn-cart" aria-label="Buka keranjang">
                    <svg class="cart-icon" width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path d="M5.5 7h9l.8 9.5H4.7L5.5 7Z"></path>
                        <path d="M7.5 7V5.8a2.5 2.5 0 0 1 5 0V7"></path>
                    </svg>
                    <span class="cart-label">Keranjang</span>
                    <span id="cartCount" class="cart-count">0</span>
                </button>
            </div>
        </div>
    </header>

    <main id="viewCatalog">
        <section class="hero-band" aria-label="Panorama area camping di pegunungan">
            <div class="hero-card">
                <img
                    src="/gambar/hero-banner.png"
                    sizes="100vw"
                    width="2164"
                    height="726"
                    alt="Pemandangan pegunungan dari area camping, dengan panggangan dan meja lipat di tepi bukit"
                    fetchpriority="high">
                <div class="hero-copy">
                    <p class="eyebrow">Basecamp Semarang</p>
                    <h1>Peralatan gunung, siap dibawa.</h1>
                    <p class="hero-lede">Tenda, carrier, matras, dan alat masak untuk didaki akhir pekan ini. Sewa harian — ambil di toko atau minta diantar.</p>
                    <button type="button" class="hero-cta" onclick="scrollToDates()">Pilih tanggal sewa</button>
                </div>
            </div>
        </section>

        <section id="datesSection" class="dates-band" aria-labelledby="planTitle">
            <div class="dates-inner">
                <div class="dates-head">
                    <p class="eyebrow">Periode sewa</p>
                    <h2 id="planTitle">Tentukan tanggal sewa</h2>
                </div>
                <form class="dates-form" onsubmit="applyDates(event)">
                    <label class="date-field" for="startDate">
                        <span>Tanggal pengambilan</span>
                        <input id="startDate" type="date" required>
                    </label>
                    <label class="date-field" for="endDate">
                        <span>Tanggal pengembalian</span>
                        <input id="endDate" type="date" required>
                    </label>
                    <div id="durationInfo" class="date-info" role="status" aria-live="polite"></div>
                    <button id="btnApplyDates" type="submit" class="date-submit" disabled>Cek katalog</button>
                </form>
                <p class="dates-note">Durasi dihitung per 24 jam. Contoh: ambil tanggal 22, kembali tanggal 23 = 1 hari sewa.</p>
            </div>
        </section>

        <section id="catalogSection" class="catalog-band" aria-labelledby="catalogTitle">
            <div class="catalog-inner">
                <div class="catalog-top">
                    <div>
                        <p class="eyebrow">Katalog sewa</p>
                        <h2 id="catalogTitle">Pilih perlengkapan</h2>
                        <p id="resultCount" class="catalog-count" role="status" aria-live="polite">Memuat katalog…</p>
                    </div>
                    <div class="catalog-tools">
                        <div class="search-box">
                            <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="11" cy="11" r="7"></circle>
                                <path d="m20 20-3.5-3.5"></path>
                            </svg>
                            <input id="searchInput" type="search" placeholder="Cari produk…" aria-label="Cari alat"
                                oninput="scheduleSearch()"
                                onkeydown="if (event.key === 'Enter') { event.preventDefault(); runSearchNow(); }">
                            <button type="button" id="searchClear" class="search-clear hidden" onclick="clearSearch()" aria-label="Hapus pencarian">×</button>
                        </div>
                        <label class="sort-box" for="sortSelect">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="m21 16-4 4-4-4"></path>
                                <path d="M17 20V4"></path>
                                <path d="m3 8 4-4 4 4"></path>
                                <path d="M7 4v16"></path>
                            </svg>
                            <select id="sortSelect" onchange="applySort()" aria-label="Urutkan produk">
                                <option value="newest">Terbaru</option>
                                <option value="price_asc">Harga termurah</option>
                                <option value="price_desc">Harga termahal</option>
                                <option value="name_asc">Nama A–Z</option>
                            </select>
                        </label>
                    </div>
                </div>
                <div id="catalogProgress" class="catalog-progress" aria-hidden="true"><span></span></div>

                <div id="categoryFilter" class="chip-row" role="group" aria-label="Filter kategori"></div>
                <p id="catalogHint" class="catalog-hint">Tentukan tanggal sewa dulu supaya alat bisa masuk keranjang.</p>
                <div id="productGrid" class="product-grid" aria-live="polite"></div>
            </div>
        </section>
    </main>

    <section id="viewProfile" class="view wrap hidden" aria-labelledby="profileTitle">
        <h1 id="profileTitle" class="sr-only">Akun pelanggan</h1>
        <div id="profileContent"></div>
    </section>

    <section id="viewAdmin" class="view wrap hidden" aria-labelledby="adminTitle">
        <div class="view-head">
            <h1 id="adminTitle">Panel admin</h1>
            <div class="flex-actions">
                <button onclick="showView('profile')" class="btn btn-quiet">Akun saya</button>
                <button onclick="showView('catalog')" class="btn btn-quiet">Kembali ke katalog</button>
            </div>
        </div>
        <div class="admin-tabs" role="tablist" aria-label="Bagian panel admin">
            <button onclick="setAdminTab('dashboard')" class="admin-tab is-active" data-tab="dashboard" role="tab" aria-selected="true">Ringkasan</button>
            <button onclick="setAdminTab('products')" class="admin-tab" data-tab="products" role="tab" aria-selected="false">Produk</button>
            <button onclick="setAdminTab('categories')" class="admin-tab" data-tab="categories" role="tab" aria-selected="false">Kategori</button>
            <button onclick="setAdminTab('rentals')" class="admin-tab" data-tab="rentals" role="tab" aria-selected="false">Rental</button>
        </div>
        <div id="adminAlert" class="alert hidden" role="status"></div>
        <div id="adminContent"></div>
    </section>

    <footer id="siteFoot" class="foot-band">
        <div class="foot-inner">
            <div class="foot-brand">
                <span class="brand-logo" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none" aria-hidden="true">
                        <path d="M3 25.5 12 9l5.4 9.6L20.6 14 29 25.5H3Z" fill="currentColor"></path>
                        <circle cx="23.5" cy="8" r="3" fill="currentColor"></circle>
                    </svg>
                </span>
                <div>
                    <p class="foot-title">Rental Outdoor Semarang</p>
                    <p>© 2026 · Sewa harian untuk hiking dan camping.</p>
                </div>
            </div>
            <nav class="foot-links" aria-label="Tautan footer">
                <button type="button" onclick="goToSection('catalogSection')">Katalog</button>
                <button type="button" onclick="goToSection('datesSection')">Cara booking</button>
                <button type="button" onclick="handleAuthClick()">Akun</button>
                <button type="button" onclick="toggleCart(true)">Keranjang</button>
            </nav>
        </div>
    </footer>

    <!-- Cart drawer -->
    <div id="cartDrawer" class="overlay overlay-cart" role="dialog" aria-modal="true" aria-labelledby="cartTitle">
        <div class="drawer-panel">
            <div class="panel-head">
                <h2 id="cartTitle">Keranjang</h2>
                <button class="icon-btn" onclick="toggleCart(false)" aria-label="Tutup keranjang">
                    <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path d="M5 5l10 10M15 5L5 15"></path>
                    </svg>
                </button>
            </div>
            <div id="cartItems" class="cart-items"></div>
            <div class="cart-foot">
                <div class="total-row"><span>Total sewa</span><strong id="cartTotal">Rp 0</strong></div>
                <div class="total-row is-dp"><span>DP 50% (QRIS)</span><span id="cartDp">Rp 0</span></div>
                <button id="btnCheckout" onclick="openCheckout()" class="btn btn-primary btn-wide" disabled>Lanjut booking</button>
            </div>
        </div>
    </div>

    <!-- Auth modal -->
    <div id="authModal" class="overlay overlay-modal" role="dialog" aria-modal="true" aria-labelledby="authTitle">
        <div class="modal">
            <div class="modal-head">
                <h2 id="authTitle">Akun pelanggan</h2>
                <button class="icon-btn" onclick="toggleAuthModal(false)" aria-label="Tutup formulir akun">
                    <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path d="M5 5l10 10M15 5L5 15"></path>
                    </svg>
                </button>
            </div>

            <div class="tabs">
                <button onclick="switchAuthTab('login')" id="tabLogin" class="tab is-active">Masuk</button>
                <button onclick="switchAuthTab('register')" id="tabRegister" class="tab">Daftar</button>
            </div>

            <div id="authError" class="alert is-error hidden" role="alert"></div>

            <form id="loginForm" onsubmit="submitLogin(event)">
                <div class="field">
                    <label for="loginEmail">Email</label>
                    <input id="loginEmail" type="email" required autocomplete="email" placeholder="nama@email.com">
                </div>
                <div class="field">
                    <label for="loginPassword">Password</label>
                    <input id="loginPassword" type="password" required autocomplete="current-password" placeholder="Password akun">
                </div>
                <button id="btnLoginSubmit" type="submit" class="btn btn-primary btn-wide">Masuk ke akun</button>
            </form>

            <form id="registerForm" onsubmit="submitRegister(event)" class="hidden">
                <div class="field">
                    <label for="regName">Nama lengkap</label>
                    <input id="regName" type="text" required autocomplete="name" placeholder="Nama sesuai identitas">
                </div>
                <div class="field">
                    <label for="regUsername">Username (opsional)</label>
                    <input id="regUsername" type="text" autocomplete="username" placeholder="username">
                </div>
                <div class="field">
                    <label for="regEmail">Email</label>
                    <input id="regEmail" type="email" required autocomplete="email" placeholder="nama@email.com">
                </div>
                <div class="field">
                    <label for="regPhone">Nomor WhatsApp (opsional)</label>
                    <input id="regPhone" type="text" autocomplete="tel" placeholder="08xxxxxxxxxx">
                </div>
                <div class="field">
                    <label for="regAddress">Alamat (opsional)</label>
                    <textarea id="regAddress" rows="2" autocomplete="street-address" placeholder="Alamat pengantaran"></textarea>
                </div>
                <div class="field">
                    <label for="regPassword">Password</label>
                    <input id="regPassword" type="password" required minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter">
                </div>
                <div class="field">
                    <label for="regPasswordConfirm">Ulangi password</label>
                    <input id="regPasswordConfirm" type="password" required minlength="8" autocomplete="new-password" placeholder="Ketik ulang password">
                </div>
                <button id="btnRegSubmit" type="submit" class="btn btn-primary btn-wide">Daftar akun</button>
            </form>
        </div>
    </div>

    <!-- Checkout & QRIS modal -->
    <div id="checkoutModal" class="overlay overlay-modal" role="dialog" aria-modal="true" aria-labelledby="checkoutTitle">
        <div class="modal modal-checkout">
            <div class="modal-head">
                <h2 id="checkoutTitle">Kirim booking</h2>
                <button class="icon-btn" onclick="toggleCheckout(false)" aria-label="Tutup booking">
                    <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path d="M5 5l10 10M15 5L5 15"></path>
                    </svg>
                </button>
            </div>
            <div id="checkoutBody"></div>
        </div>
    </div>

    <!-- Admin edit modal -->
    <div id="adminEditModal" class="overlay overlay-modal" role="dialog" aria-modal="true" aria-labelledby="adminEditTitle">
        <div class="modal">
            <div class="modal-head">
                <h2 id="adminEditTitle">Edit data</h2>
                <button class="icon-btn" onclick="toggleAdminEditModal(false)" aria-label="Tutup editor">
                    <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path d="M5 5l10 10M15 5L5 15"></path>
                    </svg>
                </button>
            </div>
            <div id="adminEditBody"></div>
        </div>
    </div>

    <!-- Toast notifications -->
    <div id="toastStack" class="fixed inset-x-4 bottom-4 z-[90] flex flex-col gap-2 sm:inset-x-auto sm:right-4 sm:bottom-5 sm:w-80" aria-live="polite" aria-atomic="false"></div>

    <!-- Popup: harus tentukan tanggal dulu (seperti reference) -->
    <div id="dateRequiredPopup" class="overlay overlay-modal" role="dialog" aria-modal="true" aria-labelledby="dateReqTitle">
        <div class="modal date-required-modal">
            <div class="modal-head">
                <h2 id="dateReqTitle">Tentukan Tanggal Dahulu</h2>
                <button class="icon-btn" onclick="closeDateRequired()" aria-label="Tutup">
                    <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path d="M5 5l10 10M15 5L5 15"></path>
                    </svg>
                </button>
            </div>
            <p class="date-required-msg">Produk dapat dipesan setelah Anda menentukan tanggal sewa dan tanggal kembali terlebih dahulu.</p>
            <button class="btn btn-primary btn-wide" onclick="closeDateRequired(); scrollToDates();">Pilih Tanggal Sewa</button>
        </div>
    </div>

    <!-- Bar mengambang: total estimasi pesanan -->
    <div id="estimateBar" class="estimate-bar" aria-live="polite">
        <div class="estimate-card">
            <button type="button" class="estimate-close" onclick="dismissEstimate()" aria-label="Tutup ringkasan estimasi" title="Tutup">×</button>
            <p class="estimate-label">Total bayar estimasi</p>
            <div class="estimate-row">
                <strong id="estimateTotal">Rp 0</strong>
                <span id="estimateCount">(0 item)</span>
            </div>
            <button type="button" class="estimate-cta" onclick="toggleCart(true)">BUAT PESANAN <span aria-hidden="true">›</span></button>
        </div>
    </div>

    <script>
        const API = @json($apiBaseUrl);
        let user = null;
        let categories = [];
        let products = [];
        let adminProducts = [];
        let selectedCategory = '';
        let datesApplied = false;
        let durationDays = 1;
        let cart = [];
        let adminTab = 'dashboard';
        let catalogRequest = 0;
        let catalogAbort = null;
        let categoriesLoaded = false;
        let catalogDirty = false;
        let searchTimer = null;
        let productIndex = new Map();
        let sortValue = 'newest';
        let estimateDismissed = false;
        let resumeCheckout = false;
        let sessionExpiredNotified = false;
        let profileTab = 'orders';
        let profileEditing = false;
        let checkoutAddressOpen = false;

        const statusLabels = {
            pending: 'Menunggu',
            confirmed: 'Dikonfirmasi',
            active: 'Berjalan',
            completed: 'Selesai',
            cancelled: 'Dibatalkan',
        };

        const rupiah = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');

        const prettyDate = (value) => {
            if (!value) return '';
            const date = new Date(value);
            if (Number.isNaN(date.getTime())) return String(value);
            return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
        };

        const esc = (value) => String(value ?? '').replace(/[&<>"']/g, (ch) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
        }[ch]));

        const titleCase = (value) => String(value || '')
            .toLowerCase()
            .replace(/\b[a-z]/g, (ch) => ch.toUpperCase())
            .replace(/\bHt\b/g, 'HT');

        const dayNumber = (value) => {
            const [y, m, d] = value.split('-').map(Number);
            return Date.UTC(y, m - 1, d);
        };

        const daysBetween = (start, end) => Math.round((dayNumber(end) - dayNumber(start)) / 86400000);

        const nextDay = (value) => {
            const [y, m, d] = value.split('-').map(Number);
            return new Date(Date.UTC(y, m - 1, d + 1)).toISOString().slice(0, 10);
        };

        async function api(path, opts = {}) {
            const token = localStorage.getItem('token');
            const isForm = opts.body instanceof FormData;
            const isPublic = /^\/(products|categories|auth\/login|auth\/register)(\/|$|\?)/.test(path);
            const hasBody = opts.body !== undefined && opts.body !== null;
            const res = await fetch(API + path, {
                ...opts,
                headers: {
                    Accept: 'application/json',
                    ...(isForm || !hasBody ? {} : { 'Content-Type': 'application/json' }),
                    ...(token && !isPublic ? { Authorization: 'Bearer ' + token } : {}),
                    ...opts.headers,
                },
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                if (res.status === 401 && token && !isPublic) {
                    localStorage.removeItem('token');
                    user = null;
                    updateHeader();
                    if (!sessionExpiredNotified) {
                        sessionExpiredNotified = true;
                        toast('Sesi berakhir. Silakan masuk lagi.', 'error');
                    }
                }
                const errorValues = data.errors
                    ? (Array.isArray(data.errors) ? data.errors : Object.values(data.errors)).flat(Infinity)
                    : [];
                const firstError = errorValues.find((v) => typeof v === 'string' && v);
                throw new Error(
                    firstError ||
                    data.message ||
                    'Terjadi kesalahan.'
                );
            }
            return data;
        }

        function toast(message, type = 'success') {
            const stack = document.getElementById('toastStack');
            if (!stack) return;
            const el = document.createElement('div');
            el.className = 'toast toast-' + type;
            el.innerHTML = `<span class="toast-dot" aria-hidden="true"></span><p>${esc(message)}</p>`;
            stack.appendChild(el);
            requestAnimationFrame(() => el.classList.add('is-in'));
            setTimeout(() => {
                el.classList.remove('is-in');
                el.classList.add('is-out');
                setTimeout(() => el.remove(), 260);
            }, 3200);
        }

        async function init() {
            const token = localStorage.getItem('token');
            if (token) {
                try {
                    const res = await api('/profile');
                    user = res.data;
                } catch {
                    localStorage.removeItem('token');
                }
            }
            updateHeader();
            renderCart();

            const start = document.getElementById('startDate');
            const end = document.getElementById('endDate');
            const today = isoDate(new Date());
            start.min = today;
            end.min = nextDay(today);
            // Biarkan nilai tanggal kosong — pengguna harus memilih sendiri.

            document.getElementById('startDate').addEventListener('input', handleDateChange);
            document.getElementById('endDate').addEventListener('input', handleDateChange);
            document.getElementById('sortSelect').value = sortValue;
            syncDateButton();
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') closeOverlays();
            });

            const head = document.querySelector('.topbar');
            const syncHead = () => head.classList.toggle('is-scrolled', window.scrollY > 6);
            syncHead();
            window.addEventListener('scroll', syncHead, { passive: true });

            document.querySelectorAll('.overlay').forEach((overlay) => {
                overlay.addEventListener('click', (event) => {
                    if (event.target !== overlay) return;
                    overlay.classList.remove('is-open');
                    if (overlay.id === 'authModal') resumeCheckout = false;
                    syncScrollLock();
                });
            });

            await loadCatalog();
        }

        function isoDate(date) {
            return new Date(date.getTime() - date.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
        }

        function syncEndMin() {
            const start = document.getElementById('startDate');
            const end = document.getElementById('endDate');
            if (!start.value) return;

            const min = nextDay(start.value);
            end.min = min;
            if (end.value && dayNumber(end.value) < dayNumber(min)) {
                end.value = '';
            }
        }

        function syncDateButton() {
            const start = document.getElementById('startDate');
            const end = document.getElementById('endDate');
            const button = document.getElementById('btnApplyDates');
            if (!button) return;
            button.disabled = !(start.value && end.value && dayNumber(end.value) > dayNumber(start.value));
        }

        function handleDateChange() {
            const start = document.getElementById('startDate');
            const end = document.getElementById('endDate');
            syncEndMin();
            previewDuration();
            syncDateButton();
            if (!start.value || !end.value) {
                if (datesApplied) {
                    datesApplied = false;
                    document.getElementById('catalogHint').classList.remove('hidden');
                    toast('Tanggal dihapus. Tentukan tanggal lagi sebelum memesan.', 'info');
                }
            }
        }

        function previewDuration() {
            const start = document.getElementById('startDate');
            const end = document.getElementById('endDate');
            const info = document.getElementById('durationInfo');
            if (!start.value || !end.value) {
                info.textContent = '';
                return;
            }
            const days = daysBetween(start.value, end.value);
            if (days < 1) {
                info.textContent = 'Tanggal kembali harus setelah tanggal mulai';
                return;
            }
            if (datesApplied) {
                durationDays = days;
                info.innerHTML = '<strong>' + days + ' hari</strong>';
                renderProducts();
                renderCart();
            } else {
                info.innerHTML = '<strong>' + days + ' hari</strong>';
            }
        }

        function updateHeader() {
            const btnAuth = document.getElementById('btnAuth');
            const btnAdmin = document.getElementById('btnAdmin');
            const btnLogout = document.getElementById('btnLogout');
            btnAuth.textContent = user ? user.name : 'Masuk';
            btnAuth.title = user ? 'Buka akun ' + user.name : '';
            btnLogout.classList.toggle('hidden', !user);
            btnAdmin.classList.toggle('hidden', !(user && user.role === 'admin'));
        }

        async function logout() {
            try { await api('/auth/logout', { method: 'POST' }); } catch {}
            localStorage.removeItem('token');
            user = null;
            updateHeader();
            showView('catalog');
        }

        function showView(v) {
            ['viewCatalog', 'viewProfile', 'viewAdmin'].forEach((id) => document.getElementById(id).classList.add('hidden'));
            if (v === 'profile') {
                document.getElementById('viewProfile').classList.remove('hidden');
                renderProfile();
            } else if (v === 'admin') {
                document.getElementById('viewAdmin').classList.remove('hidden');
                renderAdmin();
            } else {
                document.getElementById('viewCatalog').classList.remove('hidden');
                if (catalogDirty) {
                    catalogDirty = false;
                    loadCatalog(true);
                }
            }
            window.scrollTo(0, 0);
        }

        function setCatalogBusy(busy) {
            const progress = document.getElementById('catalogProgress');
            const grid = document.getElementById('productGrid');
            progress.classList.toggle('is-active', busy);
            grid.classList.toggle('is-loading', busy && products.length > 0);
            if (busy) {
                grid.setAttribute('aria-busy', 'true');
            } else {
                grid.removeAttribute('aria-busy');
            }
        }

        function renderCatalogSkeleton(count = 6) {
            const grid = document.getElementById('productGrid');
            grid.innerHTML = Array.from({ length: count }, () => `
                <article class="pcard is-skeleton" aria-hidden="true">
                    <div class="pcard-media skeleton-block"></div>
                    <div class="pcard-body">
                        <div class="skeleton-line"></div>
                        <div class="skeleton-line is-sm"></div>
                        <div class="skeleton-line is-xs"></div>
                        <div class="skeleton-line is-price"></div>
                    </div>
                </article>`).join('');
        }

        async function loadCatalog(forceCategories = false) {
            const grid = document.getElementById('productGrid');
            const requestId = ++catalogRequest;

            if (!products.length) renderCatalogSkeleton();
            setCatalogBusy(true);

            const search = document.getElementById('searchInput').value.trim();
            const params = new URLSearchParams({ per_page: 24, sort: sortValue });
            if (search) params.set('search', search);
            if (selectedCategory) params.set('category_id', selectedCategory);

            if (catalogAbort) catalogAbort.abort();
            catalogAbort = new AbortController();
            const signal = catalogAbort.signal;

            try {
                const catRequest = (forceCategories || !categoriesLoaded)
                    ? api('/categories', { signal })
                    : Promise.resolve(null);
                const productRequest = api('/products?' + params.toString(), { signal });
                const [catRes, prodRes] = await Promise.all([catRequest, productRequest]);
                if (requestId !== catalogRequest) return;

                if (catRes) {
                    categories = catRes.data?.data || catRes.data || [];
                    categoriesLoaded = true;
                }
                products = prodRes.data?.data || prodRes.data || [];
                products.forEach((p) => productIndex.set(p.id, p));

                renderCategories();
                renderProducts();
                updateResultCount(search);
            } catch (err) {
                if (requestId !== catalogRequest || err.name === 'AbortError') return;
                products = [];
                grid.innerHTML = `
                    <div class="state">
                        <p class="state-title">Katalog belum bisa dimuat</p>
                        <p>${esc(err.message)} Periksa koneksi lalu coba lagi.</p>
                        <p class="state-meta">API: <code>${esc(API)}</code></p>
                        <button class="btn btn-quiet" onclick="loadCatalog(true)">Coba lagi</button>
                    </div>`;
                document.getElementById('resultCount').textContent = 'Katalog tidak tersedia';
            } finally {
                if (requestId === catalogRequest) setCatalogBusy(false);
            }
        }

        function renderCategories() {
            const el = document.getElementById('categoryFilter');
            const allActive = selectedCategory === '';
            el.innerHTML =
                `<button type="button" class="chip ${allActive ? 'is-active' : ''}" aria-pressed="${allActive}" onclick="selectCategory('')">Semua</button>` +
                categories.map((c) => {
                    const active = String(selectedCategory) === String(c.id);
                    return `<button type="button" class="chip ${active ? 'is-active' : ''}" aria-pressed="${active}"
                        onclick="selectCategory(${Number(c.id)})">${esc(titleCase(c.name))}</button>`;
                }).join('');
        }

        function renderProducts() {
            const grid = document.getElementById('productGrid');
            if (!products.length) {
                grid.innerHTML = `
                    <div class="state">
                        <p class="state-title">Belum ada alat yang cocok</p>
                        <p>Coba kata kunci lain, atau tampilkan seluruh kategori.</p>
                        <button class="btn btn-quiet" onclick="resetFilters()">Tampilkan semua alat</button>
                    </div>`;
                return;
            }

            grid.innerHTML = products.map((p, index) => {
                const category = p.category?.name ? titleCase(p.category.name) : 'Perlengkapan';
                const stock = Number(p.stock ?? 0);
                const qty = cartQuantity(p.id);
                const out = stock <= 0;
                const flag = out
                    ? '<span class="pcard-flag is-out">Stok habis</span>'
                    : (stock <= 3 ? `<span class="pcard-flag">Sisa ${stock}</span>` : '');

                return `
                    <article class="pcard ${qty > 0 ? 'is-selected' : ''} ${out ? 'is-out' : ''}" style="--i:${index}" data-product-id="${Number(p.id)}">
                        <div class="pcard-media">
                            <img src="${esc(p.image_url || 'https://placehold.co/400x300?text=Tanpa+foto')}" alt="${esc(p.name)}" loading="lazy">
                            ${out ? '<span class="pcard-out">Stok habis</span>' : ''}
                        </div>
                        <div class="pcard-body">
                            <h3 class="pcard-name" title="${esc(p.name)}">${esc(p.name)}</h3>
                            <div class="pcard-meta">
                                <span class="pcard-cat" title="${esc(category)}">${esc(category)}</span>
                                ${flag}
                            </div>
                            <div class="pcard-price">
                                <span class="pcard-duration">${durationDays} hari</span>
                                <strong>${rupiah(p.price_per_day)}</strong>
                            </div>
                            <div class="pcard-qty">
                                <button type="button" class="qty-step" onclick="changeQtyFromCard(${Number(p.id)}, -1)"
                                    aria-label="Kurangi jumlah ${esc(p.name)}" ${qty > 0 ? '' : 'disabled'}>−</button>
                                <span class="qty-value" data-qty-for="${Number(p.id)}" aria-live="polite">${qty}</span>
                                <button type="button" class="qty-step is-add" onclick="addToCart(${Number(p.id)})"
                                    aria-label="Tambah jumlah ${esc(p.name)}" ${out ? 'disabled' : ''}>+</button>
                            </div>
                        </div>
                    </article>`;
            }).join('');
        }

        function cartQuantity(id) {
            return cart.find((x) => x.id === id)?.quantity || 0;
        }

        function updateCardQty(id) {
            const card = document.querySelector(`.pcard[data-product-id="${Number(id)}"]`);
            if (!card) return;
            const qty = cartQuantity(id);
            const product = productIndex.get(id) || products.find((x) => x.id === id);
            const stock = Number(product?.stock ?? 0);
            const value = card.querySelector(`[data-qty-for="${Number(id)}"]`);
            if (value) value.textContent = qty;
            card.classList.toggle('is-selected', qty > 0);
            const [minus, plus] = card.querySelectorAll('.qty-step');
            if (minus) minus.disabled = qty <= 0;
            if (plus) plus.disabled = stock <= 0 || qty >= stock;
        }

        function updateResultCount(search) {
            const el = document.getElementById('resultCount');
            const active = categories.find((c) => String(c.id) === String(selectedCategory));
            const total = products.length;
            if (active && search) {
                el.textContent = `${total} produk · ${titleCase(active.name)} · “${search}”`;
            } else if (active) {
                el.textContent = `${total} produk · ${titleCase(active.name)}`;
            } else if (search) {
                el.textContent = `${total} produk cocok dengan “${search}”`;
            } else {
                el.textContent = `${total} produk ditemukan`;
            }
        }

        function selectCategory(id) {
            if (String(id) === String(selectedCategory)) return;
            selectedCategory = id;
            renderCategories();
            loadCatalog();
        }

        function resetFilters() {
            selectedCategory = '';
            document.getElementById('searchInput').value = '';
            document.getElementById('searchClear').classList.add('hidden');
            renderCategories();
            loadCatalog();
        }

        function scheduleSearch() {
            const value = document.getElementById('searchInput').value.trim();
            document.getElementById('searchClear').classList.toggle('hidden', !value);
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => loadCatalog(), 400);
        }

        function runSearchNow() {
            clearTimeout(searchTimer);
            const value = document.getElementById('searchInput').value.trim();
            document.getElementById('searchClear').classList.toggle('hidden', !value);
            loadCatalog();
        }

        function clearSearch() {
            clearTimeout(searchTimer);
            document.getElementById('searchInput').value = '';
            document.getElementById('searchClear').classList.add('hidden');
            loadCatalog();
            document.getElementById('searchInput').focus();
        }

        function applyDates(event) {
            event.preventDefault();
            const start = document.getElementById('startDate');
            const end = document.getElementById('endDate');
            if (!start.value || !end.value) return;

            if (dayNumber(end.value) <= dayNumber(start.value)) end.value = nextDay(start.value);
            durationDays = Math.max(1, daysBetween(start.value, end.value));
            datesApplied = true;
            estimateDismissed = false;

            document.getElementById('durationInfo').innerHTML = `<strong>${durationDays} hari</strong>`;
            document.getElementById('catalogHint').classList.add('hidden');
            syncDateButton();

            renderProducts();
            renderCart();
            toast(`Tanggal diterapkan: ${durationDays} hari.`);
            document.getElementById('catalogSection').scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function addToCart(id) {
            if (!datesApplied) {
                openDateRequired();
                return;
            }
            const product = productIndex.get(id) || products.find((x) => x.id === id);
            if (!product || Number(product.stock) <= 0) return;

            const stock = Number(product.stock);
            const existing = cart.find((x) => x.id === id);
            if (existing) {
                if (existing.quantity >= stock) {
                    toast(`Stok ${product.name} tinggal ${stock}.`, 'info');
                    return;
                }
                existing.quantity++;
            } else {
                cart.push({ ...product, quantity: 1 });
            }
            estimateDismissed = false;
            renderCart();
            updateCardQty(id);

            const card = document.querySelector(`.pcard[data-product-id="${Number(id)}"]`);
            if (card) {
                const value = card.querySelector('.qty-value');
                value.classList.remove('bump');
                void value.offsetWidth;
                value.classList.add('bump');
            }

            const count = document.getElementById('cartCount');
            count.classList.remove('bump');
            void count.offsetWidth;
            count.classList.add('bump');
        }

        function changeQtyFromCard(id, delta) {
            changeQty(id, delta);
        }

        function openDateRequired() {
            document.getElementById('dateRequiredPopup').classList.add('is-open');
            syncScrollLock();
        }

        function closeDateRequired() {
            document.getElementById('dateRequiredPopup').classList.remove('is-open');
            syncScrollLock();
        }

        function scrollToDates() {
            document.getElementById('datesSection').scrollIntoView({ behavior: 'smooth', block: 'start' });
            const start = document.getElementById('startDate');
            if (start) setTimeout(() => start.focus({ preventScroll: true }), 350);
        }

        function goToSection(id) {
            if (document.getElementById('viewCatalog').classList.contains('hidden')) {
                showView('catalog');
            }
            requestAnimationFrame(() => {
                const el = document.getElementById(id);
                if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        }

        function applySort() {
            sortValue = document.getElementById('sortSelect').value;
            loadCatalog();
        }

        function updateEstimateBar() {
            const bar = document.getElementById('estimateBar');
            if (!bar) return;
            const count = cart.reduce((sum, item) => sum + item.quantity, 0);
            const total = cart.reduce((sum, item) => sum + item.price_per_day * item.quantity * durationDays, 0);
            document.getElementById('estimateTotal').textContent = rupiah(total);
            document.getElementById('estimateCount').textContent = `(${count} item)`;

            const show = count > 0 && !estimateDismissed;
            bar.classList.toggle('is-open', show);
            document.body.classList.toggle('has-estimate', show);
        }

        function dismissEstimate() {
            estimateDismissed = true;
            updateEstimateBar();
        }

        function changeQty(id, delta) {
            const item = cart.find((x) => x.id === id);
            if (!item) return;
            const product = productIndex.get(id) || products.find((x) => x.id === id);

            item.quantity += delta;
            if (item.quantity < 1) {
                cart = cart.filter((x) => x.id !== id);
            } else if (product && item.quantity > Number(product.stock)) {
                item.quantity = Number(product.stock);
            }
            renderCart();
            updateCardQty(id);
        }

        function removeItem(id) {
            cart = cart.filter((x) => x.id !== id);
            renderCart();
            updateCardQty(id);
        }

        function renderCart() {
            const count = cart.reduce((sum, item) => sum + item.quantity, 0);
            const total = cart.reduce((sum, item) => sum + item.price_per_day * item.quantity * durationDays, 0);

            document.getElementById('cartCount').textContent = count;
            document.getElementById('cartTotal').textContent = rupiah(total);
            document.getElementById('cartDp').textContent = rupiah(Math.round(total * 0.5));
            document.getElementById('btnCheckout').disabled = cart.length === 0;

            document.getElementById('cartItems').innerHTML = cart.length
                ? cart.map((item) => {
                    const stock = Number(productIndex.get(item.id)?.stock ?? item.stock ?? 0);
                    return `
                    <div class="cart-line">
                        <img class="cart-thumb" src="${esc(item.image_url || 'https://placehold.co/80x80?text=Alat')}" alt="">
                        <div>
                            <p class="cart-name">${esc(item.name)}</p>
                            <p class="cart-meta">${rupiah(item.price_per_day)} / hari</p>
                            <div class="qty">
                                <button onclick="changeQty(${Number(item.id)}, -1)" aria-label="Kurangi jumlah ${esc(item.name)}">−</button>
                                <span aria-live="polite">${item.quantity}</span>
                                <button onclick="changeQty(${Number(item.id)}, 1)" aria-label="Tambah jumlah ${esc(item.name)}" ${item.quantity >= stock ? 'disabled' : ''}>+</button>
                            </div>
                        </div>
                        <div class="cart-line-end">
                            <p class="cart-sum">${rupiah(item.price_per_day * item.quantity * durationDays)}</p>
                            <button class="link-danger" onclick="removeItem(${Number(item.id)})">Hapus</button>
                        </div>
                    </div>`;
                }).join('')
                : `<div class="cart-empty">
                        <strong>Keranjang masih kosong</strong>
                        <p>Tentukan tanggal sewa, lalu tambahkan alat dari katalog.</p>
                   </div>`;

            updateEstimateBar();
            document.querySelectorAll('.pcard').forEach((card) => updateCardQty(Number(card.dataset.productId)));
        }

        function syncScrollLock() {
            const open = Boolean(document.querySelector('.overlay.is-open'));
            document.body.classList.toggle('no-scroll', open);
            document.body.classList.toggle('has-overlay', open);
        }

        function closeOverlays() {
            document.querySelectorAll('.overlay.is-open').forEach((el) => el.classList.remove('is-open'));
            resumeCheckout = false;
            syncScrollLock();
        }

        function toggleCart(show) {
            const el = document.getElementById('cartDrawer');
            el.classList.toggle('is-open', show);
            syncScrollLock();
            if (show) {
                const button = el.querySelector('.icon-btn');
                if (button) button.focus({ preventScroll: true });
            }
        }

        function handleAuthClick() {
            if (user) showView('profile');
            else toggleAuthModal(true);
        }

        function toggleAuthModal(show) {
            const el = document.getElementById('authModal');
            el.classList.toggle('is-open', show);
            if (!show) resumeCheckout = false;
            syncScrollLock();
            if (show) {
                const field = el.querySelector('input');
                if (field) field.focus({ preventScroll: true });
            }
        }

        function switchAuthTab(tab) {
            const login = tab === 'login';
            document.getElementById('loginForm').classList.toggle('hidden', !login);
            document.getElementById('registerForm').classList.toggle('hidden', login);
            document.getElementById('tabLogin').classList.toggle('is-active', login);
            document.getElementById('tabRegister').classList.toggle('is-active', !login);
            document.getElementById('authError').classList.add('hidden');
        }

        function showAuthError(message) {
            const el = document.getElementById('authError');
            el.textContent = message;
            el.className = 'alert is-error';
        }

        async function submitLogin(event) {
            event.preventDefault();
            const button = document.getElementById('btnLoginSubmit');
            document.getElementById('authError').classList.add('hidden');
            button.disabled = true;
            button.textContent = 'Memproses…';
            try {
                const res = await api('/auth/login', {
                    method: 'POST',
                    body: JSON.stringify({
                        email: document.getElementById('loginEmail').value,
                        password: document.getElementById('loginPassword').value,
                    }),
                });
                localStorage.setItem('token', res.data.access_token);
                sessionExpiredNotified = false;
                const profile = await api('/profile');
                user = profile.data;
                updateHeader();
                const shouldCheckout = resumeCheckout && cart.length > 0;
                resumeCheckout = false;
                toggleAuthModal(false);
                if (shouldCheckout) openCheckout();
            } catch (err) {
                showAuthError(err.message);
            } finally {
                button.disabled = false;
                button.textContent = 'Masuk ke akun';
            }
        }

        async function submitRegister(event) {
            event.preventDefault();
            const button = document.getElementById('btnRegSubmit');
            document.getElementById('authError').classList.add('hidden');
            button.disabled = true;
            button.textContent = 'Mendaftar…';
            try {
                const res = await api('/auth/register', {
                    method: 'POST',
                    body: JSON.stringify({
                        name: document.getElementById('regName').value,
                        username: document.getElementById('regUsername').value || null,
                        email: document.getElementById('regEmail').value,
                        phone: document.getElementById('regPhone').value || null,
                        address: document.getElementById('regAddress').value || null,
                        password: document.getElementById('regPassword').value,
                        password_confirmation: document.getElementById('regPasswordConfirm').value,
                    }),
                });
                localStorage.setItem('token', res.data.access_token);
                sessionExpiredNotified = false;
                const profile = await api('/profile');
                user = profile.data;
                updateHeader();
                const shouldCheckout = resumeCheckout && cart.length > 0;
                resumeCheckout = false;
                toggleAuthModal(false);
                if (shouldCheckout) openCheckout();
            } catch (err) {
                showAuthError(err.message);
            } finally {
                button.disabled = false;
                button.textContent = 'Daftar akun';
            }
        }

        async function ensureProfileFresh() {
            if (!user || !localStorage.getItem('token')) return;
            try {
                const res = await api('/profile');
                if (res.data) {
                    user = { ...user, ...res.data };
                    updateHeader();
                }
            } catch {
                // Tetap lanjut dengan data user yang sudah ada.
            }
        }

        function normalizePickupTime(value) {
            const digits = String(value || '').replace(/\D/g, '');
            if (digits.length < 3 || digits.length > 4) return null;
            const padded = digits.padStart(4, '0');
            const hour = Number(padded.slice(0, 2));
            const minute = Number(padded.slice(2, 4));
            if (hour > 23 || minute > 59) return null;
            return padded.slice(0, 2) + ':' + padded.slice(2, 4);
        }

        function formatPickupInput(input) {
            const formatted = normalizePickupTime(input.value);
            if (formatted) input.value = formatted;
        }

        function syncCheckoutConfirm() {
            const checkbox = document.getElementById('checkoutConfirm');
            const button = document.getElementById('btnCheckoutSubmit');
            if (checkbox && button) button.disabled = !checkbox.checked;
        }

        async function openCheckout() {
            toggleCart(false);
            if (!cart.length) return;
            if (!datesApplied) {
                openDateRequired();
                return;
            }

            await ensureProfileFresh();
            checkoutAddressOpen = false;

            const total = cart.reduce((sum, item) => sum + item.price_per_day * item.quantity * durationDays, 0);
            const dp = Math.round(total * 0.5);
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;

            const guestNotice = !user ? `
                <div class="checkout-guest" role="note">
                    Anda belum login. <button type="button" onclick="resumeCheckout=true;toggleCheckout(false);toggleAuthModal(true)">Masuk / Daftar akun</button> terlebih dahulu untuk mengirim booking.
                </div>
            ` : '';

            const customerCard = user ? `
                <div class="customer-card">
                    <div class="customer-card-head">
                        <p class="customer-name">${esc(user.name || 'Pelanggan')}</p>
                        <span class="member-badge">${user.role === 'admin' ? 'Admin' : 'Member'}</span>
                    </div>
                    <p class="customer-contact">${user.phone ? esc(user.phone) + ' · ' : ''}${esc(user.email || '')}</p>
                    ${user.address ? `<p class="customer-address">${esc(user.address)}</p>` : ''}
                    <button type="button" class="address-toggle" id="addressToggleBtn" onclick="toggleAddressEdit()">▸ Ubah alamat pesanan</button>
                </div>
            ` : '';

            const itemsHtml = cart.map((item) => {
                const subtotal = item.price_per_day * item.quantity * durationDays;
                return `
                    <div class="summary-item">
                        <span>${esc(item.name || 'Produk')} × ${Number(item.quantity)}</span>
                        <strong>${rupiah(subtotal)}</strong>
                    </div>`;
            }).join('');

            document.getElementById('checkoutTitle').textContent = 'Kirim Booking';
            document.getElementById('checkoutBody').innerHTML = `
                <form onsubmit="submitCheckout(event)">
                    ${guestNotice}
                    <div class="checkout-grid">
                        <div class="checkout-form">
                            <p class="checkout-section-label">Cara menerima barang</p>
                            <div class="receive-row" role="radiogroup" aria-label="Cara menerima barang">
                                <label class="receive-card">
                                    <input type="radio" name="deliveryMethod" value="pickup" checked onchange="toggleDeliveryAddress(this.value)">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 11.5 12 4l9 7.5"/><path d="M6 10v9h12v-9"/></svg>
                                    <span>AMBIL DI TOKO</span>
                                </label>
                                <label class="receive-card">
                                    <input type="radio" name="deliveryMethod" value="delivery" onchange="toggleDeliveryAddress(this.value)">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M21 3 10.5 13.5"/><path d="M21 3 14 21l-3.5-7.5L3 10 21 3Z"/></svg>
                                    <span>PESANAN DIANTAR</span>
                                </label>
                            </div>

                            ${customerCard}

                            <div class="field hidden" id="addressField">
                                <label for="deliveryAddress">Alamat pesanan</label>
                                <textarea id="deliveryAddress" rows="2" maxlength="255" placeholder="Alamat lengkap penyewa">${esc(user?.address || '')}</textarea>
                            </div>

                            <div class="field">
                                <label for="pickupTime" id="pickupTimeLabel">Waktu pengambilan (format 24 jam)</label>
                                <input id="pickupTime" type="text" inputmode="numeric" autocomplete="off" value="14:00" placeholder="1425" required oninput="formatPickupInput(this)" onblur="formatPickupInput(this)">
                                <p class="field-hint">Ketik 4 angka, contoh 1425 menjadi 14:25 WIB.</p>
                            </div>

                            <label class="confirm-box">
                                <input id="checkoutConfirm" type="checkbox" required onchange="syncCheckoutConfirm()">
                                <span>Saya sudah memeriksa tanggal, jumlah barang, dan lokasi pengambilan.</span>
                            </label>
                        </div>

                        <aside class="summary-panel" aria-label="Ringkasan booking">
                            <h3>Ringkasan Booking</h3>
                            <div class="summary-items">${itemsHtml}</div>
                            <div class="summary-dates">
                                <div>
                                    <span>Pengambilan</span>
                                    <strong>${esc(prettyDate(startDate))}</strong>
                                </div>
                                <div>
                                    <span>Pengembalian</span>
                                    <strong>${esc(prettyDate(endDate))}</strong>
                                </div>
                            </div>
                            <div class="summary-rows">
                                <div><span>Durasi</span><strong>${Number(durationDays)} hari</strong></div>
                                <div><span>Harga normal</span><strong>${rupiah(total)}</strong></div>
                                <div><span>Subtotal</span><strong>${rupiah(total)}</strong></div>
                            </div>
                            <div class="summary-total"><span>Total</span><strong>${rupiah(total)}</strong></div>
                            <div class="summary-dp"><span>DP 50%</span><strong>${rupiah(dp)}</strong></div>
                            <div id="checkoutError" class="alert is-error hidden" role="alert"></div>
                            <button type="submit" id="btnCheckoutSubmit" class="btn btn-primary btn-wide" disabled>Bayar DP 50%</button>
                        </aside>
                    </div>
                </form>`;
            toggleCheckout(true);
        }

        function toggleCheckout(show) {
            const el = document.getElementById('checkoutModal');
            el.classList.toggle('is-open', show);
            syncScrollLock();
        }

        function toggleDeliveryAddress(method) {
            const isDelivery = method === 'delivery';
            const field = document.getElementById('addressField');
            const address = document.getElementById('deliveryAddress');
            const label = document.getElementById('pickupTimeLabel');
            if (field) field.classList.toggle('hidden', !(isDelivery || checkoutAddressOpen));
            if (address) address.required = isDelivery;
            if (label) label.textContent = isDelivery ? 'Waktu pengantaran (format 24 jam)' : 'Waktu pengambilan (format 24 jam)';
        }

        function toggleAddressEdit() {
            checkoutAddressOpen = !checkoutAddressOpen;
            const method = document.querySelector('input[name="deliveryMethod"]:checked')?.value || 'pickup';
            toggleDeliveryAddress(method);
            const button = document.getElementById('addressToggleBtn');
            if (button) button.textContent = checkoutAddressOpen ? '▾ Sembunyikan alamat' : '▸ Ubah alamat pesanan';
            if (checkoutAddressOpen) document.getElementById('deliveryAddress')?.focus();
        }

        async function submitCheckout(event) {
            event.preventDefault();
            const form = event.currentTarget;
            const button = form.querySelector('button[type="submit"]');
            const errorBox = document.getElementById('checkoutError');

            errorBox.classList.add('hidden');

            const pickupTime = normalizePickupTime(document.getElementById('pickupTime').value);
            if (!pickupTime) {
                errorBox.textContent = 'Format waktu tidak valid. Ketik 4 angka, contoh 1425 menjadi 14:25.';
                errorBox.classList.remove('hidden');
                return;
            }

            button.disabled = true;
            button.textContent = 'Memproses…';

            let rentalId = null;
            try {
                const rentalRes = await api('/rentals', {
                    method: 'POST',
                    body: JSON.stringify({
                        start_date: document.getElementById('startDate').value,
                        end_date: document.getElementById('endDate').value,
                        delivery_method: document.querySelector('input[name="deliveryMethod"]:checked')?.value || 'pickup',
                        delivery_address: document.getElementById('deliveryAddress').value.trim() || null,
                        pickup_time: pickupTime,
                        items: cart.map((item) => ({ product_id: item.id, quantity: item.quantity })),
                    }),
                });
                rentalId = rentalRes.data.id;
                cart = [];
                renderCart();

                const qrisRes = await api(`/rentals/${rentalId}/pay-qris`, {
                    method: 'POST',
                    body: JSON.stringify({ payment_type: 'dp' }),
                });
                renderQrisScreen(qrisRes.data, rentalId);
                toast('Pesanan dibuat. Selesaikan pembayaran DP.');
            } catch (err) {
                if (rentalId) {
                    document.getElementById('checkoutBody').innerHTML = `
                        <div class="alert is-error" role="alert">${esc(err.message)}</div>
                        <p class="state-meta">Pesanan sudah tercatat. Anda bisa menyelesaikan pembayaran dari halaman akun.</p>
                        <button onclick="closeCheckoutToProfile()" class="btn btn-quiet btn-wide">Buka pesanan saya</button>`;
                    return;
                }
                errorBox.textContent = err.message;
                errorBox.classList.remove('hidden');
                button.disabled = false;
                button.textContent = 'Bayar DP 50%';
            }
        }

        function renderQrisScreen(data, rentalId) {
            const expires = data.expires_at ? new Date(data.expires_at) : null;
            const expiresText = expires && !Number.isNaN(expires.getTime())
                ? expires.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
                : null;

            document.getElementById('checkoutTitle').textContent = 'Bayar DP via QRIS';
            document.getElementById('checkoutBody').innerHTML = `
                <div class="qris">
                    <p class="qris-invoice">${esc(data.invoice_code || '')}</p>
                    <p class="qris-amount">${rupiah(data.amount)}</p>
                    <p>Pindai kode dengan aplikasi pembayaran. Pembayaran ini masih simulasi.</p>
                    <img src="${esc(data.qr_image_url)}" alt="Kode QRIS untuk pembayaran DP">
                    ${expiresText ? `<p class="qris-note">Kode berlaku sampai ${esc(expiresText)} WIB.</p>` : ''}
                    <button onclick="confirmQris(${Number(rentalId)})" class="btn btn-primary btn-wide">Saya sudah membayar</button>
                    <button type="button" onclick="deferPayment()" class="btn btn-quiet btn-wide push-top">Bayar nanti</button>
                </div>`;
            toggleCheckout(true);
        }

        function deferPayment() {
            toggleCheckout(false);
            showView('profile');
            toast('Pesanan tersimpan sebagai Menunggu. Bayar DP dari halaman akun.', 'info');
        }

        async function openPayment(rentalId) {
            document.getElementById('checkoutTitle').textContent = 'Bayar DP via QRIS';
            document.getElementById('checkoutBody').innerHTML = '<p class="state">Menyiapkan kode QRIS…</p>';
            toggleCheckout(true);
            try {
                const qrisRes = await api(`/rentals/${rentalId}/pay-qris`, {
                    method: 'POST',
                    body: JSON.stringify({ payment_type: 'dp' }),
                });
                renderQrisScreen(qrisRes.data, rentalId);
            } catch (err) {
                document.getElementById('checkoutBody').innerHTML = `
                    <div class="alert is-error" role="alert">${esc(err.message)}</div>
                    <button onclick="toggleCheckout(false)" class="btn btn-quiet btn-wide">Tutup</button>`;
            }
        }

        async function confirmQris(rentalId) {
            const buttons = document.querySelectorAll('#checkoutBody button');
            buttons.forEach((b) => { b.disabled = true; });
            try {
                const res = await api(`/rentals/${rentalId}/confirm-qris`, {
                    method: 'POST',
                    body: JSON.stringify({ payment_type: 'dp' }),
                });
                cart = [];
                renderCart();
                document.getElementById('checkoutTitle').textContent = 'Booking terkirim';
                document.getElementById('checkoutBody').innerHTML = `
                    <div class="success">
                        <p class="success-title">DP 50% terkonfirmasi.</p>
                        <p>Pesanan <strong>${esc(res.data?.invoice_code || '')}</strong> sudah masuk. Simpan invoice dari halaman akun untuk ditunjukkan saat mengambil alat.</p>
                        <button onclick="closeCheckoutToProfile()" class="btn btn-primary">Lihat pesanan saya</button>
                    </div>`;
            } catch (err) {
                document.getElementById('checkoutBody').innerHTML = `
                    <div class="alert is-error" role="alert">${esc(err.message)}</div>
                    <button onclick="toggleCheckout(false)" class="btn btn-quiet btn-wide">Tutup</button>`;
            }
        }

        function closeCheckoutToProfile() {
            toggleCheckout(false);
            showView('profile');
        }

        const prettyDateTime = (value) => {
            if (!value) return '';
            const date = new Date(value);
            if (Number.isNaN(date.getTime())) return String(value);
            const day = date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }).toUpperCase();
            const hh = String(date.getHours()).padStart(2, '0');
            const mm = String(date.getMinutes()).padStart(2, '0');
            return `${day} ${hh}.${mm}`;
        };

        function avatarHtml(profile, sizeClass = '') {
            if (profile.avatar_url) {
                return `<span class="avatar ${sizeClass}"><img src="${esc(profile.avatar_url)}" alt="Foto profil ${esc(profile.name || '')}"></span>`;
            }
            const initial = esc((profile.name || 'P').trim().charAt(0).toUpperCase() || 'P');
            return `<span class="avatar ${sizeClass}" aria-hidden="true">${initial}</span>`;
        }

        function rentalRowHtml(r) {
            const method = r.delivery_method === 'delivery' ? 'Antar ke lokasi' : 'Ambil di toko';
            const time = r.pickup_time ? ` · ${esc(r.pickup_time)}` : '';
            const address = r.delivery_method === 'delivery' && r.delivery_address
                ? `<p class="rental-note">${esc(r.delivery_address)}</p>` : '';
            const duration = r.duration_days ? ` · ${Number(r.duration_days)} hari` : '';
            const items = r.items_count ? ` · ${Number(r.items_count)} item` : '';
            const unpaid = r.status === 'pending';
            const payNote = unpaid
                ? `<p class="rental-note is-unpaid">DP belum dibayar</p>` : '';
            const payBtn = unpaid
                ? `<button class="btn btn-primary btn-mini" onclick="openPayment(${Number(r.id)})">Bayar DP</button>` : '';
            return `
            <div class="rental-row">
                <div class="rental-main">
                    <p class="rental-code">${esc(r.invoice_code)}</p>
                    <p class="muted">${esc(prettyDate(r.start_date))} sampai ${esc(prettyDate(r.end_date))}${duration}${items}</p>
                    <p class="rental-note">${method}${time}</p>
                    ${address}
                    ${payNote}
                </div>
                <div class="rental-side">
                    <span class="status status-${esc(r.status)}">${esc(statusLabels[r.status] || r.status)}</span>
                    <p class="rental-total">${rupiah(r.total_price)}</p>
                    ${payBtn}
                </div>
            </div>`;
        }

        function setProfileTab(tab) {
            profileTab = tab;
            profileEditing = false;
            renderProfile();
        }

        function togglePasswordForm() {
            document.getElementById('passwordFormWrap')?.classList.toggle('hidden');
        }

        async function uploadAvatarPhoto(input) {
            const file = input.files?.[0];
            if (!file) return;
            const formData = new FormData();
            formData.append('avatar', file);
            try {
                const res = await api('/profile/avatar', { method: 'POST', body: formData });
                if (res.data?.avatar_url && user) user.avatar_url = res.data.avatar_url;
                toast(res.message || 'Foto profil berhasil diperbarui.');
                await renderProfile();
            } catch (err) {
                toast(err.message, 'error');
            } finally {
                input.value = '';
            }
        }

        async function renderProfile() {
            const el = document.getElementById('profileContent');
            document.getElementById('profileTitle').textContent = user && user.role === 'admin' ? 'Akun admin' : 'Akun pelanggan';
            el.innerHTML = '<p class="state">Memuat akun…</p>';
            try {
                const [profileRes, rentalsRes] = await Promise.all([api('/profile'), api('/rentals')]);
                const profile = profileRes.data || user;
                user = { ...user, ...profile };
                updateHeader();
                document.getElementById('profileTitle').textContent = profile.role === 'admin' ? 'Akun admin' : 'Akun pelanggan';

                const rentals = rentalsRes.data || [];
                const isAdmin = profile.role === 'admin';
                const roleLabel = isAdmin ? 'Admin' : 'Pelanggan';
                const firstName = esc((profile.name || 'Pelanggan').trim().split(/\s+/)[0].toUpperCase());
                const activeRentals = rentals.filter((r) => ['pending', 'confirmed', 'active'].includes(r.status));
                const historyRentals = rentals.filter((r) => !['pending', 'confirmed', 'active'].includes(r.status));

                const iconOrders = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>';
                const iconUser = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c1.5-3.5 4.5-5 8-5s6.5 1.5 8 5"/></svg>';
                const iconAdmin = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="8" height="8" rx="1.5"/><rect x="13" y="3" width="8" height="8" rx="1.5"/><rect x="3" y="13" width="8" height="8" rx="1.5"/><rect x="13" y="13" width="8" height="8" rx="1.5"/></svg>';
                const iconBack = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>';
                const iconLogout = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="m16 17 5-5-5-5"/><path d="M21 12H9"/></svg>';
                const iconRefresh = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M21 12a9 9 0 1 1-2.6-6.4"/><path d="M21 3v6h-6"/></svg>';

                const sidebar = `
                    <aside class="udash-side">
                        <div class="udash-user">
                            <div class="udash-user-row">
                                ${avatarHtml(profile)}
                                <div class="udash-user-meta">
                                    <p class="udash-user-name">${esc(profile.name || '')}</p>
                                    <p class="udash-user-email">${esc(profile.email || '')}</p>
                                </div>
                            </div>
                            <div class="udash-user-foot">
                                <span>${roleLabel}</span>
                                ${profile.username ? `<span>@${esc(profile.username)}</span>` : ''}
                            </div>
                        </div>
                        <nav class="udash-nav" aria-label="Menu akun">
                            <button type="button" class="udash-nav-btn ${profileTab === 'orders' ? 'is-active' : ''}" onclick="setProfileTab('orders')">${iconOrders}<span>Pesanan Saya</span></button>
                            <button type="button" class="udash-nav-btn ${profileTab === 'settings' ? 'is-active' : ''}" onclick="setProfileTab('settings')">${iconUser}<span>Pengaturan Akun</span></button>
                            ${isAdmin ? `<button type="button" class="udash-nav-btn" onclick="showView('admin')">${iconAdmin}<span>Panel admin</span></button>` : ''}
                        </nav>
                        <div class="udash-side-foot">
                            <button type="button" class="udash-nav-btn" onclick="showView('catalog')">${iconBack}<span>Kembali ke katalog</span></button>
                            <button type="button" class="udash-nav-btn is-danger" onclick="logout()">${iconLogout}<span>Keluar akun</span></button>
                        </div>
                    </aside>`;

                let mainHtml = '';
                if (profileTab === 'settings') {
                    const displayField = (label, value) => `
                        <div class="data-item">
                            <dt>${label}</dt>
                            <dd>${value || '—'}</dd>
                        </div>`;
                    const dataBlock = profileEditing ? `
                        <form onsubmit="saveProfile(event)" class="form-grid">
                            <div class="span-6">
                                <label for="pfName">Nama lengkap</label>
                                <input id="pfName" type="text" required maxlength="255" value="${esc(profile.name || '')}">
                            </div>
                            <div class="span-3">
                                <label for="pfUsername">Username</label>
                                <input id="pfUsername" type="text" maxlength="50" value="${esc(profile.username || '')}">
                            </div>
                            <div class="span-3">
                                <label for="pfPhone">Nomor WhatsApp</label>
                                <input id="pfPhone" type="tel" maxlength="30" value="${esc(profile.phone || '')}">
                            </div>
                            <div class="span-6">
                                <label for="pfEmail">Email</label>
                                <input id="pfEmail" type="email" value="${esc(profile.email || '')}" disabled>
                            </div>
                            <div class="span-6">
                                <label for="pfAddress">Alamat</label>
                                <textarea id="pfAddress" rows="2" maxlength="500">${esc(profile.address || '')}</textarea>
                            </div>
                            <div class="span-6 form-actions">
                                <button type="button" class="btn btn-quiet" onclick="profileEditing=false;renderProfile();">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>` : `
                        <dl class="data-grid">
                            ${displayField('Nama lengkap', esc(profile.name || ''))}
                            ${displayField('Username', profile.username ? '@' + esc(profile.username) : '')}
                            ${displayField('Email', esc(profile.email || ''))}
                            ${displayField('Nomor WhatsApp', esc(profile.phone || ''))}
                            ${displayField('Alamat', esc(profile.address || ''))}
                            ${displayField('Terdaftar', esc(prettyDateTime(profile.created_at)))}
                        </dl>
                        <button type="button" class="btn btn-quiet push-top" onclick="profileEditing=true;renderProfile();">Ubah data akun</button>`;

                    mainHtml = `
                        <p class="udash-eyebrow">Identitas pelanggan</p>
                        <h2 class="udash-hello">Data Akun</h2>
                        <p class="udash-sub">Informasi yang terhubung dengan pemesanan dan komunikasi rental.</p>
                        <div class="settings-grid">
                            <section class="udash-card">
                                <div class="settings-identity">
                                    ${avatarHtml(profile, 'avatar-lg')}
                                    <div>
                                        <p class="settings-name">${esc(profile.name || '')}</p>
                                        <p class="muted">${isAdmin ? 'Admin' : 'Member'} · ${esc(profile.email || '')}</p>
                                    </div>
                                </div>
                                ${dataBlock}
                                <div id="profileAlert" class="alert hidden" role="status"></div>
                            </section>
                            <aside class="udash-card">
                                <p class="udash-section-label">Foto profil</p>
                                <div class="settings-photo">
                                    ${avatarHtml(profile, 'avatar-lg')}
                                    <div>
                                        <label class="btn btn-primary btn-mini upload-btn" for="avatarInput">Tambah foto</label>
                                        <input id="avatarInput" class="hidden" type="file" accept="image/jpeg,image/png,image/gif,image/webp" onchange="uploadAvatarPhoto(this)">
                                        <p class="field-hint">JPG, PNG, GIF, atau WebP. Maksimal 2 MB.</p>
                                    </div>
                                </div>
                                <p class="udash-section-label">Status akun</p>
                                <div class="status-line"><span>Status</span><strong class="is-on">Aktif</strong></div>
                                <div class="status-line"><span>Peran</span><strong>${roleLabel}</strong></div>
                                <div class="status-line"><span>Terdaftar</span><strong>${esc(prettyDateTime(profile.created_at))}</strong></div>
                                <button type="button" class="btn btn-quiet btn-wide push-top" onclick="togglePasswordForm()">Ubah Password</button>
                                <button type="button" class="btn btn-quiet btn-wide push-top u-danger" onclick="logout()">Keluar Akun</button>
                            </aside>
                        </div>
                        <section class="udash-card hidden" id="passwordFormWrap">
                            <h3 class="panel-title">Ganti password</h3>
                            <p class="muted">Minimal 6 karakter.</p>
                            <form onsubmit="savePassword(event)" class="form-grid">
                                <div class="span-6">
                                    <label for="pwCurrent">Password saat ini</label>
                                    <input id="pwCurrent" type="password" required autocomplete="current-password">
                                </div>
                                <div class="span-3">
                                    <label for="pwNew">Password baru</label>
                                    <input id="pwNew" type="password" required minlength="6" autocomplete="new-password">
                                </div>
                                <div class="span-3">
                                    <label for="pwConfirm">Ulangi password baru</label>
                                    <input id="pwConfirm" type="password" required minlength="6" autocomplete="new-password">
                                </div>
                                <div class="span-6">
                                    <button type="submit" class="btn btn-primary">Ganti password</button>
                                </div>
                            </form>
                            <div id="passwordAlert" class="alert hidden" role="status"></div>
                        </section>`;
                } else {
                    mainHtml = `
                        <p class="udash-eyebrow">Akun pelanggan</p>
                        <h2 class="udash-hello">Pesanan Saya</h2>
                        <p class="udash-sub">Jadwal sewa dan status pesanan.</p>
                        <section class="udash-card">
                            <div class="udash-card-head">
                                <p class="udash-section-label">Pesanan aktif <span>${activeRentals.length}</span></p>
                                <button type="button" class="icon-btn" onclick="renderProfile()" aria-label="Muat ulang pesanan" title="Muat ulang pesanan">${iconRefresh}</button>
                            </div>
                            ${activeRentals.length ? activeRentals.map(rentalRowHtml).join('') : `
                            <div class="udash-empty">
                                <p class="state-title">Belum ada pesanan aktif.</p>
                                <p>Pilih tanggal sewa di katalog, lalu tambahkan alat yang mau dibawa.</p>
                                <button type="button" class="btn btn-primary" onclick="showView('catalog')">Mulai sewa</button>
                            </div>`}
                            <details class="udash-history">
                                <summary>Riwayat pesanan <span>${historyRentals.length}</span></summary>
                                ${historyRentals.length ? historyRentals.map(rentalRowHtml).join('') : '<p class="muted">Belum ada riwayat pesanan.</p>'}
                            </details>
                        </section>`;
                }

                el.innerHTML = `
                    <div class="udash">
                        ${sidebar}
                        <div class="udash-main">
                            <p class="udash-eyebrow">${profileTab === 'settings' ? 'Pengaturan akun' : 'Pesanan saya'}</p>
                            <h2 class="udash-hello">Halo, ${firstName}</h2>
                            ${mainHtml}
                        </div>
                    </div>`;
            } catch (err) {
                el.innerHTML = `<div class="alert is-error" role="alert">${esc(err.message)}</div>`;
            }
        }

        function flashAlert(id, message, isError = false) {
            const el = document.getElementById(id);
            if (!el) return;
            el.textContent = message;
            el.className = 'alert ' + (isError ? 'is-error' : 'is-ok');
            clearTimeout(el._timer);
            el._timer = setTimeout(() => el.classList.add('hidden'), 4500);
        }

        async function saveProfile(event) {
            event.preventDefault();
            const button = event.currentTarget.querySelector('button[type="submit"]');
            button.disabled = true;
            button.textContent = 'Menyimpan…';
            try {
                const res = await api('/profile', {
                    method: 'PUT',
                    body: JSON.stringify({
                        name: document.getElementById('pfName').value.trim(),
                        username: document.getElementById('pfUsername').value.trim() || null,
                        phone: document.getElementById('pfPhone').value.trim() || null,
                        address: document.getElementById('pfAddress').value.trim() || null,
                    }),
                });
                user = { ...user, ...res.data };
                updateHeader();
                profileEditing = false;
                await renderProfile();
                flashAlert('profileAlert', res.message || 'Profil berhasil diperbarui.');
            } catch (err) {
                flashAlert('profileAlert', err.message, true);
            } finally {
                button.disabled = false;
                button.textContent = 'Simpan';
            }
        }

        async function savePassword(event) {
            event.preventDefault();
            const form = event.currentTarget;
            const button = form.querySelector('button[type="submit"]');
            button.disabled = true;
            button.textContent = 'Mengubah…';
            try {
                const res = await api('/profile/password', {
                    method: 'PUT',
                    body: JSON.stringify({
                        current_password: document.getElementById('pwCurrent').value,
                        password: document.getElementById('pwNew').value,
                        password_confirmation: document.getElementById('pwConfirm').value,
                    }),
                });
                form.reset();
                flashAlert('passwordAlert', res.message || 'Password berhasil diubah.');
            } catch (err) {
                flashAlert('passwordAlert', err.message, true);
            } finally {
                button.disabled = false;
                button.textContent = 'Ganti password';
            }
        }

        function setAdminTab(tab) {
            adminTab = tab;
            document.querySelectorAll('.admin-tab').forEach((button) => {
                const active = button.dataset.tab === tab;
                button.classList.toggle('is-active', active);
                button.setAttribute('aria-selected', String(active));
            });
            renderAdmin();
        }

        async function renderAdmin() {
            const el = document.getElementById('adminContent');
            el.innerHTML = '<p class="state">Memuat data…</p>';

            try {
                if (adminTab === 'dashboard') {
                    const res = await api('/admin/dashboard');
                    const d = res.data;
                    const recent = d.recent_rentals || [];
                    const lowStock = d.low_stock_products || [];
                    el.innerHTML = `
                        <div class="stats">
                            <div class="stat">
                                <p class="stat-label">Pendapatan</p>
                                <p class="stat-value">${rupiah(d.total_revenue)}</p>
                            </div>
                            <div class="stat">
                                <p class="stat-label">Total rental</p>
                                <p class="stat-value">${Number(d.total_rentals)}</p>
                            </div>
                            <div class="stat">
                                <p class="stat-label">Produk</p>
                                <p class="stat-value">${Number(d.total_products)}</p>
                            </div>
                            <div class="stat">
                                <p class="stat-label">Pelanggan</p>
                                <p class="stat-value">${Number(d.total_customers)}</p>
                            </div>
                        </div>
                        <div class="admin-split">
                            <div class="panel">
                                <h3 class="panel-title">Pesanan terbaru</h3>
                                ${recent.length ? recent.map((r) => `
                                    <div class="admin-line">
                                        <div>
                                            <p class="admin-name">${esc(r.invoice_code)}</p>
                                            <p class="admin-meta">${esc(prettyDate(r.start_date))} → ${esc(prettyDate(r.end_date))}</p>
                                        </div>
                                        <div class="admin-line-end">
                                            <span class="status status-${esc(r.status)}">${esc(statusLabels[r.status] || r.status)}</span>
                                            <p class="admin-meta">${rupiah(r.total_price)}</p>
                                        </div>
                                    </div>`).join('') : '<p class="admin-meta">Belum ada pesanan.</p>'}
                            </div>
                            <div class="panel">
                                <h3 class="panel-title">Stok menipis</h3>
                                ${lowStock.length ? lowStock.map((p) => `
                                    <div class="admin-line">
                                        <p class="admin-name">${esc(p.name)}</p>
                                        <span class="gear-flag ${Number(p.stock) <= 0 ? 'is-out' : ''}">${Number(p.stock) <= 0 ? 'Habis' : 'Sisa ' + Number(p.stock)}</span>
                                    </div>`).join('') : '<p class="admin-meta">Semua stok aman.</p>'}
                            </div>
                        </div>`;
                } else if (adminTab === 'categories') {
                    const res = await api('/categories');
                    const cats = res.data?.data || res.data || [];
                    categories = cats;
                    el.innerHTML = `
                        <form onsubmit="addCategory(event)" class="inline-form">
                            <label class="sr-only" for="newCat">Nama kategori baru</label>
                            <input id="newCat" required placeholder="Nama kategori baru">
                            <button type="submit" class="btn btn-primary">Tambah kategori</button>
                        </form>
                        <div class="admin-list">
                            ${cats.map((c) => `
                                <div class="admin-row">
                                    <span class="admin-name cap">${esc(titleCase(c.name))}</span>
                                    <span class="admin-actions">
                                        <button class="text-action" onclick="openEditCategory(${Number(c.id)})">Edit</button>
                                        <button class="text-action is-danger" onclick="delCategory(${Number(c.id)})">Hapus</button>
                                    </span>
                                </div>`).join('')}
                        </div>`;
                } else if (adminTab === 'products') {
                    const [cRes, pRes] = await Promise.all([api('/categories'), api('/products?per_page=50')]);
                    const cats = cRes.data?.data || cRes.data || [];
                    const prods = pRes.data?.data || pRes.data || [];
                    adminProducts = prods;
                    categories = cats;
                    el.innerHTML = `
                        <form onsubmit="addProduct(event)" class="form-grid">
                            <div class="span-3">
                                <label class="sr-only" for="pCat">Kategori</label>
                                <select id="pCat" required>
                                    <option value="">Pilih kategori</option>
                                    ${cats.map((c) => `<option value="${Number(c.id)}">${esc(titleCase(c.name))}</option>`).join('')}
                                </select>
                            </div>
                            <div class="span-3">
                                <label class="sr-only" for="pName">Nama produk</label>
                                <input id="pName" required placeholder="Nama produk">
                            </div>
                            <div class="span-2">
                                <label class="sr-only" for="pPrice">Harga per hari</label>
                                <input id="pPrice" type="number" min="0" required placeholder="Harga / hari">
                            </div>
                            <div class="span-2">
                                <label class="sr-only" for="pStock">Stok</label>
                                <input id="pStock" type="number" min="1" required value="1" placeholder="Stok">
                            </div>
                            <div class="span-2">
                                <label class="sr-only" for="pImg">Foto produk</label>
                                <input id="pImg" type="file" accept="image/*">
                            </div>
                            <div class="span-2">
                                <button type="submit" class="btn btn-primary btn-wide">Tambah produk</button>
                            </div>
                        </form>
                        <div class="admin-list">
                            ${prods.map((p) => `
                                <div class="admin-row">
                                    <div class="admin-row-main">
                                        <img class="admin-thumb" src="${esc(p.image_url || 'https://placehold.co/60x60?text=Alat')}" alt="">
                                        <div>
                                            <p class="admin-name">${esc(p.name)}</p>
                                            <p class="admin-meta">${rupiah(p.price_per_day)}/hari, stok ${Number(p.stock)}</p>
                                        </div>
                                    </div>
                                    <div class="admin-actions">
                                        <button class="mini-btn" onclick="quickAddStock(${Number(p.id)}, ${Number(p.stock)})">+1 stok</button>
                                        <button class="text-action" onclick="openEditProduct(${Number(p.id)})">Edit</button>
                                        <button class="text-action is-danger" onclick="delProduct(${Number(p.id)})">Hapus</button>
                                    </div>
                                </div>`).join('')}
                        </div>
                        <div id="editProductBox"></div>`;
                } else if (adminTab === 'rentals') {
                    const res = await api('/admin/rentals');
                    const rents = res.data?.data || res.data || [];
                    const nextStatuses = {
                        pending: ['confirmed', 'cancelled'],
                        confirmed: ['active', 'cancelled'],
                        active: ['completed', 'cancelled'],
                        completed: [],
                        cancelled: [],
                    };
                    el.innerHTML = `
                        <div class="admin-list">
                            ${rents.length ? rents.map((r) => {
                                const options = [r.status, ...(nextStatuses[r.status] || [])];
                                const locked = options.length === 1;
                                const customer = r.user?.name || 'Pelanggan';
                                const method = r.delivery_method === 'delivery' ? 'Antar' : 'Ambil di toko';
                                const time = r.pickup_time ? ` · ${esc(r.pickup_time)}` : '';
                                const address = r.delivery_method === 'delivery' && r.delivery_address
                                    ? `<span class="admin-rental-address">${esc(r.delivery_address)}</span>` : '';
                                const items = r.items_count ? ` · ${Number(r.items_count)} item` : '';
                                return `
                                <div class="admin-row admin-rental">
                                    <div class="admin-rental-main">
                                        <p class="admin-name">${esc(r.invoice_code)}</p>
                                        <p class="admin-meta">${esc(customer)} · ${esc(prettyDate(r.start_date))} → ${esc(prettyDate(r.end_date))}${items}</p>
                                        <p class="admin-meta">${method}${time}${address}</p>
                                    </div>
                                    <div class="admin-rental-side">
                                        <p class="admin-rental-total">${rupiah(r.total_price)}</p>
                                        <select class="status-select" onchange="updRental(${Number(r.id)}, this.value, this)" aria-label="Status ${esc(r.invoice_code)}" ${locked ? 'disabled' : ''}>
                                            ${options.map((s) => `
                                                <option value="${s}" ${r.status === s ? 'selected' : ''}>${esc(statusLabels[s] || s)}</option>`).join('')}
                                        </select>
                                    </div>
                                </div>`;
                            }).join('') : `
                                <div class="state">
                                    <p class="state-title">Belum ada rental</p>
                                    <p>Booking pelanggan akan muncul di sini.</p>
                                </div>`}
                        </div>`;
                }
            } catch (err) {
                el.innerHTML = `<div class="alert is-error" role="alert">${esc(err.message)}</div>`;
            }
        }

        async function addCategory(event) {
            event.preventDefault();
            const form = event.currentTarget;
            const input = document.getElementById('newCat');
            const button = form.querySelector('button[type="submit"]');
            const name = input.value.trim();
            if (!name) return;

            button.disabled = true;
            button.textContent = 'Menambah…';
            try {
                await api('/admin/categories', {
                    method: 'POST',
                    body: JSON.stringify({ name }),
                });
                categoriesLoaded = false;
                catalogDirty = true;
                input.value = '';
                showAdminAlert(`Kategori "${name}" ditambahkan.`);
                renderAdmin();
            } catch (err) {
                showAdminAlert(err.message, true);
            } finally {
                button.disabled = false;
                button.textContent = 'Tambah kategori';
            }
        }

        async function delCategory(id) {
            const category = categories.find((c) => c.id === id);
            if (!confirm(`Hapus kategori "${category?.name || id}"? Tindakan ini tidak bisa dibatalkan.`)) return;

            try {
                await api('/admin/categories/' + id, { method: 'DELETE' });
                categoriesLoaded = false;
                catalogDirty = true;
                showAdminAlert('Kategori berhasil dihapus.');
            } catch (err) {
                showAdminAlert(err.message, true);
            }
            renderAdmin();
        }

        function toggleAdminEditModal(show) {
            const el = document.getElementById('adminEditModal');
            el.classList.toggle('is-open', show);
            syncScrollLock();
        }

        function openEditCategory(id) {
            const category = categories.find((c) => c.id === id);
            if (!category) return;
            document.getElementById('adminEditTitle').textContent = 'Edit kategori';
            document.getElementById('adminEditBody').innerHTML = `
                <form onsubmit="saveEditCategory(event, ${Number(id)})">
                    <div class="field">
                        <label for="ecName">Nama kategori</label>
                        <input id="ecName" type="text" required value="${esc(category.name)}">
                    </div>
                    <div class="flex-actions">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <button type="button" onclick="toggleAdminEditModal(false)" class="btn btn-quiet">Batal</button>
                    </div>
                </form>`;
            toggleAdminEditModal(true);
        }

        async function saveEditCategory(event, id) {
            event.preventDefault();
            const form = event.currentTarget;
            const button = form.querySelector('button[type="submit"]');
            button.disabled = true;
            button.textContent = 'Menyimpan…';
            try {
                await api('/admin/categories/' + id, {
                    method: 'PUT',
                    body: JSON.stringify({ name: document.getElementById('ecName').value }),
                });
                toggleAdminEditModal(false);
                categoriesLoaded = false;
                catalogDirty = true;
                showAdminAlert('Kategori berhasil diperbarui.');
                renderAdmin();
            } catch (err) {
                showAdminAlert(err.message, true);
                button.disabled = false;
                button.textContent = 'Simpan';
            }
        }

        function showAdminAlert(message, isError = false) {
            const el = document.getElementById('adminAlert');
            el.textContent = message;
            el.className = 'alert ' + (isError ? 'is-error' : 'is-ok');
            clearTimeout(showAdminAlert.timer);
            showAdminAlert.timer = setTimeout(() => el.classList.add('hidden'), 4500);
            toast(message, isError ? 'error' : 'success');
        }

        async function addProduct(event) {
            event.preventDefault();
            const form = event.currentTarget;
            const button = form.querySelector('button[type="submit"]');
            button.disabled = true;
            button.textContent = 'Menambah…';
            try {
                const formData = new FormData();
                formData.append('category_id', document.getElementById('pCat').value);
                formData.append('name', document.getElementById('pName').value);
                formData.append('price_per_day', document.getElementById('pPrice').value);
                formData.append('stock', document.getElementById('pStock').value);
                const file = document.getElementById('pImg').files[0];
                if (file) formData.append('image', file);
                await api('/admin/products', { method: 'POST', body: formData });
                catalogDirty = true;
                showAdminAlert('Produk berhasil ditambahkan.');
                renderAdmin();
            } catch (err) {
                showAdminAlert(err.message, true);
                button.disabled = false;
                button.textContent = 'Tambah produk';
            }
        }

        async function delProduct(id) {
            const product = adminProducts.find((x) => x.id === id) || productIndex.get(id);
            if (!confirm(`Hapus produk "${product?.name || id}"? Tindakan ini tidak bisa dibatalkan.`)) return;

            try {
                await api('/admin/products/' + id, { method: 'DELETE' });
                productIndex.delete(id);
                catalogDirty = true;
                showAdminAlert('Produk berhasil dihapus.');
            } catch (err) {
                showAdminAlert(err.message, true);
            }
            renderAdmin();
        }

        async function quickAddStock(id, currentStock) {
            try {
                const res = await api('/admin/products/' + id, {
                    method: 'PUT',
                    body: JSON.stringify({ stock: currentStock + 1 }),
                });
                const next = Number(res.data?.stock ?? currentStock + 1);
                const cached = productIndex.get(id);
                if (cached) cached.stock = next;
                if (res.data) adminProducts = adminProducts.map((p) => (p.id === id ? { ...p, ...res.data } : p));
                catalogDirty = true;
                showAdminAlert(`Stok diperbarui menjadi ${next}.`);
            } catch (err) {
                showAdminAlert(err.message, true);
            }
            renderAdmin();
        }

        function openEditProduct(id) {
            const product = adminProducts.find((x) => x.id === id) || products.find((x) => x.id === id) || {};
            const currentCatId = product.category?.id || product.category_id || '';
            document.getElementById('adminEditTitle').textContent = 'Edit produk';
            document.getElementById('adminEditBody').innerHTML = `
                <form onsubmit="saveEditProduct(event, ${Number(id)})">
                    <div class="field">
                        <label for="epCat">Kategori</label>
                        <select id="epCat" required>
                            ${categories.map((c) => `<option value="${Number(c.id)}" ${Number(c.id) === Number(currentCatId) ? 'selected' : ''}>${esc(titleCase(c.name))}</option>`).join('')}
                        </select>
                    </div>
                    <div class="field">
                        <label for="epName">Nama produk</label>
                        <input id="epName" type="text" required value="${esc(product.name || '')}" placeholder="Nama produk">
                    </div>
                    <div class="field">
                        <label for="epPrice">Harga per hari</label>
                        <input id="epPrice" type="number" min="0" required value="${Number(product.price_per_day || 0)}" placeholder="Harga / hari">
                    </div>
                    <div class="field">
                        <label for="epStock">Stok</label>
                        <input id="epStock" type="number" min="0" required value="${Number(product.stock || 0)}" placeholder="Stok">
                    </div>
                    <div class="field">
                        <label for="epImg">Ganti foto (opsional)</label>
                        <input id="epImg" type="file" accept="image/*">
                    </div>
                    <div id="editProductError" class="alert is-error hidden" role="alert"></div>
                    <div class="flex-actions">
                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <button type="button" onclick="toggleAdminEditModal(false)" class="btn btn-quiet">Batal</button>
                    </div>
                </form>`;
            toggleAdminEditModal(true);
        }

        async function saveEditProduct(event, id) {
            event.preventDefault();
            const form = event.currentTarget;
            const button = form.querySelector('button[type="submit"]');
            const errorBox = document.getElementById('editProductError');
            errorBox.classList.add('hidden');
            button.disabled = true;
            button.textContent = 'Menyimpan…';
            try {
                await api('/admin/products/' + id, {
                    method: 'PUT',
                    body: JSON.stringify({
                        category_id: document.getElementById('epCat').value,
                        name: document.getElementById('epName').value,
                        price_per_day: document.getElementById('epPrice').value,
                        stock: document.getElementById('epStock').value,
                    }),
                });
                const imageFile = document.getElementById('epImg').files[0];
                if (imageFile) {
                    const formData = new FormData();
                    formData.append('image', imageFile);
                    await api(`/admin/products/${id}/image`, { method: 'POST', body: formData });
                }
                toggleAdminEditModal(false);
                catalogDirty = true;
                showAdminAlert('Produk berhasil diperbarui.');
                renderAdmin();
            } catch (err) {
                errorBox.textContent = err.message;
                errorBox.classList.remove('hidden');
                button.disabled = false;
                button.textContent = 'Simpan';
            }
        }

        async function updRental(id, status, select) {
            if (select) {
                select.disabled = true;
                select.setAttribute('aria-busy', 'true');
            }
            try {
                await api(`/admin/rentals/${id}/status`, {
                    method: 'PUT',
                    body: JSON.stringify({ status }),
                });
                showAdminAlert(`Status pesanan diubah ke "${statusLabels[status] || status}".`);
            } catch (err) {
                showAdminAlert(err.message, true);
            }
            renderAdmin();
        }

        init();
    </script>
</body>
</html>
