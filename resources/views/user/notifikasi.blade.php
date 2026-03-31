<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Notifikasi - User</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #7c3aed 0%, #6d28d9 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }

        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-header h2 {
            font-size: 24px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .menu-item {
            padding: 15px 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
        }

        .menu-item:hover, .menu-item.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left: 4px solid #fbbf24;
        }

        .menu-item i {
            font-size: 18px;
            width: 20px;
        }

        .main-content {
            flex: 1;
            margin-left: 260px;
        }

        .topbar {
            background: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .topbar-left h1 {
            font-size: 28px;
            color: #7c3aed;
            font-weight: 600;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 18px;
        }

        .user-details {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            color: #1f2937;
        }

        .user-role {
            font-size: 12px;
            color: #6b7280;
            text-transform: uppercase;
        }

        .btn-logout {
            background: #dc2626;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-logout:hover {
            background: #b91c1c;
            transform: translateY(-2px);
        }

        .content {
            padding: 30px;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-title h2 {
            font-size: 24px;
            color: #1f2937;
            font-weight: 600;
        }

        .page-title p {
            font-size: 14px;
            color: #6b7280;
            margin-top: 5px;
        }

        .notif-section {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        .notif-item {
            display: flex;
            align-items: start;
            gap: 15px;
            padding: 15px;
            border-bottom: 1px solid #f3f4f6;
            transition: all 0.3s;
        }

        .notif-item:last-child {
            border-bottom: none;
        }

        .notif-item:hover {
            background: #f9fafb;
        }

        .notif-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: white;
            flex-shrink: 0;
        }

        .notif-content {
            flex: 1;
        }

        .notif-content h4 {
            font-size: 15px;
            color: #1f2937;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .notif-content p {
            font-size: 13px;
            color: #6b7280;
            line-height: 1.5;
            margin-bottom: 5px;
        }

        .notif-time {
            font-size: 12px;
            color: #9ca3af;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .badge-warning {
            background: #fef3c7;
            color: #d97706;
        }

        .badge-danger {
            background: #fee2e2;
            color: #dc2626;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-user"></i> User Panel</h2>
        </div>
        <div class="sidebar-menu">
            <a href="/dashboard/user" class="menu-item">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="/user/katalog" class="menu-item">
                <i class="fas fa-book-open"></i>
                <span>Katalog Buku</span>
            </a>
            <a href="/user/profil" class="menu-item">
                <i class="fas fa-user-circle"></i>
                <span>Profil Saya</span>
            </a>
            <a href="/user/pengajuan" class="menu-item">
                <i class="fas fa-file-alt"></i>
                <span>Pengajuan</span>
            </a>
            <a href="/user/riwayat" class="menu-item">
                <i class="fas fa-history"></i>
                <span>Riwayat</span>
            </a>
            <a href="/user/notifikasi" class="menu-item active">
                <i class="fas fa-bell"></i>
                <span>Notifikasi</span>
            </a>
            <a href="/user/ulasan" class="menu-item">
                <i class="fas fa-star"></i>
                <span>Ulasan Saya</span>
            </a>
            <a href="/user/pengaturan" class="menu-item">
                <i class="fas fa-cog"></i>
                <span>Pengaturan</span>
            </a>
        </div>
    </div>

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-left">
                <h1>Notifikasi</h1>
            </div>
            <div class="topbar-right">
                <div class="user-info">
                    <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                    <div class="user-details">
                        <span class="user-name">{{ Auth::user()->name }}</span>
                        <span class="user-role">{{ Auth::user()->role }}</span>
                    </div>
                </div>
                <a href="/logout" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i>
                    Logout
                </a>
            </div>
        </div>

        <div class="content">
            <div class="page-header">
                <div class="page-title">
                    <h2>Notifikasi</h2>
                    <p>Pengingat dan pemberitahuan penting</p>
                </div>
            </div>

            <div class="notif-section">
                @forelse($peminjamen as $peminjaman)
                    @php
                        $hariTersisa = now()->diffInDays($peminjaman->tanggal_kembali_rencana, false);
                        $isTerlambat = $peminjaman->status === 'terlambat';
                    @endphp
                    
                    <div class="notif-item">
                        <div class="notif-icon" style="background: {{ $isTerlambat ? '#dc2626' : ($hariTersisa <= 2 ? '#f59e0b' : '#3b82f6') }};">
                            <i class="fas fa-{{ $isTerlambat ? 'exclamation-triangle' : 'book' }}"></i>
                        </div>
                        <div class="notif-content">
                            <h4>
                                @if($isTerlambat)
                                    Pengembalian Terlambat
                                    <span class="badge badge-danger">Terlambat</span>
                                @elseif($hariTersisa <= 2)
                                    Segera Jatuh Tempo
                                    <span class="badge badge-warning">Mendesak</span>
                                @else
                                    Peminjaman Aktif
                                @endif
                            </h4>
                            <p>
                                <strong>{{ $peminjaman->buku->judul }}</strong> - 
                                @if($isTerlambat)
                                    Buku ini sudah melewati batas pengembalian. Harap segera dikembalikan untuk menghindari denda tambahan.
                                @elseif($hariTersisa <= 2)
                                    Batas pengembalian dalam {{ $hariTersisa }} hari lagi ({{ $peminjaman->tanggal_kembali_rencana->format('d M Y') }}). Segera kembalikan buku ini.
                                @else
                                    Batas pengembalian: {{ $peminjaman->tanggal_kembali_rencana->format('d M Y') }} ({{ $hariTersisa }} hari lagi)
                                @endif
                            </p>
                            <span class="notif-time">
                                <i class="fas fa-clock"></i> Dipinjam {{ $peminjaman->tanggal_pinjam->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div style="text-align: center; padding: 60px 20px; color: #6b7280;">
                        <i class="fas fa-bell-slash" style="font-size: 64px; margin-bottom: 15px; opacity: 0.3;"></i>
                        <h3 style="font-size: 18px; margin-bottom: 8px;">Tidak Ada Notifikasi</h3>
                        <p style="font-size: 14px;">Anda tidak memiliki notifikasi saat ini</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</body>
</html>
