<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penilaians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penempatan_id')->unique()->constrained('penempatans')->cascadeOnDelete();
            $table->foreignId('pembimbing_id')->constrained('pembimbings')->restrictOnDelete();
            $table->unsignedTinyInteger('nilai_disiplin');
            $table->unsignedTinyInteger('nilai_kompetensi');
            $table->unsignedTinyInteger('nilai_komunikasi');
            $table->unsignedTinyInteger('nilai_tanggung_jawab');
            $table->decimal('nilai_akhir', 5, 2);
            $table->enum('predikat', ['A', 'B', 'C', 'D']);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penilaians');
    }
};
