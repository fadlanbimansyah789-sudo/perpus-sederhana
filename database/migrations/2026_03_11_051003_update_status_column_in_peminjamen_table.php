<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update kolom status untuk menambahkan nilai baru
        DB::statement("ALTER TABLE peminjamen MODIFY COLUMN status ENUM('pending', 'dipinjam', 'terlambat', 'dikembalikan', 'ditolak') NOT NULL DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE peminjamen MODIFY COLUMN status ENUM('dipinjam', 'terlambat', 'dikembalikan') NOT NULL DEFAULT 'dipinjam'");
    }
};
