<?php

namespace App\Imports;

use App\Models\Buku;
use App\Models\EksemplarBuku;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Str;

class BukuImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {

            // Lewati baris Excel yang kosong
            if (
                empty($row['judul_buku']) &&
                empty($row['penulis']) &&
                empty($row['penerbit'])
            ) {
                continue;
            }

            $data = [
                'judul_buku' => trim((string) ($row['judul_buku'] ?? '')),
                'penulis' => trim((string) ($row['penulis'] ?? '')),
                'penerbit' => trim((string) ($row['penerbit'] ?? '')),
                'tahun_terbit' => $row['tahun_terbit'] ?? null,
                'kategori' => trim((string) ($row['kategori'] ?? '')),
                'jenis_peminjaman' => strtolower(trim((string) ($row['jenis_peminjaman'] ?? ''))),
                'tingkat' => $row['tingkat'] ?? null,
                'jumlah' => $row['jumlah'] ?? null,
            ];

            // Menyesuaikan variasi penulisan jenis buku dari Excel
            $data['jenis_peminjaman'] = match ($data['jenis_peminjaman']) {
                'paket', 'buku paket' => 'paket',
                'umum', 'buku umum' => 'umum',
                default => $data['jenis_peminjaman'],
            };

            // Tingkat kosong dijadikan null
            if (empty($data['tingkat'])) {
                $data['tingkat'] = null;
            }

            // Validasi data buku
            $validator = Validator::make($data, [
                'judul_buku' => 'required|string|max:255',
                'penulis' => 'required|string|max:255',
                'penerbit' => 'required|string|max:255',
                'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
                'kategori' => 'required|string|max:255',
                'jenis_peminjaman' => 'required|in:paket,umum',
                'tingkat' => 'nullable|in:7,8,9',
                'jumlah' => 'required|integer|min:1|max:500',
            ]);

            if ($validator->fails()) {
                throw ValidationException::withMessages([
                    'file' => 'Data pada baris Excel ' . ($index + 2) .
                        ': ' . implode(', ', $validator->errors()->all()),
                ]);
            }

            // Buku paket wajib memiliki tingkat
            if (
                $data['jenis_peminjaman'] === 'paket' &&
                empty($data['tingkat'])
            ) {
                throw ValidationException::withMessages([
                    'file' => 'Tingkat kelas wajib diisi untuk buku paket pada baris Excel ' .
                        ($index + 2) . '.',
                ]);
            }

            // Buku umum tidak menggunakan tingkat
            $tingkat = $data['jenis_peminjaman'] === 'paket'
                ? $data['tingkat']
                : null;

            // Tambahkan tingkat pada judul buku paket
            $judulBuku = $data['judul_buku'];

            if ($data['jenis_peminjaman'] === 'paket') {
                if (!str_ends_with($judulBuku, '-' . $tingkat)) {
                    $judulBuku .= '-' . $tingkat;
                }
            }

            // Membuat kode buku otomatis yang belum digunakan
            $nomor = Buku::count() + 1;

            do {
                $kodeBuku = 'BK' . str_pad(
                    $nomor,
                    5,
                    '0',
                    STR_PAD_LEFT
                );

                $nomor++;
            } while (Buku::where('kode_buku', $kodeBuku)->exists());

            // Simpan data buku
            $buku = Buku::create([
                'kode_buku' => $kodeBuku,
                'judul_buku' => $judulBuku,
                'penulis' => $data['penulis'],
                'penerbit' => $data['penerbit'],
                'tahun_terbit' => $data['tahun_terbit'],
                'kategori' => $data['kategori'],
                'jenis_peminjaman' => $data['jenis_peminjaman'],
                'tingkat' => $tingkat,
            ]);

            // Membuat eksemplar dan barcode otomatis
            for ($i = 0; $i < $data['jumlah']; $i++) {

                do {
                    $barcode = 'EXP-' . strtoupper(Str::random(10));
                } while (
                    EksemplarBuku::where('barcode', $barcode)->exists()
                );

                EksemplarBuku::create([
                    'buku_id' => $buku->id,
                    'barcode' => $barcode,
                    'status' => 'tersedia',
                ]);
            }
        }
    }
}
