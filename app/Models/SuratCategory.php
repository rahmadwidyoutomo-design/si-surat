<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratCategory extends Model
{
    protected $fillable = ['nama_kategori', 'kode', 'deskripsi', 'is_active'];

    public function surats()
    {
        return $this->hasMany(Surat::class, 'category_id');
    }

    public function template()
    {
        return $this->hasOne(SuratTemplate::class, 'category_id');
    }
}
