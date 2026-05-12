<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_settings', function (Blueprint $table) {
            $table->id();
            // Kop Surat
            $table->string('nama_kabupaten')->default('Kabupaten');
            $table->string('nama_kecamatan')->default('Kecamatan');
            $table->string('nama_desa')->default('Desa');
            $table->string('alamat_desa')->default('Jl. Desa No. 1');
            $table->string('kode_pos')->nullable();
            $table->string('telepon')->nullable();
            $table->string('email_desa')->nullable();
            $table->string('logo')->nullable();
            // TTD
            $table->string('nama_kepala_desa')->default('Kepala Desa');
            $table->string('nip_kepala_desa')->nullable();
            $table->string('jabatan_ttd')->default('Kepala Desa');
            $table->timestamps();
        });

        // Template per kategori
        Schema::create('surat_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('surat_categories')->onDelete('cascade');
            $table->text('body_template');
            $table->text('penutup')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique('category_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_templates');
        Schema::dropIfExists('surat_settings');
    }
};
