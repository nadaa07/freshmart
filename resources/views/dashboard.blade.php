
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelanggan | FreshMart</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --green: #244b35;
            --green-dark: #193b29;
            --green-light: #eaf0e6;
            --cream: #faf9f4;
            --white: #ffffff;
            --text: #26352b;
            --muted: #788078;
            --border: #e8e9e1;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--text);
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button, input {
            font-family: inherit;
        }

        .dashboard-layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 255px;
            height: 100vh;
            position: sticky;
            top: 0;
            overflow-y: auto;
            background: var(--green-dark);
            color: white;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
            scrollbar-width: thin;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
            padding: 0 12px 35px;
        }

        .brand span {
            color: #a9bd91;
        }

        .sidebar-label {
            color: #9cad9d;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-weight: 700;
            padding: 0 13px;
            margin-bottom: 13px;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            border-radius: 9px;
            color: #c7d2c6;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .sidebar-menu a i {
            font-size: 18px;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #315a40;
            color: white;
        }

        .sidebar-menu a.active {
            font-weight: 700;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.13);
            padding-top: 20px;
        }

        .logout-button {
            display: flex;
            align-items: center;
            gap: 13px;
            width: 100%;
            padding: 13px 14px;
            color: #d4c1b9;
            font-size: 13px;
            background: transparent;
            border: none;
            border-radius: 9px;
            cursor: pointer;
            text-align: left;
        }

        .logout-button:hover {
            background: rgba(255,255,255,.08);
        }

        /* MAIN */
        .main-content {
            flex: 1;
            min-width: 0;
            padding: 30px 38px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 35px;
        }

        .menu-toggle {
            display: none;
            border: none;
            background: var(--green);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 9px;
            font-size: 20px;
            cursor: pointer;
        }

        .topbar-title h1 {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            color: var(--green-dark);
            font-weight: 600;
        }

        .topbar-title p {
            color: var(--muted);
            font-size: 12px;
            margin-top: 6px;
        }

        .profile-mini {
            display: flex;
            align-items: center;
            gap: 11px;
            background: white;
            padding: 9px 14px;
            border-radius: 30px;
            border: 1px solid var(--border);
        }

        .profile-icon {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--green-light);
            color: var(--green);
            display: grid;
            place-items: center;
            font-size: 17px;
        }

        .profile-mini strong {
            display: block;
            font-size: 12px;
            color: var(--green-dark);
        }

        .profile-mini span {
            display: block;
            font-size: 10px;
            color: var(--muted);
            margin-top: 2px;
        }

        /* WELCOME */
        .welcome-card {
            background: var(--green);
            border-radius: 17px;
            padding: 35px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
            margin-bottom: 28px;
        }

        .welcome-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 31px;
            font-weight: 500;
            margin-bottom: 10px;
        }

        .welcome-card p {
            color: #d3dfd0;
            font-size: 13px;
            line-height: 1.8;
            max-width: 470px;
        }

        .welcome-icon {
            width: 105px;
            height: 105px;
            border-radius: 50%;
            background: rgba(255,255,255,.12);
            display: grid;
            place-items: center;
            font-size: 53px;
            color: #dce8d3;
            flex-shrink: 0;
        }

        /* SEARCH */
        .search-box {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 15px 18px;
            margin-bottom: 35px;
            color: var(--muted);
        }

        .search-box i {
            font-size: 18px;
        }

        .search-box input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 13px;
            color: var(--text);
            background: transparent;
        }

        /* SECTION */
        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 17px;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            color: var(--green-dark);
            font-weight: 600;
        }

        .section-heading a {
            color: var(--green);
            font-size: 12px;
            font-weight: 700;
        }

        /* CATEGORY */
        .category-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 35px;
        }

        .category-card {
            display: flex;
            align-items: center;
            gap: 14px;
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 19px;
            transition: .25s;
        }

        .category-card:hover {
            transform: translateY(-4px);
            border-color: #b9cbb5;
            box-shadow: 0 9px 22px rgba(36,75,53,.07);
        }

        .category-icon {
            width: 48px;
            height: 48px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            background: var(--green-light);
            color: var(--green);
            font-size: 23px;
            border-radius: 12px;
        }

        .category-info h3 {
            font-size: 13px;
            color: var(--green-dark);
            margin-bottom: 5px;
        }

        .category-info p {
            color: var(--muted);
            font-size: 11px;
        }

        .category-arrow {
            margin-left: auto;
            color: #9aa69a;
            font-size: 16px;
        }

        .empty-category {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 25px;
            color: var(--muted);
            font-size: 13px;
            text-align: center;
            grid-column: 1 / -1;
        }

        /* SMART RECOMMENDATION */
        .recommendation-section {
            margin-bottom: 35px;
        }

        .recommendation-subtitle {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
            margin-top: -8px;
            margin-bottom: 18px;
        }

        .recommendation-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .recommendation-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            overflow: hidden;
            transition: .25s;
            min-width: 0;
        }

        .recommendation-card:hover {
            transform: translateY(-4px);
            border-color: #b9cbb5;
            box-shadow: 0 9px 22px rgba(36,75,53,.08);
        }

        .recommendation-image {
            width: 100%;
            height: 145px;
            background: var(--green-light);
            display: grid;
            place-items: center;
            overflow: hidden;
            color: var(--green);
            font-size: 35px;
        }

        .recommendation-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .recommendation-info {
            padding: 14px;
        }

        .recommendation-category {
            color: var(--muted);
            font-size: 10px;
            margin-bottom: 7px;
        }

        .recommendation-info h3 {
            color: var(--green-dark);
            font-size: 13px;
            line-height: 1.5;
            min-height: 39px;
            margin-bottom: 8px;
        }

        .recommendation-price {
            color: var(--green);
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .recommendation-button {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            background: var(--green);
            color: white;
            font-size: 11px;
            font-weight: 600;
            transition: .2s;
        }

        .recommendation-button:hover {
            background: var(--green-dark);
        }

        .recommendation-empty {
            background: white;
            border: 1px dashed #cbd5c7;
            border-radius: 13px;
            padding: 30px 20px;
            text-align: center;
            grid-column: 1 / -1;
        }

        .recommendation-empty i {
            display: block;
            color: #8da58d;
            font-size: 35px;
            margin-bottom: 12px;
        }

        .recommendation-empty h3 {
            color: var(--green-dark);
            font-size: 14px;
            margin-bottom: 7px;
        }

        .recommendation-empty p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.7;
            max-width: 430px;
            margin: 0 auto;
        }

        /* QUICK MENU */
        .quick-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 17px;
            margin-bottom: 35px;
        }

        .quick-card {
            display: block;
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 22px;
            transition: .2s;
        }

        .quick-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 22px rgba(36,75,53,.06);
        }

        .quick-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: var(--green-light);
            color: var(--green);
            font-size: 21px;
            border-radius: 11px;
            margin-bottom: 14px;
        }

        .quick-card h3 {
            font-size: 14px;
            color: var(--green-dark);
            margin-bottom: 5px;
        }

        .quick-card p {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.6;
        }

        /* INFO */
        .info-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 13px;
            padding: 24px;
        }

        .info-card h3 {
            font-family: 'Playfair Display', serif;
            color: var(--green-dark);
            font-size: 20px;
            margin-bottom: 9px;
        }

        .info-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .recommendation-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 225px;
            }

            .main-content {
                padding: 25px;
            }

            .category-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .quick-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .recommendation-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: -260px;
                z-index: 1000;
                width: 250px;
                height: 100dvh;
                overflow-y: auto;
                transition: .3s ease;
            }

            .sidebar.show {
                left: 0;
            }

            .main-content {
                width: 100%;
                padding: 20px 16px;
            }

            .menu-toggle {
                display: grid;
                place-items: center;
            }

            .topbar {
                justify-content: flex-start;
                flex-wrap: wrap;
            }

            .topbar-title {
                flex: 1;
            }

            .topbar-title h1 {
                font-size: 23px;
            }

            .profile-mini {
                display: none;
            }

            .welcome-card {
                padding: 25px 20px;
            }

            .welcome-card h2 {
                font-size: 25px;
            }

            .welcome-icon {
                width: 65px;
                height: 65px;
                font-size: 32px;
            }

            .category-grid {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }

            .category-card {
                padding: 13px;
                gap: 9px;
            }

            .category-icon {
                width: 38px;
                height: 38px;
                font-size: 19px;
            }

            .category-info h3 {
                font-size: 11px;
            }

            .category-arrow {
                display: none;
            }

            .quick-grid {
                grid-template-columns: 1fr 1fr;
                gap: 11px;
            }

            .quick-card {
                padding: 16px;
            }

            .recommendation-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 11px;
            }

            .recommendation-image {
                height: 120px;
            }

            .recommendation-info {
                padding: 11px;
            }
        }

        @media (max-width: 380px) {
            .category-grid,
            .quick-grid {
                grid-template-columns: 1fr;
            }

            .recommendation-grid {
                grid-template-columns: 1fr;
            }

            .recommendation-image {
                height: 180px;
            }
        }
    </style>

    <link href="{{ asset('css/pelanggan-sidebar.css') }}" rel="stylesheet">
</head>

<body>

<div class="dashboard-layout">

    @include('pelanggan.partials.sidebar')

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <div class="topbar">
            <div class="topbar-title">
                <h1>Dashboard</h1>
                <p>Selamat datang di FreshMart.</p>
            </div>

            <div class="profile-mini">
                <div class="profile-icon">
                    <i class="bi bi-person"></i>
                </div>

                <div>
                    <strong>{{ auth()->user()->nama }}</strong>
                    <span>Pelanggan FreshMart</span>
                </div>
            </div>
        </div>

        <!-- WELCOME -->
        <section class="welcome-card">
            <div>
                <h2>Halo, {{ auth()->user()->nama }}!</h2>

                <p>
                    Selamat datang kembali di FreshMart.
                    Temukan berbagai kebutuhan harian pilihanmu
                    dan nikmati pengalaman belanja yang lebih praktis.
                </p>
            </div>

            <div class="welcome-icon">
                <i class="bi bi-basket2"></i>
            </div>
        </section>

        <!-- SEARCH -->
        <form action="{{ route('pelanggan.belanja') }}" method="GET" class="search-box">
            <i class="bi bi-search"></i>

            <input
                type="text"
                name="cari"
                placeholder="Cari produk kebutuhanmu..."
            >
        </form>

        <!-- CATEGORY -->
        <section id="kategori">

            <div class="section-heading">
                <h2>Jelajahi Kategori</h2>

                <a href="{{ route('pelanggan.belanja') }}">
                    Lihat Semua Produk
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="category-grid">

                @forelse ($kategori as $item)

                    @php
                        $icons = [
                            'Buah-buahan' => 'bi-apple',
                            'Sayuran' => 'bi-flower1',
                            'Daging dan Ikan' => 'bi-egg-fried',
                            'Susu dan Olahan' => 'bi-cup-straw',
                            'Bahan Pokok' => 'bi-basket',
                            'Makanan dan Minuman' => 'bi-cup-hot',
                        ];

                        $icon = $icons[$item->nama_kategori] ?? 'bi-tag';
                    @endphp

                    <a
                        href="{{ route('pelanggan.belanja', ['kategori' => $item->id_kategori]) }}"
                        class="category-card"
                    >

                        <div class="category-icon">
                            <i class="bi {{ $icon }}"></i>
                        </div>

                        <div class="category-info">
                            <h3>{{ $item->nama_kategori }}</h3>
                            <p>{{ $item->produk_count }} produk tersedia</p>
                        </div>

                        <i class="bi bi-chevron-right category-arrow"></i>

                    </a>

                @empty

                    <div class="empty-category">
                        Belum ada kategori yang tersedia.
                    </div>

                @endforelse

            </div>

        </section>


        <!-- SMART RECOMMENDATION -->
        <section class="recommendation-section">

            <div class="section-heading">
                <h2>Rekomendasi Untukmu</h2>

                <a href="{{ route('pelanggan.belanja') }}">
                    Belanja
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <p class="recommendation-subtitle">
                Produk pilihan berdasarkan kebiasaan belanjamu di FreshMart.
            </p>

            @if ($daftarRekomendasi->isNotEmpty())

                <div class="recommendation-grid">

                    @foreach ($daftarRekomendasi as $produk)

                        <article class="recommendation-card">

                            <div class="recommendation-image">

                                @if ($produk->gambar)
                                    <img
                                        src="{{ asset('storage/' . $produk->gambar) }}"
                                        alt="{{ $produk->nama_produk }}"
                                        loading="lazy"
                                    >
                                @else
                                    <i class="bi bi-basket2"></i>
                                @endif

                            </div>

                            <div class="recommendation-info">

                                <p class="recommendation-category">
                                    {{ $produk->kategori->nama_kategori ?? 'Produk FreshMart' }}
                                </p>

                                <h3>{{ $produk->nama_produk }}</h3>

                                <p class="recommendation-price">
                                    Rp{{ number_format((float) $produk->harga, 0, ',', '.') }}
                                    @if (!empty($produk->satuan))
                                        / {{ $produk->satuan }}
                                    @endif
                                </p>

                                <a
                                    href="{{ route('pelanggan.belanja', ['cari' => $produk->nama_produk]) }}"
                                    class="recommendation-button"
                                >
                                    Lihat Produk
                                    <i class="bi bi-arrow-right"></i>
                                </a>

                            </div>

                        </article>

                    @endforeach

                </div>

            @else

                <div class="recommendation-empty">

                    <i class="bi bi-stars"></i>

                    @if (empty($keteranganRekomendasi))

                        <h3>Mulai Belanja untuk Mendapatkan Rekomendasi</h3>

                        <p>
                            Kami akan mempelajari riwayat pembelianmu
                            dan memberikan rekomendasi produk yang sesuai
                            dengan kebiasaan belanjamu setelah pesanan selesai.
                        </p>

                    @else

                        <h3>Rekomendasi Belum Tersedia</h3>

                        <p>{{ $keteranganRekomendasi }}</p>

                    @endif

                </div>

            @endif

        </section>


        <!-- QUICK MENU -->
        <div class="section-heading">
            <h2>Akses Cepat</h2>
        </div>

        <section class="quick-grid">

            <a href="{{ route('pelanggan.belanja') }}" class="quick-card">
                <div class="quick-icon">
                    <i class="bi bi-basket2"></i>
                </div>

                <h3>Belanja Produk</h3>
                <p>Temukan produk kebutuhan harianmu.</p>
            </a>

            <a href="{{ route('keranjang.index') }}" class="quick-card">
                <div class="quick-icon">
                    <i class="bi bi-cart3"></i>
                </div>

                <h3>Keranjang</h3>
                <p>Lihat produk yang ingin kamu beli.</p>
            </a>

            <a href="{{ route('pesanan.index') }}" class="quick-card">
                <div class="quick-icon">
                    <i class="bi bi-receipt"></i>
                </div>

                <h3>Pesanan Saya</h3>
                <p>Pantau riwayat dan status pesananmu.</p>
            </a>

        </section>


        <!-- INFO -->
        <div class="section-heading">
            <h2>Mulai Belanja</h2>
        </div>

        <section class="info-card">
            <h3>Freshness for Better Living.</h3>

            <p>
                Semua kebutuhan harianmu tersedia di FreshMart.
                Mulai dari buah-buahan, sayuran, daging, susu,
                hingga bahan pokok. Pilih produk favoritmu dan
                nikmati pengalaman belanja yang mudah dan nyaman.
            </p>
        </section>

    </main>

</div>

</body>
</html>
