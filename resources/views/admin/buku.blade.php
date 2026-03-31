<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Buku - {{ Auth::user()->role === 'admin' ? 'Admin' : 'Petugas' }}</title>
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
            flex-shrink: 0;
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
            <a href="/{{ $prefix }}/buku" class="menu-item active">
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
                <h1>Kelola Buku</h1>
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
                    <h2>Daftar Buku</h2>
                    <p>Kelola semua buku yang tersedia di perpustakaan</p>
                </div>
                <button onclick="openAddModal()" class="btn-add">
                    <i class="fas fa-plus"></i>
                    Tambah Buku
                </button>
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
                    <h3 style="font-size: 18px; color: #1f2937; font-weight: 600;">Total: {{ $bukus->count() }} Buku</h3>
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" id="searchInput" placeholder="Cari buku...">
                    </div>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Buku</th>
                            <th>Kategori</th>
                            <th>Penulis</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="bukuTable">
                        @forelse($bukus as $buku)
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <div class="user-cell-avatar" style="background: none; overflow: hidden;">
                                        @if($buku->cover_image)
                                            <img src="{{ asset('storage/' . $buku->cover_image) }}" alt="{{ $buku->judul }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;">
                                        @else
                                            <i class="fas fa-book" style="color: white;"></i>
                                        @endif
                                    </div>
                                    <div class="user-cell-info">
                                        <h4>{{ $buku->judul }}</h4>
                                        <p>ISBN: {{ $buku->isbn }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $buku->kategori->nama ?? '-' }}</td>
                            <td>{{ $buku->penulis }}</td>
                            <td>
                                @if($buku->stok > 0)
                                    <span class="badge badge-active">{{ $buku->stok }} Tersedia</span>
                                @else
                                    <span class="badge badge-inactive">Habis</span>
                                @endif
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-edit" onclick='editBuku(@json($buku))'>
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-action btn-delete" onclick="deleteBuku({{ $buku->id }}, '{{ $buku->judul }}')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 40px; color: #6b7280;">
                                <i class="fas fa-book" style="font-size: 48px; margin-bottom: 10px; opacity: 0.3;"></i>
                                <p>Belum ada data buku</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Buku -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Tambah Buku Baru</h3>
                <button class="close-modal" onclick="closeAddModal()">&times;</button>
            </div>
            <form action="/{{ $prefix }}/buku" method="POST" enctype="multipart/form-data" onsubmit="return validateAddForm()">
                @csrf
                <div class="form-group">
                    <label for="add_judul">Judul Buku <span style="color: red;">*</span></label>
                    <input type="text" id="add_judul" name="judul" value="{{ old('judul') }}" required>
                </div>
                <div class="form-group">
                    <label for="add_isbn">ISBN <span style="color: red;">*</span></label>
                    <input type="text" id="add_isbn" name="isbn" value="{{ old('isbn') }}" required>
                </div>
                <div class="form-group">
                    <label for="add_penulis">Penulis <span style="color: red;">*</span></label>
                    <input type="text" id="add_penulis" name="penulis" value="{{ old('penulis') }}" required>
                </div>
                <div class="form-group">
                    <label for="add_penerbit">Penerbit</label>
                    <input type="text" id="add_penerbit" name="penerbit" value="{{ old('penerbit') }}">
                </div>
                <div class="form-group">
                    <label for="add_tahun_terbit">Tahun Terbit</label>
                    <input type="number" id="add_tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit') }}" min="1900" max="{{ date('Y') }}">
                </div>
                <div class="form-group">
                    <label for="add_kategori_id">Kategori <span style="color: red;">*</span></label>
                    <select id="add_kategori_id" name="kategori_id" required style="width: 100%; padding: 12px 15px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;">
                        <option value="">Pilih Kategori</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="add_stok">Stok <span style="color: red;">*</span></label>
                    <input type="number" id="add_stok" name="stok" value="{{ old('stok', 0) }}" min="0" required>
                </div>
                <div class="form-group">
                    <label for="add_deskripsi">Deskripsi</label>
                    <textarea id="add_deskripsi" name="deskripsi" rows="3" style="width: 100%; padding: 12px 15px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; resize: vertical;">{{ old('deskripsi') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="add_cover">Cover Buku</label>
                    <input type="file" id="add_cover" name="cover" accept="image/jpeg,image/png,image/jpg" style="width: 100%; padding: 12px 15px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;">
                    <small style="color: #6b7280; font-size: 12px; margin-top: 5px; display: block;">Format: JPG, PNG, JPEG. Maksimal 2MB</small>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn-cancel" onclick="closeAddModal()">Batal</button>
                    <button type="submit" class="btn-submit">Tambah Buku</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Buku -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Buku</h3>
                <button class="close-modal" onclick="closeEditModal()">&times;</button>
            </div>
            <form id="editForm" method="POST" enctype="multipart/form-data" onsubmit="return validateEditForm()">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label for="edit_judul">Judul Buku <span style="color: red;">*</span></label>
                    <input type="text" id="edit_judul" name="judul" required>
                </div>
                <div class="form-group">
                    <label for="edit_isbn">ISBN <span style="color: red;">*</span></label>
                    <input type="text" id="edit_isbn" name="isbn" required>
                </div>
                <div class="form-group">
                    <label for="edit_penulis">Penulis <span style="color: red;">*</span></label>
                    <input type="text" id="edit_penulis" name="penulis" required>
                </div>
                <div class="form-group">
                    <label for="edit_penerbit">Penerbit</label>
                    <input type="text" id="edit_penerbit" name="penerbit">
                </div>
                <div class="form-group">
                    <label for="edit_tahun_terbit">Tahun Terbit</label>
                    <input type="number" id="edit_tahun_terbit" name="tahun_terbit" min="1900" max="{{ date('Y') }}">
                </div>
                <div class="form-group">
                    <label for="edit_kategori_id">Kategori <span style="color: red;">*</span></label>
                    <select id="edit_kategori_id" name="kategori_id" required style="width: 100%; padding: 12px 15px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;">
                        <option value="">Pilih Kategori</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="edit_stok">Stok <span style="color: red;">*</span></label>
                    <input type="number" id="edit_stok" name="stok" min="0" required>
                </div>
                <div class="form-group">
                    <label for="edit_deskripsi">Deskripsi</label>
                    <textarea id="edit_deskripsi" name="deskripsi" rows="3" style="width: 100%; padding: 12px 15px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; resize: vertical;"></textarea>
                </div>
                <div class="form-group">
                    <label for="edit_cover">Cover Buku</label>
                    <div id="current_cover_preview" style="margin-bottom: 10px; display: none;">
                        <img id="current_cover_img" src="" alt="Cover saat ini" style="max-width: 150px; border-radius: 8px; border: 1px solid #d1d5db;">
                        <p style="font-size: 12px; color: #6b7280; margin-top: 5px;">Cover saat ini</p>
                    </div>
                    <input type="file" id="edit_cover" name="cover" accept="image/jpeg,image/png,image/jpg" style="width: 100%; padding: 12px 15px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px;">
                    <small style="color: #6b7280; font-size: 12px; margin-top: 5px; display: block;">Format: JPG, PNG, JPEG. Maksimal 2MB. Kosongkan jika tidak ingin mengubah cover.</small>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn-cancel" onclick="closeEditModal()">Batal</button>
                    <button type="submit" class="btn-submit">Update Buku</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Form Delete (Hidden) -->
    <form id="deleteForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <script>
        // Validation Functions
        function validateAddForm() {
            const judul = document.getElementById('add_judul').value.trim();
            const isbn = document.getElementById('add_isbn').value.trim();
            const penulis = document.getElementById('add_penulis').value.trim();
            const kategori_id = document.getElementById('add_kategori_id').value;
            const stok = document.getElementById('add_stok').value;

            if (judul === '') {
                alert('Judul buku harus diisi!');
                return false;
            }

            if (isbn === '') {
                alert('ISBN harus diisi!');
                return false;
            }

            if (penulis === '') {
                alert('Penulis harus diisi!');
                return false;
            }

            if (kategori_id === '') {
                alert('Kategori harus dipilih!');
                return false;
            }

            if (stok === '' || parseInt(stok) < 0) {
                alert('Stok harus diisi dengan angka positif!');
                return false;
            }

            return true;
        }

        function validateEditForm() {
            const judul = document.getElementById('edit_judul').value.trim();
            const isbn = document.getElementById('edit_isbn').value.trim();
            const penulis = document.getElementById('edit_penulis').value.trim();
            const kategori_id = document.getElementById('edit_kategori_id').value;
            const stok = document.getElementById('edit_stok').value;

            if (judul === '') {
                alert('Judul buku harus diisi!');
                return false;
            }

            if (isbn === '') {
                alert('ISBN harus diisi!');
                return false;
            }

            if (penulis === '') {
                alert('Penulis harus diisi!');
                return false;
            }

            if (kategori_id === '') {
                alert('Kategori harus dipilih!');
                return false;
            }

            if (stok === '' || parseInt(stok) < 0) {
                alert('Stok harus diisi dengan angka positif!');
                return false;
            }

            return true;
        }

        // Modal Functions
        function openAddModal() {
            document.getElementById('addModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeAddModal() {
            document.getElementById('addModal').classList.remove('active');
            document.body.style.overflow = 'auto';
            document.getElementById('add_judul').value = '';
            document.getElementById('add_isbn').value = '';
            document.getElementById('add_penulis').value = '';
            document.getElementById('add_penerbit').value = '';
            document.getElementById('add_tahun_terbit').value = '';
            document.getElementById('add_kategori_id').value = '';
            document.getElementById('add_stok').value = '0';
            document.getElementById('add_deskripsi').value = '';
        }

        function editBuku(buku) {
            if (confirm('Apakah Anda yakin ingin mengedit data buku "' + buku.judul + '"?')) {
                document.getElementById('editModal').classList.add('active');
                document.body.style.overflow = 'hidden';
                document.getElementById('edit_judul').value = buku.judul;
                document.getElementById('edit_isbn').value = buku.isbn;
                document.getElementById('edit_penulis').value = buku.penulis;
                document.getElementById('edit_penerbit').value = buku.penerbit || '';
                document.getElementById('edit_tahun_terbit').value = buku.tahun_terbit || '';
                document.getElementById('edit_kategori_id').value = buku.kategori_id;
                document.getElementById('edit_stok').value = buku.stok;
                document.getElementById('edit_deskripsi').value = buku.deskripsi || '';
                document.getElementById('editForm').action = '/{{ $prefix }}/buku/' + buku.id;
                
                // Show current cover if exists
                const coverPreview = document.getElementById('current_cover_preview');
                const coverImg = document.getElementById('current_cover_img');
                if (buku.cover_image) {
                    coverImg.src = '/storage/' + buku.cover_image;
                    coverPreview.style.display = 'block';
                } else {
                    coverPreview.style.display = 'none';
                }
            }
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        function deleteBuku(bukuId, bukuJudul) {
            if (confirm('Apakah Anda yakin ingin menghapus buku "' + bukuJudul + '"?\n\nData yang dihapus tidak dapat dikembalikan!')) {
                const form = document.getElementById('deleteForm');
                form.action = '/{{ $prefix }}/buku/' + bukuId;
                form.submit();
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const addModal = document.getElementById('addModal');
            const editModal = document.getElementById('editModal');
            if (event.target === addModal) {
                closeAddModal();
            }
            if (event.target === editModal) {
                closeEditModal();
            }
        }

        // Close modal with ESC key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeAddModal();
                closeEditModal();
            }
        });

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('#bukuTable tr');
            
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
            @if(old('_method') === 'PUT')
                // Show edit modal if editing
                openAddModal();
            @else
                openAddModal();
            @endif
        @endif
    </script>
</body>
</html>
