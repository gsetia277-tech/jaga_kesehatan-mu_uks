<?php

namespace Database\Seeders;

use App\Models\Siswa;
use App\Models\Obat;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['nama_siswa_1', 'XI PPLG 1', 'L', '081200000001'],
            ['nama_siswa_2', 'XI PPLG 2', 'L', '081200000002'],
            ['nama_siswa_3', 'XI PPLG 1', 'P', '081200000003'],
        ] 
        
        as [$nama, $kelas, $jenisKelamin, $noHp]) {
            Siswa::firstOrCreate(
                ['nama' => $nama, 'kelas' => $kelas], 
                ['jurusan' => 'PPLG', 'jenis_kelamin' => $jenisKelamin, 'no_hp' => $noHp]
            );
        }
        foreach ([
            ['Paracetamol', 'Obat Demam', 50, 'tablet'],
            ['Antasida', 'Obat Maag', 30, 'tablet'],
            ['Plester Luka', 'Perlengkapan P3K', 100, 'pcs'],
        ] as [$nama, $kategori, $stok, $satuan]) {
            Obat::firstOrCreate(['nama_obat' => $nama], [
                'kategori' => $kategori, 'jumlah_stok' => $stok, 'satuan' => $satuan,
                'tanggal_kadaluarsa' => '2028-12-31',
            ]);
        }
    }
}
