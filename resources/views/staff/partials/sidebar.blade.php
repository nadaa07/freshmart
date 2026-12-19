<button class="staff-sidebar-toggle" type="button" aria-label="Buka menu navigasi" aria-controls="staff-sidebar" aria-expanded="false">
    <i class="bi bi-list" aria-hidden="true"></i>
</button>

<aside class="staff-sidebar" id="staff-sidebar" aria-label="Navigasi Staff Gudang">
    <a class="staff-sidebar-brand" href="{{ route('staff.dashboard') }}">
        Fresh<span>Mart.</span>
    </a>

    <p class="staff-sidebar-label">Menu Utama</p>

    <nav class="staff-sidebar-menu">
        <a href="{{ route('staff.dashboard') }}"
            @class(['active' => request()->routeIs('staff.dashboard')])>
            <i class="bi bi-grid" aria-hidden="true"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('staff.pesanan.index') }}"
            @class(['active' => request()->routeIs('staff.pesanan.index') || request()->routeIs('staff.pesanan.show')])>
            <i class="bi bi-receipt" aria-hidden="true"></i>
            <span>Pesanan Masuk</span>
        </a>

        <a href="{{ route('staff.persiapan.index') }}"
            @class(['active' => request()->routeIs('staff.persiapan.*')])>
            <i class="bi bi-box-seam" aria-hidden="true"></i>
            <span>Persiapan Pesanan</span>
        </a>

        <a href="{{ route('staff.notifikasi.index') }}"
            @class(['active' => request()->routeIs('staff.notifikasi.*')])>
            <i class="bi bi-bell" aria-hidden="true"></i>
            <span>Notifikasi</span>
        </a>

        <a href="{{ route('staff.pengambilan.index') }}"
            @class(['active' => request()->routeIs('staff.pengambilan.*')])>
            <i class="bi bi-clipboard-check" aria-hidden="true"></i>
            <span>Konfirmasi Pengambilan</span>
        </a>
    </nav>

    <div class="staff-sidebar-bottom">
        <div class="staff-sidebar-profile">
            <span class="staff-sidebar-avatar" aria-hidden="true">
                <i class="bi bi-person"></i>
            </span>
            <span class="staff-sidebar-identity">
                <strong>{{ auth()->user()->nama ?? auth()->user()->name }}</strong>
                <small>Staff Gudang</small>
            </span>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="staff-sidebar-logout">
                <i class="bi bi-box-arrow-left" aria-hidden="true"></i>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>

<button class="staff-sidebar-backdrop" type="button" aria-label="Tutup menu navigasi" tabindex="-1"></button>

{{-- Wadah popup notifikasi --}}
<div
    id="staff-notification-container"
    class="staff-notification-container"
    data-notification-url="{{ route('staff.notifikasi.terbaru') }}"
    data-history-url="{{ route('staff.notifikasi.index') }}"
    data-user-id="{{ auth()->id() }}"
    aria-live="polite"
    aria-atomic="false">
</div>

<style>
    .staff-notification-container {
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

    .staff-notification-toast {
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
        animation: staffNotificationEnter 0.3s ease;
    }

    .staff-notification-icon {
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

    .staff-notification-content {
        flex: 1;
        min-width: 0;
        padding-right: 12px;
    }

    .staff-notification-content strong {
        display: block;
        margin-bottom: 5px;
        color: #1f2937;
        font-size: 14px;
        font-weight: 700;
    }

    .staff-notification-content p {
        margin: 0 0 10px;
        color: #6b7280;
        font-size: 13px;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .staff-notification-content a {
        color: #15803d;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .staff-notification-content a:hover {
        text-decoration: underline;
    }

    .staff-notification-close {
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

    .staff-notification-close:hover {
        color: #374151;
    }

    @keyframes staffNotificationEnter {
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
        .staff-notification-container {
            top: 12px;
            right: 12px;
            width: calc(100vw - 24px);
        }
    }
</style>

<script>
    (() => {
        // Fungsi sidebar mobile
        const sidebar = document.querySelector('#staff-sidebar');
        const toggle = document.querySelector('.staff-sidebar-toggle');
        const backdrop = document.querySelector('.staff-sidebar-backdrop');
        const mobileQuery = window.matchMedia('(max-width: 768px)');

        if (sidebar && toggle && backdrop) {
            const setOpen = (open) => {
                document.body.classList.toggle('staff-sidebar-open', open);
                toggle.setAttribute('aria-expanded', String(open));
                toggle.setAttribute(
                    'aria-label',
                    open ? 'Tutup menu navigasi' : 'Buka menu navigasi'
                );
                backdrop.tabIndex = open ? 0 : -1;
            };

            toggle.addEventListener('click', () => {
                setOpen(!document.body.classList.contains('staff-sidebar-open'));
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

        // Sistem popup notifikasi Staff Gudang
        const container = document.getElementById('staff-notification-container');

        if (!container) return;

        const notificationUrl = container.dataset.notificationUrl;
        const historyUrl = container.dataset.historyUrl;
        const userId = container.dataset.userId;
        const storageKey = `freshmart_staff_notifikasi_${userId}`;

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
            toast.className = 'staff-notification-toast';

            const icon = document.createElement('div');
            icon.className = 'staff-notification-icon';

            const iconElement = document.createElement('i');
            iconElement.className = 'bi bi-bell-fill';
            icon.appendChild(iconElement);

            const content = document.createElement('div');
            content.className = 'staff-notification-content';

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
            close.className = 'staff-notification-close';
            close.setAttribute('aria-label', 'Tutup notifikasi');
            close.innerHTML = '&times;';

            close.addEventListener('click', () => {
                toast.remove();
            });

            toast.appendChild(icon);
            toast.appendChild(content);
            toast.appendChild(close);

            container.appendChild(toast);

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

                    seenNotifications.add(id);
                    showNotification(notification);
                });

                saveSeenNotifications();
            } catch (error) {
                console.error('Gagal memuat notifikasi Staff Gudang:', error);
            }
        };

        // Periksa ketika halaman dibuka.
        checkNotifications();

        // Periksa notifikasi baru setiap 15 detik.
        setInterval(checkNotifications, 15000);
    })();
</script>
