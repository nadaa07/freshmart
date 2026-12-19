
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja | FreshMart</title>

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
            font-family: inherit;
            transition: 0.25s;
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
        }

        /* MAIN CONTENT */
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

        /* CART LAYOUT */
        .cart-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 320px;
            gap: 24px;
            align-items: start;
        }

        .cart-box,
        .summary-box {
            background: white;
            border-radius: 17px;
            padding: 25px;
            border: 1px solid #edf0e9;
        }

        .cart-box h2,
        .summary-box h2 {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            margin-bottom: 22px;
        }

        .cart-item {
            display: grid;
            grid-template-columns: 95px minmax(0, 1fr);
            gap: 18px;
            padding: 20px 0;
            border-top: 1px solid #eff1ec;
        }

        .product-image {
            width: 95px;
            height: 95px;
            object-fit: cover;
            border-radius: 12px;
            background: #f1f4ed;
        }

        .product-name {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .product-price {
            color: #78916e;
            font-size: 13px;
            margin-bottom: 14px;
        }

        .item-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .quantity-form {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .quantity-form input {
            width: 65px;
            padding: 8px;
            border: 1px solid #dfe6d9;
            border-radius: 7px;
            outline: none;
            font-family: inherit;
        }

        .small-btn {
            border: 0;
            border-radius: 7px;
            padding: 9px 12px;
            cursor: pointer;
            font-family: inherit;
            font-size: 12px;
            font-weight: 700;
        }

        .update-btn {
            background: #eaf1e5;
            color: #315b40;
        }

        .delete-btn {
            background: #fff0ed;
            color: #bb5144;
        }

        .subtotal {
            font-size: 14px;
            font-weight: 700;
            color: #315b40;
        }

        /* SUMMARY */
        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 13px 0;
            color: #829087;
            font-size: 13px;
            border-bottom: 1px solid #eff1ec;
        }

        .summary-row.total {
            color: #1c432d;
            font-weight: 700;
            font-size: 17px;
            border: 0;
            margin-top: 5px;
        }

        .checkout-btn,
        .continue-btn {
            display: block;
            width: 100%;
            text-align: center;
            padding: 13px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            margin-top: 14px;
            transition: 0.2s;
        }

        .checkout-btn {
            background: #244d34;
            color: white;
        }

        .checkout-btn:hover {
            background: #173f2b;
        }

        .continue-btn {
            background: #edf3e9;
            color: #315b40;
        }

        .continue-btn:hover {
            background: #dfeada;
        }

        /* EMPTY CART */
        .empty {
            text-align: center;
            padding: 45px 15px;
            color: #849087;
        }

        .empty i {
            display: block;
            font-size: 48px;
            color: #a9bca1;
            margin-bottom: 15px;
        }

        .empty h3 {
            color: #315b40;
            margin-bottom: 8px;
        }

        .alert {
            background: #eaf5e8;
            color: #315b40;
            border-radius: 9px;
            padding: 12px 15px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .alert-error {
            background: #fff0ed;
            color: #9b3028;
            border: 1px solid #f3d4d0;
        }

        /* RESPONSIVE */
        @media(max-width: 1050px) {
            .cart-layout {
                grid-template-columns: 1fr;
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

            .cart-box,
            .summary-box {
                padding: 18px;
            }

            .cart-item {
                grid-template-columns: 75px minmax(0, 1fr);
                gap: 12px;
            }

            .product-image {
                width: 75px;
                height: 75px;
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
            <p>FreshMart / Keranjang</p>

            <div class="user">
                <i class="bi bi-person-circle"></i>
                {{ auth()->user()->nama ?? auth()->user()->name }}
            </div>
        </div>

        <div class="heading">
            <small>Shopping Cart</small>
            <h1>Keranjang Belanja</h1>
            <p>Periksa kembali produk pilihanmu sebelum melanjutkan belanja.</p>
        </div>

        @if (session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
    <div class="alert alert-error" role="alert">
        <i class="bi bi-exclamation-circle"></i>
        {{ $errors->first() }}
    </div>
@endif

        @if ($keranjang && $keranjang->detailKeranjang->count() > 0)

            @php
                $total = $keranjang->detailKeranjang->sum('subtotal');
            @endphp

            <div class="cart-layout">

                <section class="cart-box">
                    <h2>Produk Pilihanmu</h2>

                    @foreach ($keranjang->detailKeranjang as $item)

                        <div class="cart-item">

                            <img
                                src="{{ $item->produk->gambar ? asset('storage/' . $item->produk->gambar) : 'https://placehold.co/200x200?text=Produk' }}"
                                alt="{{ $item->produk->nama_produk }}"
                                class="product-image">

                            <div>

                                <div class="product-name">
                                    {{ $item->produk->nama_produk }}
                                </div>

                                <div class="product-price">
                                    Rp{{ number_format($item->produk->harga, 0, ',', '.') }}
                                    / {{ $item->produk->satuan }}
                                </div>

                                <div class="item-bottom">

                                    <form
                                        action="{{ route('keranjang.update', $item->id_detail_keranjang) }}"
                                        method="POST"
                                        class="quantity-form">

                                        @csrf
                                        @method('PUT')

                                        <input
                                            type="number"
                                            name="jumlah"
                                            value="{{ $item->jumlah }}"
                                            min="1"
                                            required>

                                        <button type="submit" class="small-btn update-btn">
                                            <i class="bi bi-arrow-repeat"></i>
                                            Ubah
                                        </button>

                                    </form>

                                    <span class="subtotal">
                                        Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                                    </span>

                                    <form
                                        action="{{ route('keranjang.hapus', $item->id_detail_keranjang) }}"
                                        method="POST"
                                        onsubmit="return confirm('Hapus produk ini dari keranjang?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="small-btn delete-btn">
                                            <i class="bi bi-trash"></i>
                                            Hapus
                                        </button>

                                    </form>

                                </div>
                            </div>

                        </div>

                    @endforeach

                </section>

                <aside class="summary-box">

                    <h2>Ringkasan Belanja</h2>

                    <div class="summary-row">
                        <span>Total produk</span>
                        <strong>
                            {{ $keranjang->detailKeranjang->sum('jumlah') }} item
                        </strong>
                    </div>

                    <div class="summary-row total">
                        <span>Total Belanja</span>

                        <span>
                            Rp{{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>

                    <a href="{{ route('pelanggan.belanja') }}" class="continue-btn">
                        <i class="bi bi-arrow-left"></i>
                        Lanjut Belanja
                    </a>

                    <a href="{{ route('checkout.index') }}" class="checkout-btn">
    Lanjut ke Checkout
    <i class="bi bi-arrow-right"></i>
</a>

                </aside>

            </div>

        @else

            <div class="cart-box empty">

                <i class="bi bi-cart-x"></i>

                <h3>Keranjangmu masih kosong</h3>

                <p>Yuk, temukan produk segar favoritmu di FreshMart.</p>

                <a
                    href="{{ route('pelanggan.belanja') }}"
                    class="continue-btn"
                    style="max-width:220px; margin:22px auto 0;">

                    Mulai Belanja

                </a>

            </div>

        @endif

    </main>

</div>
</body>
</html>
