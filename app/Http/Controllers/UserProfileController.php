<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserProfileController extends Controller
{
    public function profil()
    {
        return view('user.profil');
    }

    public function katalog()
    {
        $bukus = \App\Models\Buku::with('kategori')->get();
        $kategoris = \App\Models\Kategori::where('is_active', true)->get();
        
        return view('user.katalog', compact('bukus', 'kategoris'));
    }

    public function pinjamBuku(Request $request)
    {
        $validated = $request->validate([
            'buku_id' => 'required|exists:bukus,id'
        ]);

        $buku = \App\Models\Buku::findOrFail($validated['buku_id']);

        // Cek stok buku
        if ($buku->stok <= 0) {
            return redirect()->back()->with('error', 'Stok buku tidak tersedia');
        }

        // Cek apakah user sudah meminjam buku yang sama dan belum dikembalikan
        $existingPinjam = \App\Models\Peminjaman::where('user_id', auth()->id())
            ->where('buku_id', $validated['buku_id'])
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->exists();

        if ($existingPinjam) {
            return redirect()->back()->with('error', 'Anda masih meminjam buku ini');
        }

        // Cek apakah ada pengajuan pending untuk buku yang sama
        $pendingPinjam = \App\Models\Peminjaman::where('user_id', auth()->id())
            ->where('buku_id', $validated['buku_id'])
            ->where('status_peminjaman', 'pending')
            ->exists();

        if ($pendingPinjam) {
            return redirect()->back()->with('error', 'Anda sudah mengajukan peminjaman buku ini, menunggu persetujuan');
        }

        // Buat pengajuan peminjaman baru (status pending)
        \App\Models\Peminjaman::create([
            'user_id' => auth()->id(),
            'buku_id' => $validated['buku_id'],
            'petugas_id' => null, // Akan diisi saat disetujui
            'tanggal_pinjam' => now(),
            'tanggal_kembali_rencana' => now()->addDays(7),
            'status' => 'pending',
            'status_peminjaman' => 'pending',
            'status_pengembalian' => 'belum'
        ]);

        return redirect()->back()->with('success', 'Pengajuan peminjaman berhasil dikirim! Menunggu persetujuan admin/petugas.');
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'alamat' => 'nullable|string|max:500',
            'password' => 'nullable|min:6|confirmed'
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->alamat = $validated['alamat'] ?? $user->alamat;

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui');
    }

    public function pengajuan()
    {
        $peminjamen = Auth::user()->peminjamen()
            ->with(['buku', 'petugas'])
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->latest()
            ->get();

        return view('user.pengajuan', compact('peminjamen'));
    }

    public function ajukanPengembalian($id)
    {
        $peminjaman = \App\Models\Peminjaman::where('id', $id)
            ->where('user_id', auth()->id())
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->firstOrFail();

        if ($peminjaman->status_pengembalian === 'pending') {
            return redirect()->back()->with('error', 'Pengajuan pengembalian sudah dikirim, menunggu persetujuan');
        }

        $peminjaman->status_pengembalian = 'pending';
        $peminjaman->save();

        return redirect()->back()->with('success', 'Pengajuan pengembalian berhasil dikirim! Menunggu persetujuan admin/petugas.');
    }

    public function riwayat()
    {
        // Semua peminjaman user (aktif + dikembalikan), urutkan terbaru
        $peminjamen = Auth::user()->peminjamen()
            ->with(['buku', 'petugas'])
            ->whereIn('status', ['dipinjam', 'terlambat', 'dikembalikan'])
            ->latest()
            ->get();

        // ID buku yang sudah diulas
        $sudahDiulas = \App\Models\Ulasan::where('user_id', Auth::id())
            ->pluck('buku_id')
            ->toArray();

        return view('user.riwayat', compact('peminjamen', 'sudahDiulas'));
    }

    public function notifikasi()
    {
        $peminjamen = Auth::user()->peminjamen()
            ->with(['buku'])
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->latest()
            ->get();

        return view('user.notifikasi', compact('peminjamen'));
    }

    public function pengaturan()
    {
        return view('user.pengaturan');
    }

    public function updatePengaturan(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'password' => 'required|min:6|confirmed'
        ]);

        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()->back()->with('success', 'Password berhasil diubah');
    }

    public function ulasan()
    {
        $ulasans = \App\Models\Ulasan::with('buku')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        // Tampilkan semua buku yang tersedia untuk diulas
        $bukuDipinjam = \App\Models\Buku::orderBy('judul')->get();

        return view('user.ulasan', compact('ulasans', 'bukuDipinjam'));
    }

    public function storeUlasan(Request $request)
    {
        $validated = $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'rating'  => 'required|integer|min:1|max:5',
            'ulasan'  => 'required|string|max:1000',
        ]);

        // Cek apakah sudah pernah mengulas buku ini
        $sudahUlas = \App\Models\Ulasan::where('user_id', Auth::id())
            ->where('buku_id', $validated['buku_id'])
            ->exists();

        if ($sudahUlas) {
            return redirect()->back()->with('error', 'Anda sudah memberikan ulasan untuk buku ini');
        }

        \App\Models\Ulasan::create([
            'user_id' => Auth::id(),
            'buku_id' => $validated['buku_id'],
            'rating'  => $validated['rating'],
            'ulasan'  => $validated['ulasan'],
        ]);

        return redirect()->back()->with('success', 'Ulasan berhasil dikirim!');
    }

    public function updateUlasan(Request $request, $id)
    {
        $ulasan = \App\Models\Ulasan::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'ulasan' => 'required|string|max:1000',
        ]);

        $ulasan->update($validated);

        return redirect()->back()->with('success', 'Ulasan berhasil diperbarui!');
    }

    public function destroyUlasan($id)
    {
        $ulasan = \App\Models\Ulasan::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $ulasan->delete();

        return redirect()->back()->with('success', 'Ulasan berhasil dihapus!');
    }
}
