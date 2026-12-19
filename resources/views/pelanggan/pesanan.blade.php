
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya | FreshMart</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f7f8f3;
            color: #263b2d;
        }

        .sidebar {
            width: 250px;
            height: 100dvh;
            position: fixed;
            top: 0;
            left: 0;
            background: #173f2b;
            color: white;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            scrollbar-width: thin;
            z-index: 10;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
            margin: 0 0 8px 10px;
        }

        .brand-sub {
            color: #b9cbbd;
            font-size: 11px;
            letter-spacing: 2px;
            margin: 0 0 40px 10px;
        }

        .menu-label {
            font-size: 10px;
            color: #a8c0ad;
            letter-spacing: 1.5px;
            margin: 0 0 12px 10px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 10px;
            text-decoration: none;
            color: #d9e5dc;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #315b40;
            color: white;
        }

        .nav-link i { font-size: 17px; }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.13);
            padding-top: 12px;
        }

        .main {
            margin-left: 250px;
            padding: 35px 45px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .breadcrumb {
            font-size: 12px;
            color: #89958b;
            margin-bottom: 8px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: #244d34;
        }

        .top-right {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 10px 16px;
            border-radius: 30px;
            font-size: 13px;
            border: 1px solid #edf0e9;
        }

        .top-avatar {
            width: 34px;
            height: 34px;
            background: #e5eee4;
            color: #315b40;
            border-radius: 50%;
            display: grid;
            place-items: center;
        }

        .intro {
            margin-bottom: 25px;
        }

        .intro p {
            color: #849087;
            font-size: 13px;
            margin-top: 6px;
        }

        .alert {
            padding: 14px 17px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success {
            background: #e8f4e9;
            color: #27613a;
        }

        .alert-error {
            background: #fff0ed;
            color: #a33b2c;
        }

        .order-card {
            background: white;
            border: 1px solid #edf0e9;
            border-radius: 16px;
            padding: 22px 24px;
            margin-bottom: 18px;
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
            padding-bottom: 17px;
            border-bottom: 1px solid #edf0e9;
        }

        .order-code {
            font-size: 14px;
            font-weight: 800;
            color: #244d34;
            margin-bottom: 5px;
        }

        .order-date {
            font-size: 11px;
            color: #929b92;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .status-menunggu {
            background: #fff3d9;
            color: #a36a0b;
        }

        .status-proses {
            background: #e8f0ff;
            color: #315b9b;
        }

        .status-selesai {
            background: #e3f4e6;
            color: #28723b;
        }

        .status-batal {
            background: #ffebeb;
            color: #ad3939;
        }

        .product-list {
            padding: 17px 0;
        }

        .product-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 7px 0;
            font-size: 12px;
        }

        .product-name {
            font-weight: 600;
            color: #34483a;
        }

        .product-qty {
            color: #929b92;
            font-size: 11px;
            margin-top: 4px;
        }

        .product-price {
            font-weight: 700;
            white-space: nowrap;
        }

        .order-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding-top: 17px;
            border-top: 1px solid #edf0e9;
        }

        .total-label {
            font-size: 11px;
            color: #929b92;
            margin-bottom: 4px;
        }

        .total-price {
            font-size: 18px;
            font-weight: 800;
            color: #244d34;
        }

        .btn-detail {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #244d34;
            color: white;
            text-decoration: none;
            padding: 11px 17px;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-detail:hover {
            background: #173f2b;
            color: white;
        }

        .empty {
            background: white;
            border: 1px solid #edf0e9;
            border-radius: 16px;
            text-align: center;
            padding: 65px 20px;
        }

        .empty-icon {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: #edf3eb;
            color: #315b40;
            display: grid;
            place-items: center;
            font-size: 30px;
            margin: 0 auto 18px;
        }

        .empty h3 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            margin-bottom: 8px;
        }

        .empty p {
            color: #929b92;
            font-size: 12px;
            margin-bottom: 20px;
        }

        .pagination {
            margin-top: 22px;
        }

        .pagination nav {
            display: flex;
            justify-content: center;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 75px;
                padding: 25px 10px;
            }

            .brand {
                font-size: 0;
                text-align: center;
                margin: 0 0 35px;
            }

            .brand::after {
                content: 'F';
                font-size: 25px;
            }

            .brand-sub, .menu-label, .nav-link span {
                display: none;
            }

            .nav-link {
                justify-content: center;
                padding: 14px 5px;
            }

            .nav-link i { font-size: 20px; }

            .main {
                margin-left: 75px;
                padding: 25px 17px;
            }

            .page-title { font-size: 25px; }

            .topbar { align-items: flex-start; }

            .top-right { font-size: 0; padding: 7px; }

            .order-card { padding: 17px; }

            .order-header { flex-direction: column; }

            .order-footer { align-items: flex-start; }
        }

        @media(max-width: 420px) {
            .order-footer {
                flex-direction: column;
            }

            .btn-detail { width: 100%; justify-content: center; }
        }
    </style>
    <link href="{{ asset('css/pelanggan-sidebar.css') }}" rel="stylesheet">
</head>

<body>

@include('pelanggan.partials.sidebar')

<main class="main">

    <div class="topbar">
        <div>
            <div class="breadcrumb">FreshMart / Pesanan Saya</div>
            <h1 class="page-title">Pesanan Saya</h1>
        </div>

        <div class="top-right">
            <div class="top-avatar">
                <i class="bi bi-person"></i>
            </div>
            {{ Auth::user()->nama }}
        </div>
    </div>

    <div class="intro">
        <h3>Riwayat Belanja</h3>
        <p>Pantau pesanan, pembayaran, dan status pengambilan belanjaan kamu.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            <i class="bi bi-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    @forelse($pesanan as $item)
        <div class="order-card">

            <div class="order-header">
                <div>
                    <div class="order-code">
                        <i class="bi bi-receipt"></i>
                        {{ $item->kode_pesanan }}
                    </div>

                    <div class="order-date">
                        <i class="bi bi-calendar3"></i>
                        {{ $item->created_at->format('d M Y, H:i') }}
                    </div>
                </div>

                @php
                    $status = $item->status_pesanan;

                    $statusClass = match($status) {
                        'selesai' => 'status-selesai',
                        'dibatalkan' => 'status-batal',
                        'diproses', 'siap_diambil' => 'status-proses',
                        default => 'status-menunggu',
                    };

                    $statusLabel = [
                        'menunggu_pembayaran' => 'Menunggu Pembayaran',
                        'menunggu_verifikasi' => 'Menunggu Verifikasi',
                        'diproses' => 'Sedang Diproses',
                        'siap_diambil' => 'Siap Diambil',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                    ][$status] ?? ucfirst(str_replace('_', ' ', $status));
                @endphp

                <span class="status {{ $statusClass }}">
                    {{ $statusLabel }}
                </span>
            </div>

            <div class="product-list">
                @foreach($item->detailPesanan as $detail)
                    <div class="product-item">
                        <div>
                            <div class="product-name">
                                {{ $detail->produk->nama_produk ?? 'Produk tidak tersedia' }}
                            </div>
                            <div class="product-qty">
                                {{ rtrim(rtrim(number_format((float) $detail->jumlah, 2, ',', '.'), '0'), ',') }}
                                ×
                                {{ $detail->produk->satuan ?? '' }}
                                &nbsp; · &nbsp;
                                Rp{{ number_format((float) $detail->harga_satuan, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="product-price">
                            Rp{{ number_format((float) $detail->subtotal, 0, ',', '.') }}
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="order-footer">
                <div>
                    <div class="total-label">Total Pesanan</div>
                    <div class="total-price">
                        Rp{{ number_format((float) $item->total_harga, 0, ',', '.') }}
                    </div>
                </div>

                <a href="{{ route('pesanan.show', $item->id_pesanan) }}" class="btn-detail">
                    Lihat Detail
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

        </div>
    @empty
        <div class="empty">
            <div class="empty-icon">
                <i class="bi bi-receipt"></i>
            </div>

            <h3>Belum Ada Pesanan</h3>
            <p>Kamu belum memiliki riwayat pesanan. Yuk, mulai belanja kebutuhan harianmu!</p>

            <a href="{{ route('pelanggan.belanja') }}" class="btn-detail">
                Mulai Belanja
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    @endforelse

    @if($pesanan->hasPages())
        <div class="pagination">
            {{ $pesanan->links() }}
        </div>
    @endif

</main>

</body>
</html>
