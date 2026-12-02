<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BukuTemplateExport implements FromArray, WithHeadings
{
    public function array(): array
    {
        return [];
    }

    public function headings(): array
    {
        return [
            'judul_buku',
            'penulis',
            'penerbit',
            'tahun_terbit',
            'kategori',
            'jenis_peminjaman',
            'tingkat',
            'jumlah',
        ];
    }
}