@php
    $pesananAktif = request()->routeIs('admin.pesanan.*')
        && request()->query('status') !== 'menunggu_verifikasi';
    $pembayaranAktif = request()->routeIs('admin.pembayaran.*')
        || (request()->routeIs('admin.pesanan.*')
            && request()->query('status') === 'menunggu_verifikasi');
    $laporanAktif = request()->routeIs('admin.laporan.*');
@endphp

<button
    class="admin-sidebar-toggle"
    type="button"
    aria-label="Buka menu navigasi"
    aria-controls="admin-sidebar"
    aria-expanded="false"
>
    <i class="bi bi-list" aria-hidden="true"></i>
</button>

<aside class="admin-sidebar" id="admin-sidebar" aria-label="Navigasi admin">
    <a class="admin-sidebar-brand" href="{{ route('admin.dashboard') }}">
        Fresh<span>Mart.</span>
    </a>

    <p class="admin-sidebar-label">Menu Utama</p>

    <nav class="admin-sidebar-menu">
        <a href="{{ route('admin.dashboard') }}"
            @class(['active' => request()->routeIs('admin.dashboard') && ! $laporanAktif])>
            <i class="bi bi-grid" aria-hidden="true"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.produk.index') }}"
            @class(['active' => request()->routeIs('admin.produk.*')])>
            <i class="bi bi-box-seam" aria-hidden="true"></i>
            <span>Kelola Produk</span>
        </a>

        <a href="{{ route('admin.kategori.index') }}"
            @class(['active' => request()->routeIs('admin.kategori.*')])>
            <i class="bi bi-tags" aria-hidden="true"></i>
            <span>Kelola Kategori</span>
        </a>

        <a href="{{ route('admin.stok.index') }}"
            @class(['active' => request()->routeIs('admin.stok.*')])>
            <i class="bi bi-boxes" aria-hidden="true"></i>
            <span>Stok dan Batch</span>
        </a>

        <a href="{{ route('admin.pesanan.index') }}"
            @class(['active' => $pesananAktif])>
            <i class="bi bi-receipt" aria-hidden="true"></i>
            <span>Pesanan</span>
        </a>

        <a href="{{ route('admin.pembayaran.index') }}"
            @class(['active' => $pembayaranAktif])>
            <i class="bi bi-credit-card" aria-hidden="true"></i>
            <span>Pembayaran</span>
        </a>

        <a href="{{ route('admin.notifikasi.index') }}"
            @class(['active' => request()->routeIs('admin.notifikasi.*')])>
            <i class="bi bi-bell" aria-hidden="true"></i>
            <span>Notifikasi</span>
        </a>

        <a href="{{ route('admin.laporan.index') }}"
            @class(['active' => $laporanAktif])>
            <i class="bi bi-clipboard-data" aria-hidden="true"></i>
            <span>Laporan</span>
        </a>

        <a href="{{ route('admin.pengguna.index') }}"
            @class(['active' => request()->routeIs('admin.pengguna.*')])>
            <i class="bi bi-person-gear" aria-hidden="true"></i>
            <span>Kelola Pengguna</span>
        </a>
    </nav>

    <div class="admin-sidebar-bottom">
        <div class="admin-sidebar-profile">
            <span class="admin-sidebar-avatar" aria-hidden="true">
                <i class="bi bi-person"></i>
            </span>

            <span class="admin-sidebar-identity">
                <strong>{{ auth()->user()->nama ?? auth()->user()->name }}</strong>
                <small>Administrator</small>
            </span>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="admin-sidebar-logout">
                <i class="bi bi-box-arrow-left" aria-hidden="true"></i>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>

<button
    class="admin-sidebar-backdrop"
    type="button"
    aria-label="Tutup menu navigasi"
    tabindex="-1"
></button>

{{-- Wadah popup notifikasi --}}
<div id="admin-notification-container"
    class="admin-notification-container"
    aria-live="polite"
    aria-atomic="false">
</div>

<style>
    .admin-notification-container {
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

    .admin-notification-toast {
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
        animation: adminNotificationEnter 0.3s ease;
    }

    .admin-notification-icon {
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

    .admin-notification-content {
        flex: 1;
        min-width: 0;
        padding-right: 12px;
    }

    .admin-notification-content strong {
        display: block;
        margin-bottom: 5px;
        color: #1f2937;
        font-size: 14px;
        font-weight: 700;
    }

    .admin-notification-content p {
        margin: 0 0 10px;
        color: #6b7280;
        font-size: 13px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .admin-notification-content a {
        color: #15803d;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .admin-notification-content a:hover {
        text-decoration: underline;
    }

    .admin-notification-close {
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

    .admin-notification-close:hover {
        color: #374151;
    }

    @keyframes adminNotificationEnter {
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
        .admin-notification-container {
            top: 12px;
            right: 12px;
            width: calc(100vw - 24px);
        }
    }
</style>

<script>
    (() => {
        // Fungsi sidebar mobile
        const sidebar = document.querySelector('#admin-sidebar');
        const toggle = document.querySelector('.admin-sidebar-toggle');
        const backdrop = document.querySelector('.admin-sidebar-backdrop');
        const mobileQuery = window.matchMedia('(max-width: 768px)');

        if (sidebar && toggle && backdrop) {
            const setOpen = (open) => {
                document.body.classList.toggle('admin-sidebar-open', open);
                toggle.setAttribute('aria-expanded', String(open));
                toggle.setAttribute(
                    'aria-label',
                    open ? 'Tutup menu navigasi' : 'Buka menu navigasi'
                );
                backdrop.tabIndex = open ? 0 : -1;
            };

            toggle.addEventListener('click', () => {
                setOpen(!document.body.classList.contains('admin-sidebar-open'));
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

        // Sistem popup notifikasi Admin
        const container = document.getElementById('admin-notification-container');

        if (!container) return;

        const notificationUrl = @json(route('admin.notifikasi.terbaru'));
        const historyUrl = @json(route('admin.notifikasi.index'));
        const storageKey = 'freshmart_admin_notifikasi_{{ auth()->id() }}';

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
                // Popup tetap berjalan meskipun penyimpanan sesi tidak tersedia.
            }
        };

        const showNotification = (notification) => {
            const toast = document.createElement('div');
            toast.className = 'admin-notification-toast';

            const icon = document.createElement('div');
            icon.className = 'admin-notification-icon';

            const iconElement = document.createElement('i');
            iconElement.className = 'bi bi-bell-fill';
            icon.appendChild(iconElement);

            const content = document.createElement('div');
            content.className = 'admin-notification-content';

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
            close.className = 'admin-notification-close';
            close.setAttribute('aria-label', 'Tutup notifikasi');
            close.innerHTML = '&times;';

            close.addEventListener('click', () => {
                toast.remove();
            });

            toast.appendChild(icon);
            toast.appendChild(content);
            toast.appendChild(close);

            container.appendChild(toast);

            // Popup ditutup otomatis setelah 8 detik.
            setTimeout(() => {
                toast.remove();
            }, 8000);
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
                const notifications = data.notifikasi || [];

                notifications.forEach((notification) => {
                    const id = String(notification.id);

                    if (!id || seenNotifications.has(id)) return;

                    // Tandai sudah pernah ditampilkan agar tidak berulang
                    // ketika halaman dibuka atau diperiksa kembali.
                    seenNotifications.add(id);
                    showNotification(notification);
                });

                saveSeenNotifications();
            } catch (error) {
                console.error('Gagal memuat notifikasi Admin:', error);
            }
        };

        // Periksa saat halaman dibuka.
        checkNotifications();

        // Periksa notifikasi baru setiap 15 detik.
        setInterval(checkNotifications, 15000);
    })();
</script>