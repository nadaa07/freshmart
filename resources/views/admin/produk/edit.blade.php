
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - FreshMart</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f5f6ef;
            color: #263b2d;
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
            min-height: 100vh;
            padding: 35px 20px;
        }

        .container {
            max-width: 850px;
            margin: 0 auto;
        }

        .back {
            display: inline-block;
            margin-bottom: 22px;
            color: #47664e;
            text-decoration: none;
            font-weight: 600;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            margin: 0 0 8px;
            font-size: 32px;
        }

        .subtitle {
            color: #788579;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(30, 60, 40, .06);
        }

        .form-group { margin-bottom: 20px; }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 14px;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #dce3d9;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            background: white;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #52785b;
        }

        .hint {
            color: #879187;
            font-size: 12px;
            margin-top: 6px;
        }

        .error {
            color: #bd3d3d;
            font-size: 13px;
            margin-top: 6px;
        }

        .alert {
            padding: 13px 16px;
            background: #fff0ef;
            color: #a83232;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .current-image {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #dce3d9;
            margin-bottom: 10px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 28px;
        }

        .btn {
            display: inline-block;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
            font-weight: 600;
            font-size: 14px;
        }

        .btn-cancel {
            background: #edf0e9;
            color: #526354;
        }

        .btn-save {
            background: #315b3d;
            color: white;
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
                padding: 25px 17px;
            }
        }

        @media (max-width: 600px) {
            .main { padding: 20px 12px; }
            .card { padding: 20px; }
            h1 { font-size: 26px; }
        }
    </style>
    <link href="{{ asset('css/admin-sidebar.css') }}" rel="stylesheet">
</head>
<body>

    @include('admin.partials.sidebar')

<main class="main admin-main">
<div class="container">
    <a href="{{ route('admin.produk.index') }}" class="back">
        <i class="bi bi-arrow-left"></i> Kembali ke Kelola Produk
    </a>

    <h1>Edit Produk</h1>
    <p class="subtitle">Perbarui informasi produk FreshMart.</p>

    <div class="card">

        @if ($errors->any())
            <div class="alert">
                <strong>Periksa kembali data yang dimasukkan.</strong>
            </div>
        @endif

        <form action="{{ route('admin.produk.update', $produk->id_produk) }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama_produk">Nama Produk *</label>
                <input type="text" id="nama_produk" name="nama_produk"
                    value="{{ old('nama_produk', $produk->nama_produk) }}" required>
                @error('nama_produk')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="id_kategori">Kategori *</label>
                <select id="id_kategori" name="id_kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategori as $item)
                        <option value="{{ $item->id_kategori }}"
                            {{ old('id_kategori', $produk->id_kategori) == $item->id_kategori ? 'selected' : '' }}>
                            {{ $item->nama_kategori }}
                        </option>
                    @endforeach
                </select>
                @error('id_kategori')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Produk</label>
                <textarea id="deskripsi" name="deskripsi">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="harga">Harga (Rp) *</label>
                <input type="number" id="harga" name="harga"
                    min="0" step="0.01"
                    value="{{ old('harga', $produk->harga) }}" required>
                @error('harga')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="satuan">Satuan Produk *</label>
                <input type="text" id="satuan" name="satuan"
                    value="{{ old('satuan', $produk->satuan) }}" required>
                @error('satuan')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Gambar Produk Saat Ini</label>

                @if ($produk->gambar)
                    <div>
                        <img src="{{ asset('storage/' . $produk->gambar) }}"
                             alt="{{ $produk->nama_produk }}"
                             class="current-image">
                    </div>
                @else
                    <p class="hint">Belum ada gambar produk.</p>
                @endif

                <label for="gambar">Ganti Gambar Produk</label>
                <input type="file" id="gambar" name="gambar"
                    accept=".jpg,.jpeg,.png,.webp">
                <div class="hint">Kosongkan jika tidak ingin mengganti gambar. Maksimal 2 MB.</div>
                @error('gambar')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Status Produk *</label>
                <select id="status" name="status" required>
                    <option value="1"
                        {{ old('status', (string) (int) $produk->status) == '1' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="0"
                        {{ old('status', (string) (int) $produk->status) == '0' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>
                </select>
                @error('status')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="actions">
                <a href="{{ route('admin.produk.index') }}" class="btn btn-cancel">
                    Batal
                </a>
                <button type="submit" class="btn btn-save">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
</main>

</body>
</html>
