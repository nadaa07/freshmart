
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi Staff Gudang - FreshMart</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="{{ asset('css/staff-sidebar.css') }}" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f7f8f4;
            font-family: 'DM Sans', sans-serif;
            color: #34483a;
        }

        .main {
            margin-left: 250px;
            padding: 35px 40px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
        }

        .breadcrumb {
            font-size: 11px;
            color: #89958b;
            margin-bottom: 8px;
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: #244d34;
            margin: 0;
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
            margin-bottom: 22px;
        }

        .intro h3 {
            color: #244d34;
            font-size: 17px;
            margin-bottom: 6px;
        }

        .intro p {
            color: #849087;
            font-size: 13px;
            margin: 0;
            line-height: 1.6;
        }

        .summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            background: white;
            border: 1px solid #edf0e9;
            border-radius: 14px;
            padding: 18px 22px;
            margin-bottom: 22px;
        }

        .summary-info {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .summary-icon,
        .notification-icon {
            width: 45px;
            height: 45px;
            flex-shrink: 0;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: #edf3eb;
            color: #315b40;
            font-size: 20px;
        }

        .summary-label {
            color: #849087;
            font-size: 11px;
            margin-bottom: 4px;
        }

        .summary-number {
            font-size: 21px;
            font-weight: 800;
            color: #244d34;
        }

        .btn-read-all {
            border: none;
            background: #244d34;
            color: white;
            padding: 11px 16px;
            border-radius: 9px;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-read-all:hover {
            background: #173f2b;
        }

        .notification-card {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            background: white;
            border: 1px solid #edf0e9;
            border-radius: 14px;
            padding: 20px;
            margin-bottom: 13px;
        }

        .notification-card.unread {
            border-left: 4px solid #315b40;
            background: #fcfefb;
        }

        .notification-content {
            flex: 1;
            min-width: 0;
        }

        .notification-heading {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 7px;
        }

        .notification-title {
            color: #244d34;
            font-size: 14px;
            font-weight: 800;
        }

        .unread-label {
            background: #e8f4e9;
            color: #28723b;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
        }

        .notification-message {
            color: #758177;
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 9px;
            overflow-wrap: anywhere;
        }

        .notification-date {
            color: #a0a9a0;
            font-size: 10px;
        }

        .btn-read {
            border: 1px solid #dce7dc;
            background: white;
            color: #315b40;
            padding: 8px 11px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-read:hover {
            background: #edf3eb;
        }

        .read-status {
            color: #8a968b;
            font-size: 10px;
            white-space: nowrap;
        }

        .empty {
            background: white;
            border: 1px solid #edf0e9;
            border-radius: 16px;
            text-align: center;
            padding: 65px 20px;
        }

        .empty-icon {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: #edf3eb;
            color: #315b40;
            display: grid;
            place-items: center;
            font-size: 30px;
            margin: 0 auto 18px;
        }

        .empty h3 {
            font-family: 'Playfair Display', serif;
            font-size: 22px;
            color: #244d34;
            margin-bottom: 8px;
        }

        .empty p {
            color: #929b92;
            font-size: 12px;
            line-height: 1.6;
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
            background: #fcebea;
            color: #a33b35;
        }

        .pagination {
            margin-top: 22px;
        }

        .pagination nav {
            display: flex;
            justify-content: center;
        }

        @media(max-width: 768px) {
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

            .summary {
                align-items: flex-start;
                flex-direction: column;
            }

            .btn-read-all {
                width: 100%;
            }

            .notification-card {
                padding: 15px;
                gap: 11px;
            }

            .notification-icon {
                width: 38px;
                height: 38px;
                font-size: 17px;
            }
        }

        @media(max-width: 480px) {
            .notification-card {
                flex-wrap: wrap;
            }

            .notification-content {
                width: calc(100% - 55px);
            }

            .btn-read,
            .read-status {
                margin-left: 49px;
            }
        }
    </style>
</head>

<body>

@include('staff.partials.sidebar')

<main class="main">
    <div class="topbar">
        <div>
            <div class="breadcrumb">FreshMart / Staff Gudang / Notifikasi</div>
            <h1 class="page-title">Notifikasi</h1>
        </div>

        <div class="top-right">
            <div class="top-avatar">
                <i class="bi bi-person"></i>
            </div>
            {{ Auth::user()->nama ?? Auth::user()->name }}
        </div>
    </div>

    <div class="intro">
        <h3>Pusat Notifikasi Staff Gudang</h3>
        <p>Pantau informasi terbaru mengenai pesanan yang perlu disiapkan dan aktivitas pengambilan pesanan pelanggan.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            <i class="bi bi-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="summary">
        <div class="summary-info">
            <div class="summary-icon">
                <i class="bi bi-bell"></i>
            </div>

            <div>
                <div class="summary-label">Notifikasi belum dibaca</div>
                <div class="summary-number">{{ $jumlahBelumDibaca }}</div>
            </div>
        </div>

        @if($jumlahBelumDibaca > 0)
            <form action="{{ route('staff.notifikasi.baca-semua') }}" method="POST">
                @csrf

                <button type="submit" class="btn-read-all">
                    <i class="bi bi-check2-all"></i>
                    Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>

    @forelse($notifikasi as $item)
        @php
            $icon = match($item->jenis_notifikasi) {
                'pesanan' => 'bi-receipt',
                'pembayaran' => 'bi-credit-card',
                'pengambilan' => 'bi-bag-check',
                'stok' => 'bi-box-seam',
                default => 'bi-info-circle',
            };
        @endphp

        <div class="notification-card {{ $item->sudah_dibaca ? '' : 'unread' }}">
            <div class="notification-icon">
                <i class="bi {{ $icon }}"></i>
            </div>

            <div class="notification-content">
                <div class="notification-heading">
                    <span class="notification-title">{{ $item->judul }}</span>

                    @if(!$item->sudah_dibaca)
                        <span class="unread-label">BARU</span>
                    @endif
                </div>

                <div class="notification-message">
                    {{ $item->pesan }}
                </div>

                <div class="notification-date">
                    <i class="bi bi-clock"></i>
                    {{ $item->created_at->format('d M Y, H:i') }}
                </div>
            </div>

            @if(!$item->sudah_dibaca)
                <form action="{{ route('staff.notifikasi.baca', $item->id_notifikasi) }}" method="POST">
                    @csrf

                    <button type="submit" class="btn-read">
                        <i class="bi bi-check2"></i>
                        Tandai Dibaca
                    </button>
                </form>
            @else
                <span class="read-status">
                    <i class="bi bi-check2-all"></i>
                    Sudah dibaca
                </span>
            @endif
        </div>
    @empty
        <div class="empty">
            <div class="empty-icon">
                <i class="bi bi-bell-slash"></i>
            </div>

            <h3>Belum Ada Notifikasi</h3>

            <p>
                Informasi pesanan baru yang perlu disiapkan dan aktivitas pengambilan pesanan akan muncul di halaman ini.
            </p>
        </div>
    @endforelse

    @if($notifikasi->hasPages())
        <div class="pagination">
            {{ $notifikasi->links() }}
        </div>
    @endif
</main>

</body>
</html>
