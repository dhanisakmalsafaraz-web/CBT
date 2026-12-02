<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penempatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->foreignId('dudi_id')->constrained('dudis')->restrictOnDelete();
            $table->foreignId('pembimbing_id')->nullable()->constrained('pembimbings')->nullOnDelete();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->enum('status', ['diajukan', 'disetujui', 'ditolak', 'selesai'])->default('diajukan')->index();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['siswa_id', 'status']);
            $table->index(['dudi_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penempatans');
    }
};
