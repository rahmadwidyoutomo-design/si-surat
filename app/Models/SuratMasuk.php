<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratMasuk extends Model
{
    protected $fillable = [
        'nomor_surat', 'asal_surat', 'perihal', 'tanggal_surat',
        'tanggal_diterima', 'ditujukan_kepada', 'diinput_oleh',
        'status', 'keterangan', 'file_surat'
    ];

    protected $casts = [
        'tanggal_surat' => 'date',
        'tanggal_diterima' => 'date',
    ];

    public function penerima()
    {
        return $this->belongsTo(User::class, 'ditujukan_kepada');
    }

    public function penginput()
    {
        return $this->belongsTo(User::class, 'diinput_oleh');
    }
}
