
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar | FreshMart</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #1F7A45;
            --dark-green: #155C35;
            --cream: #FFF9ED;
            --text: #26352B;
            --muted: #718078;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            min-height: 100vh;
            background: var(--cream);
            color: var(--text);
        }

        .register-wrapper {
            min-height: 100vh;
            display: flex;
        }

        .brand-panel {
            width: 50%;
            background: linear-gradient(145deg, #155C35, #1F7A45);
            color: white;
            padding: 55px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand-name {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .brand-content {
            max-width: 480px;
        }

        .brand-content h1 {
            font-size: clamp(35px, 4vw, 52px);
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .brand-content p {
            color: #dceee1;
            font-size: 16px;
            line-height: 1.8;
        }

        .brand-icon {
            font-size: 100px;
            margin-bottom: 25px;
        }

        .brand-footer {
            color: #dceee1;
            font-size: 13px;
        }

        .form-panel {
            width: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 25px;
        }

        .register-card {
            width: 100%;
            max-width: 430px;
        }

        .register-card h2 {
            font-weight: 800;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: var(--muted);
            margin-bottom: 28px;
        }

        .form-label {
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 9px;
        }

        .form-control {
            padding: 12px 15px;
            border: 1px solid #E7EDE7;
            border-radius: 10px;
            background: white;
        }

        .form-control:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(31, 122, 69, .12);
        }

        .btn-register {
            background: var(--green);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 14px;
            font-weight: 700;
            width: 100%;
            transition: .2s;
        }

        .btn-register:hover {
            background: var(--dark-green);
            color: white;
        }

        .login-link {
            color: var(--green);
            font-weight: 700;
            text-decoration: none;
        }

        .login-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .brand-panel {
                display: none;
            }

            .form-panel {
                width: 100%;
                padding: 30px 22px;
            }

            .register-card h2 {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>

<div class="register-wrapper">

    <section class="brand-panel">
        <div class="brand-name">🌿 FreshMart</div>

        <div class="brand-content">
            <div class="brand-icon">🥬</div>
            <h1>Mulai Belanja Lebih Cerdas.</h1>
            <p>
                Bergabunglah dengan FreshMart dan nikmati
                pengalaman belanja kebutuhan harian yang
                praktis, mudah, dan nyaman.
            </p>
        </div>

        <div class="brand-footer">
            © {{ date('Y') }} FreshMart. All rights reserved.
        </div>
    </section>

    <section class="form-panel">
        <div class="register-card">

            <h2>Buat Akun</h2>
            <p class="subtitle">Daftar sekarang untuk mulai menggunakan FreshMart.</p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.process') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input
                        type="text"
                        name="nama"
                        id="nama"
                        class="form-control"
                        placeholder="Masukkan nama lengkap"
                        value="{{ old('nama') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="no_telepon" class="form-label">Nomor Telepon</label>
                    <input
                        type="tel"
                        name="no_telepon"
                        id="no_telepon"
                        class="form-control"
                        placeholder="Contoh: 081234567890"
                        value="{{ old('no_telepon') }}"
                    >
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control"
                        placeholder="nama@email.com"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Minimal 8 karakter"
                        required
                    >
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-register">
                    Buat Akun
                </button>
            </form>

            <p class="text-center mt-4 mb-0" style="color: var(--muted); font-size: 14px;">
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="login-link">Masuk sekarang</a>
            </p>

        </div>
    </section>

</div>

</body>
</html>
