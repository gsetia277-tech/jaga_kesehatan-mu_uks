@extends('layouts.app')

@section('title', 'Ubah obat')

@section('description', 'Lengkapi data berikut untuk menyimpan catatan obat.')

@section('content')
    <div class="card form-card">
        <p class="hint">Semua kolom wajib diisi.</p>
        <form method="POST" action="{{ route('obat.update', $obat) }}">
            @csrf

            @method('PUT')

            <div class="form-grid">
                <div class="field">
                    <label for="nama_obat">Nama obat / perlengkapan</label>
                    <input id="nama_obat" name="nama_obat" type="text" value="{{ old('nama_obat', $obat->nama_obat) }}" required maxlength="255">
                    @error('nama_obat')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="kategori">Kategori</label>
                    <input id="kategori" name="kategori" type="text" value="{{ old('kategori', $obat->kategori) }}" required maxlength="255">
                    @error('kategori')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="jumlah_stok">Jumlah stok tersedia</label>
                    <input id="jumlah_stok" name="jumlah_stok" type="number" value="{{ old('jumlah_stok', $obat->jumlah_stok) }}" required min="0" max="1000000" step="1">
                    @error('jumlah_stok')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="satuan">Satuan</label>
                    <input id="satuan" name="satuan" type="text" value="{{ old('satuan', $obat->satuan) }}" required maxlength="30" placeholder="Contoh: tablet, pcs, botol">
                    @error('satuan')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field">
                    <label for="tanggal_kadaluarsa">Tanggal kedaluwarsa</label>
                    <input id="tanggal_kadaluarsa" name="tanggal_kadaluarsa" type="date" value="{{ old('tanggal_kadaluarsa', $obat->tanggal_kadaluarsa) }}" required>
                    @error('tanggal_kadaluarsa')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <a class="button secondary" href="{{ route('obat.index') }}">Kembali</a>
                <button type="submit">Simpan obat</button>
            </div>
        </form>
    </div>
@endsection
