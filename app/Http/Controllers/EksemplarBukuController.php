<?php

namespace App\Http\Controllers;

use App\Models\EksemplarBuku;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Picqer\Barcode\BarcodeGeneratorSVG;
use App\Helpers\LogHelper;

class EksemplarBukuController extends Controller
{
    public function index()
    {
        $eksemplar = EksemplarBuku::with('buku')
            ->latest()
            ->get();

        return view('eksemplar.index', compact('eksemplar'));
    }

    public function create()
    {
        $buku = Buku::orderBy('judul_buku')->get();

        return view('eksemplar.create', compact('buku'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:buku,id',
            'jumlah' => 'required|integer|min:1|max:500',
        ]);

        DB::transaction(function () use ($request) {

            for ($i = 0; $i < $request->jumlah; $i++) {

                do {
                    $barcode = 'EXP-' . strtoupper(Str::random(10));
                } while (EksemplarBuku::where('barcode', $barcode)->exists());

                EksemplarBuku::create([
                    'buku_id' => $request->buku_id,
                    'barcode' => $barcode,
                    'status' => 'tersedia',
                ]);
            }
        });

        LogHelper::record('Menambahkan data eksemplar buku: ' . $request->jumlah . ' eksemplar untuk buku ID ' . $request->buku_id);

        return redirect()->route('eksemplar.index')
            ->with('success', 'Data eksemplar berhasil ditambahkan!');
    }

    public function edit(EksemplarBuku $eksemplar)
    {
        $buku = Buku::orderBy('judul_buku')->get();

        return view('eksemplar.edit', compact('eksemplar', 'buku'));
    }

    public function update(Request $request, EksemplarBuku $eksemplar)
    {
        $request->validate([
            'buku_id' => 'required|exists:buku,id',
            'barcode' => 'required|string|unique:eksemplar_buku,barcode,' . $eksemplar->id,
            'status' => 'required|in:tersedia,rusak,hilang',
        ]);

        $eksemplar->update([
            'buku_id' => $request->buku_id,
            'barcode' => $request->barcode,
            'status' => $request->status,
        ]);

        LogHelper::record('Memperbarui data eksemplar buku: ID ' . $eksemplar->id . ', Barcode ' . $request->barcode);

        return redirect()->route('eksemplar.index')
            ->with('success', 'Data eksemplar buku berhasil diperbarui!');
    }

    public function destroy(EksemplarBuku $eksemplar)
    {
        if ($eksemplar->status == 'dipinjam') {
            return redirect()->route('eksemplar.index')
                ->with('error', 'Eksemplar tidak dapat dihapus karena sedang dipinjam!');
        }

        $eksemplar->delete();

        LogHelper::record('Menghapus data eksemplar buku: ID ' . $eksemplar->id . ', Barcode ' . $eksemplar->barcode);

        return redirect()->route('eksemplar.index')
            ->with('success', 'Data eksemplar buku berhasil dihapus!');
    }

    public function cetak()
    {
        $eksemplar = EksemplarBuku::with('buku')
            ->latest()
            ->get();

        $generator = new BarcodeGeneratorSVG();

        foreach ($eksemplar as $item) {
            $item->barcode_svg = $generator->getBarcode(
                $item->barcode,
                $generator::TYPE_CODE_128,
                2,
                50
            );
        }

        return view('eksemplar.cetak', compact('eksemplar'));
    }
}
