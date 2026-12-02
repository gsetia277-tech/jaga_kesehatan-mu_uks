
@extends('layouts.app')

@section('title', 'Data siswa')

@section('description', 'Kelola identitas dan kontak siswa yang berkunjung ke UKS.')

@section('action')
    <a href="{{ route('siswa.create') }}" class="button">Create siswa</a>
@endsection

@section('content')
    <div class="card">
        <div class="card-head">
            <strong>Daftar siswa</strong>
            <span class="muted">{{ $items->count() }} data tercatat</span>
        </div>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Nama siswa</th>
                        <th scope="col">Kelas / Jurusan</th>
                        <th scope="col">Jenis kelamin</th>
                        <th scope="col">Nomor HP</th>
                        <th scope="col">Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td class="primary wrap">{{ $item->nama }}</td>
                            <td>{{ $item->kelas }}<br>
                                <span class="muted">{{ $item->jurusan }}</span>
                            </td>
                            <td>{{ $item->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td>{{ $item->no_hp }}</td>
                            <td>
                                <div class="actions">
                                    <a class="button secondary small" href="{{ route('siswa.edit', $item) }}" 
                                    aria-label="Ubah siswa nomor {{ $item->id }}">Edit</a>

                                    <form method="POST" action="{{ route('siswa.destroy', $item) }}" 
                                    data-confirm="Hapus data siswa ini? Data yang digunakan dalam kunjungan tidak dapat dihapus.">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="danger small" aria-label="Hapus siswa nomor {{ $item->id }}">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                <strong>Belum ada data siswa</strong>
                                Gunakan tombol Tambah siswa untuk mencatat data pertama.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
