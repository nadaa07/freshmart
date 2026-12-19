
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk - FreshMart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #234b35;
            --green-dark: #193b29;
            --cream: #f8f7f1;
            --sage: #e7eee5;
            --text: #29352c;
            --muted: #89928a;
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
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: var(--green-dark);
            color: white;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
            padding: 0 12px;
            margin-bottom: 5px;
        }

        .brand-subtitle {
            color: #b8c9b9;
            font-size: 11px;
            letter-spacing: 2px;
            padding: 0 13px;
            margin-bottom: 35px;
        }

        .menu-label {
            color: #9eafa0;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 0 13px;
            margin-bottom: 12px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            color: #d5dfd5;
            text-decoration: none;
            border-radius: 9px;
            font-size: 13px;
            margin-bottom: 5px;
            transition: .2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #31583f;
            color: white;
        }

        .sidebar a i {
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid #45604a;
            padding-top: 18px;
        }

        .admin-name {
            font-size: 13px;
            font-weight: 600;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .main {
            margin-left: 260px;
            padding: 35px 40px;
            min-height: 100vh;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 28px;
        }

        .top-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .btn-add {
            background: var(--green);
            color: white;
            border: none;
            border-radius: 9px;
            padding: 11px 18px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-add:hover {
            background: var(--green-dark);
            color: white;
        }

        .search-box {
            position: relative;
            max-width: 320px;
            width: 100%;
        }

        .search-box input {
            width: 100%;
            border: 1px solid #e4e8df;
            border-radius: 9px;
            padding: 11px 14px 11px 40px;
            font-size: 13px;
            outline: none;
            background: white;
        }

        .search-box i {
            position: absolute;
            left: 14px;
            top: 12px;
            color: var(--muted);
        }

        .content-card {
            background: white;
            border-radius: 14px;
            border: 1px solid #edf0e9;
            overflow: hidden;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .table {
            margin-bottom: 0;
            min-width: 1000px;
        }

        .table thead th {
            background: #f5f7f1;
            color: #69776a;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .7px;
            font-weight: 700;
            padding: 17px 15px;
            border-bottom: 1px solid #e9ede6;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 14px 15px;
            vertical-align: middle;
            border-bottom: 1px solid #f0f2ed;
            font-size: 13px;
        }

        .product-image {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 9px;
            background: var(--sage);
        }

        .product-placeholder {
            width: 55px;
            height: 55px;
            border-radius: 9px;
            background: var(--sage);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--green);
            font-size: 21px;
        }

        .product-name {
            font-weight: 700;
            color: var(--text);
            margin-bottom: 3px;
        }

        .product-description {
            font-size: 11px;
            color: var(--muted);
        }

        .category-badge {
            background: #edf3eb;
            color: #426448;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            white-space: nowrap;
        }

        .status-active {
            background: #e6f4e9;
            color: #28723d;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .status-inactive {
            background: #fcebea;
            color: #a43c37;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .stock-number {
            font-weight: 700;
            color: var(--text);
            white-space: nowrap;
        }

        .stock-available {
            display: inline-block;
            margin-top: 5px;
            background: #e6f4e9;
            color: #28723d;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }

        .stock-empty {
            display: inline-block;
            margin-top: 5px;
            background: #fcebea;
            color: #a43c37;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }

        .btn-action {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 7px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            margin-right: 4px;
        }

        .btn-edit {
            background: #edf3eb;
            color: var(--green);
        }

        .btn-delete {
            background: #fcebea;
            color: #b53b35;
        }

        .inactive-label {
            color: #89928a;
            font-size: 11px;
            white-space: nowrap;
        }

        .empty-state {
            text-align: center;
            padding: 55px 20px;
            color: var(--muted);
        }

        .empty-state i {
            font-size: 40px;
            color: #b9c9b7;
            display: block;
            margin-bottom: 12px;
        }

        .pagination {
            margin: 0;
        }

        .pagination .page-link {
            color: var(--green);
            font-size: 12px;
        }

        .pagination .active .page-link {
            background: var(--green);
            border-color: var(--green);
            color: white;
        }

        .alert {
            font-size: 13px;
            border-radius: 9px;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 75px;
                padding: 25px 10px;
            }

            .brand {
                font-size: 18px;
                padding: 0;
                text-align: center;
            }

            .brand-subtitle,
            .menu-label,
            .sidebar a span,
            .admin-name {
                display: none;
            }

            .sidebar a {
                justify-content: center;
                padding: 13px 5px;
            }

            .sidebar a i {
                font-size: 20px;
            }

            .main {
                margin-left: 75px;
                padding: 25px 20px;
            }
        }

        @media (max-width: 576px) {
            .main {
                padding: 22px 14px;
            }

            .page-title {
                font-size: 25px;
            }

            .top-actions {
                align-items: stretch;
            }

            .search-box {
                max-width: 100%;
            }

            .btn-add {
                text-align: center;
            }
        }
    </style>
    <link href="{{ asset('css/admin-sidebar.css') }}" rel="stylesheet">
</head>

<body>

    <!-- SIDEBAR -->
    @include('admin.partials.sidebar')

    <!-- KONTEN UTAMA -->
    <main class="main admin-main">

        <h1 class="page-title">Kelola Produk</h1>

        <p class="page-subtitle">
            Kelola seluruh informasi produk yang tersedia di FreshMart.
        </p>

        <!-- NOTIFIKASI -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}

                <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ session('error') }}

                <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- AKSI DAN PENCARIAN -->
        <div class="top-actions">

            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="searchProduct"
                    placeholder="Cari nama produk atau kategori...">
            </div>

            <a href="{{ route('admin.produk.create') }}" class="btn-add">
                <i class="bi bi-plus-lg me-2"></i>
                Tambah Produk
            </a>

        </div>

        <!-- TABEL PRODUK -->
        <div class="content-card">

            <div class="table-responsive">

                <table class="table" id="productTable">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Satuan</th>
                            <th>Total Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($produk as $item)

                            @php
                                $totalStok = (float) ($item->batch_produk_sum_jumlah_tersedia ?? 0);
                            @endphp

                            <tr>

                                <td>
                                    {{ $produk->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <div class="d-flex align-items-center gap-3">

                                        @if($item->gambar)
                                            <img
                                                src="{{ asset('storage/' . $item->gambar) }}"
                                                alt="{{ $item->nama_produk }}"
                                                class="product-image">
                                        @else
                                            <div class="product-placeholder">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        @endif

                                        <div>
                                            <div class="product-name">
                                                {{ $item->nama_produk }}
                                            </div>

                                            <div class="product-description">
                                                {{ Str::limit($item->deskripsi ?? 'Tidak ada deskripsi', 45) }}
                                            </div>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    <span class="category-badge">
                                        {{ $item->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                                    </span>
                                </td>

                                <td class="fw-bold">
                                    Rp{{ number_format($item->harga, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $item->satuan ?? '-' }}
                                </td>

                                <!-- TOTAL STOK DARI SELURUH BATCH -->
                                <td>
                                    <div class="stock-number">
                                        {{ number_format($totalStok, 2, ',', '.') }}
                                    </div>

                                    @if($totalStok <= 0)
                                        <span class="stock-empty">
                                            Stok Habis
                                        </span>
                                    @else
                                        <span class="stock-available">
                                            Tersedia
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if($item->status)
                                        <span class="status-active">Aktif</span>
                                    @else
                                        <span class="status-inactive">Nonaktif</span>
                                    @endif
                                </td>

                                <td>

                                    <a href="{{ route('admin.produk.edit', $item->id_produk) }}"
                                        class="btn-action btn-edit"
                                        title="Edit Produk">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    @if($item->status)

                                        <form
                                            action="{{ route('admin.produk.destroy', $item->id_produk) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menonaktifkan produk ini? Produk tidak akan dihapus permanen.')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="btn-action btn-delete"
                                                title="Nonaktifkan Produk">
                                                <i class="bi bi-eye-slash"></i>
                                            </button>

                                        </form>

                                    @else

                                        <span class="inactive-label">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Sudah Nonaktif
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8">
                                    <div class="empty-state">
                                        <i class="bi bi-basket"></i>

                                        <h6 class="fw-bold text-dark">
                                            Belum Ada Produk
                                        </h6>

                                        <p class="mb-0">
                                            Silakan tambahkan produk pertama FreshMart.
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            @if($produk->hasPages())
                <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <small class="text-muted">
                        Menampilkan {{ $produk->firstItem() }}–{{ $produk->lastItem() }}
                        dari {{ $produk->total() }} produk
                    </small>

                    {{ $produk->links('pagination::bootstrap-5') }}

                </div>
            @endif

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const searchInput = document.getElementById('searchProduct');

        searchInput.addEventListener('keyup', function () {
            const keyword = this.value.toLowerCase();

            document.querySelectorAll('#productTable tbody tr').forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(keyword)
                    ? ''
                    : 'none';
            });
        });
    </script>

</body>
</html>
