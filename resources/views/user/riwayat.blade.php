<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat - User</title>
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

        .alert { padding: 12px 20px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; display: flex; align-items: center; gap: 8px; }
        .alert-success { background: #d1fae5; color: #059669; border-left: 4px solid #059669; }
        .alert-error { background: #fee2e2; color: #dc2626; border-left: 4px solid #dc2626; }

        /* Table card */
        .table-card { background: white; border-radius: 14px; box-shadow: 0 2px 12px rgba(0,0,0,0.07); overflow: hidden; }
        .table-card-header { padding: 20px 24px; display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #f3f4f6; }
        .table-card-header h3 { font-size: 17px; font-weight: 700; color: #1f2937; display: flex; align-items: center; gap: 10px; }
        .table-card-header h3 i { color: #7c3aed; }
        .total-badge { background: #f5f3ff; color: #7c3aed; padding: 4px 14px; border-radius: 20px; font-size: 13px; font-weight: 600; }

        table { width: 100%; border-collapse: collapse; }
        thead { background: #f9fafb; }
        th { padding: 12px 16px; text-align: left; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; white-space: nowrap; }
        td { padding: 16px; border-bottom: 1px solid #f3f4f6; font-size: 14px; color: #1f2937; vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: #faf9ff; }

        .book-title { font-weight: 600; color: #1f2937; }
        .book-author { font-size: 12px; color: #9ca3af; margin-top: 2px; }

        /* Status badges */
        .badge { padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 5px; white-space: nowrap; }
        .badge-dipinjam   { background: #dbeafe; color: #2563eb; }
        .badge-terlambat  { background: #fee2e2; color: #dc2626; }
        .badge-kembali    { background: #d1fae5; color: #059669; }
        .badge-pending    { background: #fef3c7; color: #d97706; }
        .badge-ulas       { background: #fef3c7; color: #d97706; }

        /* Deadline */
        .terlambat-note { font-size: 11px; color: #dc2626; margin-top: 3px; }

        /* Denda */
        .denda-nol { color: #9ca3af; }
        .denda-ada { color: #dc2626; font-weight: 700; }

        /* Action buttons */
        .btn-action { padding: 7px 16px; border: none; border-radius: 8px; cursor: pointer; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; transition: all 0.25s; white-space: nowrap; }
        .btn-ajukan  { background: linear-gradient(135deg, #10b981, #059669); color: white; }
        .btn-ajukan:hover  { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(16,185,129,0.4); }
        .btn-ulasan  { background: linear-gradient(135deg, #8b5cf6, #7c3aed); color: white; }
        .btn-ulasan:hover  { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(124,58,237,0.4); }
        .btn-waiting { background: #f3f4f6; color: #9ca3af; cursor: default; }

        /* Empty */
        .empty-state { text-align: center; padding: 50px 20px; color: #9ca3af; }
        .empty-state i { font-size: 52px; margin-bottom: 12px; opacity: 0.2; display: block; }
        .empty-state p { font-size: 15px; font-weight: 600; color: #6b7280; }

        /* Modal */
        .modal { display: none; position: fixed; z-index: 2000; inset: 0; background: rgba(0,0,0,0.5); }
        .modal.active { display: flex; align-items: center; justify-content: center; }
        .modal-box { background: white; padding: 30px; border-radius: 14px; width: 90%; max-width: 480px; box-shadow: 0 20px 60px rgba(0,0,0,0.2); }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 22px; padding-bottom: 14px; border-bottom: 2px solid #f3f4f6; }
        .modal-header h3 { font-size: 18px; color: #1f2937; font-weight: 700; }
        .btn-close { background: none; border: none; font-size: 22px; color: #9ca3af; cursor: pointer; padding: 4px 8px; border-radius: 6px; line-height: 1; }
        .btn-close:hover { background: #f3f4f6; color: #374151; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; margin-bottom: 7px; font-weight: 600; color: #374151; font-size: 14px; }
        .buku-info-box { padding: 12px 14px; background: #f5f3ff; border-radius: 8px; font-size: 14px; color: #374151; font-weight: 600; border-left: 3px solid #7c3aed; }
        .form-group textarea { width: 100%; padding: 11px 14px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 14px; resize: vertical; font-family: inherit; min-height: 100px; }
        .form-group textarea:focus { outline: none; border-color: #8b5cf6; box-shadow: 0 0 0 3px rgba(139,92,246,0.1); }
        .star-rating { display: flex; gap: 6px; flex-direction: row-reverse; justify-content: flex-end; }
        .star-rating input { display: none; }
        .star-rating label { font-size: 30px; color: #d1d5db; cursor: pointer; transition: color 0.15s; }
        .star-rating label:hover,
        .star-rating label:hover ~ label,
        .star-rating input:checked ~ label { color: #fbbf24; }
        .form-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 22px; }
        .btn-cancel { padding: 11px 22px; border: 1px solid #d1d5db; background: white; color: #6b7280; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 14px; }
        .btn-cancel:hover { background: #f3f4f6; }
        .btn-submit { padding: 11px 22px; background: linear-gradient(135deg, #8b5cf6, #7c3aed); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 14px; }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(139,92,246,0.4); }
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
        <a href="/user/riwayat" class="menu-item active"><i class="fas fa-history"></i><span>Riwayat</span></a>
        <a href="/user/notifikasi" class="menu-item"><i class="fas fa-bell"></i><span>Notifikasi</span></a>
        <a href="/user/ulasan" class="menu-item"><i class="fas fa-star"></i><span>Ulasan Saya</span></a>
        <a href="/user/pengaturan" class="menu-item"><i class="fas fa-cog"></i><span>Pengaturan</span></a>
    </div>
</div>

<div class="main-content">
    <div class="topbar">
        <div class="topbar-left"><h1>Riwayat Peminjaman</h1></div>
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

        @if(session('success'))
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
        @endif

        <div class="table-card">
            <div class="table-card-header">
                <h3><i class="fas fa-history"></i> Riwayat Peminjaman & Pengembalian</h3>
                <span class="total-badge">{{ $peminjamen->count() }} data</span>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Batas / Tgl Kembali</th>
                        <th>Denda</th>
                        <th>Status</th>
                        <th>Petugas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjamen as $p)
                    @php
                        $terlambat = in_array($p->status, ['dipinjam','terlambat'])
                            && \Carbon\Carbon::now()->gt($p->tanggal_kembali_rencana);
                        $sudahKembali = $p->status === 'dikembalikan';
                    @endphp
                    <tr>
                        {{-- Buku --}}
                        <td>
                            <div class="book-title">{{ $p->buku->judul }}</div>
                            <div class="book-author">{{ $p->buku->penulis }}</div>
                        </td>

                        {{-- Tanggal Pinjam --}}
                        <td>{{ $p->tanggal_pinjam->format('d M Y') }}</td>

                        {{-- Batas / Tanggal Kembali --}}
                        <td>
                            @if($sudahKembali)
                                <span style="font-weight:600;">
                                    {{ $p->tanggal_kembali_aktual ? $p->tanggal_kembali_aktual->format('d M Y') : '-' }}
                                </span>
                                <div style="font-size:11px;color:#9ca3af;margin-top:2px;">
                                    Rencana: {{ $p->tanggal_kembali_rencana->format('d M Y') }}
                                </div>
                            @else
                                <span class="{{ $terlambat ? 'denda-ada' : '' }}">
                                    {{ $p->tanggal_kembali_rencana->format('d M Y') }}
                                </span>
                                @if($terlambat)
                                    <div class="terlambat-note">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        {{ \Carbon\Carbon::now()->diffInDays($p->tanggal_kembali_rencana) }} hari terlambat
                                    </div>
                                @endif
                            @endif
                        </td>

                        {{-- Denda --}}
                        <td>
                            @if($p->denda && $p->denda > 0)
                                <span class="denda-ada">Rp {{ number_format($p->denda, 0, ',', '.') }}</span>
                            @else
                                <span class="denda-nol">Rp 0</span>
                            @endif
                        </td>

                        {{-- Status --}}
                        <td>
                            @if($sudahKembali)
                                <span class="badge badge-kembali"><i class="fas fa-check-circle"></i> Dikembalikan</span>
                            @elseif($terlambat || $p->status === 'terlambat')
                                <span class="badge badge-terlambat"><i class="fas fa-clock"></i> Terlambat</span>
                            @else
                                <span class="badge badge-dipinjam"><i class="fas fa-book"></i> Dipinjam</span>
                            @endif

                            @if(!$sudahKembali && $p->status_pengembalian === 'pending')
                                <div style="margin-top:5px;">
                                    <span class="badge badge-pending"><i class="fas fa-hourglass-half"></i> Menunggu Approval</span>
                                </div>
                            @endif
                        </td>

                        {{-- Petugas --}}
                        <td>{{ $p->petugas->name ?? '-' }}</td>

                        {{-- Aksi --}}
                        <td>
                            @if($sudahKembali)
                                {{-- Buku sudah kembali: tombol ulasan --}}
                                @if(in_array($p->buku_id, $sudahDiulas))
                                    <span class="badge badge-ulas"><i class="fas fa-star"></i> Sudah Diulas</span>
                                @else
                                    <button class="btn-action btn-ulasan"
                                        onclick="openModal({{ $p->buku_id }}, '{{ addslashes($p->buku->judul) }}', '{{ addslashes($p->buku->penulis) }}')">
                                        <i class="fas fa-star"></i> Beri Ulasan
                                    </button>
                                @endif

                            @elseif($p->status_pengembalian === 'pending')
                                {{-- Sudah diajukan, tunggu approval --}}
                                <button class="btn-action btn-waiting" disabled>
                                    <i class="fas fa-hourglass-half"></i> Menunggu
                                </button>

                            @else
                                {{-- Masih dipinjam: tombol ajukan pengembalian --}}
                                <form action="/user/ajukan-pengembalian/{{ $p->id }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-action btn-ajukan"
                                        onclick="return confirm('Ajukan pengembalian buku \'{{ addslashes($p->buku->judul) }}\'?')">
                                        <i class="fas fa-undo-alt"></i> Ajukan Kembali
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="fas fa-history"></i>
                                <p>Belum ada riwayat peminjaman</p>
                                <small style="font-size:13px;">
                                    Kunjungi <a href="/user/katalog" style="color:#7c3aed;font-weight:600;">katalog</a> untuk meminjam buku
                                </small>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

{{-- Modal Beri Ulasan --}}
<div id="ulasanModal" class="modal">
    <div class="modal-box">
        <div class="modal-header">
            <h3><i class="fas fa-star" style="color:#fbbf24;margin-right:8px;"></i> Beri Ulasan</h3>
            <button class="btn-close" onclick="closeModal()">&times;</button>
        </div>
        <form action="/user/ulasan" method="POST" onsubmit="return validateForm()">
            @csrf
            <input type="hidden" name="buku_id" id="modal_buku_id">
            <div class="form-group">
                <label>Buku</label>
                <div class="buku-info-box" id="modal_buku_nama"></div>
            </div>
            <div class="form-group">
                <label>Rating <span style="color:red">*</span></label>
                <div class="star-rating">
                    <input type="radio" id="s5" name="rating" value="5" required>
                    <label for="s5"><i class="fas fa-star"></i></label>
                    <input type="radio" id="s4" name="rating" value="4">
                    <label for="s4"><i class="fas fa-star"></i></label>
                    <input type="radio" id="s3" name="rating" value="3">
                    <label for="s3"><i class="fas fa-star"></i></label>
                    <input type="radio" id="s2" name="rating" value="2">
                    <label for="s2"><i class="fas fa-star"></i></label>
                    <input type="radio" id="s1" name="rating" value="1">
                    <label for="s1"><i class="fas fa-star"></i></label>
                </div>
            </div>
            <div class="form-group">
                <label>Ulasan <span style="color:red">*</span></label>
                <textarea name="ulasan" id="modal_ulasan" placeholder="Tulis ulasan Anda tentang buku ini..." required></textarea>
            </div>
            <div class="form-actions">
                <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-submit">
                    <i class="fas fa-paper-plane"></i> Kirim Ulasan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(bukuId, judul, penulis) {
        document.getElementById('modal_buku_id').value = bukuId;
        document.getElementById('modal_buku_nama').textContent = judul + ' — ' + penulis;
        document.getElementById('modal_ulasan').value = '';
        document.querySelectorAll('#ulasanModal input[name="rating"]').forEach(r => r.checked = false);
        document.getElementById('ulasanModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function closeModal() {
        document.getElementById('ulasanModal').classList.remove('active');
        document.body.style.overflow = '';
    }
    function validateForm() {
        if (!document.querySelector('#ulasanModal input[name="rating"]:checked')) {
            alert('Pilih rating bintang terlebih dahulu!'); return false;
        }
        if (!document.getElementById('modal_ulasan').value.trim()) {
            alert('Tulis ulasan terlebih dahulu!'); return false;
        }
        return true;
    }
    document.getElementById('ulasanModal').addEventListener('click', e => {
        if (e.target === document.getElementById('ulasanModal')) closeModal();
    });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(a => {
            a.style.transition = 'opacity 0.5s';
            a.style.opacity = '0';
            setTimeout(() => a.remove(), 500);
        });
    }, 5000);
</script>
</body>
</html>
