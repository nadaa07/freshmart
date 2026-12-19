
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Batch - FreshMart</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f7f8f3;
            color: #263b32;
            font-family: 'DM Sans', sans-serif;
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            height: 100dvh;
            background: #173f32;
            color: white;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            position: fixed;
            inset: 0 auto 0 0;
            overflow-y: auto;
            scrollbar-width: thin;
            z-index: 10;
        }

        .brand {
            padding: 0 12px 35px;
            border-bottom: 1px solid rgba(255,255,255,.13);
        }

        .brand h2 {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            letter-spacing: .5px;
        }

        .brand p {
            color: #b6c9bc;
            font-size: 11px;
            letter-spacing: 2px;
            margin-top: 5px;
        }

        .admin-label {
            margin: 28px 12px 13px;
            color: #a7bdad;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.8px;
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .menu a {
            text-decoration: none;
            color: #d6e2d9;
            padding: 13px 14px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 13px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .menu a i {
            font-size: 17px;
        }

        .menu a:hover,
        .menu a.active {
            background: #315b48;
            color: white;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.13);
            padding-top: 20px;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px;
            margin-bottom: 12px;
        }

        .avatar {
            width: 39px;
            height: 39px;
            border-radius: 50%;
            background: #dce8d9;
            color: #173f32;
            display: grid;
            place-items: center;
            font-size: 18px;
        }

        .admin-profile strong {
            display: block;
            font-size: 12px;
        }

        .admin-profile small {
            color: #b6c9bc;
            font-size: 10px;
        }

        .logout {
            width: 100%;
            border: none;
            background: transparent;
            color: #f2c7bd;
            padding: 12px 14px;
            text-align: left;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border-radius: 9px;
        }

        .logout:hover {
            background: rgba(255,255,255,.09);
        }

        .main {
            margin-left: 260px;
            width: calc(100% - 260px);
            min-height: 100vh;
            padding: 35px 38px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            font-weight: 700;
        }

        .subtitle {
            color: #829087;
            font-size: 13px;
            margin-top: 5px;
        }

        .form-card {
            max-width: 850px;
            margin-top: 28px;
            padding: 30px;
            background: white;
            border: 1px solid #edf0e9;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(35, 65, 47, .035);
        }

        .form-label {
            color: #405449;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            min-height: 45px;
            border: 1px solid #e1e8df;
            border-radius: 8px;
            font-size: 13px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #659879;
            box-shadow: 0 0 0 3px rgba(66, 128, 87, .1);
        }

        .form-text {
            color: #89958d;
            font-size: 11px;
        }

        .btn-green {
            background: #24543f;
            border: none;
            border-radius: 9px;
            padding: 11px 20px;
            color: white;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-green:hover {
            background: #173f32;
            color: white;
        }

        .btn-light-custom {
            background: #f0f3ed;
            border: none;
            border-radius: 9px;
            padding: 11px 20px;
            color: #53645a;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-light-custom:hover {
            background: #e5ebe2;
            color: #234b38;
        }

        .info-box {
            padding: 15px;
            background: #f0f6ef;
            border: 1px solid #e0ebdf;
            border-radius: 9px;
            color: #52705b;
            font-size: 12px;
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 75px;
                padding: 22px 10px;
            }

            .brand {
                padding: 0 0 25px;
                text-align: center;
            }

            .brand h2 {
                font-size: 15px;
            }

            .brand p,
            .admin-label,
            .menu span,
            .admin-profile div:last-child {
                display: none;
            }

            .menu a {
                justify-content: center;
                padding: 13px 5px;
            }

            .menu a i {
                font-size: 20px;
            }

            .admin-profile {
                justify-content: center;
                padding: 5px 0;
            }

            .logout {
                text-align: center;
                font-size: 0;
            }

            .logout i {
                font-size: 19px;
            }

            .main {
                margin-left: 75px;
                width: calc(100% - 75px);
                padding: 25px 17px;
            }
        }

        @media (max-width: 576px) {
            .main {
                padding: 20px 13px;
            }

            .page-title {
                font-size: 24px;
            }

            .form-card {
                padding: 20px 15px;
            }
        }
    </style>
    <link href="{{ asset('css/admin-sidebar.css') }}" rel="stylesheet">
</head>
<body>

    @include('admin.partials.sidebar')

<main class="main admin-main">

    <div class="mb-4">
        <div class="page-title">Tambah Batch Stok</div>
        <div class="subtitle">Masukkan stok produk baru beserta informasi batch dan kedaluwarsa.</div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-card">

        <div class="info-box mb-4">
            <i class="bi bi-info-circle me-2"></i>
            Setiap stok masuk harus dicatat sebagai batch baru agar tanggal kedaluwarsa dan riwayat stok dapat dilacak.
        </div>

        <form action="{{ route('admin.stok.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="id_produk" class="form-label">Pilih Produk</label>
                <select name="id_produk" id="id_produk" class="form-select" required>
                    <option value="">-- Pilih Produk --</option>

                    @foreach($produk as $item)
                        <option value="{{ $item->id_produk }}"
                            {{ old('id_produk') == $item->id_produk ? 'selected' : '' }}>
                            {{ $item->nama_produk }} ({{ $item->satuan }})
                        </option>
                    @endforeach
                </select>
                <div class="form-text">Pilih produk yang akan ditambahkan stoknya.</div>
            </div>

            <div class="mb-4">
                <label for="kode_batch" class="form-label">Kode Batch</label>
                <input
                    type="text"
                    name="kode_batch"
                    id="kode_batch"
                    class="form-control"
                    value="{{ old('kode_batch') }}"
                    placeholder="Contoh: BAT-20261120-001"
                    required>
                <div class="form-text">Kode batch harus unik dan tidak boleh sama dengan batch lain.</div>
            </div>

            <div class="mb-4">
                <label for="jumlah_tersedia" class="form-label">Jumlah Stok Masuk</label>
                <input
                    type="number"
                    name="jumlah_tersedia"
                    id="jumlah_tersedia"
                    class="form-control"
                    value="{{ old('jumlah_tersedia') }}"
                    min="0.01"
                    step="0.01"
                    placeholder="Contoh: 100"
                    required>
                <div class="form-text">Masukkan jumlah stok sesuai satuan produk.</div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
                    <input
                        type="date"
                        name="tanggal_masuk"
                        id="tanggal_masuk"
                        class="form-control"
                        value="{{ old('tanggal_masuk', date('Y-m-d')) }}"
                        required>
                </div>

                <div class="col-md-6">
    <label for="tanggal_kedaluwarsa" class="form-label">
        Tanggal Kedaluwarsa (Opsional)
    </label>
    <input
        type="date"
        name="tanggal_kedaluwarsa"
        id="tanggal_kedaluwarsa"
        class="form-control"
        value="{{ old('tanggal_kedaluwarsa') }}">
</div>
            </div>

            <div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
                <a href="{{ route('admin.stok.index') }}" class="btn-light-custom">
                    Batal
                </a>

                <button type="submit" class="btn-green">
                    <i class="bi bi-save me-1"></i> Simpan Batch
                </button>
            </div>

        </form>
    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
