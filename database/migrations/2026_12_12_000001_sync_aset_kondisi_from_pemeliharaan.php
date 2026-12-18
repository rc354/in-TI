<?php

use App\Models\Aset;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('aset')
            ->whereIn('kondisi', ['Rusak Ringan', 'Rusak Berat'])
            ->update(['kondisi' => 'Rusak']);

        Aset::with('pemeliharaan')->get()->each->syncKondisi();
    }

    public function down(): void
    {
        // Tidak ada rollback data kondisi yang diperlukan.
    }
};
