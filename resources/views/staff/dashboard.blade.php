
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Staff Gudang | FreshMart</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --green: #315b43;
            --green-dark: #244632;
            --cream: #f8f7f1;
            --text: #26352b;
            --muted: #7c887f;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--text);
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            background: var(--green);
            color: white;
            padding: 30px 20px;
            z-index: 10;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .brand-subtitle {
            color: #d4dfd6;
            font-size: 12px;
            margin-bottom: 38px;
        }

        .menu-label {
            color: #b9cbbd;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            margin: 25px 12px 12px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 7px;
            border-radius: 9px;
            color: #e6eee8;
            text-decoration: none;
            font-size: 14px;
            transition: .2s;
        }

        .menu-link:hover,
        .menu-link.active {
            background: rgba(255,255,255,.15);
            color: white;
        }

        .main {
            margin-left: 250px;
            padding: 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 35px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            font-weight: 700;
            margin: 0;
        }

        .welcome {
            color: var(--muted);
            font-size: 13px;
            margin-top: 7px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 10px 15px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .profile-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #e5eee6;
            color: var(--green);
            font-size: 18px;
        }

        .profile-name {
            font-weight: 700;
            font-size: 13px;
        }

        .profile-role {
            font-size: 11px;
            color: var(--muted);
        }

        .welcome-card {
            background: var(--green);
            color: white;
            padding: 28px 30px;
            border-radius: 16px;
            margin-bottom: 28px;
        }

        .welcome-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            margin-bottom: 9px;
        }

        .welcome-card p {
            color: #dce8df;
            margin: 0;
            font-size: 14px;
        }

        .section-title {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 17px;
        }

        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 23px;
            height: 100%;
            border: 1px solid #eeeee7;
            box-shadow: 0 4px 15px rgba(0,0,0,.025);
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            border-color: #dde7df;
            box-shadow: 0 14px 28px rgba(49,91,67,.14);
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            font-size: 21px;
            margin-bottom: 18px;
        }

        .icon-orange {
            background: #fff0dc;
            color: #d68b2d;
        }

        .icon-blue {
            background: #e5efff;
            color: #4779c5;
        }

        .icon-green {
            background: #e4f1e6;
            color: #438052;
        }

        .icon-purple {
            background: #eee8fb;
            color: #8262b4;
        }

        .stat-label {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 5px;
        }

        .stat-value {
            font-size: 29px;
            font-weight: 700;
        }

        .quick-card {
            background: white;
            border: 1px solid #eeeee7;
            border-radius: 14px;
            padding: 23px;
            height: 100%;
            transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease;
        }

        .quick-card:hover {
            transform: translateY(-8px);
            border-color: #dde7df;
            box-shadow: 0 14px 28px rgba(49,91,67,.14);
        }

        .quick-card h5 {
            font-size: 15px;
            font-weight: 700;
            margin: 12px 0 7px;
        }

        .quick-card p {
            color: var(--muted);
            font-size: 13px;
            min-height: 40px;
        }

        .btn-green {
            background: var(--green);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 9px 15px;
            font-size: 13px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-green:hover {
            background: var(--green-dark);
            color: white;
        }

        .logout-btn {
            width: 100%;
            margin-top: 25px;
            border: 1px solid rgba(255,255,255,.3);
            background: transparent;
            color: white;
            border-radius: 9px;
            padding: 11px;
            font-size: 13px;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,.12);
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 18px;
            }

            .brand-subtitle {
                margin-bottom: 15px;
            }

            .menu-label {
                margin-top: 15px;
            }

            .main {
                margin-left: 0;
                padding: 22px 16px;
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
    <link href="{{ asset('css/staff-sidebar.css') }}" rel="stylesheet">
</head>
<body>

    @include('staff.partials.sidebar')

    <main class="main">

        <div class="topbar">
            <div>
                <h1 class="page-title">Dashboard Staff Gudang</h1>
                <div class="welcome">
                    Selamat bekerja, {{ Auth::user()->nama }}!
                </div>
            </div>

            <div class="profile">
                <div class="profile-icon">
                    <i class="bi bi-person"></i>
                </div>
                <div>
                    <div class="profile-name">{{ Auth::user()->nama }}</div>
                    <div class="profile-role">Staff Gudang</div>
                </div>
            </div>
        </div>

        <section class="welcome-card">
            <h2>Selamat Datang di FreshMart</h2>
            <p>
                Kelola persiapan pesanan pelanggan, periksa produk,
                dan pastikan setiap pesanan siap diambil tepat waktu.
            </p>
        </section>

        <h4 class="section-title">Ringkasan Pesanan</h4>

        <div class="row g-3 mb-4">

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon icon-orange">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <div class="stat-label">Perlu Disiapkan</div>
                    <div class="stat-value">{{ $pesananDiproses }}</div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon icon-blue">
                        <i class="bi bi-bag-check"></i>
                    </div>
                    <div class="stat-label">Siap Diambil</div>
                    <div class="stat-value">{{ $pesananSiapDiambil }}</div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon icon-green">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="stat-label">Pesanan Selesai</div>
                    <div class="stat-value">{{ $pesananSelesai }}</div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon icon-purple">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div class="stat-label">Total Pesanan</div>
                    <div class="stat-value">{{ $totalPesanan }}</div>
                </div>
            </div>

        </div>

        <h4 class="section-title">Akses Cepat</h4>

        <div class="row g-3">

            <div class="col-md-4">
                <div class="quick-card">
                    <div class="stat-icon icon-orange">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <h5>Pesanan Masuk</h5>
                    <p>
                        Lihat pesanan yang sudah diproses Admin
                        dan perlu disiapkan.
                    </p>
                    <a href="{{ route('staff.pesanan.index') }}" class="btn-green">
                        Lihat Pesanan
                    </a>
                </div>
            </div>

            <div class="col-md-4">
    <div class="quick-card">
        <div class="stat-icon icon-blue">
            <i class="bi bi-box-seam"></i>
        </div>

        <h5>Persiapan Pesanan</h5>

        <p>
            Periksa detail produk dan siapkan pesanan
            sebelum pelanggan datang.
        </p>

        <a href="{{ route('staff.persiapan.index') }}" class="btn-green">
            Kelola Persiapan
        </a>
    </div>
</div>

           <div class="col-md-4">
    <div class="quick-card">
        <div class="stat-icon icon-green">
            <i class="bi bi-clipboard-check"></i>
        </div>
        <h5>Konfirmasi Pengambilan</h5>
        <p>
            Periksa kode pengambilan dan konfirmasi
            pesanan yang telah diterima pelanggan.
        </p>
        <a href="{{ route('staff.pengambilan.index') }}" class="btn-green">
            Konfirmasi
        </a>
    </div>
</div>
        </div>

    </main>

</body>
</html>
