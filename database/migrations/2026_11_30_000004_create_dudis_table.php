<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dudis', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150)->index();
            $table->string('bidang', 100);
            $table->text('alamat');
            $table->string('kota', 80)->index();
            $table->string('kontak_person', 100);
            $table->string('no_telp', 25);
            $table->string('email', 150)->nullable();
            $table->foreignId('jurusan_id')->constrained('jurusans')->restrictOnDelete();
            $table->unsignedInteger('kuota');
            $table->boolean('aktif')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dudis');
    }
};
