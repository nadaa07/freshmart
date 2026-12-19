
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - FreshMart</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --green: #174b38;
            --green-dark: #103728;
            --green-light: #e8f0e9;
            --cream: #faf9f4;
            --sage: #829b83;
            --text: #27372d;
            --muted: #7d897f;
            --border: #e8e9e1;
            --white: #fff;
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

        .navbar {
            background: var(--green);
            color: white;
            padding: 18px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .container {
            max-width: 1100px;
            width: 90%;
            margin: 40px auto 70px;
        }

        .back-link {
            display: inline-flex;
            gap: 8px;
            align-items: center;
            color: var(--green);
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .page-heading {
            margin-bottom: 30px;
        }

        .page-heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            color: var(--green);
            margin-bottom: 8px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 14px;
        }

        .grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 22px;
            align-items: start;
        }

        .card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 17px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .card-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--green);
            margin-bottom: 20px;
        }

        .order-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .info-label {
            font-size: 11px;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .info-value {
            font-size: 13px;
            font-weight: 700;
            word-break: break-word;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            background: #fff2d8;
            color: #93620d;
        }

        .product {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid var(--border);
        }

        .product:last-child {
            border-bottom: none;
        }

        .product-name {
            font-size: 13px;
            font-weight: 700;
        }

        .product-detail {
            font-size: 11px;
            color: var(--muted);
            margin-top: 5px;
        }

        .product-price {
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 17px;
            padding-top: 17px;
            border-top: 1px solid var(--border);
            font-weight: 800;
        }

        .total-price {
            font-size: 21px;
            color: var(--green);
        }

        .payment-box {
            background: var(--green-light);
            border: 1px solid #d4e3d5;
            padding: 18px;
            border-radius: 13px;
            margin-top: 15px;
        }

        .payment-box h3 {
            font-size: 14px;
            color: var(--green);
            margin-bottom: 10px;
        }

        .account-number {
            font-size: 23px;
            font-weight: 800;
            letter-spacing: 1px;
            color: var(--green-dark);
            margin: 8px 0;
            word-break: break-word;
        }

        .muted {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.7;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 10px;
            font-size: 12px;
            margin-bottom: 18px;
            line-height: 1.7;
        }

        .alert-success {
            background: #e7f5e9;
            color: #24633b;
        }

        .alert-error {
            background: #fde9e7;
            color: #a43b32;
        }

        .upload-area {
            border: 1.5px dashed #a9bca9;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            background: #fbfcf9;
            margin: 15px 0;
        }

        .upload-area i {
            font-size: 30px;
            color: var(--sage);
        }

        .upload-area input {
            display: block;
            width: 100%;
            margin-top: 14px;
            font-size: 12px;
        }

        .btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            width: 100%;
            padding: 13px 18px;
            background: var(--green);
            color: white;
            border: none;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }

        .btn:hover {
            background: var(--green-dark);
        }

        .pickup-code {
            background: #f5f4ed;
            border: 1px dashed #aebba8;
            padding: 17px;
            border-radius: 12px;
            text-align: center;
            margin-top: 15px;
        }

        .pickup-code strong {
            display: block;
            color: var(--green);
            font-size: 25px;
            letter-spacing: 3px;
            margin: 8px 0;
        }

        .preview-image {
            display: block;
            max-width: 100%;
            max-height: 220px;
            border-radius: 10px;
            margin-top: 10px;
            object-fit: contain;
        }

        .footer {
            text-align: center;
            padding: 25px;
            color: var(--muted);
            font-size: 11px;
        }

        @media (max-width: 760px) {
            .grid {
                grid-template-columns: 1fr;
            }

            .page-heading h1 {
                font-size: 28px;
            }

            .container {
                margin-top: 25px;
            }

            .card {
                padding: 19px;
            }
        }

        @media (max-width: 420px) {
            .order-info {
                grid-template-columns: 1fr;
            }

            .navbar {
                padding: 16px 5%;
            }
        }
    </style>
    <link href="{{ asset('css/pelanggan-sidebar.css') }}" rel="stylesheet">
</head>

<body>

@include('pelanggan.partials.sidebar')

<div class="container">

    <a href="{{ route('pesanan.index') }}" class="back-link">
        <i class="bi bi-arrow-left"></i> Kembali ke Pesanan Saya
    </a>

    <div class="page-heading">
        <h1>Detail Pesanan</h1>
        <p>Periksa informasi pesanan dan selesaikan pembayaran kamu.</p>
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

    @php
        $pembayaran = $pesanan->pembayaran;
        $pengambilan = $pesanan->pengambilan;

        $kanal = $pembayaran->kanal_pembayaran ?? null;

        $accounts = [
            'bca' => ['nama' => 'BCA', 'nomor' => '1234567890'],
            'bri' => ['nama' => 'BRI', 'nomor' => '0987654321'],
            'mandiri' => ['nama' => 'Mandiri', 'nomor' => '1122334455'],
            'bni' => ['nama' => 'BNI', 'nomor' => '5566778899'],
            'dana' => ['nama' => 'DANA', 'nomor' => '081234567890'],
            'gopay' => ['nama' => 'GoPay', 'nomor' => '081234567891'],
            'ovo' => ['nama' => 'OVO', 'nomor' => '081234567892'],
            'shopeepay' => ['nama' => 'ShopeePay', 'nomor' => '081234567893'],
        ];

        $statusPesanan = [
            'menunggu_pembayaran' => 'Menunggu Pembayaran',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'diproses' => 'Sedang Diproses',
            'siap_diambil' => 'Siap Diambil',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];

        $statusPembayaran = [
            'menunggu' => 'Menunggu Pembayaran',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'berhasil' => 'Pembayaran Berhasil',
            'ditolak' => 'Pembayaran Ditolak',
            'gagal' => 'Pembayaran Gagal',
        ];
    @endphp

    <div class="grid">

        <div>

            <!-- INFORMASI PESANAN -->
            <div class="card">

                <h2 class="card-title">
                    <i class="bi bi-receipt"></i> Informasi Pesanan
                </h2>

                <div class="order-info">

                    <div>
                        <div class="info-label">Kode Pesanan</div>
                        <div class="info-value">
                            {{ $pesanan->kode_pesanan }}
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Tanggal Pesanan</div>
                        <div class="info-value">
                            {{ $pesanan->created_at->format('d M Y, H:i') }}
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Status Pesanan</div>
                        <span class="status">
                            {{ $statusPesanan[$pesanan->status_pesanan] ?? $pesanan->status_pesanan }}
                        </span>
                    </div>

                    <div>
                        <div class="info-label">Status Pembayaran</div>
                        <span class="status">
                            {{ $statusPembayaran[$pembayaran->status_pembayaran ?? 'menunggu'] ?? 'Belum tersedia' }}
                        </span>
                    </div>

                </div>
            </div>

            <!-- PRODUK PESANAN -->
            <div class="card">

                <h2 class="card-title">
                    <i class="bi bi-basket2"></i> Produk yang Dipesan
                </h2>

                @foreach($pesanan->detailPesanan as $detail)

                    <div class="product">

                        <div>
                            <div class="product-name">
                                {{ $detail->produk->nama_produk ?? 'Produk tidak tersedia' }}
                            </div>

                            <div class="product-detail">
                                {{ $detail->jumlah }} × Rp{{ number_format($detail->harga_satuan, 0, ',', '.') }}
                            </div>
                        </div>

                        <div class="product-price">
                            Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                        </div>

                    </div>

                @endforeach

                <div class="total-row">
                    <span>Total Pembayaran</span>

                    <span class="total-price">
                        Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                    </span>
                </div>

            </div>

        </div>

        <div>

            <!-- INFORMASI PEMBAYARAN -->
            <div class="card">

                <h2 class="card-title">
                    <i class="bi bi-credit-card"></i> Informasi Pembayaran
                </h2>

                @if($pembayaran && $pembayaran->metode_pembayaran === 'transfer_bank')

                    <p class="muted">Metode pembayaran</p>

                    <p style="font-weight:800;margin:5px 0 15px;">
                        Transfer Bank / E-Wallet
                    </p>

                    @if(isset($accounts[$kanal]))

                        <div class="payment-box">

                            <h3>
                                {{ $accounts[$kanal]['nama'] }} — FreshMart Demo
                            </h3>

                            <p class="muted">
                                Nomor rekening / akun tujuan
                            </p>

                            <div class="account-number">
                                {{ $accounts[$kanal]['nomor'] }}
                            </div>

                            <p class="muted">
                                Atas nama: FreshMart Demo
                            </p>

                            <hr style="border:0;border-top:1px solid #d4e3d5;margin:14px 0;">

                            <p class="muted">
                                Jumlah yang harus dibayar
                            </p>

                            <strong style="font-size:20px;color:var(--green);">
                                Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                            </strong>

                        </div>

                        <p class="muted" style="margin-top:12px;">
                            Nomor rekening dan akun di atas hanya untuk demonstrasi aplikasi.
                            Jangan melakukan transfer uang sungguhan.
                        </p>

                    @else

                        <div class="alert alert-error">
                            Kanal pembayaran belum tersedia. Hubungi Admin FreshMart.
                        </div>

                    @endif

                    <!-- STATUS PEMBAYARAN DITOLAK -->
                    @if($pembayaran->status_pembayaran === 'ditolak')

                        <div class="alert alert-error" style="margin-top:18px;">

                            <strong>
                                <i class="bi bi-exclamation-circle"></i>
                                Pembayaran Ditolak
                            </strong>

                            <p style="margin-top:8px;">
                                {{ $pembayaran->catatan ?: 'Bukti pembayaran belum dapat diverifikasi. Silakan unggah ulang bukti pembayaran yang benar.' }}
                            </p>

                        </div>

                    @endif

                    <!-- FORM UPLOAD BUKTI -->
                    @if(in_array($pembayaran->status_pembayaran, ['menunggu', 'ditolak']))

                        <hr style="border:0;border-top:1px solid var(--border);margin:22px 0;">

                        <h3 style="font-size:14px;margin-bottom:8px;color:var(--green);">
                            Unggah Bukti Pembayaran
                        </h3>

                        <p class="muted">
                            Setelah melakukan transfer, unggah bukti pembayaran agar Admin dapat memverifikasinya.
                        </p>

                        <!-- BUKTI PEMBAYARAN SEBELUMNYA -->
                        @if($pembayaran->bukti_pembayaran)

                            <div style="margin-top:15px;">

                                <p class="muted" style="margin-bottom:8px;">
                                    Bukti pembayaran yang sudah diunggah:
                                </p>

                                <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}"
                                   target="_blank">

                                    <img
                                        src="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}"
                                        alt="Bukti Pembayaran"
                                        class="preview-image"
                                    >

                                </a>

                            </div>

                        @endif

                        <form
                            action="{{ route('pembayaran.upload', $pesanan->id_pesanan) }}"
                            method="POST"
                            enctype="multipart/form-data"
                        >

                            @csrf

                            <div class="upload-area">

                                <i class="bi bi-cloud-arrow-up"></i>

                                <p style="font-size:12px;font-weight:700;margin-top:8px;">
                                    Pilih foto bukti transfer
                                </p>

                                <input
                                    type="file"
                                    name="bukti_pembayaran"
                                    accept=".jpg,.jpeg,.png"
                                    required
                                >

                                <p class="muted" style="margin-top:10px;">
                                    Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                                </p>

                            </div>

                            @error('bukti_pembayaran')

                                <div class="alert alert-error">
                                    {{ $message }}
                                </div>

                            @enderror

                            <button type="submit" class="btn">

                                <i class="bi bi-send"></i>

                                {{ $pembayaran->status_pembayaran === 'ditolak'
                                    ? 'Kirim Ulang Bukti Pembayaran'
                                    : 'Kirim Bukti Pembayaran' }}

                            </button>

                        </form>

                    @elseif($pembayaran->status_pembayaran === 'menunggu_verifikasi')

                        <div class="alert alert-success" style="margin-top:18px;">

                            <i class="bi bi-hourglass-split"></i>

                            Bukti pembayaran sudah dikirim.
                            Silakan tunggu verifikasi Admin.

                        </div>

                        @if($pembayaran->bukti_pembayaran)

                            <p class="muted">
                                Bukti pembayaran yang sedang diperiksa:
                            </p>

                            <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}"
                               target="_blank">

                                <img
                                    src="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}"
                                    alt="Bukti Pembayaran"
                                    class="preview-image"
                                >

                            </a>

                        @endif

                    @elseif($pembayaran->status_pembayaran === 'berhasil')

                        <div class="alert alert-success" style="margin-top:18px;">

                            <i class="bi bi-check-circle"></i>

                            Pembayaran telah diverifikasi.
                            Pesanan akan diproses.

                        </div>

                    @elseif($pembayaran->status_pembayaran === 'gagal')

                        <div class="alert alert-error" style="margin-top:18px;">

                            <i class="bi bi-x-circle"></i>

                            Pembayaran gagal. Silakan hubungi Admin FreshMart.

                        </div>

                    @endif

                @elseif($pembayaran && $pembayaran->metode_pembayaran === 'cod')

                    <div class="payment-box">

                        <h3>
                            <i class="bi bi-shop"></i>
                            Bayar di Toko (COD)
                        </h3>

                        <p class="muted">
                            Kamu memilih pembayaran langsung saat mengambil pesanan di FreshMart.
                        </p>

                        <strong style="font-size:20px;color:var(--green);display:block;margin-top:12px;">
                            Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                        </strong>

                    </div>

                    <p class="muted" style="margin-top:12px;">
                        Tidak perlu mengunggah bukti transfer.
                        Pembayaran akan dicatat oleh petugas saat pengambilan.
                    </p>

                @else

                    <p class="muted">
                        Informasi pembayaran belum tersedia.
                    </p>

                @endif

            </div>

            <!-- INFORMASI PENGAMBILAN -->
            <div class="card">

                <h2 class="card-title">
                    <i class="bi bi-box-seam"></i> Pengambilan Pesanan
                </h2>

                @if($pengambilan)

                    <p class="muted">
                        Status pengambilan
                    </p>

                    <p style="font-size:13px;font-weight:700;margin:6px 0;">

                        {{ $pengambilan->status_pengambilan === 'sudah_diambil'
                            ? 'Sudah Diambil'
                            : 'Belum Diambil' }}

                    </p>

                    @if($pesanan->status_pesanan === 'siap_diambil' || $pesanan->status_pesanan === 'selesai')

                        <div class="pickup-code">

                            <span class="muted">
                                Kode Pengambilan Kamu
                            </span>

                            <strong>
                                {{ $pengambilan->kode_pengambilan }}
                            </strong>

                            <span class="muted">
                                Tunjukkan kode ini kepada petugas saat mengambil pesanan.
                            </span>

                        </div>

                    @else

                        <p class="muted" style="margin-top:12px;">
                            Kode pengambilan akan dapat digunakan setelah pesanan siap diambil.
                        </p>

                    @endif

                @else

                    <p class="muted">
                        Informasi pengambilan belum tersedia.
                    </p>

                @endif

            </div>

        </div>

    </div>

</div>

<footer class="footer">
    © {{ date('Y') }} FreshMart. Fresh Choices, Better Living.
</footer>

</body>
</html>
