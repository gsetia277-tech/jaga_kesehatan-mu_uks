@extends('layouts.app')

@section('title', 'Kunjungan UKS')

@section('description', 'Catat keluhan siswa dan pemberian obat dalam satu tempat.')

@section('action')
    <a href="{{ route('kunjungan.create') }}" class="button">Create kunjungan</a>
@endsection

@section('content')
    <div class="card">
        <div class="card-head">
            <strong>Daftar kunjungan</strong>
            <span class="muted">{{ $items->count() }} data tercatat</span>
        </div>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Tanggal</th>
                        <th scope="col">Siswa</th>
                        <th scope="col">Keluhan</th>
                        <th scope="col">Obat</th>
                        <th scope="col">Jumlah</th>
                        <th scope="col">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_kunjungan)->format('d/m/Y') }}</td>
                            <td class="primary wrap">{{ $item->siswa->nama }}<br>
                                <span class="muted">{{ $item->siswa->kelas }}</span>
                            </td>
                            <td class="wrap">{{ $item->keluhan }}</td>
                            <td class="wrap">{{ $item->obat->nama_obat }}</td>
                            <td>{{ $item->jumlah_obat }} {{ $item->obat->satuan }}</td>
                            <td>
                                <div class="actions">
                                    <a class="button secondary small" href="{{ route('kunjungan.edit', $item) }}" 
                                    aria-label="Ubah kunjungan nomor {{ $item->id }}">Edit</a>

                                    <form method="POST" action="{{ route('kunjungan.destroy', $item) }}" data-confirm="Hapus kunjungan ini? Jumlah obat akan dikembalikan ke stok.">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="danger small" aria-label="Hapus kunjungan nomor {{ $item->id }}">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                <strong>Belum ada data kunjungan</strong>
                                Gunakan tombol Tambah kunjungan untuk mencatat data pertama.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
@endsection
