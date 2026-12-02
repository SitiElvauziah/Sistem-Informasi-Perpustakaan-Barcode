<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DetailPeminjaman extends Model
{
    protected $table = 'detail_peminjaman';

    protected $fillable = [
        'peminjaman_id',
        'eksemplar_buku_id',
        'tahun_ajaran_id',
        'tanggal_jatuh_tempo',
        'tanggal_dikembalikan',
        'status',
    ];

    // Relasi ke peminjaman
    public function peminjaman(): BelongsTo
    {
        return $this->belongsTo(Peminjaman::class);
    }

    // Relasi ke eksemplar buku
    public function eksemplarBuku(): BelongsTo
    {
        return $this->belongsTo(EksemplarBuku::class);
    }

    // Relasi ke tahun ajaran
    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    // Relasi ke detail pengembalian
    public function detailPengembalian(): HasOne
    {
        return $this->hasOne(DetailPengembalian::class);
    }
}
