<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_laporan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aset_id')->nullable()->constrained('aset')->nullOnDelete();
            $table->string('aset_kode', 30);
            $table->string('aset_nama');
            $table->foreignId('pelapor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('pelapor_nama');
            $table->date('tanggal_laporan');
            $table->text('keluhan');
            $table->text('tindakan')->nullable();
            $table->string('status_akhir', 20);
            $table->string('jenis', 20); // Selesai | Dibatalkan
            $table->text('alasan')->nullable();
            $table->foreignId('diarsipkan_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->string('diarsipkan_nama');
            $table->timestamp('diarsipkan_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_laporan');
    }
};
