<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'isbn',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'kategori_id',
        'stok',
        'deskripsi',
        'cover_image'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function peminjamen()
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function ulasans()
    {
        return $this->hasMany(Ulasan::class);
    }

    public function averageRating()
    {
        return $this->ulasans()->avg('rating') ?? 0;
    }
}
