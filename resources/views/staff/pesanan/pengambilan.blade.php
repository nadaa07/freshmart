
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pengambilan | FreshMart</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --green: #315b45;
            --green-dark: #244634;
            --cream: #f8f8f2;
            --text: #26382e;
            --muted: #839087;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--cream);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        .sidebar {
            width: 255px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: var(--green-dark);
            color: white;
            padding: 28px 18px;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
            padding: 0 12px;
            margin-bottom: 5px;
        }

        .brand-sub {
            color: #c0d0c3;
            font-size: 11px;
            padding: 0 13px;
            margin-bottom: 38px;
        }

        .nav-label {
            color: #a8bcae;
            font-size: 10px;
            letter-spacing: 1.5px;
            padding: 0 13px;
            margin: 22px 0 10px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 13px;
            margin-bottom: 5px;
            color: #dce7df;
            text-decoration: none;
            border-radius: 9px;
            font-size: 13px;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #426b53;
            color: white;
        }

        .sidebar a i { font-size: 17px; }

        .logout {
            position: absolute;
            bottom: 25px;
            left: 18px;
            right: 18px;
        }

        .main {
            margin-left: 255px;
            padding: 32px 38px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .topbar h2 {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            margin: 0;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
        }

        .profile-icon {
            width: 38px;
            height: 38px;
            background: #dce9dd;
            color: var(--green);
            display: grid;
            place-items: center;
            border-radius: 50%;
            font-size: 18px;
        }

        .page-heading {
            margin-bottom: 23px;
        }

        .page-heading h3 {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 13px;
            margin: 0;
        }

        .content-card {
            background: white;
            border: 1px solid #e9eee9;
            border-radius: 14px;
            padding: 23px;
            box-shadow: 0 4px 18px rgba(40, 70, 48, .04);
            margin-bottom: 22px;
        }

        .search-box {
            display: flex;
            gap: 10px;
            margin-bottom: 22px;
        }

        .search-box input {
            max-width: 350px;
            border: 1px solid #dce5dd;
            border-radius: 8px;
            padding: 10px 13px;
            font-size: 13px;
        }

        .btn-search {
            background: var(--green);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 9px 17px;
            font-size: 13px;
        }

        .btn-search:hover {
            background: var(--green-dark);
            color: white;
        }

        .table { font-size: 13px; }

        .table thead th {
            background: #f5f8f4;
            color: #647469;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 14px 12px;
            border-bottom: 1px solid #e8eee8;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 15px 12px;
            vertical-align: middle;
            border-color: #edf1ed;
        }

        .order-code {
            color: var(--green);
            font-weight: 700;
        }

        .customer-name { font-weight: 600; }

        .customer-email {
            color: var(--muted);
            font-size: 11px;
            margin-top: 3px;
        }

        .status-badge {
            display: inline-block;
            background: #fff2d9;
            color: #9a6817;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .payment-badge {
            display: inline-block;
            background: #e8f1e9;
            color: #356246;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .btn-confirm {
            background: var(--green);
            color: white;
            border: none;
            border-radius: 7px;
            padding: 8px 12px;
            text-decoration: none;
            font-size: 12px;
            white-space: nowrap;
        }

        .btn-confirm:hover {
            background: var(--green-dark);
            color: white;
        }

        .empty-state {
            text-align: center;
            padding: 55px 15px;
            color: var(--muted);
        }

        .empty-state i {
            font-size: 42px;
            color: #a7b9a9;
            display: block;
            margin-bottom: 12px;
        }

        .pagination { margin-top: 20px; }

        .confirmation-title {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .confirmation-description {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 20px;
        }

        .order-info {
            background: #f5f8f4;
            border: 1px solid #e5ece5;
            border-radius: 10px;
            padding: 17px;
            margin-bottom: 22px;
        }

        .info-label {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
        }

        .code-input {
            border: 1px solid #dce5dd;
            border-radius: 9px;
            padding: 12px 14px;
            font-size: 15px;
            letter-spacing: 2px;
            font-weight: 600;
        }

        .code-input:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(49, 91, 69, .10);
        }

        .btn-submit {
            background: var(--green);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 11px 18px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-submit:hover {
            background: var(--green-dark);
            color: white;
        }

        .btn-cancel {
            background: #edf1ed;
            color: #526258;
            border: none;
            border-radius: 8px;
            padding: 11px 18px;
            font-size: 13px;
            text-decoration: none;
        }

        .btn-cancel:hover {
            background: #e0e8e0;
            color: var(--text);
        }

        @media(max-width: 900px) {
            .sidebar {
                width: 75px;
                padding: 25px 10px;
            }

            .brand {
                font-size: 15px;
                padding: 0;
                text-align: center;
            }

            .brand-sub,
            .nav-label,
            .sidebar a span,
            .logout span {
                display: none;
            }

            .sidebar a {
                justify-content: center;
                padding: 13px 5px;
            }

            .sidebar a i { font-size: 20px; }

            .main {
                margin-left: 75px;
                padding: 25px 18px;
            }
        }

        @media(max-width: 576px) {
            .main { padding: 20px 12px; }

            .topbar h2 { font-size: 21px; }

            .profile span { display: none; }

            .content-card { padding: 14px; }

            .search-box input { max-width: 100%; }

            .search-box { flex-wrap: wrap; }
        }
    </style>
    <link href="{{ asset('css/staff-sidebar.css') }}" rel="stylesheet">
</head>
<body>

@include('staff.partials.sidebar')

<main class="main">

    <div class="topbar">
        <h2>Konfirmasi Pengambilan</h2>

        <div class="profile">
            <div class="profile-icon">
                <i class="bi bi-person"></i>
            </div>
            <span>{{ auth()->user()->nama }}</span>
        </div>
    </div>

    <div class="page-heading">
        <h3>Daftar Pesanan Siap Diambil</h3>
        <p>Periksa pesanan pelanggan dan konfirmasi pengambilan menggunakan kode pengambilan.</p>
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
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- FORM KONFIRMASI PESANAN TERPILIH --}}
    @if($pesananDipilih)
        <div class="content-card">

            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-qr-code-scan fs-4" style="color: var(--green);"></i>
                <h4 class="confirmation-title mb-0">Verifikasi Pengambilan Pesanan</h4>
            </div>

            <p class="confirmation-description">
                Periksa informasi pesanan, kemudian masukkan kode pengambilan yang diberikan pelanggan.
            </p>

            <div class="order-info">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="info-label">Kode Pesanan</div>
                        <div class="info-value">
                            {{ $pesananDipilih->kode_pesanan }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-label">Nama Pelanggan</div>
                        <div class="info-value">
                            {{ $pesananDipilih->user?->nama ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-label">Total Pembayaran</div>
                        <div class="info-value">
                            Rp{{ number_format($pesananDipilih->total_harga, 0, ',', '.') }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-label">Metode Pembayaran</div>
                        <div class="info-value">
                            @if($pesananDipilih->pembayaran?->metode_pembayaran === 'cod')
                                COD
                            @else
                                Transfer Bank
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-label">Status Pesanan</div>
                        <div class="info-value">Siap Diambil</div>
                    </div>

                    <div class="col-md-6">
                        <div class="info-label">Status Pengambilan</div>
                        <div class="info-value">
                            {{ $pesananDipilih->pengambilan?->status_pengambilan ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>

            <form action="{{ route('staff.pengambilan.konfirmasi') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="kode_pengambilan" class="form-label fw-semibold">
                        Kode Pengambilan Pelanggan
                    </label>

                    <input
                        type="text"
                        name="kode_pengambilan"
                        id="kode_pengambilan"
                        class="form-control code-input @error('kode_pengambilan') is-invalid @enderror"
                        placeholder="Masukkan kode dari pelanggan"
                        value="{{ old('kode_pengambilan') }}"
                        autocomplete="off"
                        required
                    >

                    @error('kode_pengambilan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="text-muted d-block mt-2">
                        Pastikan kode yang dimasukkan sesuai dengan kode yang diberikan pelanggan.
                    </small>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-check-circle me-1"></i>
                        Verifikasi dan Konfirmasi Pengambilan
                    </button>

                    <a href="{{ route('staff.pengambilan.index') }}" class="btn-cancel">
                        Batal
                    </a>
                </div>
            </form>

        </div>
    @endif

    {{-- DAFTAR PESANAN --}}
    <div class="content-card">

        <form action="{{ route('staff.pengambilan.index') }}" method="GET" class="search-box">
            <input
                type="text"
                name="cari"
                class="form-control"
                placeholder="Cari kode pesanan atau nama pelanggan..."
                value="{{ request('cari') }}"
            >

            <button type="submit" class="btn-search">
                <i class="bi bi-search me-1"></i>
                Cari
            </button>
        </form>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Metode Pembayaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pesanan as $item)
                        <tr>
                            <td>
                                {{ $loop->iteration + ($pesanan->currentPage() - 1) * $pesanan->perPage() }}
                            </td>

                            <td>
                                <span class="order-code">
                                    {{ $item->kode_pesanan }}
                                </span>
                            </td>

                            <td>
                                <div class="customer-name">
                                    {{ $item->user?->nama ?? '-' }}
                                </div>
                                <div class="customer-email">
                                    {{ $item->user?->email ?? '-' }}
                                </div>
                            </td>

                            <td>
                                Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                            </td>

                            <td>
                                @if($item->pembayaran?->metode_pembayaran === 'cod')
                                    <span class="payment-badge">COD</span>
                                @else
                                    <span class="payment-badge">Transfer</span>
                                @endif
                            </td>

                            <td>
                                <span class="status-badge">Siap Diambil</span>
                            </td>

                            <td>
                                <a href="{{ route('staff.pengambilan.index', ['pilih' => $item->id_pesanan, 'cari' => request('cari')]) }}"
                                   class="btn-confirm">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Konfirmasi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="bi bi-bag-check"></i>
                                    <h5>Tidak Ada Pesanan</h5>
                                    <p>Belum ada pesanan yang siap diambil pelanggan.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end">
            {{ $pesanan->links() }}
        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
