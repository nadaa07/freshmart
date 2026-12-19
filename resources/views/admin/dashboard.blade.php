
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | FreshMart</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f7f8f3;
            color: #26372d;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            height: 100vh;
            height: 100dvh;
            background: #173f32;
            color: white;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            position: fixed;
            inset: 0 auto 0 0;
            overflow-y: auto;
            scrollbar-width: thin;
            z-index: 10;
        }

        .brand {
            padding: 0 12px 35px;
            border-bottom: 1px solid rgba(255,255,255,.13);
        }

        .brand h2 {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            letter-spacing: .5px;
        }

        .brand p {
            color: #b6c9bc;
            font-size: 11px;
            letter-spacing: 2px;
            margin-top: 5px;
        }

        .admin-label {
            margin: 28px 12px 13px;
            color: #a7bdad;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.8px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .menu a {
            text-decoration: none;
            color: #d6e2d9;
            padding: 13px 14px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 13px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .menu a i {
            font-size: 17px;
        }

        .menu a:hover,
        .menu a.active {
            background: #315b48;
            color: white;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.13);
            padding-top: 20px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px;
            margin-bottom: 12px;
        }

        .avatar {
            width: 39px;
            height: 39px;
            border-radius: 50%;
            background: #dce8d9;
            color: #173f32;
            display: grid;
            place-items: center;
            font-size: 18px;
        }

        .admin-profile strong {
            display: block;
            font-size: 12px;
        }

        .admin-profile small {
            color: #b6c9bc;
            font-size: 10px;
        }

        .logout {
            width: 100%;
            border: none;
            background: transparent;
            color: #f2c7bd;
            padding: 12px 14px;
            text-align: left;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border-radius: 9px;
        }

        .logout:hover {
            background: rgba(255,255,255,.09);
        }

        /* MAIN */
        .main {
            margin-left: 260px;
            width: calc(100% - 260px);
            padding: 35px 42px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .breadcrumb {
            color: #87958b;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .topbar h1 {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            color: #203c2e;
        }

        .date-label {
            background: white;
            border: 1px solid #e8ece5;
            border-radius: 10px;
            padding: 11px 15px;
            color: #647568;
            font-size: 12px;
        }

        /* WELCOME */
        .welcome {
            background: linear-gradient(110deg, #214d39, #52765a);
            border-radius: 17px;
            padding: 35px;
            color: white;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .welcome::after {
            content: '✿';
            position: absolute;
            right: 45px;
            top: -40px;
            font-size: 190px;
            color: rgba(255,255,255,.07);
        }

        .welcome small {
            color: #d3e2d3;
            font-size: 12px;
            letter-spacing: 1.3px;
        }

        .welcome h2 {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            margin: 12px 0;
        }

        .welcome p {
            color: #e0e9df;
            font-size: 13px;
            line-height: 1.8;
            max-width: 510px;
        }

        /* STATISTICS */
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            margin-bottom: 18px;
            color: #294635;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            padding: 21px;
            border: 1px solid #edf0e9;
            border-radius: 14px;
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .stat-card:hover,
        .stat-card:active {
            transform: translateY(-4px);
            box-shadow: 0 10px 22px rgba(38, 55, 45, .16);
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: #edf4eb;
            color: #37634a;
            font-size: 19px;
            margin-bottom: 17px;
        }

        .stat-card p {
            color: #829087;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .stat-card h3 {
            font-size: 23px;
            color: #294635;
        }

        .stat-card small {
            display: block;
            margin-top: 6px;
            color: #a0aaa1;
            font-size: 10px;
        }

        /* QUICK MENU */
        .quick-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 17px;
        }

        .quick-card {
            background: white;
            border: 1px solid #edf0e9;
            border-radius: 14px;
            padding: 22px;
            transition: transform .18s ease, box-shadow .18s ease;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .quick-card:hover,
        .quick-card:active {
            transform: translateY(-4px);
            box-shadow: 0 10px 22px rgba(38, 55, 45, .16);
            color: inherit;
        }

        .quick-card i {
            font-size: 23px;
            color: #52765a;
        }

        .quick-card h3 {
            font-size: 14px;
            margin: 15px 0 7px;
            color: #294635;
        }

        .quick-card p {
            color: #89958b;
            font-size: 11px;
            line-height: 1.7;
        }

        .footer-note {
            margin-top: 35px;
            padding-top: 20px;
            border-top: 1px solid #e8ece5;
            color: #9aa49b;
            font-size: 11px;
            text-align: center;
        }

        @media (max-width: 1050px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .quick-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 75px;
                padding: 22px 10px;
            }

            .brand {
                padding: 0 0 25px;
                text-align: center;
            }

            .brand h2 {
                font-size: 15px;
            }

            .brand p,
            .admin-label,
            .menu span,
            .admin-profile div:last-child {
                display: none;
            }

            .menu a {
                justify-content: center;
                padding: 13px 5px;
            }

            .menu a i {
                font-size: 20px;
            }

            .admin-profile {
                justify-content: center;
                padding: 5px 0;
            }

            .logout {
                text-align: center;
                font-size: 0;
            }

            .logout i {
                font-size: 19px;
            }

            .main {
                margin-left: 75px;
                width: calc(100% - 75px);
                padding: 25px 17px;
            }

            .topbar {
                align-items: flex-start;
                gap: 12px;
            }

            .topbar h1 {
                font-size: 23px;
            }

            .date-label {
                display: none;
            }

            .welcome {
                padding: 25px 20px;
            }

            .welcome h2 {
                font-size: 23px;
            }

            .stats,
            .quick-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <link href="{{ asset('css/admin-sidebar.css') }}" rel="stylesheet">
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    @include('admin.partials.sidebar')

    <!-- MAIN CONTENT -->
    <main class="main admin-main">

        <header class="topbar">

            <div>
                <div class="breadcrumb">FreshMart / Admin</div>
                <h1>Dashboard</h1>
            </div>

            <div class="date-label">
                <i class="bi bi-calendar3"></i>
                Panel Administrator
            </div>

        </header>

        <!-- WELCOME -->
        <section class="welcome">

            <small>ADMINISTRATOR PANEL</small>

            <h2>
                Selamat Datang,
                {{ auth()->user()->nama ?? auth()->user()->name }}!
            </h2>

            <p>
                Selamat bekerja di FreshMart. Kelola produk, persediaan,
                pesanan, dan pembayaran toko melalui dashboard ini.
            </p>

        </section>

        <!-- STATISTIK -->
        <h2 class="section-title">Ringkasan Toko</h2>

        <section class="stats">

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-box-seam"></i>
                </div>

                <p>Total Produk</p>
                <h3>{{ number_format($totalProduk ?? 0, 0, ',', '.') }}</h3>
                <small>Jumlah produk yang aktif</small>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-tags"></i>
                </div>

                <p>Total Kategori</p>
                <h3>{{ number_format($totalKategori ?? 0, 0, ',', '.') }}</h3>
                <small>Seluruh kategori produk</small>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-receipt"></i>
                </div>

                <p>Total Pesanan</p>
                <h3>{{ number_format($totalPesanan ?? 0, 0, ',', '.') }}</h3>
                <small>Seluruh pesanan pelanggan</small>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-credit-card"></i>
                </div>

                <p>Pembayaran Menunggu</p>
                <h3>{{ number_format($pembayaranMenunggu ?? 0, 0, ',', '.') }}</h3>
                <small>Menunggu verifikasi Admin</small>
            </div>

        </section>

        <!-- MENU PENGELOLAAN -->
        <h2 class="section-title">Pengelolaan Toko</h2>

        <section class="quick-grid">

            <a href="{{ route('admin.produk.index') }}" class="quick-card">
                <i class="bi bi-box-seam"></i>
                <h3>Kelola Produk</h3>
                <p>Tambah, ubah, dan hapus informasi produk FreshMart.</p>
            </a>

            <a href="{{ route('admin.kategori.index') }}" class="quick-card">
                <i class="bi bi-tags"></i>
                <h3>Kelola Kategori</h3>
                <p>Atur kategori produk agar pelanggan mudah berbelanja.</p>
            </a>

            <a href="{{ route('admin.stok.index') }}" class="quick-card">
                <i class="bi bi-boxes"></i>
                <h3>Stok dan Batch</h3>
                <p>Pantau persediaan produk dan tanggal kedaluwarsa.</p>
            </a>

            <a href="{{ route('admin.pesanan.index') }}" class="quick-card">
    <i class="bi bi-receipt"></i>
    <h3>Kelola Pesanan</h3>
    <p>Pantau pesanan pelanggan dan proses pengambilan.</p>
</a>

            <a href="{{ route('admin.pembayaran.index') }}" class="quick-card">
    <i class="bi bi-credit-card"></i>
    <h3>Kelola Pembayaran</h3>
    <p>Periksa bukti transfer dan status pembayaran pelanggan.</p>
</a>

            <a href="{{ route('admin.laporan.index') }}" class="quick-card" id="laporan">
    <i class="bi bi-file-earmark-bar-graph"></i>
    <h3>Laporan Toko</h3>
    <p>Ringkasan aktivitas, penjualan, stok, dan produk terlaris toko.</p>
</a>

            <a href="{{ route('admin.pengguna.index') }}" class="quick-card">
    <i class="bi bi-person-gear"></i>
    <h3>Kelola Pengguna</h3>
    <p>Kelola akun Staff Gudang dan Owner FreshMart.</p>
</a>
        </section>

        <div class="footer-note">
            © {{ date('Y') }} FreshMart — Smart Grocery Shop
        </div>

    </main>

</div>

</body>
</html>
