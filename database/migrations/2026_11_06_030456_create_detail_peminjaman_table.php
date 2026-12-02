<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_peminjaman', function (Blueprint $table) {
            $table->id();

            $table->foreignId('peminjaman_id')
                ->constrained('peminjaman')
                ->cascadeOnDelete();

            $table->foreignId('eksemplar_buku_id')
                ->constrained('eksemplar_buku')
                ->restrictOnDelete();

            $table->foreignId('tahun_ajaran_id')
                ->nullable()
                ->constrained('tahun_ajaran')
                ->restrictOnDelete();

            $table->date('tanggal_jatuh_tempo');

            $table->date('tanggal_dikembalikan')->nullable();

            $table->enum('status', [
                'dipinjam',
                'dikembalikan',
                'hilang'
            ])->default('dipinjam');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_peminjaman');
    }
};
