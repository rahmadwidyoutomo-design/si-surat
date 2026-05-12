<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_masuks', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat');
            $table->string('asal_surat');
            $table->string('perihal');
            $table->date('tanggal_surat');
            $table->date('tanggal_diterima');
            $table->foreignId('ditujukan_kepada')->constrained('users')->onDelete('cascade');
            $table->foreignId('diinput_oleh')->constrained('users')->onDelete('cascade');
            $table->enum('status', ['belum_dibaca', 'dibaca', 'ditindaklanjuti'])->default('belum_dibaca');
            $table->text('keterangan')->nullable();
            $table->string('file_surat')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_masuks');
    }
};
