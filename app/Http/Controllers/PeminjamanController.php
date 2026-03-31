<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index()
    {
        // Ambil semua peminjaman termasuk yang pending approval
        $peminjamen = Peminjaman::with(['user', 'buku', 'petugas'])
            ->whereIn('status', ['pending', 'dipinjam', 'terlambat'])
            ->latest()
            ->get();
        
        // Update status otomatis
        foreach ($peminjamen as $peminjaman) {
            if ($peminjaman->status !== 'pending') {
                $peminjaman->updateStatus();
            }
        }

        $bukus = Buku::where('stok', '>', 0)->get();
        $users = User::where('role', 'user')->get();

        return view('admin.peminjaman', compact('peminjamen', 'bukus', 'users'));
    }

    public function approvePeminjaman($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status_peminjaman !== 'pending') {
            return redirect()->back()->with('error', 'Peminjaman sudah diproses');
        }

        $buku = $peminjaman->buku;

        // Cek stok
        if ($buku->stok <= 0) {
            return redirect()->back()->with('error', 'Stok buku tidak tersedia');
        }

        // Approve peminjaman
        $peminjaman->status_peminjaman = 'disetujui';
        $peminjaman->status = 'dipinjam';
        $peminjaman->petugas_id = auth()->id();
        $peminjaman->save();

        // Kurangi stok
        $buku->decrement('stok');

        return redirect()->back()->with('success', 'Peminjaman berhasil disetujui');
    }

    public function rejectPeminjaman(Request $request, $id)
    {
        $validated = $request->validate([
            'alasan_penolakan' => 'required|string'
        ]);

        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status_peminjaman !== 'pending') {
            return redirect()->back()->with('error', 'Peminjaman sudah diproses');
        }

        // Tolak peminjaman
        $peminjaman->status_peminjaman = 'ditolak';
        $peminjaman->status = 'ditolak';
        $peminjaman->alasan_penolakan = $validated['alasan_penolakan'];
        $peminjaman->save();

        return redirect()->back()->with('success', 'Peminjaman ditolak');
    }

    public function approvePengembalian($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        if ($peminjaman->status_pengembalian !== 'pending') {
            return redirect()->back()->with('error', 'Pengembalian sudah diproses');
        }

        // Approve pengembalian
        $peminjaman->tanggal_kembali_aktual = Carbon::now();
        $peminjaman->status = 'dikembalikan';
        $peminjaman->status_pengembalian = 'disetujui';
        $peminjaman->denda = $peminjaman->hitungDenda();
        $peminjaman->save();

        // Tambah stok buku
        $peminjaman->buku->increment('stok');

        return redirect()->back()->with('success', 'Pengembalian berhasil disetujui');
    }

    public function pengembalian()
    {
        $peminjamen = Peminjaman::with(['user', 'buku', 'petugas'])
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->latest()
            ->get();
        
        // Update status otomatis
        foreach ($peminjamen as $peminjaman) {
            $peminjaman->updateStatus();
        }

        return view('admin.pengembalian', compact('peminjamen'));
    }

    public function riwayat()
    {
        $peminjamen = Peminjaman::with(['user', 'buku', 'petugas'])
            ->where('status', 'dikembalikan')
            ->latest()
            ->get();

        return view('admin.riwayat', compact('peminjamen'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'buku_id' => 'required|exists:bukus,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali_rencana' => 'required|date|after:tanggal_pinjam',
            'catatan' => 'nullable|string'
        ]);

        $buku = Buku::findOrFail($validated['buku_id']);

        if ($buku->stok <= 0) {
            return redirect()->back()->with('error', 'Stok buku tidak tersedia');
        }

        // Cek apakah user sudah meminjam buku yang sama dan belum dikembalikan
        $existingPinjam = Peminjaman::where('user_id', $validated['user_id'])
            ->where('buku_id', $validated['buku_id'])
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->exists();

        if ($existingPinjam) {
            return redirect()->back()->with('error', 'User masih meminjam buku ini');
        }

        $validated['petugas_id'] = auth()->id();
        $validated['status'] = 'dipinjam';

        Peminjaman::create($validated);

        // Kurangi stok buku
        $buku->decrement('stok');

        return redirect()->back()->with('success', 'Peminjaman berhasil ditambahkan');
    }

    public function kembalikan(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'dikembalikan') {
            return redirect()->back()->with('error', 'Buku sudah dikembalikan');
        }

        $peminjaman->tanggal_kembali_aktual = Carbon::now();
        $peminjaman->status = 'dikembalikan';
        $peminjaman->denda = $peminjaman->hitungDenda();
        $peminjaman->save();

        // Tambah stok buku
        $peminjaman->buku->increment('stok');

        return redirect()->back()->with('success', 'Buku berhasil dikembalikan');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'dipinjam' || $peminjaman->status === 'terlambat') {
            // Kembalikan stok jika peminjaman dihapus
            $peminjaman->buku->increment('stok');
        }

        $peminjaman->delete();

        return redirect()->back()->with('success', 'Data peminjaman berhasil dihapus');
    }

    public function laporan()
    {
        $totalBuku = Buku::count();
        $totalUser = User::where('role', 'user')->count();
        $totalPeminjaman = Peminjaman::count();
        $peminjamanAktif = Peminjaman::whereIn('status', ['dipinjam', 'terlambat'])->count();
        $totalDikembalikan = Peminjaman::where('status', 'dikembalikan')->count();
        
        $peminjamenTerbaru = Peminjaman::with(['user', 'buku', 'petugas'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.laporan', compact(
            'totalBuku',
            'totalUser',
            'totalPeminjaman',
            'peminjamanAktif',
            'totalDikembalikan',
            'peminjamenTerbaru'
        ));
    }
}
