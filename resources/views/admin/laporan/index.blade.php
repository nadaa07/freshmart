
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan | FreshMart Admin</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="{{ asset('css/admin-sidebar.css') }}" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f7f6;
            color: #26352d;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 28px;
            gap: 15px;
        }

        .topbar h1 {
            font-size: 24px;
            font-weight: 700;
        }

        .topbar p {
            color: #7b8981;
            font-size: 12px;
            margin-top: 5px;
        }

        .admin-label {
            background: white;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
        }

        .filter-card,
        .report-card {
            background: white;
            border-radius: 13px;
            padding: 22px;
            margin-bottom: 22px;
            box-shadow: 0 3px 15px rgba(0,0,0,.035);
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .section-heading h2 {
            font-size: 16px;
            font-weight: 600;
        }

        .section-heading p {
            font-size: 11px;
            color: #87938c;
            margin-top: 4px;
        }

        .filter-form {
            display: flex;
            align-items: end;
            gap: 14px;
            flex-wrap: wrap;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .form-group label {
            font-size: 12px;
            font-weight: 500;
        }

        .form-group input {
            padding: 10px 12px;
            border: 1px solid #dce5df;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12px;
            outline: none;
        }

        .form-group input:focus {
            border-color: #2c8053;
        }

        .btn {
            border: none;
            padding: 11px 17px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }

        .btn-primary {
            background: #247348;
            color: white;
        }

        .btn-primary:hover {
            background: #195b37;
        }

        .btn-light {
            background: #edf3ef;
            color: #315b42;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 22px;
        }

        .summary-card {
            background: white;
            padding: 22px;
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(0,0,0,.035);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .summary-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            flex-shrink: 0;
        }

        .icon-green {
            background: #e5f4eb;
            color: #247348;
        }

        .icon-blue {
            background: #e8f0fb;
            color: #3974b9;
        }

        .icon-orange {
            background: #fff1df;
            color: #d48a29;
        }

        .summary-info p {
            color: #839087;
            font-size: 11px;
            margin-bottom: 5px;
        }

        .summary-info h3 {
            font-size: 19px;
            font-weight: 700;
        }

        .chart-container {
            position: relative;
            height: 310px;
            width: 100%;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        th {
            background: #f5f8f6;
            color: #68776e;
            font-size: 11px;
            font-weight: 600;
            text-align: left;
            padding: 13px 14px;
            white-space: nowrap;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #edf0ed;
            font-size: 12px;
        }

        tbody tr:hover {
            background: #fafcfb;
        }

        .rank {
            width: 27px;
            height: 27px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            background: #e8f4ec;
            color: #247348;
            border-radius: 7px;
            font-weight: 600;
        }

        .stock-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 600;
        }

        .stock-available {
            background: #e4f5e9;
            color: #247348;
        }

        .stock-empty {
            background: #fdeaea;
            color: #c0392b;
        }

        .empty-data {
            text-align: center;
            color: #929d95;
            padding: 25px;
        }

        .footer {
            text-align: center;
            color: #9aa49d;
            font-size: 11px;
            padding: 15px 0;
        }

        @media (max-width: 1000px) {
            .main {
                margin-left: 210px;
                padding: 22px;
            }

            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 700px) {
            .main {
                margin-left: 65px;
                padding: 17px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
            }

            .topbar h1 {
                font-size: 20px;
            }

            .admin-label {
                display: none;
            }

            .filter-form {
                align-items: stretch;
            }

            .form-group {
                width: 100%;
            }

            .form-group input {
                width: 100%;
            }

            .filter-form .btn {
                flex: 1;
            }

            .chart-container {
                height: 250px;
            }
        }

        @media print {
            body {
                background: white;
            }

            .filter-card,
            .admin-label,
            .footer,
            .sidebar {
                display: none !important;
            }

            .main {
                margin: 0;
                padding: 0;
            }

            .report-card,
            .summary-card {
                box-shadow: none;
                border: 1px solid #ddd;
                break-inside: avoid;
            }

            .summary-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .table-wrapper {
                overflow: visible;
            }

            table {
                min-width: 0;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    @include('admin.partials.sidebar')


    <!-- MAIN CONTENT -->
    <main class="main admin-main">

        <div class="topbar">
            <div>
                <h1>Laporan FreshMart</h1>
                <p>Pantau penjualan, pesanan, dan persediaan produk.</p>
            </div>

            <div class="admin-label">
                <i class="bi bi-person-circle"></i>
                Administrator
            </div>
        </div>


        <!-- FILTER PERIODE -->
        <section class="filter-card">
            <div class="section-heading">
                <div>
                    <h2><i class="bi bi-calendar3"></i> Filter Periode Laporan</h2>
                    <p>Pilih periode untuk melihat data laporan.</p>
                </div>
            </div>

            <form action="{{ route('admin.laporan.index') }}"
                  method="GET"
                  class="filter-form">

                <div class="form-group">
                    <label for="tanggal_awal">Tanggal Awal</label>
                    <input type="date"
                           id="tanggal_awal"
                           name="tanggal_awal"
                           value="{{ $tanggalAwal }}"
                           required>
                </div>

                <div class="form-group">
                    <label for="tanggal_akhir">Tanggal Akhir</label>
                    <input type="date"
                           id="tanggal_akhir"
                           name="tanggal_akhir"
                           value="{{ $tanggalAkhir }}"
                           min="{{ $tanggalAwal }}"
                           required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i>
                    Tampilkan
                </button>

                <a href="{{ route('admin.laporan.index') }}"
                   class="btn btn-light">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    Reset
                </a>

                <button type="button"
                        onclick="window.print()"
                        class="btn btn-light">
                    <i class="bi bi-printer"></i>
                    Cetak Laporan
                </button>
            </form>

            @if ($errors->any())
                <div style="color:#c0392b;font-size:12px;margin-top:12px;">
                    {{ $errors->first() }}
                </div>
            @endif
        </section>


        <!-- RINGKASAN PENJUALAN -->
        <div class="summary-grid">

            <div class="summary-card">
                <div class="summary-icon icon-green">
                    <i class="bi bi-cash-stack"></i>
                </div>

                <div class="summary-info">
                    <p>Total Pendapatan</p>
                    <h3>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon icon-blue">
                    <i class="bi bi-receipt"></i>
                </div>

                <div class="summary-info">
                    <p>Pesanan Selesai</p>
                    <h3>{{ number_format($jumlahPesananSelesai, 0, ',', '.') }}</h3>
                </div>
            </div>

            <div class="summary-card">
                <div class="summary-icon icon-orange">
                    <i class="bi bi-basket"></i>
                </div>

                <div class="summary-info">
                    <p>Produk Terjual</p>
                    <h3>{{ number_format($jumlahProdukTerjual, 0, ',', '.') }}</h3>
                </div>
            </div>

        </div>


        <!-- LAPORAN PESANAN BERDASARKAN STATUS -->
        <section class="report-card">
            <div class="section-heading">
                <div>
                    <h2><i class="bi bi-clipboard-check"></i> Laporan Pesanan</h2>
                    <p>Jumlah pesanan berdasarkan status dalam periode yang dipilih.</p>
                </div>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Status Pesanan</th>
                            <th>Jumlah Pesanan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($statusPesanan as $status => $label)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $label }}</strong></td>
                                <td>
                                    {{ number_format($jumlahPesananPerStatus[$status] ?? 0, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>


        <!-- LAPORAN METODE PEMBAYARAN -->
        <section class="report-card">
            <div class="section-heading">
                <div>
                    <h2><i class="bi bi-credit-card"></i> Laporan Metode Pembayaran</h2>
                    <p>Jumlah pesanan berdasarkan metode pembayaran pelanggan.</p>
                </div>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Metode Pembayaran</th>
                            <th>Jumlah Pesanan</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>1</td>
                            <td><strong>Transfer Bank</strong></td>
                            <td>
                                {{ number_format($jumlahPesananPerMetode['transfer_bank'] ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td><strong>COD (Bayar Saat Pengambilan)</strong></td>
                            <td>
                                {{ number_format($jumlahPesananPerMetode['cod'] ?? 0, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>


        <!-- GRAFIK PENJUALAN -->
        <section class="report-card">
            <div class="section-heading">
                <div>
                    <h2><i class="bi bi-graph-up"></i> Grafik Penjualan Harian</h2>
                    <p>Perkembangan pendapatan berdasarkan tanggal pesanan.</p>
                </div>
            </div>

            <div class="chart-container">
                <canvas
                    id="salesChart"
                    data-labels='@json($penjualanHarian->pluck("tanggal"))'
                    data-values='@json($penjualanHarian->pluck("pendapatan"))'>
                </canvas>
            </div>

            @if ($penjualanHarian->isEmpty())
                <p class="empty-data">Belum ada data penjualan pada periode ini.</p>
            @endif
        </section>


        <!-- TABEL PENJUALAN HARIAN -->
        <section class="report-card">
            <div class="section-heading">
                <div>
                    <h2><i class="bi bi-calendar-check"></i> Rincian Penjualan Harian</h2>
                    <p>Daftar pendapatan dan jumlah pesanan setiap hari.</p>
                </div>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Tanggal</th>
                            <th>Jumlah Pesanan</th>
                            <th>Total Pendapatan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($penjualanHarian as $index => $penjualan)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($penjualan->tanggal)->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ number_format($penjualan->jumlah_pesanan, 0, ',', '.') }}
                                </td>

                                <td>
                                    <strong>
                                        Rp {{ number_format($penjualan->pendapatan, 0, ',', '.') }}
                                    </strong>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-data">
                                    Belum ada data penjualan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>


        <!-- PRODUK TERLARIS -->
        <section class="report-card">
            <div class="section-heading">
                <div>
                    <h2><i class="bi bi-trophy"></i> Produk Terlaris</h2>
                    <p>Maksimal 10 produk dengan jumlah penjualan tertinggi.</p>
                </div>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Peringkat</th>
                            <th>Nama Produk</th>
                            <th>Jumlah Terjual</th>
                            <th>Total Pendapatan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($produkTerlaris as $index => $produk)
                            <tr>
                                <td>
                                    <span class="rank">{{ $index + 1 }}</span>
                                </td>

                                <td>
                                    <strong>{{ $produk->nama_produk }}</strong>
                                </td>

                                <td>
                                    {{ number_format($produk->total_terjual, 2, ',', '.') }}
                                </td>

                                <td>
                                    Rp {{ number_format($produk->total_pendapatan, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-data">
                                    Belum ada data produk terlaris.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>


        <!-- LAPORAN STOK -->
        <section class="report-card">
            <div class="section-heading">
                <div>
                    <h2><i class="bi bi-box-seam"></i> Laporan Ketersediaan Stok</h2>
                    <p>Ringkasan stok seluruh produk aktif berdasarkan batch.</p>
                </div>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Total Stok</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($produkStok as $index => $produk)
                            @php
                                $totalStok = $produk->batch_produk_sum_jumlah_tersedia ?? 0;
                            @endphp

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <strong>{{ $produk->nama_produk }}</strong>
                                </td>

                                <td>
                                    {{ $produk->kategori->nama_kategori ?? '-' }}
                                </td>

                                <td>
                                    {{ number_format($totalStok, 2, ',', '.') }}
                                    {{ $produk->satuan }}
                                </td>

                                <td>
                                    @if ($totalStok > 0)
                                        <span class="stock-badge stock-available">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="stock-badge stock-empty">
                                            Stok Habis
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-data">
                                    Belum ada data produk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>


        <!-- FOOTER -->
        <div class="footer">
            FreshMart Smart Grocery Shop &copy; {{ date('Y') }}
            <br>
            Laporan dibuat pada {{ now()->format('d-m-Y H:i') }}
        </div>

    </main>


    <!-- GRAFIK CHART.JS -->
    <script>
        const canvas = document.getElementById('salesChart');

        const tanggal = JSON.parse(canvas.dataset.labels || '[]');
        const pendapatan = JSON.parse(canvas.dataset.values || '[]');

        new Chart(canvas, {
            type: 'line',

            data: {
                labels: tanggal,

                datasets: [{
                    label: 'Pendapatan',
                    data: pendapatan,

                    borderColor: '#247348',
                    backgroundColor: 'rgba(36, 115, 72, 0.12)',

                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,

                    pointRadius: 4,
                    pointBackgroundColor: '#247348'
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    },

                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Pendapatan: Rp ' +
                                    new Intl.NumberFormat('id-ID')
                                        .format(context.raw);
                            }
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,

                        ticks: {
                            callback: function(value) {
                                return 'Rp ' +
                                    new Intl.NumberFormat('id-ID')
                                        .format(value);
                            }
                        }
                    }
                }
            }
        });
    </script>

</body>
</html>
