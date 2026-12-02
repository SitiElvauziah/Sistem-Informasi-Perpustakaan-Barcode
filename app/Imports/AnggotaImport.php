<?php

namespace App\Imports;

use App\Models\Siswa;
use App\Models\Kelas;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AnggotaImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {

            // Lewati baris yang kosong
            if (
                empty($row['nisn']) &&
                empty($row['nama']) &&
                empty($row['nama_kelas'])
            ) {
                continue;
            }

            $data = [
                'nisn' => trim((string) $row['nisn']),
                'nama' => trim((string) $row['nama']),
                'nama_kelas' => trim((string) $row['nama_kelas']),
            ];

            // Validasi data anggota
            $validator = Validator::make($data, [
                'nisn' => 'required|string|max:20|unique:siswa,nisn',
                'nama' => 'required|string|max:255',
                'nama_kelas' => 'required|string',
            ]);

            if ($validator->fails()) {
                throw ValidationException::withMessages([
                    'file' => 'Data pada baris Excel ' . ($index + 2) .
                        ': ' . implode(', ', $validator->errors()->all()),
                ]);
            }

            // Cari kelas berdasarkan nama kelas
            $kelas = Kelas::where(
                'nama_kelas',
                $data['nama_kelas']
            )->first();

            if (!$kelas) {
                throw ValidationException::withMessages([
                    'file' => 'Kelas "' . $data['nama_kelas'] .
                        '" pada baris Excel ' . ($index + 2) .
                        ' tidak ditemukan.',
                ]);
            }

            // Membuat barcode otomatis yang belum digunakan
            $nomor = Siswa::count() + 1;

            do {
                $barcode = 'AGT' . str_pad(
                    $nomor,
                    5,
                    '0',
                    STR_PAD_LEFT
                );

                $nomor++;
            } while (Siswa::where('barcode', $barcode)->exists());

            // Simpan anggota
            Siswa::create([
                'nisn' => $data['nisn'],
                'nama' => $data['nama'],
                'kelas_id' => $kelas->id,
                'barcode' => $barcode,
                'status_anggota' => 'aktif',
            ]);
        }
    }
}
