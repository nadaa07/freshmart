
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori - FreshMart</title>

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

        .form-card {
            background: white;
            border: 1px solid #edf0e9;
            border-radius: 14px;
            padding: 28px;
            max-width: 800px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border: 1px solid #e2e8df;
            border-radius: 9px;
            padding: 11px 13px;
            font-size: 13px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(35, 75, 53, .10);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .form-text {
            font-size: 11px;
            color: var(--muted);
        }

        .current-image {
            width: 150px;
            height: 120px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #e2e8df;
            margin-bottom: 12px;
            display: block;
        }

        .no-image {
            width: 150px;
            height: 120px;
            border-radius: 10px;
            background: var(--sage);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 12px;
        }

        .btn-save {
            background: var(--green);
            color: white;
            border: none;
            border-radius: 9px;
            padding: 11px 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-save:hover {
            background: var(--green-dark);
            color: white;
        }

        .btn-cancel {
            background: #edf1eb;
            color: #526453;
            border-radius: 9px;
            padding: 11px 20px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-cancel:hover {
            background: #e1e9df;
            color: var(--green-dark);
        }

        .alert {
            font-size: 13px;
            border-radius: 9px;
        }

        .invalid-feedback {
            font-size: 11px;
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

            .form-card {
                padding: 20px 16px;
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

        <h1 class="page-title">Edit Kategori</h1>

        <p class="page-subtitle">
            Perbarui informasi kategori produk FreshMart.
        </p>

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle me-2"></i>
                Terdapat kesalahan pada input. Silakan periksa kembali.
            </div>
        @endif

        <div class="form-card">

            <form action="{{ route('admin.kategori.update', $kategori->id_kategori) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <!-- NAMA KATEGORI -->
                <div class="mb-4">
                    <label for="nama_kategori" class="form-label">
                        Nama Kategori <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        id="nama_kategori"
                        name="nama_kategori"
                        class="form-control @error('nama_kategori') is-invalid @enderror"
                        placeholder="Contoh: Buah dan Sayuran"
                        value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                        required>

                    @error('nama_kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- DESKRIPSI -->
                <div class="mb-4">
                    <label for="deskripsi" class="form-label">
                        Deskripsi Kategori
                    </label>

                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        class="form-control @error('deskripsi') is-invalid @enderror"
                        placeholder="Masukkan deskripsi singkat kategori...">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>

                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text mt-2">
                        Deskripsi boleh dikosongkan jika tidak diperlukan.
                    </div>
                </div>

                <!-- GAMBAR KATEGORI -->
                <div class="mb-4">
                    <label class="form-label">
                        Gambar Kategori Saat Ini
                    </label>

                    @if($kategori->gambar)
                        <img
                            src="{{ asset('storage/' . $kategori->gambar) }}"
                            alt="{{ $kategori->nama_kategori }}"
                            class="current-image">
                    @else
                        <div class="no-image">
                            <i class="bi bi-image me-2"></i>
                            Belum ada gambar
                        </div>
                    @endif

                    <label for="gambar" class="form-label mt-2">
                        Ganti Gambar Kategori
                    </label>

                    <input
                        type="file"
                        id="gambar"
                        name="gambar"
                        class="form-control @error('gambar') is-invalid @enderror"
                        accept=".jpg,.jpeg,.png,.webp">

                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text mt-2">
                        Pilih gambar baru jika ingin mengganti gambar saat ini.
                        Kosongkan jika tidak ingin menggantinya.
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </div>
                </div>

                <!-- STATUS -->
                <div class="mb-4">
                    <label for="status" class="form-label">
                        Status Kategori <span class="text-danger">*</span>
                    </label>

                    <select
                        id="status"
                        name="status"
                        class="form-select @error('status') is-invalid @enderror"
                        required>

                        <option value="1" {{ old('status', $kategori->status ? '1' : '0') == '1' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="0" {{ old('status', $kategori->status ? '1' : '0') == '0' ? 'selected' : '' }}>
                            Nonaktif
                        </option>

                    </select>

                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- TOMBOL -->
                <div class="d-flex gap-2 flex-wrap pt-2">

                    <button type="submit" class="btn-save">
                        <i class="bi bi-check-lg me-2"></i>
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('admin.kategori.index') }}" class="btn-cancel">
                        <i class="bi bi-arrow-left me-2"></i>
                        Kembali
                    </a>

                </div>

            </form>

        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
