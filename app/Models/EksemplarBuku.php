<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EksemplarBuku extends Model
{
    protected $table = 'eksemplar_buku';

    protected $fillable = [
        'buku_id',
        'barcode',
        'status',
    ];

    public function buku()
    {
        return $this->belongsTo(Buku::class, 'buku_id');
    }
}
