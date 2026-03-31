<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Ulasan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        // Seed Petugas
        User::create([
            'name' => 'Petugas',
            'email' => 'petugas@example.com',
            'password' => bcrypt('petugas123'),
            'role' => 'petugas',
        ]);

        User::create([
            'name' => 'Petugas 2',
            'email' => 'petugas2@example.com',
            'password' => bcrypt('petugas123'),
            'role' => 'petugas',
        ]);

        User::create([
            'name' => 'Ahmad Fauzi',
            'email' => 'ahmad.fauzi@example.com',
            'password' => bcrypt('petugas123'),
            'role' => 'petugas',
        ]);

        User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti.nur@example.com',
            'password' => bcrypt('petugas123'),
            'role' => 'petugas',
        ]);

        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@example.com',
            'password' => bcrypt('petugas123'),
            'role' => 'petugas',
        ]);

        // Seed Users
        $users = [];
        for ($i = 1; $i <= 10; $i++) {
            $users[] = User::create([
                'name' => 'User ' . $i,
                'email' => 'user' . $i . '@example.com',
                'password' => bcrypt('user123'),
                'role' => 'user',
            ]);
        }

        // Seed Kategoris
        $kategoris = [
            ['nama' => 'Fiction', 'deskripsi' => 'Buku fiksi dan cerita', 'is_active' => true],
            ['nama' => 'Technology', 'deskripsi' => 'Buku teknologi dan komputer', 'is_active' => true],
            ['nama' => 'Romance', 'deskripsi' => 'Buku roman dan cinta', 'is_active' => true],
            ['nama' => 'Science', 'deskripsi' => 'Buku sains dan penelitian', 'is_active' => true],
            ['nama' => 'History', 'deskripsi' => 'Buku sejarah', 'is_active' => true],
            ['nama' => 'Biography', 'deskripsi' => 'Buku biografi tokoh', 'is_active' => true],
        ];

        foreach ($kategoris as $kategori) {
            Kategori::create($kategori);
        }

        // Seed Bukus
        $bukus = [
            [
                'judul' => 'The Great Adventure',
                'isbn' => '978-1234567890',
                'penulis' => 'John Smith',
                'penerbit' => 'Publisher A',
                'tahun_terbit' => 2020,
                'kategori_id' => 1,
                'stok' => 15,
                'deskripsi' => 'Sebuah petualangan yang menakjubkan'
            ],
            [
                'judul' => 'Love in Paris',
                'isbn' => '978-0987654321',
                'penulis' => 'Emma Wilson',
                'penerbit' => 'Publisher B',
                'tahun_terbit' => 2021,
                'kategori_id' => 3,
                'stok' => 8,
                'deskripsi' => 'Kisah cinta di kota Paris'
            ],
            [
                'judul' => 'Digital Future',
                'isbn' => '978-1122334455',
                'penulis' => 'Michael Tech',
                'penerbit' => 'Tech Publisher',
                'tahun_terbit' => 2023,
                'kategori_id' => 2,
                'stok' => 12,
                'deskripsi' => 'Masa depan teknologi digital',
                'cover_image' => 'covers/tech.jpg'
            ],
            [
                'judul' => 'Science Wonders',
                'isbn' => '978-5566778899',
                'penulis' => 'Dr. Sarah Johnson',
                'penerbit' => 'Science Press',
                'tahun_terbit' => 2022,
                'kategori_id' => 4,
                'stok' => 10,
                'deskripsi' => 'Keajaiban sains modern'
            ],
            [
                'judul' => 'World War Stories',
                'isbn' => '978-9988776655',
                'penulis' => 'Robert History',
                'penerbit' => 'History Books',
                'tahun_terbit' => 2019,
                'kategori_id' => 5,
                'stok' => 5,
                'deskripsi' => 'Cerita perang dunia'
            ],
        ];

        foreach ($bukus as $buku) {
            Buku::create($buku);
        }

        // Seed Peminjaman
        Peminjaman::create([
            'user_id' => $users[0]->id,
            'buku_id' => 1,
            'petugas_id' => 2,
            'tanggal_pinjam' => Carbon::now()->subDays(5),
            'tanggal_kembali_rencana' => Carbon::now()->addDays(9),
            'status' => 'dipinjam'
        ]);

        Peminjaman::create([
            'user_id' => $users[1]->id,
            'buku_id' => 2,
            'petugas_id' => 2,
            'tanggal_pinjam' => Carbon::now()->subDays(10),
            'tanggal_kembali_rencana' => Carbon::now()->subDays(3),
            'status' => 'terlambat'
        ]);

        Peminjaman::create([
            'user_id' => $users[2]->id,
            'buku_id' => 3,
            'petugas_id' => 2,
            'tanggal_pinjam' => Carbon::now()->subDays(20),
            'tanggal_kembali_rencana' => Carbon::now()->subDays(6),
            'tanggal_kembali_aktual' => Carbon::now()->subDays(5),
            'status' => 'dikembalikan',
            'denda' => 5000
        ]);

        // Seed Ulasan
        Ulasan::create([
            'user_id' => $users[2]->id,
            'buku_id' => 3,
            'rating' => 5,
            'ulasan' => 'Buku yang sangat menarik dan seru!'
        ]);

        Ulasan::create([
            'user_id' => $users[3]->id,
            'buku_id' => 1,
            'rating' => 4,
            'ulasan' => 'Cerita yang bagus, sangat direkomendasikan'
        ]);

        Ulasan::create([
            'user_id' => $users[4]->id,
            'buku_id' => 2,
            'rating' => 5,
            'ulasan' => 'Cerita romantis yang mengharukan'
        ]);
    }
}
