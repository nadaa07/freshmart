
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Masuk | FreshMart Staff</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --green: #244d3b;
            --green-light: #e9f1eb;
            --cream: #f8f7f2;
            --text: #26352d;
            --muted: #829087;
            --border: #e9ece7;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--cream);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100vh;
            padding: 28px 18px;
            background: var(--green);
            color: white;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            font-weight: 700;
            padding: 0 12px;
            margin-bottom: 5px;
        }

        .brand-subtitle {
            padding: 0 12px;
            color: #c5d4c9;
            font-size: 11px;
            letter-spacing: 1.5px;
            margin-bottom: 42px;
        }

        .menu-label {
            color: #a9c0b0;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
            padding: 0 12px;
            margin-bottom: 12px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            margin-bottom: 7px;
            border-radius: 9px;
            color: #dce7df;
            text-decoration: none;
            font-size: 13px;
            transition: .2s;
        }

        .menu-link:hover,
        .menu-link.active {
            background: rgba(255,255,255,.13);
            color: white;
        }

        .menu-link i { font-size: 17px; }

        .logout {
            position: absolute;
            bottom: 25px;
            left: 18px;
            right: 18px;
        }

        .main {
            margin-left: 250px;
            padding: 35px 40px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 13px;
        }

        .staff-info {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
        }

        .staff-avatar {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: var(--green-light);
            color: var(--green);
            font-size: 18px;
        }

        .content-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 24px;
            box-shadow: 0 4px 18px rgba(30,50,38,.03);
        }

        .card-heading {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .card-description {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 22px;
        }

        .search-box {
            position: relative;
            max-width: 350px;
        }

        .search-box i {
            position: absolute;
            left: 13px;
            top: 11px;
            color: var(--muted);
        }

        .search-box input {
            padding: 10px 12px 10px 37px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 12px;
        }

        .table {
            vertical-align: middle;
            margin-bottom: 0;
        }

        .table thead th {
            background: #f7f8f5;
            color: #78867c;
            font-size: 10px;
            letter-spacing: .6px;
            font-weight: 700;
            padding: 14px 12px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }

        .table tbody td {
            padding: 16px 12px;
            font-size: 12px;
            border-bottom: 1px solid #f0f1ed;
        }

        .order-code {
            color: var(--green);
            font-weight: 700;
        }

        .customer-name {
            font-weight: 600;
        }

        .muted {
            color: var(--muted);
            font-size: 11px;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 20px;
            background: #fff3d9;
            color: #9a6a13;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .payment-status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: #e9f1eb;
            color: #35664a;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .btn-detail {
            display: inline-block;
            padding: 7px 12px;
            background: var(--green);
            color: white;
            border-radius: 7px;
            text-decoration: none;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .btn-detail:hover {
            background: #183b2b;
            color: white;
        }

        .empty-state {
            padding: 55px 15px;
            text-align: center;
            color: var(--muted);
        }

        .empty-state i {
            display: block;
            font-size: 38px;
            margin-bottom: 12px;
            color: #bdc9bf;
        }

        .pagination {
            margin-bottom: 0;
        }

        .pagination .page-link {
            color: var(--green);
            font-size: 12px;
        }

        .pagination .active .page-link {
            background: var(--green);
            border-color: var(--green);
            color: white;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 210px;
            }

            .main {
                margin-left: 210px;
                padding: 25px 20px;
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                padding: 18px;
            }

            .brand-subtitle {
                margin-bottom: 18px;
            }

            .logout {
                position: static;
                margin-top: 15px;
            }

            .main {
                margin-left: 0;
                padding: 22px 15px;
            }

            .topbar {
                align-items: flex-start;
                gap: 15px;
            }

            .page-title {
                font-size: 24px;
            }

            .staff-info {
                display: none;
            }

            .content-card {
                padding: 16px;
            }
        }
    </style>
    <link href="{{ asset('css/staff-sidebar.css') }}" rel="stylesheet">
</head>
<body>

@include('staff.partials.sidebar')

<main class="main">

    <div class="topbar">
        <div>
            <h1 class="page-title">Pesanan Masuk</h1>
            <p class="subtitle">Daftar pesanan pelanggan yang perlu disiapkan.</p>
        </div>

        <div class="staff-info">
            <div class="staff-avatar">
                <i class="bi bi-person"></i>
            </div>
            {{ auth()->user()->nama }}
        </div>
    </div>

    <div class="content-card">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <div class="card-heading">Daftar Pesanan</div>
                <div class="card-description mb-0">
                    Pesanan dengan status sedang diproses.
                </div>
            </div>

            <form action="{{ route('staff.pesanan.index') }}" method="GET" class="search-box">
                <i class="bi bi-search"></i>
                <input
                    type="text"
                    name="cari"
                    class="form-control"
                    placeholder="Cari kode atau nama pelanggan..."
                    value="{{ request('cari') }}"
                >
            </form>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>NO.</th>
                        <th>KODE PESANAN</th>
                        <th>PELANGGAN</th>
                        <th>JUMLAH PRODUK</th>
                        <th>TOTAL</th>
                        <th>PEMBAYARAN</th>
                        <th>STATUS PESANAN</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pesanan as $index => $item)
                        <tr>
                            <td>{{ $pesanan->firstItem() + $index }}</td>

                            <td>
                                <span class="order-code">
                                    {{ $item->kode_pesanan }}
                                </span>
                            </td>

                            <td>
                                <div class="customer-name">
                                    {{ $item->user->nama ?? 'Pelanggan' }}
                                </div>
                                <div class="muted">
                                    {{ $item->user->no_telepon ?? '-' }}
                                </div>
                            </td>

                            <td>
                                {{ $item->detailPesanan->sum('jumlah') }} item
                            </td>

                            <td class="fw-bold">
                                Rp {{ number_format($item->total_harga, 0, ',', '.') }}
                            </td>

                            <td>
                                @if ($item->pembayaran)
                                    <span class="payment-status">
                                        {{ strtoupper(str_replace('_', ' ', $item->pembayaran->metode_pembayaran)) }}
                                    </span>
                                @else
                                    <span class="muted">-</span>
                                @endif
                            </td>

                            <td>
                                <span class="status">
                                    {{ ucfirst(str_replace('_', ' ', $item->status_pesanan)) }}
                                </span>
                            </td>

                            <td>
                               <a href="{{ route('staff.pesanan.show', $item->id_pesanan) }}" class="btn-detail">
    <i class="bi bi-eye"></i>
    Detail
</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <i class="bi bi-inbox"></i>
                                    <strong>Belum Ada Pesanan Masuk</strong>
                                    <div class="muted mt-2">
                                        Pesanan yang perlu disiapkan akan muncul di sini.
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pesanan->hasPages())
            <div class="d-flex justify-content-end mt-4">
                {{ $pesanan->links() }}
            </div>
        @endif

    </div>

</main>

</body>
</html>
