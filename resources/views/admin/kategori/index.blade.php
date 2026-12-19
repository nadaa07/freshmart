
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - FreshMart</title>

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
            min-width: 850px;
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
            padding: 16px 15px;
            vertical-align: middle;
            border-bottom: 1px solid #f0f2ed;
            font-size: 13px;
        }

        /* GAMBAR KATEGORI */
        .category-image {
            width: 55px;
            height: 55px;
            border-radius: 11px;
            object-fit: cover;
            display: block;
            border: 1px solid #edf0e9;
            background: var(--sage);
        }

        .category-image-placeholder {
            width: 55px;
            height: 55px;
            border-radius: 11px;
            background: var(--sage);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--green);
            font-size: 23px;
        }

        .category-name {
            font-weight: 700;
            color: var(--text);
            margin-bottom: 3px;
        }

        .category-description {
            font-size: 11px;
            color: var(--muted);
        }

        .count-badge {
            background: #edf3eb;
            color: #426448;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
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

        <h1 class="page-title">Kelola Kategori</h1>

        <p class="page-subtitle">
            Kelola kategori produk yang tersedia di FreshMart.
        </p>

        <!-- NOTIFIKASI -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- AKSI DAN PENCARIAN -->
        <div class="top-actions">

            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="searchCategory"
                    placeholder="Cari nama atau deskripsi kategori...">
            </div>

            <a href="{{ route('admin.kategori.create') }}" class="btn-add">
                <i class="bi bi-plus-lg me-2"></i>
                Tambah Kategori
            </a>

        </div>

        <!-- TABEL KATEGORI -->
        <div class="content-card">

            <div class="table-responsive">

                <table class="table" id="categoryTable">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Gambar</th>
                            <th>Nama Kategori</th>
                            <th>Jumlah Produk</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($kategori as $item)

                            <tr>

                                <td>
                                    {{ $kategori->firstItem() + $loop->index }}
                                </td>

                                <!-- GAMBAR KATEGORI DARI DATABASE -->
                                <td>
                                    @if($item->gambar)
                                        <img
                                            src="{{ asset('storage/' . $item->gambar) }}"
                                            alt="{{ $item->nama_kategori }}"
                                            class="category-image"
                                            loading="lazy">
                                    @else
                                        <div class="category-image-placeholder">
                                            <i class="bi bi-tag"></i>
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <div class="category-name">
                                        {{ $item->nama_kategori }}
                                    </div>

                                    <div class="category-description">
                                        {{ Str::limit($item->deskripsi ?? 'Tidak ada deskripsi', 60) }}
                                    </div>
                                </td>

                                <td>
                                    <span class="count-badge">
                                        {{ $item->produk_count }} Produk
                                    </span>
                                </td>

                                <td>
                                    @if($item->status)
                                        <span class="status-active">Aktif</span>
                                    @else
                                        <span class="status-inactive">Nonaktif</span>
                                    @endif
                                </td>

                                <td>

                                    <a href="{{ route('admin.kategori.edit', $item->id_kategori) }}"
                                        class="btn-action btn-edit"
                                        title="Edit Kategori">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    @if($item->status)

                                        <form
                                            action="{{ route('admin.kategori.destroy', $item->id_kategori) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menonaktifkan kategori ini? Kategori tidak akan dihapus permanen.')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="btn-action btn-delete"
                                                title="Nonaktifkan Kategori">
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
                                <td colspan="6">
                                    <div class="empty-state">
                                        <i class="bi bi-tags"></i>

                                        <h6 class="fw-bold text-dark">
                                            Belum Ada Kategori
                                        </h6>

                                        <p class="mb-0">
                                            Silakan tambahkan kategori pertama FreshMart.
                                        </p>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            @if($kategori->hasPages())
                <div class="p-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <small class="text-muted">
                        Menampilkan {{ $kategori->firstItem() }}–{{ $kategori->lastItem() }}
                        dari {{ $kategori->total() }} kategori
                    </small>

                    {{ $kategori->links('pagination::bootstrap-5') }}

                </div>
            @endif

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const searchInput = document.getElementById('searchCategory');

        searchInput.addEventListener('keyup', function () {
            const keyword = this.value.toLowerCase();

            document.querySelectorAll('#categoryTable tbody tr').forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(keyword)
                    ? ''
                    : 'none';
            });
        });
    </script>

</body>
</html>
