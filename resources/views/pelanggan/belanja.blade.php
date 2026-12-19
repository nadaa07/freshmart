
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belanja Produk - FreshMart</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --green: #244c38;
            --green-dark: #193a2a;
            --cream: #f8f8f2;
            --white: #fff;
            --muted: #849087;
            --border: #e9ede6;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: #29382e;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 250px;
            height: 100dvh;
            background: var(--green-dark);
            padding: 30px 20px;
            color: white;
            z-index: 100;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            scrollbar-width: thin;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
            margin: 0 0 45px 10px;
        }

        .brand span {
            color: #b9d4a9;
        }

        .menu-label {
            color: #a5b8a9;
            font-size: 11px;
            letter-spacing: 1.5px;
            margin: 0 0 13px 12px;
        }

        .menu-label.settings {
            margin-top: 20px;
        }

        .menu {
            display: flex;
            flex-direction: column;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            margin-bottom: 7px;
            color: #d7e2d8;
            text-decoration: none;
            border-radius: 10px;
            font-size: 14px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: #365d45;
            color: white;
        }

        .menu a i {
            font-size: 18px;
        }

        .logout {
            margin-top: auto;
            padding-top: 14px;
            border-top: 1px solid rgba(255,255,255,.13);
        }

        .logout button {
            width: 100%;
            background: transparent;
            border: 0;
            color: #e0e8df;
            cursor: pointer;
            text-align: left;
            padding: 13px;
            font: inherit;
            font-size: 14px;
        }

        /* MAIN CONTENT */
        .main {
            margin-left: 250px;
            padding: 32px 42px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .breadcrumb {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 7px;
        }

        .topbar h2 {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            color: var(--green-dark);
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            font-weight: 700;
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            background: #e1eadc;
            color: var(--green);
            font-size: 18px;
        }

        /* INTRO */
        .intro {
            background: var(--green);
            color: white;
            border-radius: 18px;
            padding: 28px 32px;
            margin-bottom: 30px;
        }

        .intro h1 {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            margin-bottom: 8px;
        }

        .intro p {
            color: #d6e4d8;
            font-size: 14px;
        }

        /* SEARCH AND FILTER */
        .filter-area {
            display: flex;
            gap: 12px;
            margin-bottom: 27px;
        }

        .search-box {
            flex: 1;
            display: flex;
            align-items: center;
            background: white;
            border: 1px solid var(--border);
            border-radius: 11px;
            padding: 0 15px;
        }

        .search-box i {
            color: var(--muted);
            font-size: 18px;
        }

        .search-box input {
            width: 100%;
            border: 0;
            outline: none;
            padding: 14px 10px;
            font: inherit;
            background: transparent;
        }

        .filter-area select {
            min-width: 190px;
            padding: 0 14px;
            border: 1px solid var(--border);
            border-radius: 11px;
            background: white;
            font: inherit;
            color: #435147;
            outline: none;
        }

        .search-btn {
            border: 0;
            border-radius: 11px;
            padding: 0 22px;
            background: var(--green);
            color: white;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .search-btn:hover {
            background: var(--green-dark);
        }

        /* PRODUCT HEADING */
        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-heading h3 {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            color: var(--green-dark);
        }

        .section-heading span {
            font-size: 13px;
            color: var(--muted);
        }

        /* PRODUCT GRID */
        .products {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }

        .product-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            overflow: hidden;
            transition: .25s;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px #203b2b12;
        }

        .product-image {
            height: 175px;
            background: #f2f4ed;
            overflow: hidden;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-info {
            padding: 16px;
        }

        .category {
            font-size: 11px;
            color: #7c927e;
            margin-bottom: 7px;
        }

        .product-info h4 {
            font-size: 15px;
            margin-bottom: 9px;
            color: #29382e;
        }

        .price {
            color: var(--green);
            font-weight: 800;
            font-size: 16px;
        }

        .unit {
            font-size: 12px;
            color: var(--muted);
            font-weight: 400;
        }

        /* STOCK INFORMATION */
        .stock-info {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            margin-top: 12px;
        }

        .stock-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .stock-available {
            background: #e5f3e7;
            color: #28733b;
        }

        .stock-empty {
            background: #fbe8e6;
            color: #a33129;
        }

        /* CART FORM */
        .cart-form {
            margin-top: 15px;
        }

        .quantity-label {
            display: block;
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 7px;
        }

        .cart-action-row {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .quantity-input {
            flex: 1;
            min-width: 0;
            height: 46px;
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 0 12px;
            outline: none;
            font: inherit;
            color: #29382e;
            background: white;
        }

        .quantity-input:focus {
            border-color: var(--green);
        }

        .quantity-input:disabled {
            background: #f2f3ef;
            color: #a0a9a1;
            cursor: not-allowed;
        }

        /* ICON CART BUTTON */
        .add-cart-btn {
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            border-radius: 9px;
            background: var(--green);
            color: white;
            font-size: 20px;
            cursor: pointer;
            transition: .2s;
        }

        .add-cart-btn:hover {
            background: var(--green-dark);
            transform: scale(1.05);
        }

        .add-cart-btn:active {
            transform: scale(.95);
        }

        .add-cart-btn:disabled {
            background: #c5ccc5;
            color: #f5f6f3;
            cursor: not-allowed;
            transform: none;
        }

        .stock-empty-message {
            margin-top: 12px;
            padding: 10px;
            border-radius: 9px;
            background: #f8f3f1;
            color: #9b5148;
            font-size: 12px;
            text-align: center;
        }

        /* EMPTY PRODUCT */
        .empty {
            grid-column: 1 / -1;
            text-align: center;
            padding: 65px 20px;
            background: white;
            border-radius: 15px;
            color: var(--muted);
        }

        .empty i {
            font-size: 40px;
            display: block;
            margin-bottom: 12px;
        }

        /* CUSTOM PAGINATION */
        .pagination-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin: 35px 0 15px;
            flex-wrap: wrap;
        }

        .pagination-info {
            width: 100%;
            text-align: center;
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 8px;
        }

        .page-link {
            min-width: 46px;
            height: 46px;
            padding: 0 14px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            border: 1px solid var(--border);
            border-radius: 11px;
            background: white;
            color: var(--green-dark);
            text-decoration: none;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            font-weight: 600;
            transition: .2s;
        }

        .page-link:hover {
            background: #eaf0e8;
            border-color: #d5e1d3;
        }

        .page-link.active {
            background: var(--green);
            border-color: var(--green);
            color: white;
            cursor: default;
        }

        .page-link.disabled {
            color: #b6c0b8;
            background: #f7f8f4;
            cursor: not-allowed;
            pointer-events: none;
        }

        .page-link i {
            font-size: 16px;
        }

        /* ALERT */
        .alert-success {
            padding: 14px 18px;
            margin-bottom: 20px;
            border-radius: 10px;
            background: #e4f2e5;
            color: #245b32;
            font-size: 14px;
        }

        .alert-error {
            padding: 14px 18px;
            margin-bottom: 20px;
            border-radius: 10px;
            background: #fbe8e6;
            color: #9b3028;
            font-size: 14px;
        }

        /* RESPONSIVE */
        @media(max-width: 1200px) {
            .products {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media(max-width: 900px) {
            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
                padding: 25px;
            }

            .products {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 75px;
                padding: 25px 10px;
            }

            .brand {
                font-size: 0;
                text-align: center;
                margin: 0 0 25px;
            }

            .brand::after {
                content: 'F';
                font-size: 25px;
            }

            .brand span,
            .menu-label,
            .menu a span,
            .logout span {
                display: none;
            }

            .menu {
                overflow-y: auto;
            }

            .menu a {
                justify-content: center;
                padding: 13px 5px;
            }

            .logout {
                padding-top: 12px;
            }

            .logout button {
                display: flex;
                justify-content: center;
                padding: 10px 0;
            }

            .main {
                margin-left: 75px;
                width: calc(100% - 75px);
                padding: 22px 16px;
            }

            .topbar h2 {
                font-size: 23px;
            }

            .profile {
                display: none;
            }

            .intro {
                padding: 23px;
            }

            .intro h1 {
                font-size: 24px;
            }

            .filter-area {
                flex-wrap: wrap;
            }

            .search-box {
                flex-basis: 100%;
            }

            .filter-area select {
                flex: 1;
                min-height: 45px;
            }

            .search-btn {
                min-height: 45px;
            }

            .products {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
            }

            .product-image {
                height: 135px;
            }

            .product-info {
                padding: 12px;
            }

            .product-info h4 {
                font-size: 13px;
            }

            .cart-action-row {
                gap: 6px;
            }

            .quantity-input {
                height: 42px;
                padding: 0 8px;
                font-size: 13px;
            }

            .add-cart-btn {
                width: 42px;
                height: 42px;
                font-size: 18px;
            }

            .pagination-wrapper {
                gap: 5px;
            }

            .page-link {
                min-width: 38px;
                height: 40px;
                padding: 0 10px;
                font-size: 12px;
            }
        }
    </style>
    <link href="{{ asset('css/pelanggan-sidebar.css') }}" rel="stylesheet">
</head>

<body>

@include('pelanggan.partials.sidebar')

<main class="main">

    <header class="topbar">
        <div>
            <div class="breadcrumb">Dashboard / Belanja Produk</div>
            <h2>Belanja Produk</h2>
        </div>

        <div class="profile">
    <div class="avatar">
        <i class="bi bi-person"></i>
    </div>

    @auth
        <span>{{ auth()->user()->nama ?? 'Pelanggan' }}</span>
    @else
        <a href="{{ route('login') }}">Masuk</a>
    @endauth
</div>
    </header>

    <section class="intro">
        <h1>Belanja Segar, Hidup Lebih Sehat 🌿</h1>
        <p>Temukan berbagai kebutuhan harian pilihan terbaik untukmu.</p>
    </section>

    @if(session('success'))
        <div class="alert-success">
            <i class="bi bi-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            <i class="bi bi-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('pelanggan.belanja') }}" method="GET" class="filter-area">

        <div class="search-box">
            <i class="bi bi-search"></i>
            <input
                type="text"
                name="cari"
                placeholder="Cari nama produk..."
                value="{{ request('cari') }}"
            >
        </div>

        <select name="kategori" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>

            @foreach($kategori as $item)
                <option
                    value="{{ $item->id_kategori }}"
                    {{ request('kategori') == $item->id_kategori ? 'selected' : '' }}
                >
                    {{ $item->nama_kategori }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="search-btn">
            Cari
        </button>

    </form>

    <div class="section-heading">
        <h3>Semua Produk</h3>
        <span>{{ $produk->total() }} produk tersedia</span>
    </div>

    <section class="products">

        @forelse($produk as $item)

            @php
                $totalStok = (float) ($item->batch_produk_sum_jumlah_tersedia ?? 0);
                $stokHabis = $totalStok <= 0;
            @endphp

            <article class="product-card">

                <div class="product-image">
                    @if($item->gambar)
                        <img
                            src="{{ asset('storage/' . $item->gambar) }}"
                            alt="{{ $item->nama_produk }}"
                            loading="lazy"
                        >
                    @else
                        <img
                            src="https://placehold.co/400x300?text=FreshMart"
                            alt="Produk FreshMart"
                        >
                    @endif
                </div>

                <div class="product-info">

                    <div class="category">
                        {{ $item->kategori->nama_kategori ?? 'Umum' }}
                    </div>

                    <h4>{{ $item->nama_produk }}</h4>

                    <div class="price">
                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                        <span class="unit">/ {{ $item->satuan }}</span>
                    </div>

                    <div class="stock-info">

                        @if($stokHabis)
                            <span class="stock-badge stock-empty">
                                <i class="bi bi-x-circle"></i>
                                Stok Habis
                            </span>
                        @else
                            <span class="stock-badge stock-available">
                                <i class="bi bi-check-circle"></i>
                                Tersedia
                            </span>
                        @endif

                    </div>

                    @if($stokHabis)

                        <div class="stock-empty-message">
                            Maaf, produk ini sedang tidak tersedia.
                        </div>

                    @else

                        <form
                            action="{{ route('keranjang.tambah') }}"
                            method="POST"
                            class="cart-form"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="id_produk"
                                value="{{ $item->id_produk }}"
                            >

                            <label class="quantity-label">
                                Jumlah produk
                            </label>

                            <div class="cart-action-row">

                                <input
                                    type="number"
                                    name="jumlah"
                                    class="quantity-input"
                                    value="1"
                                    min="1"
                                    max="{{ (int) floor($totalStok) }}"
                                    required
                                >

                                <button
                                    type="submit"
                                    class="add-cart-btn"
                                    title="Tambah ke Keranjang"
                                    aria-label="Tambah {{ $item->nama_produk }} ke keranjang"
                                >
                                    <i class="bi bi-cart-plus"></i>
                                </button>

                            </div>
                        </form>

                    @endif

                </div>
            </article>

        @empty

            <div class="empty">
                <i class="bi bi-basket"></i>
                <h3>Produk tidak ditemukan</h3>
                <p>Coba gunakan kata kunci atau kategori lainnya.</p>
            </div>

        @endforelse

    </section>

    {{-- PAGINATION SATU BARIS --}}
    @if($produk->hasPages())

        <div class="pagination-wrapper">

            <div class="pagination-info">
                Menampilkan {{ $produk->firstItem() }}–{{ $produk->lastItem() }}
                dari {{ $produk->total() }} produk
            </div>

            {{-- Tombol sebelumnya --}}
            @if($produk->onFirstPage())
                <span class="page-link disabled">
                    <i class="bi bi-chevron-left"></i>
                </span>
            @else
                <a href="{{ $produk->previousPageUrl() }}" class="page-link">
                    <i class="bi bi-chevron-left"></i>
                </a>
            @endif

            {{-- Nomor halaman --}}
            @foreach($produk->getUrlRange(1, $produk->lastPage()) as $page => $url)

                @if($page == $produk->currentPage())
                    <span class="page-link active">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}" class="page-link">
                        {{ $page }}
                    </a>
                @endif

            @endforeach

            {{-- Tombol selanjutnya --}}
            @if($produk->hasMorePages())
                <a href="{{ $produk->nextPageUrl() }}" class="page-link">
                    <i class="bi bi-chevron-right"></i>
                </a>
            @else
                <span class="page-link disabled">
                    <i class="bi bi-chevron-right"></i>
                </span>
            @endif

        </div>

    @endif

</main>

</body>
</html>
