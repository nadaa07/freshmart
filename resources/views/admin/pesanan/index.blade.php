
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pesanan | FreshMart</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f8f7f1;
            color: #26382c;
        }

        /* SIDEBAR */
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
            flex-shrink: 0;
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
            background: transparent;
            border: 0;
            color: #f2c7bd;
            text-align: left;
            padding: 12px 14px;
            border-radius: 9px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .logout:hover {
            background: rgba(255,255,255,.09);
        }

        /* KONTEN UTAMA */
        .main {
            margin-left: 260px;
            width: calc(100% - 260px);
            min-height: 100vh;
            padding: 38px 42px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            font-weight: 700;
            color: #193b29;
        }

        .page-subtitle {
            color: #78847b;
            font-size: 14px;
            margin-top: 5px;
        }

        .content-card {
            background: white;
            border-radius: 15px;
            padding: 24px;
            box-shadow: 0 4px 18px rgba(25, 59, 41, .05);
            margin-top: 28px;
        }

        /* BAGIAN PENCARIAN DAN FILTER */
        .filter-form {
            display: grid;
            grid-template-columns: minmax(220px, 1.5fr) minmax(160px, 1fr) minmax(150px, 1fr) auto auto;
            gap: 10px;
            width: 100%;
            margin-top: 22px;
            align-items: center;
        }

        .search-input,
        .filter-select {
            width: 100%;
            min-width: 0;
            border: 1px solid #e0e6df;
            border-radius: 8px;
            padding: 11px 13px;
            font-size: 13px;
            height: 43px;
        }

        .search-input:focus,
        .filter-select:focus {
            border-color: #315b40;
            box-shadow: 0 0 0 3px rgba(49, 91, 64, .1);
        }

        .btn-filter {
            background: #193b29;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 11px 20px;
            font-size: 13px;
            height: 43px;
            white-space: nowrap;
        }

        .btn-filter:hover {
            background: #315b40;
            color: white;
        }

        .btn-reset {
            border-radius: 8px;
            font-size: 13px;
            padding: 10px 15px;
            height: 43px;
            white-space: nowrap;
        }

        /* TABEL */
        .table-responsive {
            margin-top: 22px;
            width: 100%;
            overflow-x: auto;
        }

        table {
            min-width: 1200px;
            width: 100%;
            margin-bottom: 0 !important;
        }

        thead th {
            background: #f3f6f1 !important;
            color: #526357 !important;
            font-size: 12px;
            font-weight: 700;
            padding: 15px 12px !important;
            border-bottom: 1px solid #e5ebe4 !important;
            white-space: nowrap;
        }

        tbody td {
            padding: 15px 12px !important;
            font-size: 13px;
            vertical-align: middle;
            color: #405046;
            border-bottom: 1px solid #edf0eb;
            white-space: nowrap;
        }

        .order-code {
            font-weight: 700;
            color: #193b29;
        }

        .customer-name {
            font-weight: 600;
            color: #304438;
        }

        .customer-email {
            font-size: 11px;
            color: #8b968e;
            margin-top: 3px;
        }

        /* STATUS */
        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-menunggu {
            background: #fff3d9;
            color: #9a6a13;
        }

        .status-proses {
            background: #e2efff;
            color: #2762a0;
        }

        .status-siap {
            background: #e5e2ff;
            color: #6252a5;
        }

        .status-selesai {
            background: #dff4e5;
            color: #267344;
        }

        .status-batal {
            background: #fde5e5;
            color: #b33c3c;
        }

        .status-default {
            background: #edf0ed;
            color: #657268;
        }

        /* TOMBOL DETAIL */
        .btn-detail {
            display: inline-block;
            text-decoration: none;
            background: #e9f1e9;
            color: #285239;
            padding: 7px 13px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-detail:hover {
            background: #193b29;
            color: white;
        }

        /* KOSONG */
        .empty-state {
            text-align: center;
            padding: 55px 20px;
            color: #89948b;
        }

        .empty-state h5 {
            color: #405046;
            font-weight: 700;
            margin-bottom: 8px;
        }

        /* PAGINATION */
        .pagination {
            margin-bottom: 0;
        }

        .page-link {
            color: #315b40;
            border-color: #e3e9e2;
        }

        .page-item.active .page-link {
            background: #193b29;
            border-color: #193b29;
        }

        /* RESPONSIVE */
        @media (max-width: 1100px) {
            .main {
                padding: 30px 25px;
            }

            .filter-form {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .search-input {
                grid-column: span 2;
            }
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
                padding: 28px 20px;
            }
        }

        @media (max-width: 600px) {
            .main {
                padding: 22px 14px;
            }

            .page-title {
                font-size: 25px;
            }

            .content-card {
                padding: 16px;
            }

            .filter-form {
                grid-template-columns: 1fr;
            }

            .search-input {
                grid-column: auto;
            }

            .btn-filter,
            .btn-reset {
                width: 100%;
            }
        }
    </style>
    <link href="{{ asset('css/admin-sidebar.css') }}" rel="stylesheet">
</head>

<body>

    {{-- SIDEBAR --}}
    @include('admin.partials.sidebar')


    {{-- KONTEN UTAMA --}}
    <main class="main admin-main">

        <div class="mb-4">
            <h1 class="page-title">Kelola Pesanan</h1>

            <p class="page-subtitle">
                Lihat dan pantau seluruh pesanan pelanggan FreshMart.
            </p>
        </div>


        {{-- ALERT --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif


        {{-- TABEL PESANAN --}}
        <section class="content-card">

            <div>
                <h5 class="fw-bold mb-1" style="color:#193b29;">
                    Daftar Pesanan
                </h5>

                <small class="text-muted">
                    Total {{ $pesanan->total() }} pesanan
                </small>
            </div>


            {{-- FORM PENCARIAN DAN FILTER --}}
            <form action="{{ route('admin.pesanan.index') }}"
                  method="GET"
                  class="filter-form">

                <input
                    type="text"
                    name="search"
                    class="form-control search-input"
                    placeholder="Cari kode atau pelanggan..."
                    value="{{ request('search') }}"
                >

                <select name="status" class="form-select filter-select">

                    <option value="">Semua Status</option>

                    <option value="menunggu_pembayaran" @selected(request('status') == 'menunggu_pembayaran')>
                        Menunggu Pembayaran
                    </option>

                    <option value="menunggu_verifikasi" @selected(request('status') == 'menunggu_verifikasi')>
                        Menunggu Verifikasi
                    </option>

                    <option value="diproses" @selected(request('status') == 'diproses')>
                        Diproses
                    </option>

                    <option value="siap_diambil" @selected(request('status') == 'siap_diambil')>
                        Siap Diambil
                    </option>

                    <option value="selesai" @selected(request('status') == 'selesai')>
                        Selesai
                    </option>

                    <option value="dibatalkan" @selected(request('status') == 'dibatalkan')>
                        Dibatalkan
                    </option>

                </select>


                <select name="metode_pembayaran" class="form-select filter-select">

                    <option value="">Semua Metode</option>

                    <option value="transfer_bank" @selected(request('metode_pembayaran') == 'transfer_bank')>
                        Transfer Bank
                    </option>

                    <option value="cod" @selected(request('metode_pembayaran') == 'cod')>
                        COD
                    </option>

                </select>


                <button type="submit" class="btn btn-filter">
                    <i class="bi bi-search"></i>
                    Cari
                </button>


                @if(request()->hasAny(['search', 'status', 'metode_pembayaran']))

                    <a href="{{ route('admin.pesanan.index') }}"
                       class="btn btn-outline-secondary btn-reset">
                        Reset
                    </a>

                @endif

            </form>


            {{-- TABEL --}}
            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total Harga</th>
                            <th>Pembayaran</th>
                            <th>Status Pesanan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($pesanan as $index => $item)

                            <tr>

                                <td>
                                    {{ $pesanan->firstItem() + $index }}
                                </td>

                                <td>
                                    <span class="order-code">
                                        {{ $item->kode_pesanan }}
                                    </span>
                                </td>

                                <td>
                                    <div class="customer-name">
                                        {{ $item->user->nama ?? 'Pelanggan' }}
                                    </div>

                                    <div class="customer-email">
                                        {{ $item->user->email ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    {{ $item->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    <strong>
                                        Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                                    </strong>
                                </td>

                                <td>

                                    @if($item->pembayaran)

                                        <div class="mb-1">
                                            {{ $item->pembayaran->metode_pembayaran == 'transfer_bank' ? 'Transfer Bank' : 'COD' }}
                                        </div>

                                        @php
                                            $statusBayar = $item->pembayaran->status_pembayaran;
                                        @endphp

                                        @if($statusBayar == 'berhasil')
                                            <span class="status status-selesai">Berhasil</span>

                                        @elseif($statusBayar == 'menunggu_verifikasi')
                                            <span class="status status-menunggu">Menunggu Verifikasi</span>

                                        @elseif($statusBayar == 'ditolak')
                                            <span class="status status-batal">Ditolak</span>

                                        @elseif($statusBayar == 'gagal')
                                            <span class="status status-batal">Gagal</span>

                                        @else
                                            <span class="status status-default">Menunggu</span>
                                        @endif

                                    @else

                                        <span class="status status-default">Belum Ada</span>

                                    @endif

                                </td>

                                <td>

                                    @php
                                        $statusPesanan = $item->status_pesanan;
                                    @endphp

                                    @if($statusPesanan == 'menunggu_pembayaran' || $statusPesanan == 'menunggu_verifikasi')

                                        <span class="status status-menunggu">
                                            {{ $statusPesanan == 'menunggu_pembayaran' ? 'Menunggu Pembayaran' : 'Menunggu Verifikasi' }}
                                        </span>

                                    @elseif($statusPesanan == 'diproses')

                                        <span class="status status-proses">Diproses</span>

                                    @elseif($statusPesanan == 'siap_diambil')

                                        <span class="status status-siap">Siap Diambil</span>

                                    @elseif($statusPesanan == 'selesai')

                                        <span class="status status-selesai">Selesai</span>

                                    @elseif($statusPesanan == 'dibatalkan')

                                        <span class="status status-batal">Dibatalkan</span>

                                    @else

                                        <span class="status status-default">{{ $statusPesanan }}</span>

                                    @endif

                                </td>

                                <td>
                                    <a href="{{ route('admin.pesanan.show', $item->id_pesanan) }}"
                                       class="btn-detail">
                                        <i class="bi bi-eye"></i>
                                        Detail
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8">

                                    <div class="empty-state">
                                        <h5>Belum Ada Pesanan</h5>

                                        <p class="mb-0">
                                            Pesanan pelanggan akan muncul di halaman ini.
                                        </p>
                                    </div>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            @if($pesanan->hasPages())

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

                    <small class="text-muted">
                        Menampilkan {{ $pesanan->firstItem() }}–{{ $pesanan->lastItem() }}
                        dari {{ $pesanan->total() }} pesanan
                    </small>

                    {{ $pesanan->links() }}

                </div>

            @endif

        </section>

    </main>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
