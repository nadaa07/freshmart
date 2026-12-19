
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pembayaran | FreshMart</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f8f7f1;
            color: #26372f;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #173f32;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 28px 18px;
            overflow-y: auto;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 8px;
        }

        .brand-subtitle {
            text-align: center;
            font-size: 11px;
            color: #c7d5cd;
            letter-spacing: 2px;
            margin-bottom: 35px;
        }

        .menu-title {
            color: #a8bdb2;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            margin: 22px 12px 12px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 6px;
            color: #e4ece7;
            text-decoration: none;
            font-size: 14px;
            border-radius: 9px;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2b5b49;
            color: white;
        }

        .sidebar a i {
            font-size: 17px;
        }

        .admin-profile {
            border-top: 1px solid rgba(255,255,255,.15);
            padding-top: 20px;
            margin-top: 35px;
        }

        .main-content {
            margin-left: 250px;
            padding: 35px;
        }

        .page-heading {
            margin-bottom: 28px;
        }

        .page-heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            font-weight: 700;
            color: #173f32;
        }

        .page-heading p {
            color: #7b8981;
            font-size: 14px;
            margin-top: 7px;
        }

        .summary-card {
            background: white;
            border-radius: 14px;
            padding: 22px;
            border: 1px solid #eaece6;
            height: 100%;
        }

        .summary-card .icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eaf2ec;
            color: #276347;
            border-radius: 11px;
            font-size: 20px;
            margin-bottom: 15px;
        }

        .summary-card h3 {
            font-size: 24px;
            font-weight: 700;
            color: #173f32;
        }

        .summary-card p {
            font-size: 13px;
            color: #849087;
            margin: 0;
        }

        .content-card {
            background: white;
            border: 1px solid #eaece6;
            border-radius: 14px;
            padding: 24px;
            margin-top: 25px;
        }

        .content-card h5 {
            font-weight: 700;
            color: #173f32;
            margin-bottom: 20px;
        }

        .filter-form {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .filter-form .form-control,
        .filter-form .form-select {
            border: 1px solid #e0e5df;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 13px;
        }

        .btn-filter {
            background: #173f32;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 18px;
            font-size: 13px;
        }

        .btn-filter:hover {
            background: #285b45;
            color: white;
        }

        .btn-reset {
            background: #edf0eb;
            color: #405348;
            border-radius: 8px;
            padding: 10px 15px;
            text-decoration: none;
            font-size: 13px;
        }

        .table {
            font-size: 13px;
            vertical-align: middle;
            min-width: 950px;
        }

        .table thead th {
            background: #f3f6f1;
            color: #52665a;
            font-size: 12px;
            font-weight: 700;
            padding: 14px 12px;
            border-bottom: 1px solid #e6ebe4;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 15px 12px;
            border-color: #eef0eb;
        }

        .order-code {
            color: #173f32;
            font-weight: 700;
        }

        .customer-name {
            font-weight: 600;
            color: #35483d;
        }

        .amount {
            font-weight: 700;
            color: #173f32;
            white-space: nowrap;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-menunggu {
            background: #fff3d9;
            color: #a66b00;
        }

        .status-menunggu_verifikasi {
            background: #e5efff;
            color: #315eaa;
        }

        .status-berhasil {
            background: #e2f4e8;
            color: #247345;
        }

        .status-ditolak,
        .status-gagal {
            background: #fde8e6;
            color: #b33b34;
        }

        .btn-detail {
            background: #173f32;
            color: white;
            text-decoration: none;
            padding: 8px 13px;
            border-radius: 7px;
            font-size: 12px;
            display: inline-block;
            white-space: nowrap;
        }

        .btn-detail:hover {
            background: #2b5b49;
            color: white;
        }

        .empty-state {
            padding: 45px 15px;
            text-align: center;
            color: #89948c;
        }

        .empty-state i {
            font-size: 38px;
            display: block;
            margin-bottom: 12px;
        }

        .pagination {
            margin-bottom: 0;
        }

        .pagination .page-link {
            color: #173f32;
        }

        .pagination .active .page-link {
            background: #173f32;
            border-color: #173f32;
            color: white;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 210px;
            }

            .main-content {
                margin-left: 210px;
                padding: 25px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 18px;
            }

            .brand {
                text-align: left;
            }

            .brand-subtitle,
            .menu-title,
            .admin-profile {
                display: none;
            }

            .sidebar nav {
                display: flex;
                overflow-x: auto;
                gap: 5px;
            }

            .sidebar nav a {
                white-space: nowrap;
                margin: 0;
            }

            .main-content {
                margin-left: 0;
                padding: 20px 14px;
            }

            .page-heading h1 {
                font-size: 25px;
            }
        }
    </style>
    <link href="{{ asset('css/admin-sidebar.css') }}" rel="stylesheet">
</head>

<body>

    <!-- SIDEBAR -->
    @include('admin.partials.sidebar')

    <!-- MAIN CONTENT -->
    <main class="main-content admin-main">

        <div class="page-heading">
            <h1>Kelola Pembayaran</h1>
            <p>Pantau transaksi dan status pembayaran pelanggan FreshMart.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <!-- RINGKASAN -->
        <div class="row g-3">

            <div class="col-md-4">
                <div class="summary-card">
                    <div class="icon">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <h3>{{ $pembayaran->total() }}</h3>
                    <p>Total transaksi pada hasil pencarian</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="summary-card">
                    <div class="icon">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                    <h3>
                        {{ \App\Models\Pembayaran::where('status_pembayaran', 'menunggu_verifikasi')->count() }}
                    </h3>
                    <p>Menunggu verifikasi</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="summary-card">
                    <div class="icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <h3>
                        {{ \App\Models\Pembayaran::where('status_pembayaran', 'berhasil')->count() }}
                    </h3>
                    <p>Pembayaran berhasil</p>
                </div>
            </div>

        </div>

        <!-- DAFTAR PEMBAYARAN -->
        <section class="content-card">

            <h5>
                <i class="bi bi-credit-card me-2"></i>
                Daftar Transaksi Pembayaran
            </h5>

            <!-- FILTER -->
            <form action="{{ route('admin.pembayaran.index') }}"
                  method="GET"
                  class="filter-form">

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari kode pesanan atau pelanggan..."
                    value="{{ request('search') }}"
                    style="flex:2;min-width:200px;"
                >

                <select name="metode" class="form-select" style="flex:1;min-width:150px;">
                    <option value="">Semua Metode</option>
                    <option value="transfer_bank" {{ request('metode') == 'transfer_bank' ? 'selected' : '' }}>
                        Transfer Bank
                    </option>
                    <option value="cod" {{ request('metode') == 'cod' ? 'selected' : '' }}>
                        COD
                    </option>
                </select>

                <select name="status" class="form-select" style="flex:1;min-width:170px;">
                    <option value="">Semua Status</option>
                    <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>
                        Menunggu
                    </option>
                    <option value="menunggu_verifikasi" {{ request('status') == 'menunggu_verifikasi' ? 'selected' : '' }}>
                        Menunggu Verifikasi
                    </option>
                    <option value="berhasil" {{ request('status') == 'berhasil' ? 'selected' : '' }}>
                        Berhasil
                    </option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>
                        Ditolak
                    </option>
                    <option value="gagal" {{ request('status') == 'gagal' ? 'selected' : '' }}>
                        Gagal
                    </option>
                </select>

                <button type="submit" class="btn-filter">
                    <i class="bi bi-search me-1"></i>
                    Cari
                </button>

                <a href="{{ route('admin.pembayaran.index') }}" class="btn-reset">
                    Reset
                </a>
            </form>

            <!-- TABEL -->
            <div class="table-responsive">

                <table class="table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Metode</th>
                            <th>Jumlah Bayar</th>
                            <th>Tanggal Pembayaran</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($pembayaran as $index => $item)

                            @php
                                $statusClass = match($item->status_pembayaran) {
                                    'menunggu' => 'status-menunggu',
                                    'menunggu_verifikasi' => 'status-menunggu_verifikasi',
                                    'berhasil' => 'status-berhasil',
                                    'ditolak' => 'status-ditolak',
                                    'gagal' => 'status-gagal',
                                    default => 'status-menunggu'
                                };

                                $statusLabel = match($item->status_pembayaran) {
                                    'menunggu' => 'Menunggu',
                                    'menunggu_verifikasi' => 'Menunggu Verifikasi',
                                    'berhasil' => 'Berhasil',
                                    'ditolak' => 'Ditolak',
                                    'gagal' => 'Gagal',
                                    default => ucfirst($item->status_pembayaran)
                                };
                            @endphp

                            <tr>
                                <td>{{ $pembayaran->firstItem() + $index }}</td>

                                <td>
                                    <span class="order-code">
                                        {{ $item->pesanan->kode_pesanan ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="customer-name">
                                        {{ $item->pesanan->user->nama ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    @if($item->metode_pembayaran == 'transfer_bank')
                                        Transfer Bank
                                        @if($item->kanal_pembayaran)
                                            <br>
                                            <small class="text-muted">{{ $item->kanal_pembayaran }}</small>
                                        @endif
                                    @else
                                        COD
                                    @endif
                                </td>

                                <td class="amount">
                                    Rp {{ number_format((float) $item->jumlah_bayar, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $item->tanggal_pembayaran
                                        ? $item->tanggal_pembayaran->format('d/m/Y H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    <span class="status-badge {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <td>
                                    @if($item->pesanan)
                                        <a href="{{ route('admin.pesanan.show', $item->id_pesanan) }}"
                                           class="btn-detail">
                                            <i class="bi bi-eye me-1"></i>
                                            Detail
                                        </a>
                                    @else
                                        <span class="text-muted">Tidak tersedia</span>
                                    @endif
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <i class="bi bi-credit-card-2-front"></i>
                                        <strong>Belum ada transaksi pembayaran</strong>
                                        <p class="mb-0 mt-2">
                                            Data pembayaran pelanggan akan muncul di sini.
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">

                <small class="text-muted">
                    Menampilkan {{ $pembayaran->firstItem() ?? 0 }}
                    sampai {{ $pembayaran->lastItem() ?? 0 }}
                    dari {{ $pembayaran->total() }} transaksi
                </small>

                {{ $pembayaran->links() }}

            </div>

        </section>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
