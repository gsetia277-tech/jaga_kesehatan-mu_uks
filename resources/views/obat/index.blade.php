@extends('layouts.app')

@section('title', 'Data obat')

@section('description', 'Catat persediaan obat dan perlengkapan P3K sekolah.')

@section('action')
    <a href="{{ route('obat.create') }}" class="button">Create obat</a>
@endsection

@section('content')
    <div class="card">
        <div class="card-head">
            <strong>Daftar obat</strong>
            <span class="muted">{{ $items->count() }} data tercatat</span>
        </div>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Nama obat</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Stok tersedia</th>
                        <th scope="col">Kedaluwarsa</th>
                        <th scope="col">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td class="primary wrap">{{ $item->nama_obat }}</td>
                            <td class="wrap">{{ $item->kategori }}</td>
                            <td>
                                <span class="badge">{{ $item->jumlah_stok }} {{ $item->satuan }}</span>
                            </td>
                            <td @class(['expired-date' => \Carbon\Carbon::parse($item->tanggal_kadaluarsa)->lt(today())])>
                                Tanggal kedaluwarsa: {{ \Carbon\Carbon::parse($item->tanggal_kadaluarsa)->format('d/m/Y') }}
                            </td>
                            <td>
                                <div class="actions">
                                    <a class="button secondary small" href="{{ route('obat.edit', $item) }}" 
                                    aria-label="Ubah obat nomor {{ $item->id }}">Edit</a>

                                    <form method="POST" action="{{ route('obat.destroy', $item) }}" 
                                    data-confirm="Hapus data obat ini? Data yang digunakan dalam kunjungan tidak dapat dihapus.">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="danger small" aria-label="Hapus obat nomor {{ $item->id }}">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                <strong>Belum ada data obat</strong>
                                Gunakan tombol Tambah obat untuk mencatat data pertama.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
@endsection
