
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan | FreshMart Staff</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --green: #245c43;
            --green-dark: #194631;
            --green-light: #eaf3ed;
            --cream: #f8f9f5;
            --text: #26352d;
            --muted: #78847c;
            --border: #e7ece7;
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
            width: 255px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #fff;
            border-right: 1px solid var(--border);
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
            color: var(--green);
            padding: 0 12px;
            margin-bottom: 8px;
        }

        .brand-subtitle {
            font-size: 11px;
            letter-spacing: 2px;
            color: var(--muted);
            padding: 0 13px;
            margin-bottom: 35px;
        }

        .menu-label {
            font-size: 11px;
            font-weight: 700;
            color: #a0aaa2;
            letter-spacing: 1.5px;
            padding: 0 13px;
            margin: 20px 0 10px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 10px;
            color: #65736a;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 5px;
            transition: .2s;
        }

        .menu-link i {
            font-size: 18px;
        }

        .menu-link:hover,
        .menu-link.active {
            background: var(--green-light);
            color: var(--green);
        }

        .sidebar-bottom {
            margin-top: auto;
        }

        .logout-btn {
            width: 100%;
            border: none;
            background: #fff1ef;
            color: #c45d50;
            padding: 12px 14px;
            border-radius: 10px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
        }

        .main {
            margin-left: 255px;
            padding: 35px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            font-weight: 700;
            margin: 0;
        }

        .welcome {
            color: var(--muted);
            font-size: 13px;
            margin-top: 5px;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 11px;
            background: #fff;
            border: 1px solid var(--border);
            padding: 9px 15px;
            border-radius: 12px;
        }

        .profile-icon {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--green-light);
            color: var(--green);
            display: grid;
            place-items: center;
            font-size: 19px;
        }

        .profile-name {
            font-size: 13px;
            font-weight: 700;
        }

        .profile-role {
            font-size: 11px;
            color: var(--muted);
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--green);
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .content-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 22px;
            box-shadow: 0 4px 15px rgba(30, 60, 40, .025);
        }

        .card-heading {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--green-dark);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .info-label {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 14px;
            font-weight: 700;
            overflow-wrap: anywhere;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            background: #fff2d9;
            color: #a56c12;
        }

        .status-ready {
            background: #e5f4e9;
            color: #267446;
        }

        .product-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid var(--border);
        }

        .product-item:last-child {
            border-bottom: none;
        }

        .product-name {
            font-size: 14px;
            font-weight: 700;
        }

        .product-detail {
            color: var(--muted);
            font-size: 12px;
            margin-top: 5px;
        }

        .product-subtotal {
            font-size: 14px;
            font-weight: 700;
            white-space: nowrap;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid var(--border);
            margin-top: 12px;
            padding-top: 18px;
            font-size: 14px;
        }

        .total-row strong {
            color: var(--green);
            font-size: 19px;
        }

        .pickup-code {
            display: inline-block;
            background: var(--green-light);
            color: var(--green);
            padding: 12px 20px;
            border: 1px dashed #8aaf98;
            border-radius: 10px;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 3px;
        }

        .action-description {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 18px;
        }

        .btn-action {
            padding: 11px 20px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
        }

        .empty-detail {
            color: var(--muted);
            font-size: 13px;
            padding: 15px 0;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 215px;
            }

            .main {
                margin-left: 215px;
                padding: 25px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 15px;
            }

            .brand {
                font-size: 23px;
                margin-bottom: 0;
            }

            .brand-subtitle {
                margin-bottom: 10px;
            }

            .menu-label {
                margin-top: 10px;
            }

            .sidebar-bottom {
                margin-top: 10px;
            }

            .main {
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

            .info-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .content-card {
                padding: 19px;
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
            <h1 class="page-title">Detail Pesanan</h1>
            <div class="welcome">
                Periksa informasi dan persiapkan pesanan pelanggan.
            </div>
        </div>

        <div class="profile">
            <div class="profile-icon">
                <i class="bi bi-person"></i>
            </div>

            <div>
                <div class="profile-name">
                    {{ Auth::user()->nama }}
                </div>
                <div class="profile-role">Staff Gudang</div>
            </div>
        </div>
    </div>

    <a href="{{ route('staff.pesanan.index') }}" class="back-link">
        <i class="bi bi-arrow-left"></i>
        Kembali ke Pesanan Masuk
    </a>

    {{-- PESAN SUKSES DAN ERROR --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- INFORMASI PESANAN --}}
    <div class="content-card">

        <h5 class="card-heading">
            <i class="bi bi-receipt me-2"></i>
            Informasi Pesanan
        </h5>

        <div class="info-grid">

            <div>
                <div class="info-label">Kode Pesanan</div>
                <div class="info-value">
                    {{ $pesanan->kode_pesanan }}
                </div>
            </div>

            <div>
                <div class="info-label">Tanggal Pesanan</div>
                <div class="info-value">
                    {{ $pesanan->created_at?->format('d/m/Y H:i') ?? '-' }}
                </div>
            </div>

            <div>
                <div class="info-label">Status Pesanan</div>
                <div class="info-value">
                    @if($pesanan->status_pesanan === 'siap_diambil')
                        <span class="status-badge status-ready">
                            Siap Diambil
                        </span>
                    @elseif($pesanan->status_pesanan === 'sedang_disiapkan')
                        <span class="status-badge">
                            Sedang Disiapkan
                        </span>
                    @else
                        <span class="status-badge">
                            {{ ucfirst(str_replace('_', ' ', $pesanan->status_pesanan)) }}
                        </span>
                    @endif
                </div>
            </div>

            <div>
                <div class="info-label">Total Pesanan</div>
                <div class="info-value">
                    Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                </div>
            </div>

        </div>
    </div>

    {{-- INFORMASI PELANGGAN --}}
    <div class="content-card">

        <h5 class="card-heading">
            <i class="bi bi-person me-2"></i>
            Informasi Pelanggan
        </h5>

        <div class="info-grid">

            <div>
                <div class="info-label">Nama Pelanggan</div>
                <div class="info-value">
                    {{ $pesanan->user?->nama ?? '-' }}
                </div>
            </div>

            <div>
                <div class="info-label">Email</div>
                <div class="info-value">
                    {{ $pesanan->user?->email ?? '-' }}
                </div>
            </div>

            <div>
                <div class="info-label">Nomor Telepon</div>
                <div class="info-value">
                    {{ $pesanan->user?->no_telepon ?? '-' }}
                </div>
            </div>

            <div>
                <div class="info-label">Catatan Pesanan</div>
                <div class="info-value">
                    {{ $pesanan->catatan ?: 'Tidak ada catatan.' }}
                </div>
            </div>

        </div>
    </div>

    {{-- DETAIL PRODUK --}}
    <div class="content-card">

        <h5 class="card-heading">
            <i class="bi bi-basket me-2"></i>
            Produk yang Harus Disiapkan
        </h5>

        @forelse($pesanan->detailPesanan as $detail)

            <div class="product-item">

                <div>
                    <div class="product-name">
                        {{ $detail->produk?->nama_produk ?? 'Produk tidak ditemukan' }}
                    </div>

                    <div class="product-detail">
                        Jumlah: {{ $detail->jumlah }}
                        × Rp{{ number_format($detail->harga_satuan, 0, ',', '.') }}
                    </div>
                </div>

                <div class="product-subtotal">
                    Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                </div>

            </div>

        @empty

            <div class="empty-detail">
                Belum ada detail produk pada pesanan ini.
            </div>

        @endforelse

        <div class="total-row">
            <span>Total Pembayaran</span>

            <strong>
                Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
            </strong>
        </div>

    </div>

    {{-- INFORMASI PEMBAYARAN --}}
    <div class="content-card">

        <h5 class="card-heading">
            <i class="bi bi-credit-card me-2"></i>
            Informasi Pembayaran
        </h5>

        <div class="info-grid">

            <div>
                <div class="info-label">Metode Pembayaran</div>
                <div class="info-value">
                    {{ ucfirst(str_replace('_', ' ', $pesanan->pembayaran?->metode_pembayaran ?? '-')) }}
                </div>
            </div>

            <div>
                <div class="info-label">Status Pembayaran</div>
                <div class="info-value">
                    {{ ucfirst(str_replace('_', ' ', $pesanan->pembayaran?->status_pembayaran ?? 'Belum tersedia')) }}
                </div>
            </div>

            <div>
                <div class="info-label">Jumlah Pembayaran</div>
                <div class="info-value">
                    Rp{{ number_format($pesanan->pembayaran?->jumlah_bayar ?? $pesanan->total_harga, 0, ',', '.') }}
                </div>
            </div>

        </div>
    </div>

    {{-- KODE PENGAMBILAN --}}
    <div class="content-card">

        <h5 class="card-heading">
            <i class="bi bi-upc-scan me-2"></i>
            Informasi Pengambilan
        </h5>

        <p class="text-muted small mb-3">
            Kode ini digunakan untuk memverifikasi pengambilan pesanan pelanggan.
        </p>

        @if($pesanan->pengambilan?->kode_pengambilan)

            <div class="pickup-code">
                {{ $pesanan->pengambilan->kode_pengambilan }}
            </div>

        @else

            <p class="text-muted small">
                Kode pengambilan belum tersedia.
            </p>

        @endif

    </div>

    {{-- AKSI PERSIAPAN PESANAN --}}
    @if($pesanan->status_pesanan === 'diproses')

        <div class="content-card">

            <h5 class="card-heading">
                <i class="bi bi-box-seam me-2"></i>
                Persiapan Pesanan
            </h5>

            <p class="action-description">
                Pesanan ini sudah diproses oleh Admin.
                Periksa produk sesuai detail pesanan, kemudian mulai proses persiapan.
            </p>

            <form
                action="{{ route('staff.pesanan.mulai-persiapan', $pesanan->id_pesanan) }}"
                method="POST"
                onsubmit="return confirm('Mulai persiapan pesanan ini?')"
            >
                @csrf

                <button type="submit" class="btn btn-warning btn-action">
                    <i class="bi bi-play-circle me-2"></i>
                    Mulai Persiapan
                </button>
            </form>

        </div>

    @elseif($pesanan->status_pesanan === 'sedang_disiapkan')

        <div class="content-card">

            <h5 class="card-heading">
                <i class="bi bi-box-seam me-2"></i>
                Persiapan Pesanan
            </h5>

            <p class="action-description">
                Pastikan semua produk sudah diperiksa dan disiapkan
                sesuai pesanan pelanggan. Jika sudah selesai, ubah status
                pesanan menjadi Siap Diambil.
            </p>

            <form
                action="{{ route('staff.pesanan.siapkan', $pesanan->id_pesanan) }}"
                method="POST"
                onsubmit="return confirm('Apakah semua produk sudah selesai disiapkan?')"
            >
                @csrf

                <button type="submit" class="btn btn-success btn-action">
                    <i class="bi bi-check-circle me-2"></i>
                    Pesanan Siap Diambil
                </button>
            </form>

        </div>

    @elseif($pesanan->status_pesanan === 'siap_diambil')

        <div class="content-card">

            <h5 class="card-heading text-success">
                <i class="bi bi-check-circle me-2"></i>
                Pesanan Siap Diambil
            </h5>

            <p class="action-description mb-0">
                Persiapan pesanan telah selesai.
                Pesanan ini menunggu pelanggan datang untuk melakukan pengambilan.
            </p>

        </div>

    @endif

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
