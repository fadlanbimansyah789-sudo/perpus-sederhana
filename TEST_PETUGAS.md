# Testing Kelola Petugas

## Fitur yang Sudah Diperbaiki

### 1. Button Tambah Petugas ✅
- Membuka modal form tambah petugas
- Validasi client-side (JavaScript):
  - Nama lengkap wajib diisi
  - Email wajib diisi dan format valid
  - Password minimal 8 karakter
- Validasi server-side (Laravel):
  - Email harus unique
  - Semua field required
- Menampilkan pesan sukses/error setelah submit

### 2. Button Edit Petugas ✅
- Membuka modal form edit dengan data petugas yang dipilih
- Pre-fill form dengan data existing
- Password opsional (kosongkan jika tidak ingin mengubah)
- Validasi client-side dan server-side
- Update data ke database
- Menampilkan pesan sukses/error

### 3. Button Hapus Petugas ✅
- Konfirmasi sebelum menghapus
- Menampilkan nama petugas yang akan dihapus
- Proteksi: tidak bisa menghapus akun sendiri
- Menghapus data dari database
- Menampilkan pesan sukses/error

### 4. Fitur Tambahan
- Search/pencarian petugas real-time
- Alert auto-hide setelah 5 detik
- Modal dapat ditutup dengan:
  - Klik tombol X
  - Klik tombol Batal
  - Klik di luar modal
  - Tekan tombol ESC
- Tampilan data dari database (bukan dummy)
- Responsive design

## Cara Testing

### Login sebagai Admin
```
Email: admin@example.com
Password: admin123
```

### Akses Halaman Kelola Petugas
```
URL: http://127.0.0.1:8000/admin/petugas
```

### Test Tambah Petugas
1. Klik button "Tambah Petugas"
2. Isi form:
   - Nama: Test Petugas Baru
   - Email: test@example.com
   - Password: test12345
3. Klik "Tambah Petugas"
4. Cek apakah data muncul di tabel

### Test Edit Petugas
1. Klik icon edit (pensil biru) pada salah satu petugas
2. Ubah nama atau email
3. Kosongkan password (tidak mengubah password)
4. Klik "Update Petugas"
5. Cek apakah data berubah di tabel

### Test Hapus Petugas
1. Klik icon hapus (tempat sampah merah) pada salah satu petugas
2. Konfirmasi penghapusan
3. Cek apakah data hilang dari tabel

### Test Search
1. Ketik nama petugas di search box
2. Tabel akan filter otomatis

## Data Petugas di Database

Setelah seeder dijalankan, ada 5 petugas:
1. Petugas (petugas@example.com)
2. Petugas 2 (petugas2@example.com)
3. Ahmad Fauzi (ahmad.fauzi@example.com)
4. Siti Nurhaliza (siti.nur@example.com)
5. Budi Santoso (budi.santoso@example.com)

Password semua petugas: `petugas123`

## Routes yang Digunakan

```
GET    /admin/petugas           -> Tampil halaman
POST   /admin/petugas           -> Tambah petugas
PUT    /admin/petugas/{user}    -> Update petugas
DELETE /admin/petugas/{user}    -> Hapus petugas
```

## Controller Methods

File: `app/Http/Controllers/UserController.php`

- `petugas()` - Menampilkan halaman dengan data petugas
- `store()` - Menyimpan petugas baru
- `update()` - Update data petugas
- `destroy()` - Hapus petugas

## View File

File: `resources/views/admin/petugas.blade.php`

Sudah include:
- Modal tambah petugas
- Modal edit petugas
- Form delete (hidden)
- JavaScript validasi
- Search functionality
- Alert messages
