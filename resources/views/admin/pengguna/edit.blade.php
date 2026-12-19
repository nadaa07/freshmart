
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengguna | FreshMart Admin</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/admin-sidebar.css') }}" rel="stylesheet">

    <style>
        :root {
            --green: #315b43;
            --green-light: #e8f0e9;
            --cream: #f8f7f1;
            --text: #29352d;
            --muted: #7b857e;
            --border: #e8e9e3;
        }

        body {
            background: var(--cream);
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
        }

        .main-content {
            margin-left: 260px;
            padding: 35px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            font-weight: 700;
            color: var(--green);
        }

        .page-subtitle {
            color: var(--muted);
            font-size: 14px;
        }

        .form-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 28px;
            max-width: 850px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 11px 13px;
            font-size: 13px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(49, 91, 67, .1);
        }

        .form-text {
            font-size: 11px;
            color: var(--muted);
        }

        .btn-green {
            background: var(--green);
            color: white;
            border: none;
            border-radius: 9px;
            padding: 11px 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-green:hover {
            background: #244632;
            color: white;
        }

        .btn-cancel {
            background: white;
            color: var(--muted);
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 11px 20px;
            font-size: 13px;
            text-decoration: none;
        }

        .btn-cancel:hover {
            background: #f5f5f1;
            color: var(--text);
        }

        .info-box {
            background: var(--green-light);
            border-radius: 10px;
            padding: 14px 16px;
            color: var(--green);
            font-size: 12px;
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 20px 14px;
            }

            .form-card {
                padding: 20px;
            }

            .page-title {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

@include('admin.partials.sidebar')

<main class="main-content">

    <div class="mb-4">
        <h1 class="page-title mb-1">Edit Pengguna</h1>
        <p class="page-subtitle mb-0">
            Perbarui informasi akun pengguna FreshMart.
        </p>
    </div>

    <div class="form-card">

        <div class="mb-4">
            <h5 class="fw-bold mb-1">Informasi Pengguna</h5>
            <p class="text-secondary small mb-0">
                Periksa kembali data sebelum menyimpan perubahan.
            </p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data berikut:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('admin.pengguna.update', $pengguna->id_user) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="row g-3">

                <div class="col-md-6">
                    <label for="nama" class="form-label">
                        Nama Lengkap <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        class="form-control"
                        value="{{ old('nama', $pengguna->nama) }}"
                        placeholder="Masukkan nama lengkap"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label">
                        Email <span class="text-danger">*</span>
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        value="{{ old('email', $pengguna->email) }}"
                        placeholder="contoh@email.com"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label for="no_telepon" class="form-label">
                        Nomor Telepon
                    </label>

                    <input
                        type="text"
                        id="no_telepon"
                        name="no_telepon"
                        class="form-control"
                        value="{{ old('no_telepon', $pengguna->no_telepon) }}"
                        placeholder="Masukkan nomor telepon"
                    >
                </div>

                <div class="col-md-6">
                    <label for="role" class="form-label">
                        Jabatan <span class="text-danger">*</span>
                    </label>

                    <select
                        name="role"
                        id="role"
                        class="form-select"
                        required
                    >
                        <option value="pelanggan"
                            {{ old('role', $pengguna->role) == 'pelanggan' ? 'selected' : '' }}>
                            Pelanggan
                        </option>

                        <option value="staff_gudang"
                            {{ old('role', $pengguna->role) == 'staff_gudang' ? 'selected' : '' }}>
                            Staff Gudang
                        </option>

                        <option value="owner"
                            {{ old('role', $pengguna->role) == 'owner' ? 'selected' : '' }}>
                            Owner
                        </option>
                    </select>
                </div>

                <div class="col-12">
                    <hr class="my-2">

                    <h6 class="fw-bold mb-1">Ganti Password</h6>
                    <p class="text-secondary small mb-0">
                        Kosongkan jika tidak ingin mengubah password pengguna.
                    </p>
                </div>

                <div class="col-md-6">
                    <label for="password" class="form-label">
                        Password Baru
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Minimal 8 karakter"
                        autocomplete="new-password"
                    >

                    <div class="form-text">
                        Isi hanya jika ingin mengganti password.
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="password_confirmation" class="form-label">
                        Konfirmasi Password Baru
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password baru"
                        autocomplete="new-password"
                    >
                </div>

            </div>

            <div class="info-box mt-4">
                <i class="bi bi-info-circle me-2"></i>
                Pastikan jabatan pengguna sudah sesuai. Perubahan jabatan akan
                memengaruhi akses halaman setelah pengguna login kembali.
            </div>

            <div class="d-flex flex-wrap justify-content-end gap-2 mt-4">

                <a
                    href="{{ route('admin.pengguna.index') }}"
                    class="btn-cancel"
                >
                    Batal
                </a>

                <button type="submit" class="btn-green">
                    <i class="bi bi-check-circle me-1"></i>
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
