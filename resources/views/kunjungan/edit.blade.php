@extends('layouts.app')

@section('title', 'Ubah kunjungan')

@section('description', 'Lengkapi data berikut untuk menyimpan catatan kunjungan.')

@section('content')
    <div class="card form-card">
        <p class="hint">Semua kolom wajib diisi.</p>
        <form method="POST" action="{{ route('kunjungan.update', $kunjungan) }}">
            @csrf

            @method('PUT')

            @if($siswas->isEmpty() || $obats->isEmpty())
                <div class="alert error">Tambahkan <a href="{{ route('siswa.create') }}">data siswa</a> dan <a href="{{ route('obat.create') }}">data obat</a> sebelum mencatat kunjungan.
                </div>
            @endif
            <div class="form-grid">
                <div class="field">
                    <label for="siswa_id">Siswa</label>
                    <select id="siswa_id" name="siswa_id" required>
                        <option value="">Pilih siswa</option>
                        @foreach($siswas as $siswa)
                            <option value="{{ $siswa->id }}" @selected((string) old('siswa_id', $kunjungan->siswa_id) === (string) $siswa->id)>{{ $siswa->nama }} ? {{ $siswa->kelas }}</option>
                        @endforeach
                    </select>
                    @error('siswa_id')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="tanggal_kunjungan">Tanggal kunjungan</label>
                    <input id="tanggal_kunjungan" name="tanggal_kunjungan" type="date" value="{{ old('tanggal_kunjungan', $kunjungan->tanggal_kunjungan ?? now()->format('Y-m-d')) }}" required>
                    @error('tanggal_kunjungan')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="obat_id">Obat / perlengkapan</label>
                    <select id="obat_id" name="obat_id" required>
                        <option value="">Pilih obat</option>
                        @foreach($obats as $obat)
                            <option value="{{ $obat->id }}" @selected((string) old('obat_id', $kunjungan->obat_id) === (string) $obat->id)>{{ $obat->nama_obat }} (stok {{ $obat->jumlah_stok }} {{ $obat->satuan }})</option>
                        @endforeach
                    </select>
                    @error('obat_id')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="jumlah_obat">Jumlah obat diberikan</label>
                    <input id="jumlah_obat" name="jumlah_obat" type="number" min="1" max="1000000" step="1" value="{{ old('jumlah_obat', $kunjungan->jumlah_obat) }}" required>
                    @error('jumlah_obat')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field full">
                    <label for="keluhan">Keluhan siswa</label>
                    <textarea id="keluhan" name="keluhan" maxlength="5000" required>{{ old('keluhan', $kunjungan->keluhan) }}</textarea>
                    @error('keluhan')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <p class="muted">Stok berkurang saat kunjungan disimpan. Saat mengubah kunjungan, jumlah sebelumnya dikembalikan dahulu sebelum jumlah baru dikurangi.</p>

            <div class="form-actions">
                <a class="button secondary" href="{{ route('kunjungan.index') }}">Kembali</a>
                <button type="submit" @disabled($siswas->isEmpty() || $obats->isEmpty())>Simpan kunjungan</button>
            </div>
        </form>
    </div>
@endsection
