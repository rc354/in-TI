<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('label_aset', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aset_id')->unique()->constrained('aset')->cascadeOnDelete();
            $table->string('status', 20)->default('Dibuat'); // Dibuat | Terpasang
            $table->json('data'); // salinan isi label saat dibuat (untuk deteksi perubahan data)
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('dibuat_at')->nullable();
            $table->foreignId('dipasang_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('dipasang_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('label_aset');
    }
};
