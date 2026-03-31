<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function admin()
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalPetugas = User::where('role', 'petugas')->count();
        $totalBuku = Buku::count();
        $totalPeminjaman = Peminjaman::whereIn('status', ['dipinjam', 'terlambat'])->count();
        $perluPerhatian = Peminjaman::where('status', 'terlambat')->count();

        $recentActivities = Peminjaman::with(['user', 'buku'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.admin', compact(
            'totalUsers',
            'totalPetugas',
            'totalBuku',
            'totalPeminjaman',
            'perluPerhatian',
            'recentActivities'
        ));
    }

    public function petugas()
    {
        $peminjamanHariIni = Peminjaman::whereDate('tanggal_pinjam', Carbon::today())->count();
        $pengembalianHariIni = Peminjaman::whereDate('tanggal_kembali_aktual', Carbon::today())->count();
        $bukuTersedia = Buku::where('stok', '>', 0)->count();
        $userAktif = User::where('role', 'user')->count();

        $recentActivities = Peminjaman::with(['user', 'buku'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.petugas', compact(
            'peminjamanHariIni',
            'pengembalianHariIni',
            'bukuTersedia',
            'userAktif',
            'recentActivities'
        ));
    }

    public function user()
    {
        $user = auth()->user();
        $peminjamanAktif = Peminjaman::where('user_id', $user->id)
            ->whereIn('status', ['dipinjam', 'terlambat'])
            ->with('buku')
            ->get();

        $riwayatPeminjaman = Peminjaman::where('user_id', $user->id)
            ->where('status', 'dikembalikan')
            ->with('buku')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.user', compact('peminjamanAktif', 'riwayatPeminjaman'));
    }
}
