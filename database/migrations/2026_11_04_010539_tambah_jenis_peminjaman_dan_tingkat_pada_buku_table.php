<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('buku', 'jenis_peminjaman')) {
            Schema::table('buku', function (Blueprint $table) {
                $table->enum('jenis_peminjaman', ['paket', 'umum'])
                    ->default('umum')
                    ->after('kategori');
            });
        }

        if (!Schema::hasColumn('buku', 'tingkat')) {
            Schema::table('buku', function (Blueprint $table) {
                $table->unsignedTinyInteger('tingkat')
                    ->nullable()
                    ->after('jenis_peminjaman');
            });
        }
    }

    public function down(): void
    {
        // Kolom tidak dihapus karena mungkin sudah digunakan
        // oleh data yang tersimpan sebelumnya.
    }
};
