
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan | FreshMart</title>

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

        /* KONTEN */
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

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: #315b40;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .back-link:hover {
            color: #193b29;
        }

        .content-card {
            background: white;
            border-radius: 15px;
            padding: 24px;
            box-shadow: 0 4px 18px rgba(25, 59, 41, .05);
            margin-top: 22px;
        }

        .section-title {
            color: #193b29;
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 20px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px 35px;
        }

        .info-label {
            color: #89948b;
            font-size: 11px;
            margin-bottom: 5px;
        }

        .info-value {
            color: #304438;
            font-size: 13px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .order-code {
            color: #193b29;
            font-weight: 700;
            font-size: 15px;
        }

        /* STATUS */
        .status {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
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

        /* TABEL PRODUK */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .product-table {
            min-width: 650px;
            width: 100%;
            margin-bottom: 0;
        }

        .product-table thead th {
            background: #f3f6f1;
            color: #526357;
            font-size: 12px;
            font-weight: 700;
            padding: 14px 12px;
            white-space: nowrap;
        }

        .product-table tbody td {
            padding: 14px 12px;
            font-size: 13px;
            color: #405046;
            vertical-align: middle;
            border-bottom: 1px solid #edf0eb;
        }

        .product-name {
            font-weight: 700;
            color: #304438;
        }

        .total-box {
            max-width: 350px;
            margin-left: auto;
            margin-top: 20px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 9px 0;
            font-size: 13px;
        }

        .total-final {
            border-top: 1px solid #e5ebe4;
            margin-top: 5px;
            padding-top: 15px;
            color: #193b29;
            font-size: 16px;
            font-weight: 700;
        }

        /* BUKTI PEMBAYARAN */
        .proof-image {
            display: block;
            max-width: 100%;
            max-height: 420px;
            object-fit: contain;
            object-position: left center;
            border: 1px solid #e5ebe4;
            border-radius: 10px;
            margin-top: 12px;
        }

        .proof-link {
            display: inline-block;
            margin-top: 10px;
            color: #315b40;
            font-size: 12px;
            font-weight: 700;
        }

        /* KODE PENGAMBILAN */
        .pickup-code {
            display: inline-block;
            background: #f1f6ef;
            border: 1px dashed #8ba58e;
            border-radius: 10px;
            padding: 12px 20px;
            color: #193b29;
            font-size: 23px;
            font-weight: 700;
            letter-spacing: 4px;
        }

        /* AKSI */
        .action-card {
            border: 1px solid #e5ebe4;
            border-radius: 12px;
            padding: 20px;
            margin-top: 15px;
        }

        .btn-approve {
            background: #267344;
            color: white;
            border: none;
        }

        .btn-approve:hover {
            background: #1c5b35;
            color: white;
        }

        .btn-reject {
            background: #b33c3c;
            color: white;
            border: none;
        }

        .btn-reject:hover {
            background: #922e2e;
            color: white;
        }

        .btn-cod {
            background: #193b29;
            color: white;
            border: none;
        }

        .btn-cod:hover {
            background: #315b40;
            color: white;
        }

        .btn-approve,
        .btn-reject,
        .btn-cod {
            border-radius: 8px;
            padding: 10px 16px;
            font-size: 13px;
            font-weight: 700;
        }

        .note-input {
            border: 1px solid #e0e6df;
            border-radius: 8px;
            font-size: 13px;
            padding: 11px 13px;
        }

        .note-input:focus {
            border-color: #315b40;
            box-shadow: 0 0 0 3px rgba(49, 91, 64, .1);
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .main {
                padding: 30px 25px;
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
                padding: 17px;
            }

            .info-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .pickup-code {
                font-size: 19px;
                letter-spacing: 3px;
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

        <a href="{{ route('admin.pesanan.index') }}" class="back-link">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Daftar Pesanan
        </a>

        <div class="mb-4">
            <h1 class="page-title">Detail Pesanan</h1>
            <p class="page-subtitle">
                Informasi lengkap pesanan pelanggan FreshMart.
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

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- INFORMASI PESANAN --}}
        <section class="content-card">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
                <div>
                    <h5 class="section-title mb-2">Informasi Pesanan</h5>
                    <div class="order-code">{{ $pesanan->kode_pesanan }}</div>
                </div>

                @php
                    $statusPesanan = $pesanan->status_pesanan;

                    $statusLabel = [
                        'menunggu_pembayaran' => 'Menunggu Pembayaran',
                        'menunggu_verifikasi' => 'Menunggu Verifikasi',
                        'diproses' => 'Diproses',
                        'siap_diambil' => 'Siap Diambil',
                        'selesai' => 'Selesai',
                        'dibatalkan' => 'Dibatalkan',
                    ];

                    $statusClass = [
                        'menunggu_pembayaran' => 'status-menunggu',
                        'menunggu_verifikasi' => 'status-menunggu',
                        'diproses' => 'status-proses',
                        'siap_diambil' => 'status-siap',
                        'selesai' => 'status-selesai',
                        'dibatalkan' => 'status-batal',
                    ];
                @endphp

                <span class="status {{ $statusClass[$statusPesanan] ?? 'status-default' }}">
                    {{ $statusLabel[$statusPesanan] ?? $statusPesanan }}
                </span>
            </div>

            <div class="info-grid">

                <div>
                    <div class="info-label">Tanggal Pesanan</div>
                    <div class="info-value">
                        {{ $pesanan->created_at?->format('d/m/Y H:i') ?? '-' }}
                    </div>
                </div>

                <div>
                    <div class="info-label">Kode Pesanan</div>
                    <div class="info-value">{{ $pesanan->kode_pesanan }}</div>
                </div>

                <div>
                    <div class="info-label">Nama Pelanggan</div>
                    <div class="info-value">{{ $pesanan->user->nama ?? 'Pelanggan' }}</div>
                </div>

                <div>
                    <div class="info-label">Email Pelanggan</div>
                    <div class="info-value">{{ $pesanan->user->email ?? '-' }}</div>
                </div>

                <div>
                    <div class="info-label">Nomor Telepon</div>
                    <div class="info-value">{{ $pesanan->user->no_telepon ?? '-' }}</div>
                </div>

                <div>
                    <div class="info-label">Catatan Pesanan</div>
                    <div class="info-value">{{ $pesanan->catatan ?: '-' }}</div>
                </div>

            </div>

        </section>


        {{-- DAFTAR PRODUK --}}
        <section class="content-card">

            <h5 class="section-title">Produk yang Dipesan</h5>

            <div class="table-responsive">

                <table class="table product-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Produk</th>
                            <th>Jumlah</th>
                            <th>Harga Satuan</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($pesanan->detailPesanan as $index => $detail)

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <div class="product-name">
                                        {{ $detail->produk->nama_produk ?? 'Produk tidak tersedia' }}
                                    </div>
                                </td>

                                <td>{{ number_format((float) $detail->jumlah, 2, ',', '.') }}</td>

                                <td>
                                    Rp {{ number_format((float) $detail->harga_satuan, 0, ',', '.') }}
                                </td>

                                <td>
                                    <strong>
                                        Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}
                                    </strong>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Tidak ada detail produk pada pesanan ini.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="total-box">

                <div class="total-row total-final">
                    <span>Total Pesanan</span>
                    <span>
                        Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}
                    </span>
                </div>

            </div>

        </section>


        {{-- INFORMASI PEMBAYARAN --}}
        <section class="content-card">

            <h5 class="section-title">Informasi Pembayaran</h5>

            @if($pesanan->pembayaran)

                @php
                    $pembayaran = $pesanan->pembayaran;

                    $labelMetode = [
                        'transfer_bank' => 'Transfer Bank',
                        'cod' => 'Cash on Delivery (COD)',
                    ];

                    $labelStatusBayar = [
                        'menunggu' => 'Menunggu Pembayaran',
                        'menunggu_verifikasi' => 'Menunggu Verifikasi',
                        'berhasil' => 'Berhasil',
                        'ditolak' => 'Ditolak',
                        'gagal' => 'Gagal',
                    ];

                    $classStatusBayar = [
                        'menunggu' => 'status-menunggu',
                        'menunggu_verifikasi' => 'status-menunggu',
                        'berhasil' => 'status-selesai',
                        'ditolak' => 'status-batal',
                        'gagal' => 'status-batal',
                    ];
                @endphp

                <div class="info-grid">

                    <div>
                        <div class="info-label">Metode Pembayaran</div>
                        <div class="info-value">
                            {{ $labelMetode[$pembayaran->metode_pembayaran] ?? $pembayaran->metode_pembayaran }}
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Status Pembayaran</div>
                        <div>
                            <span class="status {{ $classStatusBayar[$pembayaran->status_pembayaran] ?? 'status-default' }}">
                                {{ $labelStatusBayar[$pembayaran->status_pembayaran] ?? $pembayaran->status_pembayaran }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Jumlah Bayar</div>
                        <div class="info-value">
                            Rp {{ number_format((float) $pembayaran->jumlah_bayar, 0, ',', '.') }}
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Kanal Pembayaran</div>
                        <div class="info-value">
                            {{ $pembayaran->kanal_pembayaran ?: '-' }}
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Tanggal Pembayaran</div>
                        <div class="info-value">
                            {{ $pembayaran->tanggal_pembayaran?->format('d/m/Y H:i') ?? '-' }}
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Catatan Pembayaran</div>
                        <div class="info-value">
                            {{ $pembayaran->catatan ?: '-' }}
                        </div>
                    </div>

                </div>


                {{-- BUKTI TRANSFER --}}
                @if($pembayaran->bukti_pembayaran)

                    <div class="mt-4">
                        <div class="info-label">Bukti Pembayaran</div>

                        <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}"
                           target="_blank"
                           rel="noopener noreferrer">

                            <img
                                src="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}"
                                alt="Bukti pembayaran pelanggan"
                                class="proof-image"
                            >

                        </a>

                        <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="proof-link">
                            <i class="bi bi-box-arrow-up-right"></i>
                            Buka bukti pembayaran ukuran penuh
                        </a>
                    </div>

                @else

                    <div class="alert alert-light border mt-4 mb-0">
                        <i class="bi bi-info-circle"></i>
                        Pelanggan belum mengunggah bukti pembayaran.
                    </div>

                @endif

            @else

                <div class="alert alert-light border mb-0">
                    Belum ada informasi pembayaran untuk pesanan ini.
                </div>

            @endif

        </section>


        {{-- INFORMASI PENGAMBILAN --}}
        <section class="content-card">

            <h5 class="section-title">Informasi Pengambilan</h5>

            @if($pesanan->pengambilan)

                <div class="info-grid">

                    <div>
                        <div class="info-label">Kode Pengambilan</div>

                        <div class="mt-2">
                            <span class="pickup-code">
                                {{ $pesanan->pengambilan->kode_pengambilan }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Status Pengambilan</div>

                        <div>
                            @if($pesanan->pengambilan->status_pengambilan === 'sudah_diambil')
                                <span class="status status-selesai">Sudah Diambil</span>
                            @else
                                <span class="status status-menunggu">Belum Diambil</span>
                            @endif
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Tanggal Pengambilan</div>
                        <div class="info-value">
                            {{ $pesanan->pengambilan->tanggal_pengambilan?->format('d/m/Y H:i') ?? '-' }}
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Petugas</div>
                        <div class="info-value">
                            {{ $pesanan->pengambilan->petugas->nama ?? '-' }}
                        </div>
                    </div>

                    <div>
                        <div class="info-label">Catatan Pengambilan</div>
                        <div class="info-value">
                            {{ $pesanan->pengambilan->catatan ?: '-' }}
                        </div>
                    </div>

                </div>

            @else

                <div class="alert alert-light border mb-0">
                    Data pengambilan belum tersedia.
                </div>

            @endif

        </section>


        {{-- AKSI ADMIN --}}
        <section class="content-card">

            <h5 class="section-title">Tindakan Admin</h5>

            @if(
                $pesanan->pembayaran &&
                $pesanan->pembayaran->metode_pembayaran === 'transfer_bank' &&
                $pesanan->status_pesanan === 'menunggu_verifikasi' &&
                $pesanan->pembayaran->status_pembayaran === 'menunggu_verifikasi'
            )

                <div class="action-card">

                    <h6 class="fw-bold mb-2" style="color:#193b29;">
                        Verifikasi Pembayaran Transfer
                    </h6>

                    <p class="text-muted small mb-3">
                        Periksa bukti pembayaran pelanggan sebelum menyetujui pembayaran.
                        Jika disetujui, sistem akan mengalokasikan stok dari batch yang masih berlaku
                        menggunakan metode FEFO.
                    </p>

                    @if($pesanan->pembayaran->bukti_pembayaran)

                        <div class="d-flex flex-wrap gap-2 mb-4">

                            <form
                                action="{{ route('admin.pesanan.setujui-pembayaran', $pesanan->id_pesanan) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menyetujui pembayaran ini? Stok produk akan dialokasikan.')"
                            >
                                @csrf

                                <button type="submit" class="btn btn-approve">
                                    <i class="bi bi-check-circle"></i>
                                    Setujui Pembayaran
                                </button>
                            </form>

                        </div>

                    @else

                        <div class="alert alert-warning">
                            Bukti pembayaran belum tersedia. Pembayaran belum dapat disetujui.
                        </div>

                    @endif


                    <hr>

                    <form
                        action="{{ route('admin.pesanan.tolak-pembayaran', $pesanan->id_pesanan) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menolak pembayaran ini?')"
                    >
                        @csrf

                        <label class="form-label fw-semibold small">
                            Alasan Penolakan (Opsional)
                        </label>

                        <textarea
                            name="catatan"
                            class="form-control note-input mb-3"
                            rows="3"
                            maxlength="1000"
                            placeholder="Contoh: Bukti transfer tidak jelas atau nominal tidak sesuai."
                        ></textarea>

                        <button type="submit" class="btn btn-reject">
                            <i class="bi bi-x-circle"></i>
                            Tolak Pembayaran
                        </button>

                    </form>

                </div>


            @elseif(
                $pesanan->pembayaran &&
                $pesanan->pembayaran->metode_pembayaran === 'cod' &&
                $pesanan->status_pesanan === 'menunggu_pembayaran' &&
                $pesanan->pembayaran->status_pembayaran === 'menunggu'
            )

                <div class="action-card">

                    <h6 class="fw-bold mb-2" style="color:#193b29;">
                        Proses Pesanan COD
                    </h6>

                    <p class="text-muted small mb-3">
                        Mulai proses pesanan COD. Sistem akan mengalokasikan stok dari batch
                        yang masih berlaku menggunakan metode FEFO. Pembayaran tetap berstatus
                        menunggu sampai pelanggan membayar ketika mengambil pesanan.
                    </p>

                    <form
                        action="{{ route('admin.pesanan.proses-cod', $pesanan->id_pesanan) }}"
                        method="POST"
                        onsubmit="return confirm('Mulai proses pesanan COD ini? Stok produk akan dialokasikan.')"
                    >
                        @csrf

                        <button type="submit" class="btn btn-cod">
                            <i class="bi bi-box-seam"></i>
                            Mulai Proses Pesanan
                        </button>

                    </form>

                </div>


            @else

                <div class="alert alert-light border mb-0">
                    <i class="bi bi-info-circle"></i>
                    Tidak ada tindakan yang perlu dilakukan untuk pesanan ini saat ini.
                </div>

            @endif

        </section>

    </main>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
