<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Buku - User</title>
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

        .filter-section {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-box {
            flex: 1;
            min-width: 250px;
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
            width: 100%;
        }

        .search-box i {
            color: #6b7280;
        }

        .filter-select {
            padding: 10px 15px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            background: white;
            cursor: pointer;
        }

        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .book-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.06);
            transition: all 0.3s;
            cursor: pointer;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(124, 58, 237, 0.15);
        }

        .book-cover {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 64px;
        }

        .book-info {
            padding: 20px;
        }

        .book-title {
            font-size: 16px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 8px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .book-author {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 10px;
        }

        .book-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #f3f4f6;
        }

        .book-category {
            font-size: 12px;
            color: #7c3aed;
            background: #f3e8ff;
            padding: 4px 10px;
            border-radius: 12px;
        }

        .book-stock {
            font-size: 12px;
            font-weight: 600;
        }

        .stock-available {
            color: #059669;
        }

        .stock-empty {
            color: #dc2626;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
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
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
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

        .detail-item {
            margin-bottom: 15px;
        }

        .detail-label {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 5px;
        }

        .detail-value {
            font-size: 15px;
            color: #1f2937;
            font-weight: 500;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6b7280;
        }

        .empty-state i {
            font-size: 64px;
            margin-bottom: 15px;
            opacity: 0.3;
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
            <a href="/user/katalog" class="menu-item active">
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
            <a href="/user/notifikasi" class="menu-item">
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
                <h1>Katalog Buku</h1>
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
                    <h2>Katalog Buku Perpustakaan</h2>
                    <p>Jelajahi koleksi buku yang tersedia</p>
                </div>
            </div>

            @if(session('success'))
            <div class="alert alert-success" style="padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-size: 14px; background: #d1fae5; color: #059669; border-left: 4px solid #059669;">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-error" style="padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-size: 14px; background: #fee2e2; color: #dc2626; border-left: 4px solid #dc2626;">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
            @endif

            <div class="filter-section">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Cari judul buku atau penulis...">
                </div>
                <select id="kategoriFilter" class="filter-select">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                    @endforeach
                </select>
                <select id="stokFilter" class="filter-select">
                    <option value="">Semua Stok</option>
                    <option value="tersedia">Tersedia</option>
                    <option value="habis">Habis</option>
                </select>
            </div>

            <div class="books-grid" id="booksGrid">
                @forelse($bukus as $buku)
                <div class="book-card" onclick='showDetail(@json($buku))' data-kategori="{{ $buku->kategori_id }}" data-stok="{{ $buku->stok > 0 ? 'tersedia' : 'habis' }}">
                    <div class="book-cover">
                        @if($buku->cover_image)
                            <img src="{{ asset('storage/' . $buku->cover_image) }}" alt="{{ $buku->judul }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <i class="fas fa-book"></i>
                        @endif
                    </div>
                    <div class="book-info">
                        <div class="book-title">{{ $buku->judul }}</div>
                        <div class="book-author">{{ $buku->penulis }}</div>
                        <div class="book-meta">
                            <span class="book-category">{{ $buku->kategori->nama ?? 'Tanpa Kategori' }}</span>
                            <span class="book-stock {{ $buku->stok > 0 ? 'stock-available' : 'stock-empty' }}">
                                {{ $buku->stok > 0 ? $buku->stok . ' Tersedia' : 'Habis' }}
                            </span>
                        </div>
                    </div>
                </div>
                @empty
                <div class="empty-state" style="grid-column: 1 / -1;">
                    <i class="fas fa-book"></i>
                    <h3 style="font-size: 18px; margin-bottom: 8px;">Belum Ada Buku</h3>
                    <p style="font-size: 14px;">Koleksi buku belum tersedia</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Modal Detail Buku -->
    <div id="detailModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Detail Buku</h3>
                <button class="close-modal" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <div class="detail-item">
                    <div class="detail-label">Judul Buku</div>
                    <div class="detail-value" id="detail_judul"></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Penulis</div>
                    <div class="detail-value" id="detail_penulis"></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Penerbit</div>
                    <div class="detail-value" id="detail_penerbit"></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Tahun Terbit</div>
                    <div class="detail-value" id="detail_tahun"></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">ISBN</div>
                    <div class="detail-value" id="detail_isbn"></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Kategori</div>
                    <div class="detail-value" id="detail_kategori"></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Stok Tersedia</div>
                    <div class="detail-value" id="detail_stok"></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Deskripsi</div>
                    <div class="detail-value" id="detail_deskripsi"></div>
                </div>
            </div>
            <div class="modal-footer" style="margin-top: 20px; padding-top: 20px; border-top: 2px solid #f3f4f6; display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="closeModal()" style="padding: 12px 24px; border: 1px solid #d1d5db; background: white; color: #6b7280; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 14px; transition: all 0.3s;">
                    Tutup
                </button>
                <button type="button" id="btnPinjam" onclick="pinjamBuku()" style="padding: 12px 24px; background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 14px; transition: all 0.3s;">
                    <i class="fas fa-book-reader"></i> Pinjam Buku
                </button>
            </div>
        </div>
    </div>

    <!-- Form Pinjam Buku (Hidden) -->
    <form id="pinjamForm" method="POST" action="/user/pinjam-buku" style="display: none;">
        @csrf
        <input type="hidden" name="buku_id" id="pinjam_buku_id">
    </form>

    <script>
        let currentBuku = null;

        function showDetail(buku) {
            currentBuku = buku;
            document.getElementById('detailModal').classList.add('active');
            document.body.style.overflow = 'hidden';
            
            document.getElementById('detail_judul').textContent = buku.judul;
            document.getElementById('detail_penulis').textContent = buku.penulis;
            document.getElementById('detail_penerbit').textContent = buku.penerbit || '-';
            document.getElementById('detail_tahun').textContent = buku.tahun_terbit || '-';
            document.getElementById('detail_isbn').textContent = buku.isbn;
            document.getElementById('detail_kategori').textContent = buku.kategori ? buku.kategori.nama : '-';
            document.getElementById('detail_stok').textContent = buku.stok + ' buku';
            document.getElementById('detail_deskripsi').textContent = buku.deskripsi || 'Tidak ada deskripsi';

            // Update button pinjam
            const btnPinjam = document.getElementById('btnPinjam');
            if (buku.stok > 0) {
                btnPinjam.disabled = false;
                btnPinjam.style.opacity = '1';
                btnPinjam.style.cursor = 'pointer';
            } else {
                btnPinjam.disabled = true;
                btnPinjam.style.opacity = '0.5';
                btnPinjam.style.cursor = 'not-allowed';
            }
        }

        function pinjamBuku() {
            if (!currentBuku) return;

            if (currentBuku.stok <= 0) {
                alert('Maaf, stok buku tidak tersedia!');
                return;
            }

            if (confirm('Apakah Anda yakin ingin meminjam buku "' + currentBuku.judul + '"?\n\nBuku akan dipinjam selama 7 hari.')) {
                document.getElementById('pinjam_buku_id').value = currentBuku.id;
                document.getElementById('pinjamForm').submit();
            }
        }

        function closeModal() {
            document.getElementById('detailModal').classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('detailModal');
            if (event.target === modal) {
                closeModal();
            }
        }

        // Close modal with ESC key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });

        // Filter functionality
        const searchInput = document.getElementById('searchInput');
        const kategoriFilter = document.getElementById('kategoriFilter');
        const stokFilter = document.getElementById('stokFilter');
        const bookCards = document.querySelectorAll('.book-card');

        function filterBooks() {
            const searchTerm = searchInput.value.toLowerCase();
            const selectedKategori = kategoriFilter.value;
            const selectedStok = stokFilter.value;

            bookCards.forEach(card => {
                const text = card.textContent.toLowerCase();
                const kategori = card.dataset.kategori;
                const stok = card.dataset.stok;

                const matchSearch = text.includes(searchTerm);
                const matchKategori = !selectedKategori || kategori === selectedKategori;
                const matchStok = !selectedStok || stok === selectedStok;

                card.style.display = matchSearch && matchKategori && matchStok ? '' : 'none';
            });
        }

        searchInput.addEventListener('input', filterBooks);
        kategoriFilter.addEventListener('change', filterBooks);
        stokFilter.addEventListener('change', filterBooks);

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>
