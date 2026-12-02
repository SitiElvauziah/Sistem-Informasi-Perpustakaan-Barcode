<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $fillable = [
        'nisn',
        'nama',
        'kelas_id',
        'barcode',
        'status_anggota',
    ];

    public function kelasData(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
}
