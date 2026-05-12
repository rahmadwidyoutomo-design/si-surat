<?php

namespace Database\Seeders;

use App\Models\SuratCategory;
use Illuminate\Database\Seeder;

class SuratCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nama_kategori' => 'Surat Kependudukan', 'kode' => 'SK-001'],
            ['nama_kategori' => 'Surat Keterangan Domisili', 'kode' => 'SK-002'],
            ['nama_kategori' => 'Surat Keterangan Tidak Mampu (SKTM)', 'kode' => 'SK-003'],
            ['nama_kategori' => 'Surat Keterangan Usaha', 'kode' => 'SK-004'],
            ['nama_kategori' => 'Surat Pengantar KTP', 'kode' => 'SK-005'],
            ['nama_kategori' => 'Surat Pengantar KK', 'kode' => 'SK-006'],
            ['nama_kategori' => 'Surat Keterangan Belum Menikah', 'kode' => 'SK-007'],
            ['nama_kategori' => 'Surat Keterangan Kelahiran', 'kode' => 'SK-008'],
            ['nama_kategori' => 'Surat Keterangan Kematian', 'kode' => 'SK-009'],
            ['nama_kategori' => 'Surat Pindah Domisili', 'kode' => 'SK-010'],
            ['nama_kategori' => 'Surat Pengantar Nikah', 'kode' => 'SK-011'],
            ['nama_kategori' => 'Surat Umum Desa', 'kode' => 'SK-012'],
            ['nama_kategori' => 'Surat Pengantar RT/RW', 'kode' => 'SK-013'],
            ['nama_kategori' => 'Surat Izin Keramaian', 'kode' => 'SK-014'],
            ['nama_kategori' => 'Surat Keterangan Kehilangan', 'kode' => 'SK-015'],
            ['nama_kategori' => 'Surat Keterangan Ahli Waris', 'kode' => 'SK-016'],
            ['nama_kategori' => 'Surat Permohonan Bantuan', 'kode' => 'SK-017'],
            ['nama_kategori' => 'Surat Rekomendasi', 'kode' => 'SK-018'],
            ['nama_kategori' => 'Surat untuk Bantuan & Sosial', 'kode' => 'SK-019'],
            ['nama_kategori' => 'Surat Keterangan Penghasilan', 'kode' => 'SK-020'],
            ['nama_kategori' => 'Surat Validasi Bantuan Sosial', 'kode' => 'SK-021'],
            ['nama_kategori' => 'Surat Balasan Kampus/KKN', 'kode' => 'SK-022'],
            ['nama_kategori' => 'Surat Lainnya', 'kode' => 'SK-099'],
        ];

        foreach ($categories as $category) {
            SuratCategory::create($category);
        }
    }
}
