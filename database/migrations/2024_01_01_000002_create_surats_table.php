<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surats', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat')->unique();
            $table->foreignId('category_id')->constrained('surat_categories')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('perihal');
            $table->text('isi_surat')->nullable();
            $table->string('nama_pemohon')->nullable();
            $table->string('nik_pemohon')->nullable();
            $table->text('alamat_pemohon')->nullable();
            $table->enum('jenis', ['keluar', 'masuk'])->default('keluar');
            $table->enum('status', ['draft', 'diproses', 'selesai', 'ditolak'])->default('draft');
            $table->date('tanggal_surat');
            $table->string('file_lampiran')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surats');
    }
};
