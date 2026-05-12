<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    protected $fillable = [
        'nomor_surat', 'category_id', 'user_id', 'perihal', 'isi_surat',
        'nama_pemohon', 'nik_pemohon', 'alamat_pemohon', 'jenis',
        'status', 'tanggal_surat', 'file_lampiran'
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
    ];

    public function category()
    {
        return $this->belongsTo(SuratCategory::class, 'category_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
