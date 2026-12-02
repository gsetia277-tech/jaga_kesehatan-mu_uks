<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class SiswaController extends Controller
{
    public function index()
    {
        $items = Siswa::orderByDesc('id')->get();
        return view('siswa.index', compact('items'));
    }

    public function create()
    {
        $siswa = new Siswa;
        return view('siswa.create', compact('siswa'));
    }

    public function store(Request $request)
    {
        Siswa::create($this->validatedData($request));
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $siswa->update($this->validatedData($request));
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        if ($siswa->kunjungans()->exists()) {
            return back()->with('error', 'Data siswa tidak dapat dihapus karena digunakan dalam riwayat kunjungan.');
        }
        try {
            $siswa->delete();
        } catch (QueryException $e) {
            if (($e->errorInfo[1] ?? null) !== 1451) {
                throw $e;
            }
            return back()->with('error', 'Data siswa masih digunakan dalam riwayat kunjungan.');
        }
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp' => ['required', 'string', 'max:25', 'regex:/\A[0-9]{6,25}\z/'],
        ], [
            'no_hp.regex' => 'Nomor HP harus berisi 6 sampai 25 angka tanpa huruf atau simbol.',
        ]);
    }
}
