<button
    class="pelanggan-sidebar-toggle"
    type="button"
    aria-label="Buka menu navigasi"
    aria-controls="pelanggan-sidebar"
    aria-expanded="false">
    <i class="bi bi-list" aria-hidden="true"></i>
</button>

<aside
    class="pelanggan-sidebar"
    id="pelanggan-sidebar"
    aria-label="Navigasi Pelanggan">

    <a class="pelanggan-sidebar-brand" href="{{ route('pelanggan.belanja') }}">
        Fresh<span>Mart.</span>
    </a>

    <p class="pelanggan-sidebar-label">Menu Utama</p>

    <nav class="pelanggan-sidebar-menu">

        @auth
            <a href="{{ route('dashboard') }}"
                @class(['active' => request()->routeIs('dashboard')])>
                <i class="bi bi-grid" aria-hidden="true"></i>
                <span>Dashboard</span>
            </a>
        @endauth

        <a href="{{ route('pelanggan.belanja') }}"
            @class(['active' => request()->routeIs('pelanggan.belanja')])>
            <i class="bi bi-basket2" aria-hidden="true"></i>
            <span>Belanja Produk</span>
        </a>

        <a href="{{ route('pelanggan.kategori') }}"
            @class(['active' => request()->routeIs('pelanggan.kategori')])>
            <i class="bi bi-tags" aria-hidden="true"></i>
            <span>Kategori</span>
        </a>

        @auth
            <a href="{{ route('keranjang.index') }}"
                @class(['active' => request()->routeIs('keranjang.*')])>
                <i class="bi bi-cart3" aria-hidden="true"></i>
                <span>Keranjang</span>
            </a>

            <a href="{{ route('checkout.index') }}"
                @class(['active' => request()->routeIs('checkout.*')])>
                <i class="bi bi-credit-card" aria-hidden="true"></i>
                <span>Checkout</span>
            </a>

            <a href="{{ route('pesanan.index') }}"
                @class([
                    'active' => request()->routeIs('pesanan.index')
                        || request()->routeIs('pesanan.show')
                ])>
                <i class="bi bi-receipt" aria-hidden="true"></i>
                <span>Pesanan Saya</span>
            </a>

            <a href="{{ route('notifikasi.index') }}"
                @class(['active' => request()->routeIs('notifikasi.*')])>
                <i class="bi bi-bell" aria-hidden="true"></i>
                <span>Notifikasi</span>
            </a>
        @endauth

    </nav>

    @auth
        <p class="pelanggan-sidebar-label pelanggan-sidebar-settings">
            Pengaturan
        </p>

        <nav class="pelanggan-sidebar-menu">
            <a href="{{ route('profil.index') }}"
                @class(['active' => request()->routeIs('profil.*')])>
                <i class="bi bi-person-circle" aria-hidden="true"></i>
                <span>Profil Saya</span>
            </a>
        </nav>
    @endauth

    <div class="pelanggan-sidebar-bottom">

        @auth
            <div class="pelanggan-sidebar-profile">
                <span class="pelanggan-sidebar-avatar" aria-hidden="true">
                    <i class="bi bi-person"></i>
                </span>

                <span class="pelanggan-sidebar-identity">
                    <strong>{{ auth()->user()->nama ?? 'Pelanggan' }}</strong>
                    <small>Pelanggan</small>
                </span>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="pelanggan-sidebar-logout">
                    <i class="bi bi-box-arrow-left" aria-hidden="true"></i>
                    <span>Keluar</span>
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="pelanggan-sidebar-logout">
                <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                <span>Masuk</span>
            </a>
        @endauth

    </div>

</aside>

<button
    class="pelanggan-sidebar-backdrop"
    type="button"
    aria-label="Tutup menu navigasi"
    tabindex="-1">
</button>

{{-- Popup notifikasi khusus pelanggan yang login --}}
@auth
    <div
        id="pelanggan-notification-container"
        class="pelanggan-notification-container"
        data-notification-url="{{ route('notifikasi.terbaru') }}"
        data-history-url="{{ route('notifikasi.index') }}"
        data-user-id="{{ auth()->id() }}"
        aria-live="polite"
        aria-atomic="false">
    </div>
@endauth

<style>
    .pelanggan-notification-container {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 99999;
        width: min(370px, calc(100vw - 32px));
        display: flex;
        flex-direction: column;
        gap: 12px;
        pointer-events: none;
    }

    .pelanggan-notification-toast {
        position: relative;
        display: flex;
        gap: 12px;
        padding: 16px;
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-left: 4px solid #16a34a;
        border-radius: 12px;
        box-shadow: 0 8px 28px rgba(0, 0, 0, 0.14);
        pointer-events: auto;
        animation: pelangganNotificationEnter 0.3s ease;
    }

    .pelanggan-notification-icon {
        flex-shrink: 0;
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #dcfce7;
        color: #15803d;
        font-size: 18px;
    }

    .pelanggan-notification-content {
        flex: 1;
        min-width: 0;
        padding-right: 12px;
    }

    .pelanggan-notification-content strong {
        display: block;
        margin-bottom: 5px;
        color: #1f2937;
        font-size: 14px;
        font-weight: 700;
    }

    .pelanggan-notification-content p {
        margin: 0 0 10px;
        color: #6b7280;
        font-size: 13px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .pelanggan-notification-content a {
        color: #15803d;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .pelanggan-notification-content a:hover {
        text-decoration: underline;
    }

    .pelanggan-notification-close {
        position: absolute;
        top: 10px;
        right: 10px;
        border: none;
        background: transparent;
        color: #9ca3af;
        font-size: 18px;
        cursor: pointer;
        line-height: 1;
    }

    .pelanggan-notification-close:hover {
        color: #374151;
    }

    @keyframes pelangganNotificationEnter {
        from {
            opacity: 0;
            transform: translateX(20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @media (max-width: 480px) {
        .pelanggan-notification-container {
            top: 12px;
            right: 12px;
            width: calc(100vw - 24px);
        }
    }
</style>

<script>
(() => {
    // Fungsi sidebar mobile
    const sidebar = document.querySelector('#pelanggan-sidebar');
    const toggle = document.querySelector('.pelanggan-sidebar-toggle');
    const backdrop = document.querySelector('.pelanggan-sidebar-backdrop');
    const mobileQuery = window.matchMedia('(max-width: 768px)');

    if (sidebar && toggle && backdrop) {
        const setOpen = (open) => {
            document.body.classList.toggle('pelanggan-sidebar-open', open);

            toggle.setAttribute('aria-expanded', String(open));
            toggle.setAttribute(
                'aria-label',
                open ? 'Tutup menu navigasi' : 'Buka menu navigasi'
            );

            backdrop.tabIndex = open ? 0 : -1;
        };

        toggle.addEventListener('click', () => {
            setOpen(!document.body.classList.contains('pelanggan-sidebar-open'));
        });

        backdrop.addEventListener('click', () => setOpen(false));

        sidebar.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setOpen(false));
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') setOpen(false);
        });

        mobileQuery.addEventListener('change', (event) => {
            if (!event.matches) setOpen(false);
        });
    }

    // Popup hanya berjalan untuk pelanggan yang sudah login
    const container = document.getElementById('pelanggan-notification-container');

    if (!container) return;

    const notificationUrl = container.dataset.notificationUrl;
    const historyUrl = container.dataset.historyUrl;
    const userId = container.dataset.userId;
    const storageKey = `freshmart_pelanggan_notifikasi_${userId}`;

    let seenNotifications = new Set();

    try {
        const saved = JSON.parse(sessionStorage.getItem(storageKey) || '[]');
        seenNotifications = new Set(saved.map(String));
    } catch (error) {
        seenNotifications = new Set();
    }

    const saveSeenNotifications = () => {
        try {
            sessionStorage.setItem(
                storageKey,
                JSON.stringify([...seenNotifications])
            );
        } catch (error) {
            // Popup tetap berjalan jika penyimpanan sesi tidak tersedia.
        }
    };

    const showNotification = (notification) => {
        const toast = document.createElement('div');
        toast.className = 'pelanggan-notification-toast';

        const icon = document.createElement('div');
        icon.className = 'pelanggan-notification-icon';

        const iconElement = document.createElement('i');
        iconElement.className = 'bi bi-bell-fill';
        icon.appendChild(iconElement);

        const content = document.createElement('div');
        content.className = 'pelanggan-notification-content';

        const title = document.createElement('strong');
        title.textContent = notification.judul || 'Notifikasi Baru';

        const message = document.createElement('p');
        message.textContent = notification.pesan || '';

        const link = document.createElement('a');
        link.href = historyUrl;
        link.textContent = 'Lihat semua notifikasi';

        content.appendChild(title);
        content.appendChild(message);
        content.appendChild(link);

        const close = document.createElement('button');
        close.type = 'button';
        close.className = 'pelanggan-notification-close';
        close.setAttribute('aria-label', 'Tutup notifikasi');
        close.innerHTML = '&times;';

        close.addEventListener('click', () => toast.remove());

        toast.appendChild(icon);
        toast.appendChild(content);
        toast.appendChild(close);

        container.appendChild(toast);

        setTimeout(() => toast.remove(), 8000);
    };

    const checkNotifications = async () => {
        try {
            const response = await fetch(notificationUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                cache: 'no-store',
            });

            if (!response.ok) return;

            const data = await response.json();

            (data.notifikasi || []).forEach((notification) => {
                const id = String(notification.id);

                if (!id || seenNotifications.has(id)) return;

                seenNotifications.add(id);
                showNotification(notification);
            });

            saveSeenNotifications();
        } catch (error) {
            console.error('Gagal memuat notifikasi Pelanggan:', error);
        }
    };

    // Periksa saat halaman dibuka.
    checkNotifications();

    // Periksa notifikasi baru setiap 15 detik.
    setInterval(checkNotifications, 15000);
})();
</script>
