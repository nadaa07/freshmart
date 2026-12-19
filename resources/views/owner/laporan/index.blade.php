
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan | FreshMart</title>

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
            margin-bottom: 28px;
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
        }

        .profile-name {
            font-size: 13px;
            font-weight: 700;
        }

        .profile-role {
            font-size: 11px;
            color: var(--muted);
        }

        .filter-card,
        .stat-card,
        .section-card {
            background: white;
            border: 1px solid #eeeee7;
            border-radius: 15px;
            padding: 22px;
            height: 100%;
        }

        .filter-title,
        .section-title {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .section-subtitle {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 20px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 600;
        }

        .form-control {
            font-size: 13px;
            padding: 10px 12px;
            border-color: #e5e9e2;
        }

        .btn-green {
            background: var(--green);
            border: none;
            color: white;
            padding: 10px 17px;
            border-radius: 8px;
            font-size: 13px;
        }

        .btn-green:hover {
            background: var(--green-dark);
            color: white;
        }

        .btn-light-green {
            background: #eaf1e9;
            color: var(--green);
            border: none;
            padding: 10px 17px;
            border-radius: 8px;
            font-size: 13px;
        }

        .btn-light-green:hover {
            background: #dce9dc;
            color: var(--green-dark);
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            font-size: 20px;
            margin-bottom: 16px;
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

        .stat-label {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 7px;
        }

        .stat-value {
            font-size: 23px;
            font-weight: 700;
        }

        .table {
            font-size: 13px;
            vertical-align: middle;
        }

        .table thead th {
            color: #758076;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            background: #f8f9f6;
            padding: 13px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 14px 13px;
        }

        .rank-badge {
            width: 29px;
            height: 29px;
            border-radius: 8px;
            background: #edf3ed;
            color: var(--green);
            display: inline-grid;
            place-items: center;
            font-weight: 700;
            font-size: 12px;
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

        @media print {
            .sidebar,
            .filter-card,
            .topbar .owner-profile,
            .no-print {
                display: none !important;
            }

            .main-content {
                margin: 0;
                padding: 10px;
            }

            body {
                background: white;
            }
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
                <h1 class="page-title">Laporan Penjualan</h1>
                <div class="page-subtitle">
                    Pantau pendapatan dan performa penjualan FreshMart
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

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- FILTER TANGGAL -->
        <div class="filter-card mb-4">
            <div class="filter-title mb-3">
                <i class="bi bi-calendar-range me-2"></i>
                Filter Periode Laporan
            </div>

            <form method="GET" action="{{ route('owner.laporan.index') }}">
                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label class="form-label">Tanggal Awal</label>
                        <input
                            type="date"
                            name="tanggal_awal"
                            class="form-control"
                            value="{{ $tanggalAwal }}"
                            required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tanggal Akhir</label>
                        <input
                            type="date"
                            name="tanggal_akhir"
                            class="form-control"
                            value="{{ $tanggalAkhir }}"
                            required>
                    </div>

                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn-green">
                            <i class="bi bi-search me-1"></i>
                            Tampilkan
                        </button>

                        <a href="{{ route('owner.laporan.index') }}"
                           class="btn-light-green text-decoration-none">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>

        <!-- PERIODE -->
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div class="page-subtitle">
                Periode:
                <strong>{{ \Carbon\Carbon::parse($tanggalAwal)->format('d-m-Y') }}</strong>
                sampai
                <strong>{{ \Carbon\Carbon::parse($tanggalAkhir)->format('d-m-Y') }}</strong>
            </div>

            <button onclick="window.print()" class="btn-light-green no-print">
                <i class="bi bi-printer me-1"></i>
                Cetak Laporan
            </button>
        </div>

        <!-- RINGKASAN -->
        <div class="row g-3 mb-4">

            <div class="col-md-4">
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

            <div class="col-md-4">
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

            <div class="col-md-4">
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

        </div>

        <!-- PENJUALAN HARIAN -->
        <div class="section-card mb-4">
            <div class="section-title">Riwayat Penjualan Harian</div>
            <div class="section-subtitle">
                Rincian pendapatan dan jumlah pesanan setiap hari
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal</th>
                            <th>Jumlah Pesanan</th>
                            <th>Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($penjualanHarian as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                                </td>
                                <td>{{ number_format($item->jumlah_pesanan, 0, ',', '.') }}</td>
                                <td class="fw-semibold">
                                    Rp {{ number_format($item->pendapatan, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Belum ada data penjualan pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- PRODUK TERLARIS -->
        <div class="section-card">
            <div class="section-title">10 Produk Terlaris</div>
            <div class="section-subtitle">
                Produk dengan jumlah penjualan tertinggi pada periode terpilih
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Peringkat</th>
                            <th>Nama Produk</th>
                            <th>Jumlah Terjual</th>
                            <th>Total Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($produkTerlaris as $index => $produk)
                            <tr>
                                <td>
                                    <span class="rank-badge">{{ $index + 1 }}</span>
                                </td>
                                <td class="fw-semibold">{{ $produk->nama_produk }}</td>
                                <td>{{ number_format($produk->total_terjual, 0, ',', '.') }}</td>
                                <td>
                                    Rp {{ number_format($produk->total_pendapatan, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Belum ada data produk terjual pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="text-center mt-4 text-muted small">
            &copy; {{ date('Y') }} FreshMart — Smart Grocery Shop
        </div>

    </main>

</body>
</html>
