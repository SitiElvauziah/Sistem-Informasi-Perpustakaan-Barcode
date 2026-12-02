<?php

namespace App\Http\Controllers;

use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use App\Helpers\LogHelper;

class TahunAjaranController extends Controller
{
    public function index()
    {
        $tahunAjaran = TahunAjaran::latest()->get();

        return view('tahun_ajaran.index', compact('tahunAjaran'));
    }

    public function create()
    {
        return view('tahun_ajaran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_tahun_ajaran' => 'required|string|max:20|unique:tahun_ajaran,nama_tahun_ajaran',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        // Menonaktifkan tahun ajaran lain jika yang baru dipilih aktif
        if ($request->status === 'aktif') {
            TahunAjaran::where('status', 'aktif')->update(['status' => 'nonaktif']);
        }

        TahunAjaran::create([
            'nama_tahun_ajaran' => $request->nama_tahun_ajaran,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'status' => $request->status,
        ]);

        LogHelper::record('Menambahkan data tahun ajaran: ' . $request->nama_tahun_ajaran);

        return redirect()->route('tahun-ajaran.index')
            ->with('success', 'Data tahun ajaran berhasil ditambahkan!');
    }

    public function edit(TahunAjaran $tahun_ajaran)
    {
        return view('tahun_ajaran.edit', compact('tahun_ajaran'));
    }

    public function update(Request $request, TahunAjaran $tahun_ajaran)
    {
        $request->validate([
            'nama_tahun_ajaran' => 'required|string|max:20|unique:tahun_ajaran,nama_tahun_ajaran,' . $tahun_ajaran->id,
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        // Menonaktifkan tahun ajaran lain jika yang diedit dipilih aktif
        if ($request->status === 'aktif') {
            TahunAjaran::where('id', '!=', $tahun_ajaran->id)
                ->where('status', 'aktif')
                ->update(['status' => 'nonaktif']);
        }

        $tahun_ajaran->update([
            'nama_tahun_ajaran' => $request->nama_tahun_ajaran,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'status' => $request->status,
        ]);

        LogHelper::record('Memperbarui data tahun ajaran: ' . $tahun_ajaran->nama_tahun_ajaran);

        return redirect()->route('tahun-ajaran.index')
            ->with('success', 'Data tahun ajaran berhasil diperbarui!');
    }

    public function destroy(TahunAjaran $tahun_ajaran)
    {
        if ($tahun_ajaran->status == 'aktif') {
            return redirect()->route('tahun-ajaran.index')
                ->with('error', 'Tahun ajaran yang sedang aktif tidak dapat dihapus!');
        }

        $tahun_ajaran->delete();

        LogHelper::record('Menghapus data tahun ajaran: ' . $tahun_ajaran->nama_tahun_ajaran);

        return redirect()->route('tahun-ajaran.index')
            ->with('success', 'Data tahun ajaran berhasil dihapus!');
    }
}
