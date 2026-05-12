<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratSetting extends Model
{
    protected $fillable = [
        'nama_kabupaten', 'nama_kecamatan', 'nama_desa',
        'alamat_desa', 'kode_pos', 'telepon', 'email_desa', 'logo',
        'nama_kepala_desa', 'nip_kepala_desa', 'jabatan_ttd',
    ];

    /**
     * Get the singleton setting (always id=1)
     */
    public static function getInstance(): self
    {
        return self::firstOrCreate(['id' => 1]);
    }
}
