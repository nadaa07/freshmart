
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya | FreshMart</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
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

        .sidebar {
            width: 250px;
            height: 100dvh;
            position: fixed;
            top: 0;
            left: 0;
            background: #173f2b;
            color: white;
            padding: 30px 20px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            scrollbar-width: thin;
            z-index: 10;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
            margin: 0 0 8px 10px;
        }

        .brand-sub {
            color: #b9cbbd;
            font-size: 11px;
            letter-spacing: 2px;
            margin: 0 0 40px 10px;
        }

        .menu-label {
            font-size: 10px;
            color: #a8c0ad;
            letter-spacing: 1.5px;
            margin: 0 0 12px 10px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            margin-bottom: 7px;
            border-radius: 10px;
            text-decoration: none;
            color: #d9e5dc;
            font-size: 13px;
            font-weight: 500;
            transition: .2s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #315b40;
            color: white;
        }

        .nav-link i {
            font-size: 17px;
        }

        .sidebar-bottom {
            margin-top: auto;
            border-top: 1px solid rgba(255,255,255,.13);
            padding-top: 12px;
        }

        .main {
            margin-left: 250px;
            padding: 35px 45px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .breadcrumb {
            font-size: 12px;
            color: #89958b;
            margin-bottom: 8px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: #244d34;
        }

        .top-right {
            display: flex;
            align-items: center;
            gap: 12px;
            background: white;
            padding: 10px 16px;
            border-radius: 30px;
            font-size: 13px;
            border: 1px solid #edf0e9;
        }

        .top-avatar {
            width: 34px;
            height: 34px;
            background: #e5eee4;
            color: #315b40;
            border-radius: 50%;
            display: grid;
            place-items: center;
        }

        .intro {
            margin-bottom: 25px;
        }

        .intro h3 {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            color: #244d34;
        }

        .intro p {
            color: #849087;
            font-size: 13px;
            margin-top: 6px;
        }

        .alert {
            padding: 14px 17px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-success {
            background: #e8f4e9;
            color: #27613a;
        }

        .alert-error {
            background: #fff0ed;
            color: #a33b2c;
        }

        .profile-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.4fr) minmax(280px, .8fr);
            gap: 22px;
            align-items: start;
        }

        .card {
            background: white;
            border: 1px solid #edf0e9;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 20px;
        }

        .card-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            padding-bottom: 20px;
            border-bottom: 1px solid #edf0e9;
            margin-bottom: 22px;
        }

        .heading-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            background: #edf3eb;
            color: #315b40;
            border-radius: 12px;
            font-size: 19px;
        }

        .card-heading h3 {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            color: #244d34;
        }

        .card-heading p {
            font-size: 11px;
            color: #929b92;
            margin-top: 3px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #405244;
            margin-bottom: 8px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #89988b;
            font-size: 15px;
        }

        .form-control {
            width: 100%;
            padding: 13px 14px 13px 42px;
            border: 1px solid #e5eae2;
            border-radius: 9px;
            background: #fcfdfb;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            color: #34483a;
            outline: none;
            transition: .2s;
        }

        .form-control:focus {
            border-color: #668b6d;
            box-shadow: 0 0 0 3px rgba(102, 139, 109, .1);
        }

        .form-control.is-invalid {
            border-color: #d85b50;
        }

        .error-text {
            color: #bd4338;
            font-size: 11px;
            margin-top: 6px;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: none;
            background: #244d34;
            color: white;
            padding: 13px 20px;
            border-radius: 9px;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .btn-primary:hover {
            background: #173f2b;
        }

        .btn-full {
            width: 100%;
        }

        .account-card {
            text-align: center;
        }

        .profile-avatar {
            width: 85px;
            height: 85px;
            border-radius: 50%;
            background: #e8f0e5;
            color: #315b40;
            display: grid;
            place-items: center;
            font-size: 35px;
            margin: 5px auto 15px;
        }

        .account-card h3 {
            font-family: 'Playfair Display', serif;
            font-size: 21px;
            color: #244d34;
        }

        .account-card .email {
            font-size: 12px;
            color: #929b92;
            margin-top: 5px;
            word-break: break-word;
        }

        .account-badge {
            display: inline-block;
            background: #edf3eb;
            color: #315b40;
            padding: 7px 13px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
            margin-top: 14px;
        }

        .account-info {
            text-align: left;
            border-top: 1px solid #edf0e9;
            margin-top: 22px;
            padding-top: 15px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 10px 0;
            font-size: 11px;
        }

        .info-row span:first-child {
            color: #929b92;
        }

        .info-row span:last-child {
            color: #34483a;
            font-weight: 700;
            text-align: right;
            word-break: break-word;
        }

        .security-note {
            display: flex;
            gap: 11px;
            align-items: flex-start;
            background: #f1f5ef;
            padding: 14px;
            border-radius: 10px;
            margin-top: 17px;
        }

        .security-note i {
            color: #315b40;
            font-size: 17px;
        }

        .security-note p {
            font-size: 10px;
            line-height: 1.7;
            color: #667569;
        }

        @media(max-width: 1050px) {
            .profile-layout {
                grid-template-columns: 1fr;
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
                margin: 0 0 35px;
            }

            .brand::after {
                content: 'F';
                font-size: 25px;
            }

            .brand-sub,
            .menu-label,
            .nav-link span {
                display: none;
            }

            .nav-link {
                justify-content: center;
                padding: 14px 5px;
            }

            .nav-link i {
                font-size: 20px;
            }

            .main {
                margin-left: 75px;
                padding: 25px 17px;
            }

            .page-title {
                font-size: 25px;
            }

            .topbar {
                align-items: flex-start;
            }

            .top-right {
                font-size: 0;
                padding: 7px;
            }

            .card {
                padding: 19px;
            }
        }

        @media(max-width: 420px) {
            .btn-primary {
                width: 100%;
            }
        }
    </style>
    <link href="{{ asset('css/pelanggan-sidebar.css') }}" rel="stylesheet">
</head>

<body>

@include('pelanggan.partials.sidebar')

<main class="main">

    <div class="topbar">
        <div>
            <div class="breadcrumb">FreshMart / Profil Saya</div>
            <h1 class="page-title">Profil Saya</h1>
        </div>

        <div class="top-right">
            <div class="top-avatar">
                <i class="bi bi-person"></i>
            </div>
            {{ $user->nama }}
        </div>
    </div>

    <div class="intro">
        <h3>Pengaturan Akun</h3>
        <p>Kelola informasi pribadi dan keamanan akun FreshMart kamu.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <i class="bi bi-exclamation-circle"></i>
            Ada informasi yang belum benar. Silakan periksa kembali formulir.
        </div>
    @endif

    <div class="profile-layout">

        <div>

            <!-- INFORMASI PRIBADI -->
            <section class="card">
                <div class="card-heading">
                    <div class="heading-icon">
                        <i class="bi bi-person-lines-fill"></i>
                    </div>
                    <div>
                        <h3>Informasi Pribadi</h3>
                        <p>Perbarui data informasi akun kamu.</p>
                    </div>
                </div>

                <form action="{{ route('profil.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <div class="input-wrap">
                            <i class="bi bi-person"></i>
                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                class="form-control @error('nama') is-invalid @enderror"
                                value="{{ old('nama', $user->nama) }}"
                                placeholder="Masukkan nama lengkap"
                                required
                            >
                        </div>
                        @error('nama')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <div class="input-wrap">
                            <i class="bi bi-envelope"></i>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email) }}"
                                placeholder="Masukkan email"
                                required
                            >
                        </div>
                        @error('email')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="no_telepon">Nomor Telepon</label>
                        <div class="input-wrap">
                            <i class="bi bi-telephone"></i>
                            <input
                                type="text"
                                id="no_telepon"
                                name="no_telepon"
                                class="form-control @error('no_telepon') is-invalid @enderror"
                                value="{{ old('no_telepon', $user->no_telepon) }}"
                                placeholder="Contoh: 081234567890"
                            >
                        </div>
                        @error('no_telepon')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn-primary">
                        <i class="bi bi-check-circle"></i>
                        Simpan Perubahan
                    </button>
                </form>
            </section>

            <!-- KEAMANAN AKUN -->
            <section class="card">
                <div class="card-heading">
                    <div class="heading-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <div>
                        <h3>Keamanan Akun</h3>
                        <p>Ubah password untuk menjaga keamanan akun.</p>
                    </div>
                </div>

                <form action="{{ route('profil.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="password_lama">Password Saat Ini</label>
                        <div class="input-wrap">
                            <i class="bi bi-lock"></i>
                            <input
                                type="password"
                                id="password_lama"
                                name="password_lama"
                                class="form-control @error('password_lama') is-invalid @enderror"
                                placeholder="Masukkan password saat ini"
                                required
                            >
                        </div>
                        @error('password_lama')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Password Baru</label>
                        <div class="input-wrap">
                            <i class="bi bi-key"></i>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Minimal 8 karakter"
                                required
                            >
                        </div>
                        @error('password')
                            <div class="error-text">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password Baru</label>
                        <div class="input-wrap">
                            <i class="bi bi-key-fill"></i>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Ulangi password baru"
                                required
                            >
                        </div>
                    </div>

                    <button type="submit" class="btn-primary">
                        <i class="bi bi-shield-check"></i>
                        Perbarui Password
                    </button>
                </form>

                <div class="security-note">
                    <i class="bi bi-info-circle"></i>
                    <p>Gunakan password minimal 8 karakter. Jangan bagikan password kepada siapa pun untuk menjaga keamanan akun kamu.</p>
                </div>
            </section>

        </div>

        <!-- RINGKASAN AKUN -->
        <div>
            <section class="card account-card">
                <div class="profile-avatar">
                    <i class="bi bi-person-fill"></i>
                </div>

                <h3>{{ $user->nama }}</h3>
                <div class="email">{{ $user->email }}</div>

                <span class="account-badge">
                    <i class="bi bi-patch-check-fill"></i>
                    Akun Pelanggan
                </span>

                <div class="account-info">
                    <div class="info-row">
                        <span>Nomor Telepon</span>
                        <span>{{ $user->no_telepon ?: 'Belum diisi' }}</span>
                    </div>

                    <div class="info-row">
                        <span>ID Pengguna</span>
                        <span>#{{ $user->id_user }}</span>
                    </div>

                    <div class="info-row">
                        <span>Bergabung Sejak</span>
                        <span>{{ $user->created_at->format('d M Y') }}</span>
                    </div>
                </div>
            </section>
        </div>

    </div>

</main>

</body>
</html>
