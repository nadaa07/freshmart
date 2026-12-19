
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Owner | FreshMart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #315c43;
            --green-dark: #244633;
            --cream: #f8f7f1;
            --text: #303b32;
            --muted: #879087;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--cream);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: var(--green-dark);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 28px 18px;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .brand-subtitle {
            color: #c5d3c8;
            font-size: 12px;
            margin-bottom: 38px;
        }

        .menu-label {
            color: #a9bcae;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            margin: 22px 12px 10px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #dce7df;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 9px;
            margin-bottom: 5px;
            font-size: 14px;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #426b51;
            color: white;
        }

        .main-content {
            margin-left: 250px;
            padding: 32px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 13px;
        }

        .owner-profile {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 9px 15px;
            border-radius: 12px;
        }

        .profile-icon {
            width: 37px;
            height: 37px;
            border-radius: 50%;
            background: #e5eee6;
            color: var(--green);
            display: grid;
            place-items: center;
            font-size: 17px;
        }

        .profile-name {
            font-size: 13px;
            font-weight: 700;
        }

        .profile-role {
            font-size: 11px;
            color: var(--muted);
        }

        .welcome-card {
            background: linear-gradient(120deg, #315c43, #527c5d);
            color: white;
            padding: 28px 30px;
            border-radius: 17px;
            margin-bottom: 25px;
        }

        .welcome-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            margin-bottom: 8px;
        }

        .welcome-card p {
            color: #e0ebe2;
            font-size: 13px;
            margin: 0;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 22px;
            height: 100%;
            border: 1px solid #eeeee7;
            position: relative;
            overflow: hidden;
            transform: translateY(0) scale(1);
            box-shadow: 0 2px 8px rgba(36, 70, 51, 0);
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, .5), transparent 55%);
            opacity: 0;
            pointer-events: none;
            transition: opacity .25s ease;
        }

        .stat-card:hover {
            transform: translateY(-8px) scale(1.015);
            border-color: #dfe7df;
            box-shadow: 0 14px 28px rgba(36, 70, 51, .14);
        }

        .stat-card:hover::after {
            opacity: 1;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            font-size: 20px;
            margin-bottom: 17px;
        }

        .icon-green {
            background: #e6f0e7;
            color: #3d7650;
        }

        .icon-blue {
            background: #e7eff7;
            color: #49749d;
        }

        .icon-orange {
            background: #fff0df;
            color: #c1843f;
        }

        .icon-purple {
            background: #f0eafa;
            color: #8061a8;
        }

        .stat-label {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 7px;
        }

        .stat-value {
            font-size: 23px;
            font-weight: 700;
            color: var(--text);
        }

        .section-card {
            background: white;
            border: 1px solid #eeeee7;
            border-radius: 15px;
            padding: 23px;
            height: 100%;
            transform: translateY(0);
            box-shadow: 0 2px 8px rgba(36, 70, 51, 0);
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .section-card:hover {
            transform: translateY(-5px);
            border-color: #dfe7df;
            box-shadow: 0 12px 24px rgba(36, 70, 51, .11);
        }

        @media (prefers-reduced-motion: reduce) {
            .stat-card,
            .section-card {
                transition: none;
            }

            .stat-card:hover,
            .section-card:hover {
                transform: none;
            }
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .section-subtitle {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 20px;
        }

        .product-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid #f0f0eb;
        }

        .product-row:last-child {
            border-bottom: none;
        }

        .product-name {
            font-size: 13px;
            font-weight: 600;
        }

        .product-rank {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: #edf3ed;
            color: var(--green);
            display: grid;
            place-items: center;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .product-quantity {
            font-size: 12px;
            color: var(--green);
            font-weight: 700;
            white-space: nowrap;
        }

        .report-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 15px;
            border: 1px solid #edf0e9;
            border-radius: 11px;
            text-decoration: none;
            color: var(--text);
            margin-top: 12px;
            transition: .2s;
        }

        .report-link:hover {
            background: #f5f8f3;
            border-color: #cbd9cc;
        }

        .report-link i {
            color: var(--green);
            font-size: 19px;
        }

        .report-link strong {
            display: block;
            font-size: 13px;
        }

        .report-link small {
            color: var(--muted);
            font-size: 11px;
        }

        .logout-form {
            margin-top: 35px;
        }

        .logout-btn {
            width: 100%;
            border: 1px solid #69806e;
            background: transparent;
            color: white;
            padding: 11px;
            border-radius: 9px;
            font-size: 13px;
        }

        .logout-btn:hover {
            background: #426b51;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
                padding: 18px;
            }

            .brand-subtitle {
                margin-bottom: 15px;
            }

            .menu-label {
                margin-top: 14px;
            }

            .main-content {
                margin-left: 0;
                padding: 20px 15px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-title {
                font-size: 25px;
            }
        }
    </style>
    <link href="{{ asset('css/owner-sidebar.css') }}" rel="stylesheet">
</head>
<body>
    @include('owner.partials.sidebar')

    <main class="main-content">

        <div class="topbar">
            <div>
                <h1 class="page-title">Dashboard Owner</h1>
                <div class="page-subtitle">
                    Ringkasan dan pemantauan bisnis FreshMart
                </div>
            </div>

            <div class="owner-profile">
                <div class="profile-icon">
                    <i class="bi bi-person"></i>
                </div>
                <div>
                    <div class="profile-name">
                        {{ auth()->user()->nama }}
                    </div>
                    <div class="profile-role">Owner</div>
                </div>
            </div>
        </div>

        <section class="welcome-card">
            <h2>Selamat Datang, Owner!</h2>
            <p>
                Pantau perkembangan penjualan, pendapatan, dan persediaan
                produk FreshMart melalui dashboard ini.
            </p>
        </section>

        <div class="row g-3 mb-4">

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon icon-green">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div class="stat-label">Total Pendapatan</div>
                    <div class="stat-value">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon icon-blue">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div class="stat-label">Pesanan Selesai</div>
                    <div class="stat-value">
                        {{ number_format($jumlahPesananSelesai, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon icon-orange">
                        <i class="bi bi-basket"></i>
                    </div>
                    <div class="stat-label">Produk Terjual</div>
                    <div class="stat-value">
                        {{ number_format($jumlahProdukTerjual, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon icon-purple">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div class="stat-label">Produk Aktif</div>
                    <div class="stat-value">
                        {{ number_format($jumlahProdukAktif, 0, ',', '.') }}
                    </div>
                </div>
            </div>

        </div>

        <div class="row g-3">

            <div class="col-lg-7">
                <div class="section-card">
                    <div class="section-title">Produk Terlaris</div>
                    <div class="section-subtitle">
                        Lima produk dengan jumlah penjualan tertinggi
                    </div>

                    @forelse($produkTerlaris as $index => $produk)
                        <div class="product-row">
                            <div class="d-flex align-items-center gap-3">
                                <div class="product-rank">
                                    {{ $index + 1 }}
                                </div>
                                <div class="product-name">
                                    {{ $produk->nama_produk }}
                                </div>
                            </div>

                            <div class="product-quantity">
                                {{ number_format($produk->total_terjual, 0, ',', '.') }} terjual
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-2"></i>
                            <p class="small mt-2 mb-0">
                                Belum ada data produk terjual.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="col-lg-5">
                <div class="section-card">
                    <div class="section-title">Menu Laporan</div>
                    <div class="section-subtitle">
                        Lihat informasi lebih lengkap mengenai bisnis
                    </div>

                    <a href="{{ route('owner.laporan.index') }}" class="report-link">
    <div class="d-flex align-items-center gap-3">
        <i class="bi bi-graph-up-arrow"></i>
        <div>
            <strong>Laporan Penjualan</strong>
            <small>Pendapatan dan produk terlaris</small>
        </div>
    </div>
    <i class="bi bi-chevron-right"></i>
</a>

                    <a href="{{ route('owner.stok.index') }}" class="report-link">
    <div class="d-flex align-items-center gap-3">
        <i class="bi bi-clipboard-data"></i>
        <div>
            <strong>Laporan Stok</strong>
            <small>Informasi persediaan produk</small>
        </div>
    </div>
    <i class="bi bi-chevron-right"></i>
</a>
                </div>
            </div>

        </div>

        <div class="text-center mt-4 text-muted small">
            &copy; {{ date('Y') }} FreshMart — Smart Grocery Shop
        </div>

    </main>

</body>
</html>
