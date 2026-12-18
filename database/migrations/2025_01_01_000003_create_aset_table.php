<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aset', function (Blueprint $table) {
            $table->id();
            $table->string('kode_aset', 30)->unique();
            $table->string('nama');
            $table->string('kategori', 30);
            $table->string('merek')->nullable();
            $table->string('kondisi', 30)->default('Baik');
            $table->date('tanggal_beli')->nullable();
            $table->foreignId('lokasi_id')->constrained('lokasi')->restrictOnDelete();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aset');
    }
};
