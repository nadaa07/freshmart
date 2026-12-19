<button class="owner-sidebar-toggle" type="button" aria-label="Buka menu navigasi" aria-controls="owner-sidebar" aria-expanded="false">
    <i class="bi bi-list" aria-hidden="true"></i>
</button>

<aside class="owner-sidebar" id="owner-sidebar" aria-label="Navigasi Owner">
    <a class="owner-sidebar-brand" href="{{ route('owner.dashboard') }}">
        Fresh<span>Mart.</span>
    </a>

    <p class="owner-sidebar-label">Menu Owner</p>
    <nav class="owner-sidebar-menu">
        <a href="{{ route('owner.dashboard') }}" @class(['active' => request()->routeIs('owner.dashboard')])>
            <i class="bi bi-grid" aria-hidden="true"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('owner.laporan.index') }}" @class(['active' => request()->routeIs('owner.laporan.*')])>
            <i class="bi bi-bar-chart-line" aria-hidden="true"></i>
            <span>Laporan Penjualan</span>
        </a>
        <a href="{{ route('owner.stok.index') }}" @class(['active' => request()->routeIs('owner.stok.*')])>
            <i class="bi bi-box-seam" aria-hidden="true"></i>
            <span>Laporan Stok</span>
        </a>
    </nav>

    <div class="owner-sidebar-bottom">
        <div class="owner-sidebar-profile">
            <span class="owner-sidebar-avatar" aria-hidden="true"><i class="bi bi-person"></i></span>
            <span class="owner-sidebar-identity">
                <strong>{{ auth()->user()->nama ?? auth()->user()->name }}</strong>
                <small>Owner</small>
            </span>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="owner-sidebar-logout">
                <i class="bi bi-box-arrow-left" aria-hidden="true"></i>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>

<button class="owner-sidebar-backdrop" type="button" aria-label="Tutup menu navigasi" tabindex="-1"></button>

<script>
(() => {
    const sidebar = document.querySelector('#owner-sidebar');
    const toggle = document.querySelector('.owner-sidebar-toggle');
    const backdrop = document.querySelector('.owner-sidebar-backdrop');
    const mobileQuery = window.matchMedia('(max-width: 768px)');
    if (!sidebar || !toggle || !backdrop) return;

    const setOpen = (open) => {
        document.body.classList.toggle('owner-sidebar-open', open);
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        backdrop.tabIndex = open ? 0 : -1;
    };

    toggle.addEventListener('click', () => setOpen(!document.body.classList.contains('owner-sidebar-open')));
    backdrop.addEventListener('click', () => setOpen(false));
    sidebar.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setOpen(false)));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') setOpen(false);
    });
    mobileQuery.addEventListener('change', (event) => {
        if (!event.matches) setOpen(false);
    });
})();
</script>
