
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stok dan Batch - FreshMart</title>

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

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            gap: 15px;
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

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
        }

        .user-icon {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #e2eee4;
            color: #285b47;
            font-size: 18px;
        }

        .btn-green {
            background: #24543f;
            border: none;
            border-radius: 9px;
            padding: 11px 17px;
            color: white;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-green:hover {
            background: #173f32;
            color: white;
        }

        .stat-card {
            height: 100%;
            padding: 22px;
            background: white;
            border: 1px solid #edf0e9;
            border-radius: 13px;
            box-shadow: 0 3px 12px rgba(35, 65, 47, .035);
        }

        .stat-label {
            color: #829087;
            font-size: 12px;
        }

        .stat-value {
            margin-top: 10px;
            font-size: 27px;
            font-weight: 700;
            color: #234b38;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: #eaf3eb;
            color: #326b4d;
            font-size: 20px;
        }

        .section-card {
            margin-top: 25px;
            padding: 23px;
            background: white;
            border: 1px solid #edf0e9;
            border-radius: 13px;
            box-shadow: 0 3px 12px rgba(35, 65, 47, .035);
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #234b38;
        }

        .section-subtitle {
            margin-top: 4px;
            color: #8a978e;
            font-size: 12px;
        }

        .table {
            margin-top: 18px;
            font-size: 12px;
            vertical-align: middle;
        }

        .table thead th {
            padding: 13px 12px;
            background: #f5f8f3;
            color: #718078;
            border-bottom: 1px solid #e9eee7;
            font-weight: 700;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 14px 12px;
            color: #53645a;
            border-color: #eff2ed;
        }

        .badge-soft {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #e7f3e8;
            color: #327348;
            font-size: 10px;
            font-weight: 700;
        }

        .badge-warning {
            background: #fff3d9;
            color: #a36d13;
        }

        .badge-danger {
            background: #fde8e6;
            color: #b33e35;
        }

        .empty-state {
            padding: 30px;
            color: #8a978e;
            text-align: center;
        }

        .empty-state i {
            display: block;
            margin-bottom: 10px;
            font-size: 30px;
        }

        .pagination {
            flex-wrap: wrap;
            gap: 4px;
            margin: 0;
        }

        .pagination .page-link {
            color: #234b35;
            font-size: 12px;
        }

        .pagination .active .page-link {
            background: #234b35;
            border-color: #234b35;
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
                width: calc(100% - 75px);
                padding: 25px 17px;
            }

            .topbar {
                align-items: flex-start;
                gap: 12px;
            }

            .page-title {
                font-size: 23px;
            }

            .user-info {
                display: none;
            }

            .section-card {
                padding: 15px;
            }
        }

        @media (max-width: 576px) {
            .main {
                padding: 20px 13px;
            }

            .topbar {
                flex-direction: column;
            }

            .topbar > .d-flex {
                width: 100%;
                flex-wrap: wrap;
            }
        }
    </style>
    <link href="{{ asset('css/admin-sidebar.css') }}" rel="stylesheet">
</head>
<body>

    @include('admin.partials.sidebar')

<main class="main admin-main">

    <div class="topbar">
        <div>
            <div class="page-title">Stok dan Batch</div>
            <div class="subtitle">Pantau persediaan dan tanggal kedaluwarsa produk FreshMart.</div>
        </div>

        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('admin.stok.create') }}" class="btn btn-green">
                <i class="bi bi-plus-lg me-1"></i> Tambah Batch
            </a>

            <div class="user-info">
                <div class="user-icon"><i class="bi bi-person"></i></div>
                <span>{{ Auth::user()->nama }}</span>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="stat-label">Total Jenis Produk</div>
                        <div class="stat-value">{{ $produk->total() }}</div>
                    </div>
                    <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="stat-label">Total Stok Tersedia</div>
                        <div class="stat-value">{{ number_format((float) $totalStok, 2, ',', '.') }}</div>
                    </div>
                    <div class="stat-icon"><i class="bi bi-boxes"></i></div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="stat-label">Batch Hampir Kedaluwarsa</div>
                        <div class="stat-value">{{ $batchHampirKedaluwarsa->count() }}</div>
                    </div>
                    <div class="stat-icon"><i class="bi bi-calendar2-warning"></i></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Daftar stok per produk --}}
    <section class="section-card">
        <div class="section-title">Ringkasan Stok Produk</div>
        <div class="section-subtitle">Total stok dihitung dari seluruh batch setiap produk.</div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Total Stok</th>
                        <th>Satuan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produk as $item)
                        <tr>
                            <td>{{ $loop->iteration + ($produk->currentPage() - 1) * $produk->perPage() }}</td>
                            <td class="fw-semibold">{{ $item->nama_produk }}</td>
                            <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                            <td class="fw-semibold">
                                {{ number_format((float) ($item->batch_produk_sum_jumlah_tersedia ?? 0), 2, ',', '.') }}
                            </td>
                            <td>{{ $item->satuan }}</td>
                            <td>
                                @if(($item->batch_produk_sum_jumlah_tersedia ?? 0) > 0)
                                    <span class="badge-soft">Tersedia</span>
                                @else
                                    <span class="badge-soft badge-danger">Stok Habis</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                <i class="bi bi-box"></i>
                                Belum ada data produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $produk->links('pagination::bootstrap-5') }}
    </section>

    {{-- Daftar batch --}}
    <section class="section-card">
        <div class="section-title">Daftar Batch Produk</div>
        <div class="section-subtitle">Informasi stok berdasarkan kode batch dan masa kedaluwarsa.</div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Batch</th>
                        <th>Nama Produk</th>
                        <th>Stok Tersedia</th>
                        <th>Tanggal Masuk</th>
                        <th>Kedaluwarsa</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($batch as $item)
                        <tr>
                            <td>{{ $loop->iteration + ($batch->currentPage() - 1) * $batch->perPage() }}</td>
                            <td class="fw-semibold">{{ $item->kode_batch }}</td>
                            <td>{{ $item->produk->nama_produk ?? '-' }}</td>
                            <td>{{ number_format((float) $item->jumlah_tersedia, 2, ',', '.') }}</td>
                            <td>{{ $item->tanggal_masuk->format('d-m-Y') }}</td>
                            <td>
                               @if(!$item->tanggal_kedaluwarsa)
    <span class="badge-soft">
        Tidak Ada
    </span>
@elseif($item->tanggal_kedaluwarsa->isPast())
    <span class="badge-soft badge-danger">
        Kedaluwarsa
    </span>
@elseif($item->tanggal_kedaluwarsa->diffInDays(now()) <= 30)
    <span class="badge-soft badge-warning">
        {{ $item->tanggal_kedaluwarsa->format('d-m-Y') }}
    </span>
@else
    {{ $item->tanggal_kedaluwarsa->format('d-m-Y') }}
@endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                <i class="bi bi-inbox"></i>
                                Belum ada batch stok. Silakan tambahkan batch baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $batch->links('pagination::bootstrap-5') }}
    </section>

    {{-- Peringatan kedaluwarsa --}}
    <section class="section-card">
        <div class="section-title">
            <i class="bi bi-exclamation-triangle me-2 text-warning"></i>
            Peringatan Kedaluwarsa
        </div>
        <div class="section-subtitle">Batch yang akan kedaluwarsa dalam 30 hari ke depan.</div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Kode Batch</th>
                        <th>Produk</th>
                        <th>Stok Tersedia</th>
                        <th>Tanggal Kedaluwarsa</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($batchHampirKedaluwarsa as $item)
                        <tr>
                            <td>{{ $item->kode_batch }}</td>
                            <td>{{ $item->produk->nama_produk ?? '-' }}</td>
                            <td>{{ number_format((float) $item->jumlah_tersedia, 2, ',', '.') }}</td>
                            <td>
                                <span class="badge-soft badge-warning">
                                    {{ $item->tanggal_kedaluwarsa->format('d-m-Y') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">
                                <i class="bi bi-check-circle"></i>
                                Tidak ada batch yang hampir kedaluwarsa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Riwayat stok --}}
    <section class="section-card">
        <div class="section-title">Riwayat Stok Terbaru</div>
        <div class="section-subtitle">Catatan transaksi stok masuk dan keluar.</div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Kode Batch</th>
                        <th>Jenis Transaksi</th>
                        <th>Jumlah</th>
                        <th>Petugas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayat as $item)
                        <tr>
                            <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
                            <td>{{ $item->batchProduk->produk->nama_produk ?? '-' }}</td>
                            <td>{{ $item->batchProduk->kode_batch ?? '-' }}</td>
                            <td>
                                @if($item->jenis_transaksi === 'masuk')
                                    <span class="badge-soft">Stok Masuk</span>
                                @elseif($item->jenis_transaksi === 'keluar')
                                    <span class="badge-soft badge-warning">Stok Keluar</span>
                                @else
                                    <span class="badge-soft badge-danger">{{ ucfirst($item->jenis_transaksi) }}</span>
                                @endif
                            </td>
                            <td>{{ number_format((float) $item->jumlah, 2, ',', '.') }}</td>
                            <td>{{ $item->user->nama ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                <i class="bi bi-clock-history"></i>
                                Belum ada riwayat stok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
