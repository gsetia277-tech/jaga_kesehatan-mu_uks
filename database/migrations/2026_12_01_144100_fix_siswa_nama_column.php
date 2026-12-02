<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Database lama memiliki spasi di depan nama kolom: " nama".
        if (Schema::hasColumn('siswa', ' nama') && ! Schema::hasColumn('siswa', 'nama')) {
            Schema::table('siswa', function (Blueprint $table) {
                $table->renameColumn(' nama', 'nama');
            });
        }
    }

    public function down(): void
    {
        // Koreksi typo tidak dibalik agar struktur tetap sesuai migration awal.
    }
};
