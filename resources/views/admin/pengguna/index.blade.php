
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna | FreshMart Admin</title>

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

        .summary-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 22px;
            height: 100%;
        }

        .summary-label {
            font-size: 13px;
            color: var(--muted);
            margin-bottom: 8px;
        }

        .summary-number {
            font-size: 27px;
            font-weight: 700;
            color: var(--green);
        }

        .summary-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: var(--green-light);
            color: var(--green);
            font-size: 20px;
        }

        .content-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 24px;
        }

        .form-control,
        .form-select {
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 10px 13px;
            font-size: 13px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--green);
            box-shadow: 0 0 0 3px rgba(49, 91, 67, .1);
        }

        .btn-green {
            background: var(--green);
            color: white;
            border: none;
            border-radius: 9px;
            padding: 10px 17px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-green:hover {
            background: #244632;
            color: white;
        }

        .btn-reset {
            border: 1px solid var(--border);
            color: var(--muted);
            border-radius: 9px;
            padding: 10px 14px;
            font-size: 13px;
            text-decoration: none;
        }

        .btn-reset:hover {
            background: #f5f5f1;
            color: var(--text);
        }

        .table {
            font-size: 13px;
            vertical-align: middle;
        }

        .table thead th {
            background: #f7f8f5;
            color: var(--muted);
            font-weight: 600;
            padding: 14px 12px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        .table tbody td {
            padding: 15px 12px;
            border-bottom: 1px solid #f0f0eb;
        }

        .user-name {
            font-weight: 600;
            color: var(--text);
        }

        .user-email {
            color: var(--muted);
            font-size: 12px;
        }

        .role-badge,
        .status-badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .role-pelanggan {
            background: #e8f0ff;
            color: #315a9a;
        }

        .role-staff {
            background: #fff2dc;
            color: #9a6718;
        }

        .role-owner {
            background: #eee8ff;
            color: #6946a5;
        }

        .status-active {
            background: #e5f4e9;
            color: #287344;
        }

        .status-inactive {
            background: #fde9e7;
            color: #b63e35;
        }

        .btn-action {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: white;
            color: var(--green);
            text-decoration: none;
            font-size: 14px;
        }

        .btn-action:hover {
            background: var(--green-light);
        }

        .btn-toggle {
            border: 1px solid var(--border);
            background: white;
            border-radius: 8px;
            padding: 6px 9px;
            font-size: 12px;
        }

        .btn-toggle:hover {
            background: #f5f5f1;
        }

        .empty-state {
            padding: 45px 15px;
            text-align: center;
            color: var(--muted);
        }

        .empty-state i {
            font-size: 38px;
            display: block;
            margin-bottom: 12px;
        }

        .pagination {
            margin-bottom: 0;
        }

        .page-link {
            color: var(--green);
            font-size: 13px;
        }

        .page-item.active .page-link {
            background: var(--green);
            border-color: var(--green);
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                padding: 20px 14px;
            }

            .page-title {
                font-size: 25px;
            }

            .content-card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

@include('admin.partials.sidebar')

<main class="main-content">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="page-title mb-1">Kelola Pengguna</h1>
            <p class="page-subtitle mb-0">
                Kelola akun pelanggan, staff gudang, dan owner FreshMart.
            </p>
        </div>

        <a href="{{ route('admin.pengguna.create') }}" class="btn btn-green">
            <i class="bi bi-person-plus me-1"></i>
            Tambah Staff / Owner
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Ringkasan Pengguna --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="summary-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="summary-label">Total Pelanggan</div>
                        <div class="summary-number">
                            {{ \App\Models\User::where('role', 'pelanggan')->count() }}
                        </div>
                    </div>
                    <div class="summary-icon">
                        <i class="bi bi-person"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="summary-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="summary-label">Staff Gudang Aktif</div>
                        <div class="summary-number">
                            {{ \App\Models\User::where('role', 'staff_gudang')->where('status', true)->count() }}
                        </div>
                    </div>
                    <div class="summary-icon">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="summary-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="summary-label">Owner Aktif</div>
                        <div class="summary-number">
                            {{ \App\Models\User::where('role', 'owner')->where('status', true)->count() }}
                        </div>
                    </div>
                    <div class="summary-icon">
                        <i class="bi bi-person-badge"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Tabel Pengguna --}}
    <div class="content-card">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h5 class="fw-bold mb-1">Daftar Pengguna</h5>
                <p class="text-secondary small mb-0">
                    Total {{ $pengguna->total() }} akun ditemukan.
                </p>
            </div>
        </div>

        {{-- Filter --}}
        <form action="{{ route('admin.pengguna.index') }}" method="GET" class="mb-4">

            <div class="row g-2">

                <div class="col-lg-5">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama atau email pengguna..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-lg-3">
                    <select name="role" class="form-select">
                        <option value="">Semua Jabatan</option>
                        <option value="pelanggan" {{ request('role') == 'pelanggan' ? 'selected' : '' }}>
                            Pelanggan
                        </option>
                        <option value="staff_gudang" {{ request('role') == 'staff_gudang' ? 'selected' : '' }}>
                            Staff Gudang
                        </option>
                        <option value="owner" {{ request('role') == 'owner' ? 'selected' : '' }}>
                            Owner
                        </option>
                    </select>
                </div>

                <div class="col-lg-2">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>
                </div>

                <div class="col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-green flex-fill">
                        <i class="bi bi-search"></i>
                        Cari
                    </button>

                    <a href="{{ route('admin.pengguna.index') }}" class="btn-reset">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>

            </div>
        </form>

        {{-- Tabel --}}
        <div class="table-responsive">

            <table class="table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pengguna</th>
                        <th>No. Telepon</th>
                        <th>Jabatan</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pengguna as $index => $user)

                        <tr>
                            <td>
                                {{ $pengguna->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="user-name">
                                    {{ $user->nama }}
                                </div>
                                <div class="user-email">
                                    {{ $user->email }}
                                </div>
                            </td>

                            <td>
                                {{ $user->no_telepon ?: '-' }}
                            </td>

                            <td>
                                @if($user->role === 'pelanggan')
                                    <span class="role-badge role-pelanggan">
                                        Pelanggan
                                    </span>
                                @elseif($user->role === 'staff_gudang')
                                    <span class="role-badge role-staff">
                                        Staff Gudang
                                    </span>
                                @elseif($user->role === 'owner')
                                    <span class="role-badge role-owner">
                                        Owner
                                    </span>
                                @else
                                    <span class="role-badge">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                @if($user->status)
                                    <span class="status-badge status-active">
                                        Aktif
                                    </span>
                                @else
                                    <span class="status-badge status-inactive">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">

                                <div class="d-flex justify-content-center gap-2">

                                    <a
                                        href="{{ route('admin.pengguna.edit', $user->id_user) }}"
                                        class="btn-action"
                                        title="Edit pengguna"
                                    >
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form
                                        action="{{ route('admin.pengguna.toggle-status', $user->id_user) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah kamu yakin ingin mengubah status akun ini?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="btn-toggle"
                                            title="{{ $user->status ? 'Nonaktifkan akun' : 'Aktifkan akun' }}"
                                        >
                                            @if($user->status)
                                                <i class="bi bi-person-slash text-danger"></i>
                                            @else
                                                <i class="bi bi-person-check text-success"></i>
                                            @endif
                                        </button>
                                    </form>

                                </div>

                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="bi bi-people"></i>
                                    <strong>Tidak ada pengguna ditemukan.</strong>
                                    <div class="small mt-1">
                                        Coba ubah kata pencarian atau filter.
                                    </div>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-3">

            <small class="text-secondary">
                Menampilkan {{ $pengguna->firstItem() ?? 0 }}
                sampai {{ $pengguna->lastItem() ?? 0 }}
                dari {{ $pengguna->total() }} pengguna
            </small>

            {{ $pengguna->links() }}

        </div>

    </div>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
