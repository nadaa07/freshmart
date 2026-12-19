
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persiapan Pesanan | FreshMart</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f7f8f4;
            color: #26352d;
            font-family: 'DM Sans', sans-serif;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #244b38;
            color: white;
            padding: 28px 18px;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
            padding: 0 12px;
        }

        .brand-subtitle {
            color: #c3d5c8;
            font-size: 11px;
            padding: 0 12px;
            margin-bottom: 38px;
            letter-spacing: 1px;
        }

        .menu-label {
            color: #a9c0b0;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #dce8df;
            text-decoration: none;
            padding: 12px;
            border-radius: 9px;
            margin-bottom: 7px;
            font-size: 14px;
        }

        .menu-link:hover,
        .menu-link.active {
            background: #38664d;
            color: white;
        }

        .menu-link i { font-size: 18px; }

        .logout {
            position: absolute;
            bottom: 25px;
            left: 18px;
            right: 18px;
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
            margin-bottom: 30px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            font-weight: 700;
            margin: 0;
        }

        .page-subtitle {
            color: #87938b;
            font-size: 13px;
            margin-top: 6px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            background: white;
            padding: 9px 15px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 600;
        }

        .user-icon {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #e5efe7;
            color: #315c42;
        }

        .summary-card {
            background: white;
            border: 1px solid #e9eee9;
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 24px;
        }

        .summary-icon {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: #fff3dc;
            color: #b17a21;
            font-size: 21px;
        }

        .summary-label {
            color: #87938b;
            font-size: 12px;
        }

        .summary-value {
            font-size: 25px;
            font-weight: 700;
            color: #304a38;
        }

        .content-card {
            background: white;
            border: 1px solid #e9eee9;
            border-radius: 15px;
            padding: 24px;
            box-shadow: 0 3px 12px rgba(30, 60, 40, .025);
        }

        .card-heading {
            font-size: 16px;
            font-weight: 700;
            color: #2d4938;
        }

        .search-box {
            position: relative;
            width: 260px;
        }

        .search-box input {
            width: 100%;
            border: 1px solid #e3eae3;
            border-radius: 9px;
            padding: 10px 12px 10px 36px;
            font-size: 12px;
            outline: none;
        }

        .search-box input:focus {
            border-color: #6c9675;
        }

        .search-box i {
            position: absolute;
            left: 12px;
            top: 11px;
            color: #91a095;
        }

        .table thead th {
            background: #f5f8f4;
            color: #718075;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 14px;
            border-bottom: 1px solid #e8eee8;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 15px 14px;
            font-size: 12px;
            color: #46564a;
            vertical-align: middle;
        }

        .order-code {
            color: #315c42;
            font-weight: 700;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            background: #fff3dc;
            color: #a47524;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .btn-detail {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #edf5ee;
            color: #315c42;
            border: 0;
            border-radius: 7px;
            padding: 8px 12px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .btn-detail:hover {
            background: #dcebdd;
            color: #244b38;
        }

        .empty-state {
            text-align: center;
            padding: 55px 15px;
            color: #8b978e;
        }

        .empty-state i {
            font-size: 40px;
            color: #b9cbbd;
        }

        .empty-state h5 {
            margin-top: 15px;
            color: #405846;
            font-size: 15px;
        }

        .alert {
            font-size: 13px;
        }

        @media (max-width: 900px) {
            .sidebar { width: 210px; }
            .main { margin-left: 210px; padding: 25px; }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
                padding: 18px;
            }

            .brand-subtitle { margin-bottom: 20px; }

            .logout {
                position: static;
                margin-top: 15px;
            }

            .main {
                margin-left: 0;
                padding: 20px 14px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            .search-box { width: 100%; }
            .content-card { padding: 17px; }
        }
    </style>
    <link href="{{ asset('css/staff-sidebar.css') }}" rel="stylesheet">
</head>
<body>

@include('staff.partials.sidebar')

<main class="main">

    <div class="topbar">
        <div>
            <h1 class="page-title">Persiapan Pesanan</h1>
            <p class="page-subtitle">Kelola dan siapkan pesanan pelanggan sebelum pengambilan.</p>
        </div>

        <div class="user-info">
            <div class="user-icon">
                <i class="bi bi-person"></i>
            </div>
            {{ auth()->user()->nama }}
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-4 col-lg-3">
            <div class="summary-card d-flex align-items-center gap-3">
                <div class="summary-icon">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <div class="summary-label">Sedang Disiapkan</div>
                    <div class="summary-value">{{ $pesanan->total() }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h5 class="card-heading mb-1">Daftar Persiapan Pesanan</h5>
                <div class="text-secondary" style="font-size: 12px;">
                    Pesanan yang sedang dikerjakan oleh Staff Gudang.
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Jumlah Produk</th>
                        <th>Total Pesanan</th>
                        <th>Metode Pembayaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pesanan as $index => $item)
                        <tr>
                            <td>{{ $pesanan->firstItem() + $index }}</td>

                            <td>
                                <span class="order-code">
                                    {{ $item->kode_pesanan }}
                                </span>
                            </td>

                            <td>{{ $item->user?->nama ?? '-' }}</td>

                            <td>
                                {{ $item->detailPesanan->sum('jumlah') }} item
                            </td>

                            <td class="fw-bold">
                                Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ ucfirst(str_replace('_', ' ', $item->pembayaran?->metode_pembayaran ?? '-')) }}
                            </td>

                            <td>
                                <span class="status-badge">
                                    Sedang Disiapkan
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('staff.pesanan.show', $item->id_pesanan) }}"
                                   class="btn-detail">
                                    <i class="bi bi-eye"></i>
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <h5>Belum Ada Pesanan yang Disiapkan</h5>
                                    <p class="mb-0">
                                        Pesanan yang mulai disiapkan akan muncul di halaman ini.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pesanan->hasPages())
            <div class="mt-4">
                {{ $pesanan->links() }}
            </div>
        @endif

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
