<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function index()
    {
        $ulasans = Ulasan::with(['user', 'buku'])->latest()->get();
        return view('admin.ulasan', compact('ulasans'));
    }

    public function destroy(Ulasan $ulasan)
    {
        $ulasan->delete();
        return redirect()->back()->with('success', 'Ulasan berhasil dihapus');
    }
}
