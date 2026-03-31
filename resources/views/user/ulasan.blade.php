<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ulasan Saya - User</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f2f5; display: flex; min-height: 100vh; }
        .sidebar { width: 260px; background: linear-gradient(180deg, #7c3aed 0%, #6d28d9 100%); color: white; position: fixed; height: 100vh; overflow-y: auto; z-index: 1000; }
        .sidebar-header { padding: 25px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-header h2 { font-size: 24px; font-weight: 600; display: flex; align-items: center; gap: 10px; }
        .sidebar-menu { padding: 20px 0; }
        .menu-item { padding: 15px 25px; display: flex; align-items: center; gap: 15px; color: rgba(255,255,255,0.8); text-decoration: none; transition: all 0.3s; }
        .menu-item:hover, .menu-item.active { background: rgba(255,255,255,0.1); color: white; border-left: 4px solid #fbbf24; }
        .menu-item i { font-size: 18px; width: 20px; }
        .main-content { flex: 1; margin-left: 260px; }
        .topbar { background: white; padding: 20px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .topbar-left h1 { font-size: 28px; color: #7c3aed; font-weight: 600; }
        .topbar-right { display: flex; align-items: center; gap: 20px; }
        .user-info { display: flex; align-items: center; gap: 12px; }
        .user-avatar { width: 45px; height: 45px; border-radius: 50%; background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 18px; }
        .user-details { display: flex; flex-direction: column; }
        .user-name { font-weight: 600; color: #1f2937; }
        .user-role { font-size: 12px; color: #6b7280; text-transform: uppercase; }
        .btn-logout { background: #dc2626; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; display: flex; align-items: center; gap: 8px; transition: all 0.3s; border: none; cursor: pointer; font-size: 14px; }
        .btn-logout:hover { background: #b91c1c; transform: translateY(-2px); }
        .content { padding: 30px; }
        .page-title h2 { font-size: 24px; color: #1f2937; font-weight: 600; }
        .page-title p { font-size: 14px; color: #6b7280; margin-top: 5px; margin-bottom: 25px; }
        .alert { padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; font-size: 14px; }
        .alert-success { background: #d1fae5; color: #059669; border-left: 4px solid #059669; }
        .alert-error { background: #fee2e2; color: #dc2626; border-left: 4px solid #dc2626; }
        .card { background: white; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); padding: 25px; margin-bottom: 20px; }
        .card-title { font-size: 18px; font-weight: 600; color: #1f2937; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid #f3f4f6; }
        .ulasan-item { display: flex; gap: 20px; padding: 20px 0; border-bottom: 1px solid #f3f4f6; }
        .ulasan-item:last-child { border-bottom: none; }
        .book-cover-small { width: 60px; height: 80px; border-radius: 8px; background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 24px; flex-shrink: 0; overflow: hidden; }
        .ulasan-content { flex: 1; }
        .ulasan-book-title { font-size: 16px; font-weight: 600; color: #1f2937; margin-bottom: 5px; }
        .ulasan-book-author { font-size: 13px; color: #6b7280; margin-bottom: 10px; }
        .star-display { display: flex; gap: 3px; margin-bottom: 8px; }
        .star-display i { color: #fbbf24; font-size: 16px; }
        .star-display i.empty { color: #d1d5db; }
        .ulasan-text { font-size: 14px; color: #374151; line-height: 1.6; background: #f9fafb; padding: 12px 15px; border-radius: 8px; }
        .ulasan-date { font-size: 12px; color: #9ca3af; margin-top: 8px; }
        .ulasan-actions { display: flex; gap: 8px; margin-top: 10px; }
        .btn-edit-ulasan { padding: 6px 14px; background: #dbeafe; color: #2563eb; border: none; border-radius: 6px; cursor: pointer; font-size: 13px; font-weight: 600; transition: all 0.3s; }
        .btn-edit-ulasan:hover { background: #2563eb; color: white; }
        .btn-delete-ulasan { padding: 6px 14px; background: #fee2e2; color: #dc2626; border: none; border-radius: 6px; cursor: pointer; font-size: 13px; font-weight: 600; transition: all 0.3s; }
        .btn-delete-ulasan:hover { background: #dc2626; color: white; }
        .empty-state { text-align: center; padding: 60px 20px; color: #6b7280; }
        .empty-state i { font-size: 64px; margin-bottom: 15px; opacity: 0.3; display: block; }
        /* Modal */
        .modal { display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
        .modal.active { display: flex; align-items: center; justify-content: center; }
        .modal-content { background: white; padding: 30px; border-radius: 12px; width: 90%; max-width: 500px; max-height: 90vh; overflow-y: auto; box-shadow: 0 10px 40px rgba(0,0,0,0.2); }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid #f3f4f6; }
        .modal-header h3 { font-size: 20px; color: #1f2937; font-weight: 600; }
        .close-modal { background: none; border: none; font-size: 24px; color: #6b7280; cursor: pointer; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 6px; transition: all 0.3s; }
        .close-modal:hover { background: #f3f4f6; color: #1f2937; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #374151; font-size: 14px; }
        .form-group textarea { width: 100%; padding: 12px 15px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; resize: vertical; font-family: inherit; }
        .form-group textarea:focus { outline: none; border-color: #8b5cf6; box-shadow: 0 0 0 3px rgba(139,92,246,0.1); }
        .star-rating { display: flex; gap: 8px; flex-direction: row-reverse; justify-content: flex-end; }
        .star-rating input { display: none; }
        .star-rating label { font-size: 32px; color: #d1d5db; cursor: pointer; transition: color 0.2s; }
        .star-rating label:hover, .star-rating label:hover ~ label,
        .star-rating input:checked ~ label { color: #fbbf24; }
        .form-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 25px; }
        .btn-cancel { padding: 12px 24px; border: 1px solid #d1d5db; background: white; color: #6b7280; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 14px; }
        .btn-cancel:hover { background: #f3f4f6; }
        .btn-submit { padding: 12px 24px; background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 14px; }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(139,92,246,0.4); }
        .buku-select { width: 100%; padding: 12px 15px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; background: white; }
        .buku-select:focus { outline: none; border-color: #8b5cf6; }
        .btn-add { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; padding: 12px 24px; border-radius: 8px; border: none; cursor: pointer; display: flex; align-items: center; gap: 8px; font-weight: 600; font-size: 14px; transition: all 0.3s; }
        .btn-add:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(139,92,246,0.4); }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-user"></i> User Panel</h2>
        </div>
        <div class="sidebar-menu">
            <a href="/dashboard/user" class="menu-item"><i class="fas fa-home"></i><span>Dashboard</span></a>
            <a href="/user/katalog" class="menu-item"><i class="fas fa-book-open"></i><span>Katalog Buku</span></a>
            <a href="/user/profil" class="menu-item"><i class="fas fa-user-circle"></i><span>Profil Saya</span></a>
            <a href="/user/pengajuan" class="menu-item"><i class="fas fa-file-alt"></i><span>Pengajuan</span></a>
            <a href="/user/riwayat" class="menu-item"><i class="fas fa-history"></i><span>Riwayat</span></a>
            <a href="/user/notifikasi" class="menu-item"><i class="fas fa-bell"></i><span>Notifikasi</span></a>
            <a href="/user/ulasan" class="menu-item active"><i class="fas fa-star"></i><span>Ulasan Saya</span></a>
            <a href="/user/pengaturan" class="menu-item"><i class="fas fa-cog"></i><span>Pengaturan</span></a>
        </div>
    </div>

    <div class="main-content">
        <div class="topbar">
            <div class="topbar-left"><h1>Ulasan Saya</h1></div>
            <div class="topbar-right">
                <div class="user-info">
                    <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                    <div class="user-details">
                        <span class="user-name">{{ Auth::user()->name }}</span>
                        <span class="user-role">{{ Auth::user()->role }}</span>
                    </div>
                </div>
                <a href="/logout" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <div class="content">
            <div class="page-title">
                <h2>Ulasan Buku Saya</h2>
                <p>Berikan ulasan untuk buku yang sudah Anda baca</p>
            </div>

            @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif
            @if(session('error'))
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
            @endif

            <!-- Tombol Tambah Ulasan -->
            <div style="display: flex; justify-content: flex-end; margin-bottom: 20px;">
                <button onclick="openAddModal()" class="btn-add">
                    <i class="fas fa-plus"></i> Tulis Ulasan
                </button>
            </div>

            <!-- Daftar Ulasan -->
            <div class="card">
                <div class="card-title">Ulasan Saya ({{ $ulasans->count() }})</div>
                @forelse($ulasans as $ulasan)
                <div class="ulasan-item">
                    <div class="book-cover-small">
                        @if($ulasan->buku->cover_image)
                            <img src="{{ asset('storage/' . $ulasan->buku->cover_image) }}" alt="{{ $ulasan->buku->judul }}" style="width:100%;height:100%;object-fit:cover;">
                        @else
                            <i class="fas fa-book"></i>
                        @endif
                    </div>
                    <div class="ulasan-content">
                        <div class="ulasan-book-title">{{ $ulasan->buku->judul }}</div>
                        <div class="ulasan-book-author">{{ $ulasan->buku->penulis }}</div>
                        <div class="star-display">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= $ulasan->rating ? '' : 'empty' }}"></i>
                            @endfor
                            <span style="font-size: 13px; color: #6b7280; margin-left: 5px;">{{ $ulasan->rating }}/5</span>
                        </div>
                        <div class="ulasan-text">{{ $ulasan->ulasan }}</div>
                        <div class="ulasan-date"><i class="fas fa-clock"></i> {{ $ulasan->created_at->format('d M Y, H:i') }}</div>
                        <div class="ulasan-actions">
                            <button class="btn-edit-ulasan" onclick='openEditModal(@json($ulasan))'>
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn-delete-ulasan" onclick="deleteUlasan({{ $ulasan->id }}, '{{ $ulasan->buku->judul }}')">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
                @empty
                <div class="empty-state">
                    <i class="fas fa-star"></i>
                    <h3 style="font-size: 18px; margin-bottom: 8px;">Belum Ada Ulasan</h3>
                    <p style="font-size: 14px;">Anda belum memberikan ulasan untuk buku apapun</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Modal Tambah Ulasan -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Tulis Ulasan Buku</h3>
                <button class="close-modal" onclick="closeAddModal()">&times;</button>
            </div>
            <form action="/user/ulasan" method="POST" onsubmit="return validateForm()">
                @csrf
                <div class="form-group">
                    <label>Pilih Buku <span style="color:red">*</span></label>
                    <select name="buku_id" id="add_buku_id" class="buku-select" required>
                        <option value="">-- Pilih Buku --</option>
                        @foreach($bukuDipinjam as $buku)
                            <option value="{{ $buku->id }}">{{ $buku->judul }} - {{ $buku->penulis }}</option>
                        @endforeach
                    </select>
                    <small style="color:#6b7280;font-size:12px;margin-top:5px;display:block;">Pilih buku yang ingin Anda ulas</small>
                </div>
                <div class="form-group">
                    <label>Rating <span style="color:red">*</span></label>
                    <div class="star-rating">
                        <input type="radio" id="add_star5" name="rating" value="5" required>
                        <label for="add_star5"><i class="fas fa-star"></i></label>
                        <input type="radio" id="add_star4" name="rating" value="4">
                        <label for="add_star4"><i class="fas fa-star"></i></label>
                        <input type="radio" id="add_star3" name="rating" value="3">
                        <label for="add_star3"><i class="fas fa-star"></i></label>
                        <input type="radio" id="add_star2" name="rating" value="2">
                        <label for="add_star2"><i class="fas fa-star"></i></label>
                        <input type="radio" id="add_star1" name="rating" value="1">
                        <label for="add_star1"><i class="fas fa-star"></i></label>
                    </div>
                </div>
                <div class="form-group">
                    <label>Ulasan <span style="color:red">*</span></label>
                    <textarea name="ulasan" id="add_ulasan" rows="4" placeholder="Tulis ulasan Anda tentang buku ini..." required></textarea>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn-cancel" onclick="closeAddModal()">Batal</button>
                    <button type="submit" class="btn-submit"><i class="fas fa-paper-plane"></i> Kirim Ulasan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Ulasan -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Ulasan</h3>
                <button class="close-modal" onclick="closeEditModal()">&times;</button>
            </div>
            <form id="editForm" method="POST" onsubmit="return validateEditForm()">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Buku</label>
                    <div id="edit_buku_nama" style="padding: 12px 15px; background: #f9fafb; border-radius: 8px; font-size: 14px; color: #374151; font-weight: 600;"></div>
                </div>
                <div class="form-group">
                    <label>Rating <span style="color:red">*</span></label>
                    <div class="star-rating">
                        <input type="radio" id="edit_star5" name="rating" value="5" required>
                        <label for="edit_star5"><i class="fas fa-star"></i></label>
                        <input type="radio" id="edit_star4" name="rating" value="4">
                        <label for="edit_star4"><i class="fas fa-star"></i></label>
                        <input type="radio" id="edit_star3" name="rating" value="3">
                        <label for="edit_star3"><i class="fas fa-star"></i></label>
                        <input type="radio" id="edit_star2" name="rating" value="2">
                        <label for="edit_star2"><i class="fas fa-star"></i></label>
                        <input type="radio" id="edit_star1" name="rating" value="1">
                        <label for="edit_star1"><i class="fas fa-star"></i></label>
                    </div>
                </div>
                <div class="form-group">
                    <label>Ulasan <span style="color:red">*</span></label>
                    <textarea name="ulasan" id="edit_ulasan" rows="4" required></textarea>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn-cancel" onclick="closeEditModal()">Batal</button>
                    <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Form Delete -->
    <form id="deleteForm" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>

    <script>
        function openAddModal() {
            document.getElementById('addModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        function closeAddModal() {
            document.getElementById('addModal').classList.remove('active');
            document.body.style.overflow = 'auto';
        }
        function openEditModal(ulasan) {
            document.getElementById('editModal').classList.add('active');
            document.body.style.overflow = 'hidden';
            document.getElementById('edit_buku_nama').textContent = ulasan.buku ? ulasan.buku.judul + ' - ' + ulasan.buku.penulis : '-';
            document.getElementById('edit_ulasan').value = ulasan.ulasan;
            document.getElementById('editForm').action = '/user/ulasan/' + ulasan.id;
            // Set rating
            const ratingInput = document.getElementById('edit_star' + ulasan.rating);
            if (ratingInput) ratingInput.checked = true;
        }
        function closeEditModal() {
            document.getElementById('editModal').classList.remove('active');
            document.body.style.overflow = 'auto';
        }
        function deleteUlasan(id, judul) {
            if (confirm('Hapus ulasan untuk buku "' + judul + '"?\n\nData yang dihapus tidak dapat dikembalikan!')) {
                const form = document.getElementById('deleteForm');
                form.action = '/user/ulasan/' + id;
                form.submit();
            }
        }
        function validateForm() {
            const buku = document.getElementById('add_buku_id').value;
            const ulasan = document.getElementById('add_ulasan').value.trim();
            const rating = document.querySelector('input[name="rating"]:checked');
            if (!buku) { alert('Pilih buku terlebih dahulu!'); return false; }
            if (!rating) { alert('Pilih rating bintang!'); return false; }
            if (!ulasan) { alert('Tulis ulasan terlebih dahulu!'); return false; }
            return true;
        }
        function validateEditForm() {
            const ulasan = document.getElementById('edit_ulasan').value.trim();
            const rating = document.querySelector('#editModal input[name="rating"]:checked');
            if (!rating) { alert('Pilih rating bintang!'); return false; }
            if (!ulasan) { alert('Tulis ulasan terlebih dahulu!'); return false; }
            return true;
        }
        // Close modal on outside click or ESC
        window.onclick = function(e) {
            if (e.target === document.getElementById('addModal')) closeAddModal();
            if (e.target === document.getElementById('editModal')) closeEditModal();
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') { closeAddModal(); closeEditModal(); }
        });
        // Auto-hide alerts
        setTimeout(function() {
            document.querySelectorAll('.alert').forEach(a => {
                a.style.transition = 'opacity 0.5s';
                a.style.opacity = '0';
                setTimeout(() => a.remove(), 500);
            });
        }, 5000);
    </script>
</body>
</html>
