
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | FreshMart</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f7f8f3;
            color: #263b2d;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 250px;
            height: 100dvh;
            background: #173f2b;
            color: white;
            padding: 30px 20px;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            scrollbar-width: thin;
            z-index: 10;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
            margin: 0 10px 40px;
        }

        .brand span {
            color: #b5ce9b;
        }

        .menu-title {
            color: #a8bea9;
            font-size: 11px;
            letter-spacing: 1.5px;
            margin: 25px 12px 12px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #dce8dd;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 10px;
            margin-bottom: 7px;
            font-size: 14px;
            transition: .25s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #315b40;
            color: white;
        }

        .nav-link i {
            font-size: 18px;
            min-width: 20px;
        }

        .logout-form {
            margin-top: 0;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px solid rgba(255,255,255,.13);
        }

        .logout-button {
            width: 100%;
            border: 0;
            background: transparent;
            cursor: pointer;
            text-align: left;
            font-family: inherit;
        }

        /* MAIN */
        .main {
            margin-left: 250px;
            width: calc(100% - 250px);
            padding: 35px 45px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            gap: 15px;
        }

        .topbar p {
            color: #849287;
            font-size: 13px;
        }

        .user {
            background: white;
            padding: 10px 16px;
            border-radius: 30px;
            font-size: 13px;
            box-shadow: 0 3px 15px #173f2b0c;
        }

        .heading {
            margin-bottom: 28px;
        }

        .heading small {
            color: #78916e;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-size: 11px;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            margin: 9px 0;
            color: #1c432d;
        }

        .heading p {
            color: #829087;
            font-size: 14px;
        }

        /* PROGRESS */
        .checkout-progress {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            border: 1px solid #edf0e9;
            padding: 18px 22px;
            border-radius: 14px;
            margin-bottom: 25px;
        }

        .progress-step {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #315b40;
            font-size: 12px;
            font-weight: 700;
        }

        .step-number {
            width: 29px;
            height: 29px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #315b40;
            color: white;
        }

        .progress-line {
            height: 1px;
            flex: 1;
            background: #dfe7d9;
            max-width: 70px;
        }

        .progress-step.muted {
            color: #9ba69b;
        }

        .progress-step.muted .step-number {
            background: #edf1e9;
            color: #849287;
        }

        /* ALERT */
        .alert {
            padding: 13px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .alert-success {
            background: #eaf5e8;
            color: #315b40;
        }

        .alert-error {
            background: #fff0ed;
            color: #ad493d;
        }

        /* CHECKOUT GRID */
        .checkout-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 340px;
            gap: 24px;
            align-items: start;
        }

        .checkout-main {
            min-width: 0;
        }

        .checkout-card,
        .summary-box {
            background: white;
            border-radius: 17px;
            padding: 25px;
            border: 1px solid #edf0e9;
            margin-bottom: 20px;
        }

        .card-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        .heading-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            background: #edf3e9;
            color: #315b40;
            border-radius: 11px;
            font-size: 19px;
        }

        .card-heading h2,
        .summary-box h2 {
            font-family: 'Playfair Display', serif;
            color: #1c432d;
            font-size: 20px;
        }

        .card-heading p {
            color: #8b978c;
            font-size: 12px;
            margin-top: 4px;
        }

        /* PRODUCT */
        .product-item {
            display: grid;
            grid-template-columns: 76px minmax(0, 1fr) auto;
            align-items: center;
            gap: 15px;
            padding: 17px 0;
            border-top: 1px solid #eff1ec;
        }

        .product-image {
            width: 76px;
            height: 76px;
            object-fit: cover;
            border-radius: 11px;
            background: #f1f4ed;
        }

        .product-info h3 {
            color: #31503a;
            font-size: 14px;
            margin-bottom: 7px;
        }

        .product-info p {
            color: #879489;
            font-size: 12px;
            line-height: 1.6;
        }

        .product-subtotal {
            color: #315b40;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* PAYMENT */
        .payment-option {
            display: flex;
            align-items: center;
            gap: 14px;
            border: 1px solid #e5eadf;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 12px;
            cursor: pointer;
            transition: .2s;
        }

        .payment-option:hover {
            border-color: #9bb28d;
            background: #fafcf8;
        }

        .payment-option:has(input:checked) {
            border-color: #47744f;
            background: #f2f7ef;
        }

        .payment-option input {
            width: 17px;
            height: 17px;
            accent-color: #315b40;
            flex-shrink: 0;
        }

        .payment-icon {
            width: 43px;
            height: 43px;
            border-radius: 10px;
            background: #edf3e9;
            color: #315b40;
            display: grid;
            place-items: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .payment-info {
            flex: 1;
        }

        .payment-info strong {
            display: block;
            color: #31503a;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .payment-info small {
            display: block;
            color: #89958b;
            font-size: 11px;
            line-height: 1.5;
        }

        .payment-check {
            color: #47744f;
            font-size: 18px;
        }

        /* TAMBAHAN: PILIHAN BANK DAN E-WALLET */
        .payment-channel {
            margin-top: 20px;
            padding: 20px;
            border: 1px solid #e5eadf;
            border-radius: 13px;
            background: #fafcf8;
        }

        .payment-channel label {
            display: block;
            color: #435747;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .payment-channel select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dfe6d9;
            border-radius: 10px;
            background: white;
            color: #344b39;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            cursor: pointer;
        }

        .payment-channel select:focus {
            border-color: #78916e;
            box-shadow: 0 0 0 3px #78916e18;
        }

        .account-info {
            margin-top: 15px;
            padding: 17px;
            border-radius: 11px;
            background: #edf3e9;
            border: 1px solid #dce8d5;
        }

        .account-info small {
            display: block;
            color: #78877b;
            font-size: 11px;
            margin-bottom: 6px;
        }

        .account-info strong {
            display: block;
            color: #1c432d;
            font-size: 20px;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .account-info .account-name {
            font-size: 12px;
            font-weight: 600;
            color: #47744f;
            margin: 0;
            letter-spacing: 0;
        }

        .payment-warning {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            margin-top: 13px;
            color: #8a7650;
            font-size: 11px;
            line-height: 1.6;
        }

        .payment-warning i {
            font-size: 14px;
            margin-top: 1px;
        }

        .hidden {
            display: none !important;
        }

        /* PICKUP */
        .pickup-info {
            display: flex;
            gap: 13px;
            background: #f2f6ee;
            border: 1px solid #e6eddf;
            padding: 17px;
            border-radius: 12px;
        }

        .pickup-info > i {
            color: #47744f;
            font-size: 21px;
            margin-top: 2px;
        }

        .pickup-info strong {
            display: block;
            color: #315b40;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .pickup-info p {
            color: #78877b;
            font-size: 12px;
            line-height: 1.7;
        }

        /* NOTES */
        .form-label {
            display: block;
            color: #435747;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        textarea {
            width: 100%;
            min-height: 110px;
            padding: 13px 14px;
            border: 1px solid #dfe6d9;
            border-radius: 10px;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            color: #344b39;
            resize: vertical;
        }

        textarea:focus {
            border-color: #78916e;
            box-shadow: 0 0 0 3px #78916e18;
        }

        .field-hint {
            color: #9aa49a;
            font-size: 11px;
            margin-top: 7px;
        }

        .error-text {
            color: #bb5144;
            font-size: 12px;
            margin-top: 7px;
        }

        /* SUMMARY */
        .summary-box {
            position: sticky;
            top: 25px;
        }

        .summary-box h2 {
            margin-bottom: 22px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 0;
            color: #829087;
            font-size: 13px;
            border-bottom: 1px solid #eff1ec;
        }

        .summary-row strong {
            color: #405744;
            text-align: right;
        }

        .summary-row.total {
            color: #1c432d;
            font-weight: 700;
            font-size: 15px;
            border: 0;
            margin-top: 7px;
        }

        .summary-row.total strong {
            color: #1c432d;
            font-size: 20px;
        }

        .secure-note {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            padding: 13px;
            border-radius: 9px;
            background: #f5f7f2;
            color: #78877b;
            font-size: 11px;
            line-height: 1.6;
            margin: 17px 0;
        }

        .secure-note i {
            color: #63856a;
            font-size: 15px;
        }

        .checkout-btn {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 9px;
            padding: 15px;
            border: 0;
            border-radius: 10px;
            background: #244d34;
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .checkout-btn:hover {
            background: #173f2b;
        }

        .back-btn {
            display: block;
            text-align: center;
            text-decoration: none;
            color: #63816a;
            font-size: 12px;
            font-weight: 700;
            margin-top: 17px;
        }

        .back-btn:hover {
            color: #173f2b;
        }

        /* RESPONSIVE */
        @media(max-width: 1100px) {
            .checkout-layout {
                grid-template-columns: minmax(0, 1fr) 300px;
            }

            .main {
                padding: 30px 25px;
            }
        }

        @media(max-width: 900px) {
            .checkout-layout {
                grid-template-columns: 1fr;
            }

            .summary-box {
                position: static;
            }
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 75px;
                padding: 25px 10px;
            }

            .brand {
                font-size: 19px;
                margin: 0 0 35px;
                text-align: center;
            }

            .brand span {
                display: none;
            }

            .nav-link {
                justify-content: center;
                padding: 13px 5px;
            }

            .nav-link span,
            .menu-title {
                display: none;
            }

            .main {
                margin-left: 75px;
                width: calc(100% - 75px);
                padding: 25px 15px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }

            h1 {
                font-size: 29px;
            }

            .checkout-card,
            .summary-box {
                padding: 18px;
            }

            .product-item {
                grid-template-columns: 62px minmax(0, 1fr);
                gap: 12px;
            }

            .product-image {
                width: 62px;
                height: 62px;
            }

            .product-subtotal {
                grid-column: 2;
            }

            .checkout-progress {
                gap: 7px;
                padding: 14px 10px;
            }

            .progress-step {
                gap: 5px;
                font-size: 10px;
            }

            .step-number {
                width: 25px;
                height: 25px;
            }
        }
    </style>
    <link href="{{ asset('css/pelanggan-sidebar.css') }}" rel="stylesheet">
</head>

<body>
<div class="layout">

    @include('pelanggan.partials.sidebar')

    <main class="main">

        <div class="topbar">
            <p>FreshMart / Keranjang / Checkout</p>

            <div class="user">
                <i class="bi bi-person-circle"></i>
                {{ auth()->user()->nama ?? auth()->user()->name }}
            </div>
        </div>

        <div class="heading">
            <small>Order Confirmation</small>
            <h1>Checkout Pesanan</h1>
            <p>Pastikan semua produk dan informasi pesananmu sudah benar.</p>
        </div>

        <div class="checkout-progress">
            <div class="progress-step">
                <span class="step-number"><i class="bi bi-check"></i></span>
                <span>Keranjang</span>
            </div>

            <div class="progress-line"></div>

            <div class="progress-step">
                <span class="step-number">2</span>
                <span>Checkout</span>
            </div>

            <div class="progress-line"></div>

            <div class="progress-step muted">
                <span class="step-number">3</span>
                <span>Selesai</span>
            </div>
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

        @if($errors->any())
            <div class="alert alert-error">
                <strong>Periksa kembali data pesanan:</strong>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf

            <div class="checkout-layout">

                <div class="checkout-main">

                    <!-- PRODUK -->
                    <section class="checkout-card">
                        <div class="card-heading">
                            <div class="heading-icon">
                                <i class="bi bi-basket2"></i>
                            </div>
                            <div>
                                <h2>Produk Pesanan</h2>
                                <p>Periksa kembali produk yang akan kamu beli.</p>
                            </div>
                        </div>

                        @foreach($keranjang->detailKeranjang as $detail)
                            <div class="product-item">

                                <img
                                    src="{{ $detail->produk->gambar ? asset('storage/' . $detail->produk->gambar) : 'https://placehold.co/200x200?text=Produk' }}"
                                    alt="{{ $detail->produk->nama_produk }}"
                                    class="product-image">

                                <div class="product-info">
                                    <h3>{{ $detail->produk->nama_produk }}</h3>
                                    <p>
                                        Rp{{ number_format($detail->produk->harga, 0, ',', '.') }}
                                        / {{ $detail->produk->satuan }}
                                        <br>
                                        Jumlah: {{ $detail->jumlah }} {{ $detail->produk->satuan }}
                                    </p>
                                </div>

                                <div class="product-subtotal">
                                    Rp{{ number_format($detail->jumlah * $detail->produk->harga, 0, ',', '.') }}
                                </div>

                            </div>
                        @endforeach
                    </section>

                    <!-- PEMBAYARAN -->
                    <section class="checkout-card">
                        <div class="card-heading">
                            <div class="heading-icon">
                                <i class="bi bi-wallet2"></i>
                            </div>
                            <div>
                                <h2>Metode Pembayaran</h2>
                                <p>Pilih cara pembayaran yang kamu inginkan.</p>
                            </div>
                        </div>

                        <label class="payment-option">
                            <input
                                type="radio"
                                name="metode_pembayaran"
                                value="transfer_bank"
                                {{ old('metode_pembayaran', 'transfer_bank') === 'transfer_bank' ? 'checked' : '' }}
                                required>

                            <span class="payment-icon">
                                <i class="bi bi-bank"></i>
                            </span>

                            <span class="payment-info">
                                <strong>Transfer Bank / E-Wallet</strong>
                                <small>Pilih bank atau e-wallet tujuan. Bukti pembayaran dapat diunggah setelah pesanan dibuat.</small>
                            </span>

                            <i class="bi bi-check-circle-fill payment-check"></i>
                        </label>

                        <!-- PILIHAN BANK DAN E-WALLET -->
                        <div class="payment-channel" id="paymentChannel">

                            <label for="kanal_pembayaran">
                                Pilih Bank atau E-Wallet
                            </label>

                            <select
                                name="kanal_pembayaran"
                                id="kanal_pembayaran"
                                required>

                                <option value="">-- Pilih Metode Pembayaran --</option>

                                <optgroup label="Transfer Bank">
                                    <option value="bca" {{ old('kanal_pembayaran') === 'bca' ? 'selected' : '' }}>BCA</option>
                                    <option value="bri" {{ old('kanal_pembayaran') === 'bri' ? 'selected' : '' }}>BRI</option>
                                    <option value="mandiri" {{ old('kanal_pembayaran') === 'mandiri' ? 'selected' : '' }}>Mandiri</option>
                                    <option value="bni" {{ old('kanal_pembayaran') === 'bni' ? 'selected' : '' }}>BNI</option>
                                </optgroup>

                                <optgroup label="E-Wallet">
                                    <option value="dana" {{ old('kanal_pembayaran') === 'dana' ? 'selected' : '' }}>DANA</option>
                                    <option value="gopay" {{ old('kanal_pembayaran') === 'gopay' ? 'selected' : '' }}>GoPay</option>
                                    <option value="ovo" {{ old('kanal_pembayaran') === 'ovo' ? 'selected' : '' }}>OVO</option>
                                    <option value="shopeepay" {{ old('kanal_pembayaran') === 'shopeepay' ? 'selected' : '' }}>ShopeePay</option>
                                </optgroup>

                            </select>

                            <!-- NOMOR REKENING / TUJUAN -->
                            <div class="account-info hidden" id="accountInfo">

                                <small id="accountLabel">Nomor Rekening</small>

                                <strong id="accountNumber">-</strong>

                                <p class="account-name">
                                    <i class="bi bi-person-check-fill"></i>
                                    Atas Nama: FreshMart Demo
                                </p>

                            </div>

                            <div class="payment-warning">
                                <i class="bi bi-info-circle-fill"></i>
                                <span>
                                    Informasi rekening dan nomor e-wallet ini hanya untuk demonstrasi aplikasi.
                                    Jangan melakukan transfer uang sungguhan.
                                </span>
                            </div>

                        </div>

                        <label class="payment-option">
                            <input
                                type="radio"
                                name="metode_pembayaran"
                                value="cod"
                                {{ old('metode_pembayaran') === 'cod' ? 'checked' : '' }}
                                required>

                            <span class="payment-icon">
                                <i class="bi bi-cash-stack"></i>
                            </span>

                            <span class="payment-info">
                                <strong>Cash on Delivery (COD)</strong>
                                <small>Bayar langsung kepada petugas saat mengambil pesanan di toko.</small>
                            </span>

                            <i class="bi bi-check-circle-fill payment-check"></i>
                        </label>

                        @error('metode_pembayaran')
                            <div class="error-text">{{ $message }}</div>
                        @enderror

                        @error('kanal_pembayaran')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </section>

                    <!-- PENGAMBILAN -->
                    <section class="checkout-card">
                        <div class="card-heading">
                            <div class="heading-icon">
                                <i class="bi bi-shop"></i>
                            </div>
                            <div>
                                <h2>Metode Pengambilan</h2>
                                <p>Pesanan diambil langsung di toko FreshMart.</p>
                            </div>
                        </div>

                        <div class="pickup-info">
                            <i class="bi bi-geo-alt-fill"></i>
                            <div>
                                <strong>Self Pickup — Ambil di Toko</strong>
                                <p>
                                    Tidak ada biaya pengiriman. Setelah pesanan dibuat,
                                    kamu akan memperoleh kode pengambilan untuk ditunjukkan
                                    kepada petugas saat datang ke toko.
                                </p>
                            </div>
                        </div>
                    </section>

                    <!-- CATATAN -->
                    <section class="checkout-card">
                        <div class="card-heading">
                            <div class="heading-icon">
                                <i class="bi bi-chat-left-text"></i>
                            </div>
                            <div>
                                <h2>Catatan Pesanan</h2>
                                <p>Sampaikan permintaan khusus jika diperlukan.</p>
                            </div>
                        </div>

                        <label for="catatan" class="form-label">
                            Catatan tambahan (opsional)
                        </label>

                        <textarea
                            name="catatan"
                            id="catatan"
                            maxlength="1000"
                            placeholder="Contoh: Mohon pilih buah yang masih segar...">{{ old('catatan') }}</textarea>

                        <p class="field-hint">Maksimal 1.000 karakter.</p>

                        @error('catatan')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </section>

                </div>

                <!-- RINGKASAN -->
                <aside class="summary-box">

                    <h2>Ringkasan Belanja</h2>

                    <div class="summary-row">
                        <span>Jumlah jenis produk</span>
                        <strong>{{ $keranjang->detailKeranjang->count() }} produk</strong>
                    </div>

                    <div class="summary-row">
                        <span>Total kuantitas</span>
                        <strong>{{ $keranjang->detailKeranjang->sum('jumlah') }} item</strong>
                    </div>

                    <div class="summary-row">
                        <span>Subtotal produk</span>
                        <strong>
                            Rp{{ number_format($total, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="summary-row">
                        <span>Biaya pengiriman</span>
                        <strong>Rp0</strong>
                    </div>

                    <div class="summary-row total">
                        <span>Total Pembayaran</span>
                        <strong>
                            Rp{{ number_format($total, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="secure-note">
                        <i class="bi bi-shield-check"></i>
                        <span>
                            Pesanan akan disimpan setelah kamu menekan tombol
                            konfirmasi. Pastikan pilihan pembayaran sudah benar.
                        </span>
                    </div>

                    <button type="submit" class="checkout-btn">
                        Konfirmasi Pesanan
                        <i class="bi bi-arrow-right"></i>
                    </button>

                    <a href="{{ route('keranjang.index') }}" class="back-btn">
                        <i class="bi bi-arrow-left"></i>
                        Kembali ke Keranjang
                    </a>

                </aside>

            </div>
        </form>

    </main>
</div>

<!-- JAVASCRIPT PILIHAN PEMBAYARAN -->
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const metodePembayaran = document.querySelectorAll(
            'input[name="metode_pembayaran"]'
        );

        const paymentChannel = document.getElementById('paymentChannel');
        const kanalPembayaran = document.getElementById('kanal_pembayaran');
        const accountInfo = document.getElementById('accountInfo');
        const accountLabel = document.getElementById('accountLabel');
        const accountNumber = document.getElementById('accountNumber');

        const rekening = {
            bca: {
                label: 'Nomor Rekening BCA',
                nomor: '1234567890'
            },
            bri: {
                label: 'Nomor Rekening BRI',
                nomor: '0987654321'
            },
            mandiri: {
                label: 'Nomor Rekening Mandiri',
                nomor: '1122334455'
            },
            bni: {
                label: 'Nomor Rekening BNI',
                nomor: '5566778899'
            },
            dana: {
                label: 'Nomor DANA',
                nomor: '081234567890'
            },
            gopay: {
                label: 'Nomor GoPay',
                nomor: '081234567891'
            },
            ovo: {
                label: 'Nomor OVO',
                nomor: '081234567892'
            },
            shopeepay: {
                label: 'Nomor ShopeePay',
                nomor: '081234567893'
            }
        };

        function updateAccount() {
            const pilihan = kanalPembayaran.value;

            if (rekening[pilihan]) {
                accountLabel.textContent = rekening[pilihan].label;
                accountNumber.textContent = rekening[pilihan].nomor;
                accountInfo.classList.remove('hidden');
            } else {
                accountInfo.classList.add('hidden');
            }
        }

        function updatePaymentMethod() {
            const metodeTerpilih = document.querySelector(
                'input[name="metode_pembayaran"]:checked'
            );

            if (metodeTerpilih && metodeTerpilih.value === 'transfer_bank') {
                paymentChannel.classList.remove('hidden');
                kanalPembayaran.required = true;
            } else {
                paymentChannel.classList.add('hidden');
                kanalPembayaran.required = false;
            }
        }

        metodePembayaran.forEach(function (radio) {
            radio.addEventListener('change', updatePaymentMethod);
        });

        kanalPembayaran.addEventListener('change', updateAccount);

        updatePaymentMethod();
        updateAccount();

    });
</script>

</body>
</html>
