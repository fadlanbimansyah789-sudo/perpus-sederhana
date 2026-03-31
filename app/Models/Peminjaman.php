<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjamen';

    protected $fillable = [
        'user_id',
        'buku_id',
        'petugas_id',
        'tanggal_pinjam',
        'tanggal_kembali_rencana',
        'tanggal_kembali_aktual',
        'status',
        'status_peminjaman',
        'status_pengembalian',
        'alasan_penolakan',
        'denda',
        'catatan'
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali_rencana' => 'date',
        'tanggal_kembali_aktual' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function hitungDenda()
    {
        if ($this->status === 'dikembalikan' && $this->tanggal_kembali_aktual) {
            $hariTerlambat = $this->tanggal_kembali_aktual->diffInDays($this->tanggal_kembali_rencana, false);
            if ($hariTerlambat < 0) {
                return abs($hariTerlambat) * 5000; // Denda 5000 per hari
            }
        }
        return 0;
    }

    public function updateStatus()
    {
        if ($this->status === 'dipinjam' && Carbon::now()->gt($this->tanggal_kembali_rencana)) {
            $this->status = 'terlambat';
            $this->save();
        }
    }
}
