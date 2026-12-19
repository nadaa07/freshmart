
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Stok | FreshMart</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --green: #315c42;
            --green-dark: #244632;
            --green-light: #eaf2eb;
            --cream: #f8f7f2;
            --text: #28352c;
            --muted: #849087;
            --border: #e9ece8;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--cream);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: white;
            border-right: 1px solid var(--border);
            position: fixed;
            top: 0;
            left: 0;
            padding: 28px 20px;
            z-index: 100;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
            color: var(--green);
            margin-bottom: 5px;
        }

        .brand-subtitle {
            color: var(--muted);
            font-size: 11px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .menu-label {
            margin: 35px 0 12px;
            color: #a1aaa3;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            margin-bottom: 7px;
            color: #69756d;
            text-decoration: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
        }

        .sidebar a i { font-size: 17px; }

        .sidebar a:hover,
        .sidebar a.active {
            color: var(--green);
            background: var(--green-light);
        }

        .main {
            margin-left: 250px;
            padding: 35px;
            max-width: 1600px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
        }

        .page-heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            margin-bottom: 7px;
        }

        .page-heading p {
            color: var(--muted);
            font-size: 13px;
            margin: 0;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 16px;
            background: white;
            border: 1px solid var(--border);
            color: var(--green);
            border-radius: 9px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 22px;
            height: 100%;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            background: var(--green-light);
            color: var(--green);
            font-size: 20px;
            margin-bottom: 17px;
        }

        .stat-card small {
            display: block;
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 7px;
        }

        .stat-card h3 {
            font-size: 25px;
            font-weight: 700;
            margin: 0;
        }

        .section-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 24px;
            margin-top: 25px;
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .section-description {
            color: var(--muted);
            font-size: 12px;
            margin-bottom: 20px;
        }

        .table {
            font-size: 12px;
            vertical-align: middle;
            margin-bottom: 0;
        }

        .table thead th {
            color: #78847b;
            background: #f8faf7;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .5px;
            font-weight: 700;
            padding: 14px 12px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 14px 12px;
            border-color: #f0f2ef;
        }

        .product-name {
            font-weight: 700;
            color: var(--text);
        }

        .muted-text { color: var(--muted); }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .status-safe {
            color: #287346;
            background: #e7f5eb;
        }

        .status-empty {
            color: #a43b3b;
            background: #fdeaea;
        }

        .status-expired {
            color: #a43b3b;
            background: #fdeaea;
        }

        .status-warning {
            color: #95620b;
            background: #fff3d8;
        }

        .status-normal {
            color: #52645a;
            background: #edf1ed;
        }

        .empty-state {
            padding: 35px 15px;
            text-align: center;
            color: var(--muted);
        }

        .empty-state i {
            display: block;
            font-size: 30px;
            margin-bottom: 10px;
        }

        @media (max-width: 991px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
                padding: 17px 20px;
                border-right: 0;
                border-bottom: 1px solid var(--border);
            }

            .sidebar .menu-label { display: none; }

            .sidebar nav {
                display: flex;
                gap: 7px;
                overflow-x: auto;
                margin-top: 15px;
            }

            .sidebar nav a {
                white-space: nowrap;
                margin: 0;
            }

            .main {
                margin-left: 0;
                padding: 25px 18px;
            }
        }

        @media (max-width: 576px) {
            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-heading h1 { font-size: 25px; }

            .section-card { padding: 16px; }
        }

        @media print {
            .sidebar, .back-btn, .no-print { display: none !important; }
            .main { margin: 0; padding: 10px; }
            body { background: white; }
            .section-card, .stat-card { break-inside: avoid; }
        }
    </style>
    <link href="{{ asset('css/owner-sidebar.css') }}" rel="stylesheet">
</head>

<body>
@include('owner.partials.sidebar')

<main class="main">

    <div class="page-heading">
        <div>
            <h1>Laporan Stok</h1>
            <p>Pantau persediaan produk dan kondisi batch FreshMart.</p>
        </div>

        <div class="d-flex gap-2">
            <button onclick="window.print()" class="back-btn no-print">
                <i class="bi bi-printer"></i>
                Cetak Laporan
            </button>

            <a href="{{ route('owner.dashboard') }}" class="back-btn">
                <i class="bi bi-arrow-left"></i>
                Dashboard
            </a>
        </div>
    </div>

    {{-- Ringkasan stok --}}
    <div class="row g-3">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-box-seam"></i>
                </div>
                <small>Produk Aktif</small>
                <h3>{{ number_format($jumlahProdukAktif, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-collection"></i>
                </div>
                <small>Jumlah Batch</small>
                <h3>{{ number_format($jumlahBatch, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-boxes"></i>
                </div>
                <small>Total Stok Tersedia</small>
                <h3>{{ number_format((float) $totalStok, 2, ',', '.') }}</h3>
            </div>
        </div>

    </div>

    {{-- Stok per produk --}}
    <section class="section-card">
        <h5 class="section-title">Persediaan per Produk</h5>
        <p class="section-description">
            Ringkasan jumlah stok tersedia dari seluruh batch setiap produk aktif.
        </p>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Total Stok</th>
                        <th>Status Stok</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($produkStok as $index => $produk)
                        @php
                            $stok = (float) ($produk->batch_produk_sum_jumlah_tersedia ?? 0);
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <span class="product-name">
                                    {{ $produk->nama_produk }}
                                </span>
                            </td>

                            <td>
                                {{ $produk->kategori->nama_kategori ?? '-' }}
                            </td>

                            <td>
                                <strong>
                                    {{ number_format($stok, 2, ',', '.') }}
                                </strong>
                            </td>

                            <td>
                                @if($stok <= 0)
                                    <span class="status status-empty">Stok Habis</span>
                                @else
                                    <span class="status status-safe">Tersedia</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="bi bi-box"></i>
                                    Belum ada produk aktif.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Rincian batch --}}
    <section class="section-card">
        <h5 class="section-title">Rincian Batch Produk</h5>
        <p class="section-description">
            Informasi stok setiap batch beserta tanggal masuk dan kedaluwarsanya.
        </p>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Batch</th>
                        <th>Nama Produk</th>
                        <th>Tanggal Masuk</th>
                        <th>Kedaluwarsa</th>
                        <th>Stok Tersisa</th>
                        <th>Kondisi Batch</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($daftarBatch as $index => $batch)
                        @php
                            $stokBatch = (float) $batch->jumlah_tersedia;
                            $tanggalKedaluwarsa = $batch->tanggal_kedaluwarsa;
                            $hariMenujuKedaluwarsa = $tanggalKedaluwarsa
                                ? now()->startOfDay()->diffInDays(
                                    \Carbon\Carbon::parse($tanggalKedaluwarsa)->startOfDay(),
                                    false
                                )
                                : null;
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong>{{ $batch->kode_batch }}</strong>
                            </td>

                            <td>
                                {{ $batch->produk->nama_produk ?? '-' }}
                            </td>

                            <td>
                                {{ $batch->tanggal_masuk
                                    ? \Carbon\Carbon::parse($batch->tanggal_masuk)->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>
                                {{ $tanggalKedaluwarsa
                                    ? \Carbon\Carbon::parse($tanggalKedaluwarsa)->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>
                                {{ number_format($stokBatch, 2, ',', '.') }}
                            </td>

                            <td>
                                @if($stokBatch <= 0)
                                    <span class="status status-empty">Stok Habis</span>
                                @elseif($hariMenujuKedaluwarsa !== null && $hariMenujuKedaluwarsa < 0)
                                    <span class="status status-expired">Kedaluwarsa</span>
                                @elseif($hariMenujuKedaluwarsa !== null && $hariMenujuKedaluwarsa <= 7)
                                    <span class="status status-warning">Segera Kedaluwarsa</span>
                                @else
                                    <span class="status status-safe">Tersedia</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <i class="bi bi-inboxes"></i>
                                    Belum ada data batch produk.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="text-center mt-4 muted-text" style="font-size: 11px;">
        Laporan Stok FreshMart · {{ now()->format('d F Y, H:i') }}
    </div>

</main>

</body>
</html>
