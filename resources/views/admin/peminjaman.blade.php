<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Peminjaman - {{ Auth::user()->role === 'admin' ? 'Admin' : 'Petugas' }}</title>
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

        /* Alert Messages */
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }

        .alert-success {
            background: #d1fae5;
            color: #059669;
            border-left: 4px solid #059669;
        }

        .alert-error {
            background: #fee2e2;
            color: #dc2626;
            border-left: 4px solid #dc2626;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.3s;
        }

        .modal.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideUp 0.3s;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f3f4f6;
        }

        .modal-header h3 {
            font-size: 20px;
            color: #1f2937;
            font-weight: 600;
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 24px;
            color: #6b7280;
            cursor: pointer;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            transition: all 0.3s;
        }

        .close-modal:hover {
            background: #f3f4f6;
            color: #1f2937;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #374151;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 25px;
        }

        .btn-cancel {
            padding: 12px 24px;
            border: 1px solid #d1d5db;
            background: white;
            color: #6b7280;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-cancel:hover {
            background: #f3f4f6;
            border-color: #9ca3af;
        }

        .btn-submit {
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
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
            <a href="/{{ $prefix }}/peminjaman" class="menu-item active">
                <i class="fas fa-arrow-right"></i>
                <span>Peminjaman</span>
            </a>
            <a href="/{{ $prefix }}/pengembalian" class="menu-item">
                <i class="fas fa-arrow-left"></i>
                <span>Pengembalian</span>
            </a>
            <a href="/{{ $prefix }}/laporan" class="menu-item">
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
                <h1>Peminjaman</h1>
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
            <!-- Page Header -->
            <div class="page-header">
                <div class="page-title">
                    <h2>Daftar Peminjaman</h2>
                    <p>Kelola data peminjaman buku perpustakaan</p>
                </div>
            </div>

            @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <div>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Table Section -->
            <div class="table-section">
                <div class="table-header">
                    <h3 style="font-size: 18px; color: #1f2937; font-weight: 600;">Total: {{ $peminjamen->count() }} Peminjaman</h3>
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
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="peminjamanTable">
                        @forelse($peminjamen as $peminjaman)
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
                            <td>{{ $peminjaman->tanggal_kembali_rencana->format('d M Y') }}</td>
                            <td>
                                @if($peminjaman->status === 'pending')
                                    <span class="badge" style="background: #fef3c7; color: #d97706;">Menunggu Approval</span>
                                @elseif($peminjaman->status === 'dipinjam')
                                    <span class="badge badge-active">Dipinjam</span>
                                    @if($peminjaman->status_pengembalian === 'pending')
                                        <br><span class="badge" style="background: #fef3c7; color: #d97706; margin-top: 5px;">Ajuan Pengembalian</span>
                                    @endif
                                @elseif($peminjaman->status === 'terlambat')
                                    <span class="badge badge-inactive">Terlambat</span>
                                    @if($peminjaman->status_pengembalian === 'pending')
                                        <br><span class="badge" style="background: #fef3c7; color: #d97706; margin-top: 5px;">Ajuan Pengembalian</span>
                                    @endif
                                @else
                                    <span class="badge" style="background: #e5e7eb; color: #6b7280;">{{ ucfirst($peminjaman->status) }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons">
                                    @if($peminjaman->status === 'pending' && $peminjaman->status_peminjaman === 'pending')
                                        <!-- Approve/Reject Peminjaman -->
                                        <button class="btn-action" onclick="approvePeminjaman({{ $peminjaman->id }})" title="Setujui Peminjaman" style="background: #d1fae5; color: #059669;">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button class="btn-action" onclick="rejectPeminjaman({{ $peminjaman->id }}, '{{ $peminjaman->user->name }}', '{{ $peminjaman->buku->judul }}')" title="Tolak Peminjaman" style="background: #fee2e2; color: #dc2626;">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    @elseif($peminjaman->status_pengembalian === 'pending')
                                        <!-- Approve Pengembalian -->
                                        <button class="btn-action" onclick="approvePengembalian({{ $peminjaman->id }})" title="Setujui Pengembalian" style="background: #d1fae5; color: #059669;">
                                            <i class="fas fa-check-double"></i>
                                        </button>
                                    @elseif(in_array($peminjaman->status, ['dipinjam', 'terlambat']))
                                        <!-- Kembalikan Manual -->
                                        <button class="btn-action" onclick="kembalikanBuku({{ $peminjaman->id }}, '{{ $peminjaman->user->name }}', '{{ $peminjaman->buku->judul }}')" title="Kembalikan" style="background: #d1fae5; color: #059669;">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    @endif
                                    
                                    <button class="btn-action btn-edit" onclick='viewPeminjaman(@json($peminjaman))' title="Lihat Detail" style="background: #dbeafe; color: #2563eb;">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn-action btn-delete" onclick="deletePeminjaman({{ $peminjaman->id }}, '{{ $peminjaman->user->name }}', '{{ $peminjaman->buku->judul }}')" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 40px; color: #6b7280;">
                                <i class="fas fa-book-reader" style="font-size: 48px; margin-bottom: 10px; opacity: 0.3;"></i>
                                <p>Belum ada data peminjaman</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal View Detail Peminjaman -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Detail Peminjaman</h3>
                <button class="close-modal" onclick="closeEditModal()">&times;</button>
            </div>
            <div class="modal-body" style="padding: 20px 0;">
                <div class="form-group">
                    <label>User</label>
                    <div id="view_user" style="padding: 10px; background: #f9fafb; border-radius: 6px;"></div>
                </div>
                <div class="form-group">
                    <label>Buku</label>
                    <div id="view_buku" style="padding: 10px; background: #f9fafb; border-radius: 6px;"></div>
                </div>
                <div class="form-group">
                    <label>Tanggal Pinjam</label>
                    <div id="view_tanggal_pinjam" style="padding: 10px; background: #f9fafb; border-radius: 6px;"></div>
                </div>
                <div class="form-group">
                    <label>Tanggal Kembali Rencana</label>
                    <div id="view_tanggal_kembali" style="padding: 10px; background: #f9fafb; border-radius: 6px;"></div>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <div id="view_status" style="padding: 10px; background: #f9fafb; border-radius: 6px;"></div>
                </div>
                <div class="form-group">
                    <label>Petugas</label>
                    <div id="view_petugas" style="padding: 10px; background: #f9fafb; border-radius: 6px;"></div>
                </div>
            </div>
            <div class="form-actions">
                <button type="button" class="btn-cancel" onclick="closeEditModal()">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Form Delete (Hidden) -->
    <form id="deleteForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <script>
        // View Detail Function
        function viewPeminjaman(peminjaman) {
            document.getElementById('editModal').classList.add('active');
            document.body.style.overflow = 'hidden';
            
            document.getElementById('view_user').textContent = peminjaman.user.name + ' (' + peminjaman.user.email + ')';
            document.getElementById('view_buku').textContent = peminjaman.buku.judul;
            document.getElementById('view_tanggal_pinjam').textContent = new Date(peminjaman.tanggal_pinjam).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
            document.getElementById('view_tanggal_kembali').textContent = new Date(peminjaman.tanggal_kembali_rencana).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
            document.getElementById('view_status').textContent = peminjaman.status.charAt(0).toUpperCase() + peminjaman.status.slice(1);
            document.getElementById('view_petugas').textContent = peminjaman.petugas ? peminjaman.petugas.name : '-';
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        function kembalikanBuku(peminjamanId, userName, bukuJudul) {
            if (confirm('Apakah Anda yakin ingin mengembalikan buku "' + bukuJudul + '" dari "' + userName + '"?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/{{ $prefix }}/peminjaman/' + peminjamanId + '/kembalikan';
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);
                
                document.body.appendChild(form);
                form.submit();
            }
        }

        function deletePeminjaman(peminjamanId, userName, bukuJudul) {
            if (confirm('Apakah Anda yakin ingin menghapus data peminjaman buku "' + bukuJudul + '" oleh "' + userName + '"?\n\nData yang dihapus tidak dapat dikembalikan!')) {
                const form = document.getElementById('deleteForm');
                form.action = '/{{ $prefix }}/peminjaman/' + peminjamanId;
                form.submit();
            }
        }

        function approvePeminjaman(peminjamanId) {
            if (confirm('Setujui pengajuan peminjaman ini?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/{{ $prefix }}/peminjaman/' + peminjamanId + '/approve';
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);
                
                document.body.appendChild(form);
                form.submit();
            }
        }

        function rejectPeminjaman(peminjamanId, userName, bukuJudul) {
            const alasan = prompt('Masukkan alasan penolakan peminjaman buku "' + bukuJudul + '" oleh "' + userName + '":');
            
            if (alasan && alasan.trim() !== '') {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/{{ $prefix }}/peminjaman/' + peminjamanId + '/reject';
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);
                
                const alasanInput = document.createElement('input');
                alasanInput.type = 'hidden';
                alasanInput.name = 'alasan_penolakan';
                alasanInput.value = alasan;
                form.appendChild(alasanInput);
                
                document.body.appendChild(form);
                form.submit();
            } else if (alasan !== null) {
                alert('Alasan penolakan harus diisi!');
            }
        }

        function approvePengembalian(peminjamanId) {
            if (confirm('Setujui pengembalian buku ini?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/{{ $prefix }}/peminjaman/' + peminjamanId + '/approve-pengembalian';
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);
                
                document.body.appendChild(form);
                form.submit();
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const editModal = document.getElementById('editModal');
            if (event.target === editModal) {
                closeEditModal();
            }
        }

        // Close modal with ESC key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeEditModal();
            }
        });

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#peminjamanTable tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);

        // Show modal if there are validation errors
        @if($errors->any())
            openAddModal();
        @endif
    </script>
</body>
</html>
