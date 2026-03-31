<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('peminjamen', function (Blueprint $table) {
            $table->enum('status_peminjaman', ['pending', 'disetujui', 'ditolak'])->default('pending')->after('status');
            $table->enum('status_pengembalian', ['belum', 'pending', 'disetujui'])->default('belum')->after('status_peminjaman');
            $table->text('alasan_penolakan')->nullable()->after('status_pengembalian');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjamen', function (Blueprint $table) {
            $table->dropColumn(['status_peminjaman', 'status_pengembalian', 'alasan_penolakan']);
        });
    }
};
