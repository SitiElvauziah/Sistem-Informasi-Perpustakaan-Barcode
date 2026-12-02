<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;
use App\Helpers\LogHelper;

class KelasController extends Controller
{
    // Menampilkan daftar kelas
    public function index()
    {
        $daftarKelas = Kelas::orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return view('kelas.index', compact('daftarKelas'));
    }

    // Menampilkan halaman tambah kelas
    public function create()
    {
        return view('kelas.create');
    }

    // Menyimpan data kelas
    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:5|unique:kelas,nama_kelas',
            'tingkat' => 'required|integer|in:7,8,9',
        ]);

        Kelas::create($request->only('nama_kelas', 'tingkat'));

        LogHelper::record('Menambahkan data kelas: ' . $request->nama_kelas);

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil ditambahkan!');
    }

    // Menampilkan halaman edit kelas
    public function edit(Kelas $kelas)
    {
        return view('kelas.edit', compact('kelas'));
    }

    // Memperbarui data kelas
    public function update(Request $request, Kelas $kelas)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:5|unique:kelas,nama_kelas,' . $kelas->id,
            'tingkat' => 'required|integer|in:7,8,9',
        ]);

        $kelas->update($request->only('nama_kelas', 'tingkat'));

        LogHelper::record('Memperbarui data kelas: ' . $kelas->nama_kelas);

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil diperbarui!');
    }

    // Menghapus data kelas
    public function destroy(Kelas $kelas)
    {
        if ($kelas->siswa()->exists()) {
            return back()->with('error', 'Kelas tidak bisa dihapus karena masih digunakan siswa!');
        }

        $kelas->delete();

        LogHelper::record('Menghapus data kelas: ' . $kelas->nama_kelas);

        return redirect()->route('kelas.index')
            ->with('success', 'Data kelas berhasil dihapus!');
    }
}
