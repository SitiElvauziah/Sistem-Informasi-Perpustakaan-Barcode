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
        Schema::table('buku', function (Blueprint $table) {
            $table->unsignedTinyInteger('tingkat')
                ->nullable()
                ->after('kategori');

            $table->enum('jenis_peminjaman', ['paket', 'umum'])
                ->default('umum')
                ->after('tingkat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->dropColumn(['tingkat', 'jenis_peminjaman']);
        });
    }
};
