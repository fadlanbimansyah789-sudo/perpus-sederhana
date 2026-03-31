<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @php
        $prefix = Auth::user()->role === 'admin' ? 'admin' : 'petugas';
    @endphp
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

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #1e3a8a 0%, #1e40af 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s;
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
            cursor: pointer;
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

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 260px;
            transition: all 0.3s;
        }

        /* Top Bar */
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
            color: #1e3a8a;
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }

        /* Content Area */
        .content {
            padding: 30px;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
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

        .btn-add {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        /* Table Section */
        .table-section {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f3f4f6;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f9fafb;
            padding: 10px 15px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        .search-box input {
            border: none;
            background: transparent;
            outline: none;
            font-size: 14px;
            width: 250px;
        }

        .search-box i {
            color: #6b7280;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f9fafb;
        }

        th {
            padding: 12px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #f3f4f6;
            font-size: 14px;
            color: #1f2937;
        }

        tbody tr:hover {
            background: #f9fafb;
        }

        .user-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-cell-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
        }

        .user-cell-info h4 {
            font-size: 14px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 2px;
        }

        .user-cell-info p {
            font-size: 12px;
            color: #6b7280;
        }

        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-active {
            background: #d1fae5;
            color: #059669;
        }

        .badge-inactive {
            background: #fee2e2;
            color: #dc2626;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-action {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
        }

        .btn-edit {
            background: #dbeafe;
            color: #2563eb;
        }

        .btn-edit:hover {
            background: #2563eb;
            color: white;
        }

        .btn-delete {
            background: #fee2e2;
            color: #dc2626;
        }

        .btn-delete:hover {
            background: #dc2626;
            color: white;
        }

        /* Print Styles */
        @media print {
            .sidebar, .topbar, .btn-add, .search-box, .action-buttons {
                display: none !important;
            }

            .main-content {
                margin-left: 0 !important;
            }

            .content {
                padding: 20px !important;
            }

            .table-section {
                box-shadow: none !important;
            }

            body {
                background: white !important;
            }

            .page-header {
                margin-bottom: 20px !important;
                border-bottom: 2px solid #000;
                padding-bottom: 10px;
            }

            table {
                page-break-inside: auto;
            }

            tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            thead {
                display: table-header-group;
            }

            .print-header {
                display: block !important;
                text-align: center;
                margin-bottom: 20px;
            }

            .print-header h1 {
                font-size: 24px;
                margin-bottom: 5px;
            }

            .print-header p {
                font-size: 14px;
                color: #666;
            }

            .print-date {
                display: block !important;
                text-align: right;
                margin-bottom: 10px;
                font-size: 12px;
            }
        }

        .print-header, .print-date {
            display: none;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                overflow: hidden;
            }

            .main-content {
                margin-left: 0;
            }

            .topbar {
                padding: 15px 20px;
            }

            .user-details {
                display: none;
            }

            .search-box input {
                width: 150px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-crown"></i> {{ Auth::user()->role === 'admin' ? 'Admin' : 'Petugas' }} Panel</h2>
        </div>
        <div class="sidebar-menu">
            <a href="/dashboard/{{ Auth::user()->role }}" class="menu-item">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </a>
            <a href="/{{ $prefix }}/buku" class="menu-item">
                <i class="fas fa-book"></i>
                <span>Kelola Buku</span>
            </a>
            <a href="/{{ $prefix }}/kategori" class="menu-item">
                <i class="fas fa-tags"></i>
                <span>Kelola Kategori</span>
            </a>
            <a href="/{{ $prefix }}/users" class="menu-item">
                <i class="fas fa-users"></i>
                <span>Kelola User</span>
            </a>
            @if(Auth::user()->role === 'admin')
            <a href="/{{ $prefix }}/petugas" class="menu-item">
                <i class="fas fa-user-tie"></i>
                <span>Kelola Petugas</span>
            </a>
            @endif
            <a href="/{{ $prefix }}/ulasan" class="menu-item">
                <i class="fas fa-star"></i>
                <span>Kelola Ulasan</span>
            </a>
            <a href="/{{ $prefix }}/peminjaman" class="menu-item">
                <i class="fas fa-arrow-right"></i>
                <span>Peminjaman</span>
            </a>
            <a href="/{{ $prefix }}/pengembalian" class="menu-item">
                <i class="fas fa-arrow-left"></i>
                <span>Pengembalian</span>
            </a>
            <a href="/{{ $prefix }}/laporan" class="menu-item active">
                <i class="fas fa-chart-line"></i>
                <span>Laporan</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="topbar-left">
                <h1>Laporan</h1>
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

        <!-- Content -->
        <div class="content">
            <!-- Print Header (Hidden on screen, visible on print) -->
            <div class="print-header">
                <h1>LAPORAN PERPUSTAKAAN</h1>
                <p>Sistem Informasi Perpustakaan</p>
            </div>
            <div class="print-date">
                Dicetak pada: <span id="printDate"></span>
            </div>

            <!-- Page Header -->
            <div class="page-header">
                <div class="page-title">
                    <h2>Laporan Perpustakaan</h2>
                    <p>Cetak dan lihat laporan data perpustakaan</p>
                </div>
                <button onclick="cetakLaporan()" class="btn-add">
                    <i class="fas fa-print"></i>
                    Cetak Laporan
                </button>
            </div>

            <!-- Statistics Cards -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 25px;">
                <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.06);">
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="width: 50px; height: 50px; border-radius: 10px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">
                            <i class="fas fa-book"></i>
                        </div>
                        <div>
                            <p style="font-size: 12px; color: #6b7280; margin-bottom: 5px;">Total Buku</p>
                            <h3 style="font-size: 24px; color: #1f2937; font-weight: 600;">{{ $totalBuku }}</h3>
                        </div>
                    </div>
                </div>

                <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.06);">
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="width: 50px; height: 50px; border-radius: 10px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">
                            <i class="fas fa-users"></i>
                        </div>
                        <div>
                            <p style="font-size: 12px; color: #6b7280; margin-bottom: 5px;">Total User</p>
                            <h3 style="font-size: 24px; color: #1f2937; font-weight: 600;">{{ $totalUser }}</h3>
                        </div>
                    </div>
                </div>

                <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.06);">
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="width: 50px; height: 50px; border-radius: 10px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">
                            <i class="fas fa-book-reader"></i>
                        </div>
                        <div>
                            <p style="font-size: 12px; color: #6b7280; margin-bottom: 5px;">Peminjaman Aktif</p>
                            <h3 style="font-size: 24px; color: #1f2937; font-weight: 600;">{{ $peminjamanAktif }}</h3>
                        </div>
                    </div>
                </div>

                <div style="background: white; padding: 20px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.06);">
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div style="width: 50px; height: 50px; border-radius: 10px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 24px;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <p style="font-size: 12px; color: #6b7280; margin-bottom: 5px;">Total Dikembalikan</p>
                            <h3 style="font-size: 24px; color: #1f2937; font-weight: 600;">{{ $totalDikembalikan }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Section -->
            <div class="table-section">
                <div class="table-header">
                    <h3 style="font-size: 18px; color: #1f2937; font-weight: 600;">Riwayat Peminjaman Terbaru</h3>
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Cari peminjaman...">
                    </div>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody id="laporanTable">
                        @forelse($peminjamenTerbaru as $peminjaman)
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <div class="user-cell-avatar">{{ strtoupper(substr($peminjaman->user->name, 0, 1)) }}</div>
                                    <div class="user-cell-info">
                                        <h4>{{ $peminjaman->user->name }}</h4>
                                        <p>{{ $peminjaman->user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $peminjaman->buku->judul }}</td>
                            <td>{{ $peminjaman->tanggal_pinjam->format('d M Y') }}</td>
                            <td>
                                @if($peminjaman->tanggal_kembali_aktual)
                                    {{ $peminjaman->tanggal_kembali_aktual->format('d M Y') }}
                                @else
                                    {{ $peminjaman->tanggal_kembali_rencana->format('d M Y') }}
                                @endif
                            </td>
                            <td>
                                @if($peminjaman->status === 'dipinjam')
                                    <span class="badge badge-active">Dipinjam</span>
                                @elseif($peminjaman->status === 'terlambat')
                                    <span class="badge badge-inactive">Terlambat</span>
                                @else
                                    <span class="badge" style="background: #dbeafe; color: #2563eb;">Dikembalikan</span>
                                @endif
                            </td>
                            <td>{{ $peminjaman->petugas->name ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px; color: #6b7280;">
                                <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 10px; opacity: 0.3;"></i>
                                <p>Belum ada data peminjaman</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function cetakLaporan() {
            // Set tanggal cetak
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            };
            document.getElementById('printDate').textContent = now.toLocaleDateString('id-ID', options);

            // Trigger print dialog
            window.print();
        }

        // Keyboard shortcut for print (Ctrl+P)
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
                e.preventDefault();
                cetakLaporan();
            }
        });
    </script>
</body>
</html>
