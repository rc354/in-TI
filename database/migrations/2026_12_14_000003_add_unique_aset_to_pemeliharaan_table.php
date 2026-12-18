<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Satu aset hanya boleh punya satu laporan aktif (apa pun statusnya)
     * sampai laporan itu dipindahkan ke riwayat.
     */
    public function up(): void
    {
        Schema::table('pemeliharaan', function (Blueprint $table) {
            $table->unique('aset_id', 'pemeliharaan_aset_id_unique');
        });
    }

    public function down(): void
    {
        Schema::table('pemeliharaan', function (Blueprint $table) {
            $table->dropUnique('pemeliharaan_aset_id_unique');
        });
    }
};
