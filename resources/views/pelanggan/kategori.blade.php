
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori | FreshMart</title>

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
            display: flex;
            flex-direction: column;
            overflow-y: auto;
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
            transition: .2s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #315b40;
            color: white;
        }

        .nav-link i {
            font-size: 18px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px solid rgba(255, 255, 255, .13);
        }

        .logout-button {
            width: 100%;
            border: 0;
            background: transparent;
            cursor: pointer;
            font-family: inherit;
            text-align: left;
        }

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
            margin-bottom: 30px;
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

        .category-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .category-card {
            background: white;
            padding: 25px;
            border-radius: 17px;
            text-decoration: none;
            color: inherit;
            border: 1px solid #edf0e9;
            transition: .25s;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px #173f2b12;
            border-color: #cbd9c3;
        }

        .category-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #eef4e9;
            color: #527a4d;
            border-radius: 15px;
            font-size: 27px;
            margin-bottom: 20px;
        }

        .category-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 19px;
            margin-bottom: 8px;
        }

        .category-card p {
            font-size: 13px;
            color: #879187;
            margin-bottom: 18px;
        }

        .category-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #eff1ec;
            padding-top: 15px;
            font-size: 12px;
        }

        .count {
            color: #78916e;
            font-weight: 700;
        }

        .explore {
            color: #315b40;
            font-weight: 700;
        }

        .empty {
            grid-column: 1 / -1;
            background: white;
            padding: 45px;
            border-radius: 15px;
            text-align: center;
            color: #849087;
        }

        @media(max-width: 900px) {
            .category-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .main {
                padding: 30px 25px;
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

            .category-grid {
                grid-template-columns: 1fr;
            }

            h1 {
                font-size: 29px;
            }

            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <link href="{{ asset('css/pelanggan-sidebar.css') }}" rel="stylesheet">
</head>

<body>

<div class="layout">

    @include('pelanggan.partials.sidebar')

    <!-- MAIN CONTENT -->
    <main class="main">

        <div class="topbar">
            <div>
                <p>FreshMart / Kategori</p>
            </div>

            <div class="user">
                <i class="bi bi-person-circle"></i>

                @auth
                    {{ auth()->user()->nama ?? auth()->user()->name }}
                @else
                    Pengunjung
                @endauth
            </div>
        </div>

        <!-- JUDUL HALAMAN -->
        <div class="heading">
            <small>FreshMart Collection</small>

            <h1>Jelajahi Kategori</h1>

            <p>
                Temukan berbagai kebutuhan segar dan berkualitas sesuai pilihanmu.
            </p>
        </div>

        <!-- DAFTAR KATEGORI -->
        <div class="category-grid">

            @forelse ($kategori as $item)

                @php
                    $icons = [
                        'Buah-buahan' => 'bi-apple',
                        'Sayuran' => 'bi-flower1',
                        'Daging dan Ikan' => 'bi-egg-fried',
                        'Susu dan Olahan' => 'bi-cup-straw',
                        'Bahan Pokok' => 'bi-basket',
                        'Makanan dan Minuman' => 'bi-cup-hot',
                    ];

                    $icon = $icons[$item->nama_kategori] ?? 'bi-grid';
                @endphp

                <a
                    href="{{ route('pelanggan.belanja', ['kategori' => $item->id_kategori]) }}"
                    class="category-card"
                >

                    <div class="category-icon">
                        <i class="bi {{ $icon }}"></i>
                    </div>

                    <h3>{{ $item->nama_kategori }}</h3>

                    <p>
                        Temukan pilihan produk {{ strtolower($item->nama_kategori) }} berkualitas.
                    </p>

                    <div class="category-bottom">

                        <span class="count">
                            {{ $item->produk_count }} Produk
                        </span>

                        <span class="explore">
                            Lihat Produk
                            <i class="bi bi-arrow-right"></i>
                        </span>

                    </div>

                </a>

            @empty

                <div class="empty">
                    <i class="bi bi-inbox" style="font-size:35px;"></i>
                    <p>Belum ada kategori yang tersedia.</p>
                </div>

            @endforelse

        </div>

    </main>

</div>

</body>
</html>
