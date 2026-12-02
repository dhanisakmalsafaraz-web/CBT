<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jurnals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penempatan_id')->constrained('penempatans')->cascadeOnDelete();
            $table->date('tanggal')->index();
            $table->text('kegiatan');
            $table->text('kendala')->nullable();
            $table->enum('status', ['draft', 'diajukan', 'disetujui', 'revisi'])->default('draft')->index();
            $table->text('catatan_pembimbing')->nullable();
            $table->timestamp('diverifikasi_pada')->nullable();
            $table->timestamps();

            $table->unique(['penempatan_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jurnals');
    }
};
