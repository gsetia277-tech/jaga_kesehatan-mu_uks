@extends('layouts.app')

@section('title', 'Tambah siswa')

@section('description', 'Lengkapi data berikut untuk menyimpan catatan siswa.')

@section('content')
    <div class="card form-card">
        <p class="hint">Semua kolom wajib diisi.</p>
        <form method="POST" action="{{ route('siswa.store') }}">
            @csrf

            <div class="form-grid">
                <div class="field">
                    <label for="nama">Nama lengkap</label>
                    <input id="nama" name="nama" type="text" value="{{ old('nama', $siswa->nama) }}" required maxlength="255">
                    @error('nama')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="kelas">Kelas</label>
                    <input id="kelas" name="kelas" type="text" value="{{ old('kelas', $siswa->kelas) }}" required maxlength="255" placeholder="Contoh: XI PPLG 1">
                    @error('kelas')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="jurusan">Jurusan</label>
                    <input id="jurusan" name="jurusan" type="text" value="{{ old('jurusan', $siswa->jurusan) }}" required maxlength="255">
                    @error('jurusan')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="jenis_kelamin">Jenis kelamin</label>
                    
                    <select id="jenis_kelamin" name="jenis_kelamin" required>

                        <option value="">Pilih jenis kelamin</option>

                        <option value="L" @selected(old('jenis_kelamin', $siswa->
                            jenis_kelamin) === 'L')>Laki-laki
                        </option>

                        <option value="P" @selected(old('jenis_kelamin', $siswa->
                            jenis_kelamin) === 'P')>Perempuan
                        </option>
                    </select>
                    @error('jenis_kelamin')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">

                    <label for="no_hp">Nomor HP siswa / orang tua</label>
                    <input id="no_hp" name="no_hp" type="tel" inputmode="numeric" pattern="[0-9]{6,25}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" title="Nomor HP harus berisi 6–25 angka."
                    value="{{ old('no_hp', $siswa->no_hp) }}" required minlength="6" maxlength="25">
                    @error('no_hp')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <a class="button secondary" href="{{ route('siswa.index') }}">kembali</a>
                <button type="submit">Simpan siswa</button>
            </div>
        </form>
    </div>
@endsection
