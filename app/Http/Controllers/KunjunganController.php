<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Siswa;
use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KunjunganController extends Controller
{
    public function index()
    {
        $items = Kunjungan::with(['siswa', 'obat'])->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id')->get();
        return view('kunjungan.index', compact('items'));
    }

    public function create()
    {
        return view('kunjungan.create', [
            'kunjungan' => new Kunjungan,
            'siswas' => Siswa::orderBy('nama')->get(),
            'obats' => Obat::orderBy('nama_obat')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        DB::transaction(function () use ($data) {
            $obat = Obat::lockForUpdate()->findOrFail($data['obat_id']);
            $this->checkStock($obat, $data['jumlah_obat']);
            $obat->decrement('jumlah_stok', $data['jumlah_obat']);
            Kunjungan::create($data);
        });
        return redirect()->route('kunjungan.index')->with('success', 'Kunjungan dicatat dan stok obat diperbarui.');
    }

    public function edit(Kunjungan $kunjungan)
    {
        return view('kunjungan.edit', [
            'kunjungan' => $kunjungan,
            'siswas' => Siswa::orderBy('nama')->get(),
            'obats' => Obat::orderBy('nama_obat')->get(),
        ]);
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        $data = $this->validatedData($request);
        DB::transaction(function () use ($data, $kunjungan) {
            $record = Kunjungan::lockForUpdate()->findOrFail($kunjungan->id);
            // Urutan kunci tetap saat mengganti obat.
            $obats = Obat::whereIn('id', [$record->obat_id, $data['obat_id']])
                ->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $oldObat = $obats[$record->obat_id];
            $oldObat->increment('jumlah_stok', $record->jumlah_obat);
            $newObat = $obats[$data['obat_id']];
            $this->checkStock($newObat, $data['jumlah_obat']);
            $newObat->decrement('jumlah_stok', $data['jumlah_obat']);
            $record->update($data);
        });
        return redirect()->route('kunjungan.index')->with('success', 'Kunjungan dan stok obat berhasil diperbarui.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        DB::transaction(function () use ($kunjungan) {
            $record = Kunjungan::lockForUpdate()->findOrFail($kunjungan->id);
            $obat = Obat::lockForUpdate()->findOrFail($record->obat_id);
            $obat->increment('jumlah_stok', $record->jumlah_obat);
            $record->delete();
        });
        return redirect()->route('kunjungan.index')->with('success', 'Kunjungan dihapus dan jumlah obat dikembalikan ke stok.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'siswa_id' => 'required|integer|exists:siswa,id',
            'obat_id' => 'required|integer|exists:obat,id',
            'tanggal_kunjungan' => 'required|date_format:Y-m-d',
            'keluhan' => 'required|string|max:5000',
            'jumlah_obat' => 'required|integer|min:1|max:1000000',
        ]);
    }

    private function checkStock(Obat $obat, int $jumlah): void
    {
        if ($jumlah > $obat->jumlah_stok) {
            throw ValidationException::withMessages([
                'jumlah_obat' => "Stok {$obat->nama_obat} tidak cukup. Stok tersedia: {$obat->jumlah_stok} {$obat->satuan}.",
            ]);
        }
    }
}
