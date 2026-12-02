<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qr_absensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dudi_id')->constrained('dudis')->cascadeOnDelete();
            $table->date('tanggal')->index();
            $table->string('token', 64)->unique();
            $table->dateTime('berlaku_sampai');
            $table->timestamps();

            $table->unique(['dudi_id', 'tanggal']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qr_absensis');
    }
};
