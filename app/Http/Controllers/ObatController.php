<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class ObatController extends Controller
{
    public function index()
    {
        $items = Obat::orderByDesc('id')->get();
        return view('obat.index', compact('items'));
    }

    public function create()
    {
        $obat = new Obat;
        return view('obat.create', compact('obat'));
    }

    public function store(Request $request)
    {
        Obat::create($this->validatedData($request));
        return redirect()->route('obat.index')->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function edit(Obat $obat)
    {
        return view('obat.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $obat->update($this->validatedData($request));
        return redirect()->route('obat.index')->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Obat $obat)
    {
        if ($obat->kunjungans()->exists()) {
            return back()->with('error', 'Data obat tidak dapat dihapus karena digunakan dalam riwayat kunjungan.');
        }
        try {
            $obat->delete();
        } catch (QueryException $e) {
            if (($e->errorInfo[1] ?? null) !== 1451) {
                throw $e;
            }
            return back()->with('error', 'Data obat masih digunakan dalam riwayat kunjungan.');
        }
        return redirect()->route('obat.index')->with('success', 'Data obat berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nama_obat' => 'required|string|max:255',
            'kategori' => 'required|string|max:255',
            'jumlah_stok' => 'required|integer|min:0|max:1000000',
            'satuan' => 'required|string|max:30',
            'tanggal_kadaluarsa' => 'required|date_format:Y-m-d',
        ]);
    }
}
