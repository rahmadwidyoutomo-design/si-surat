<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratTemplate extends Model
{
    protected $fillable = ['category_id', 'body_template', 'penutup', 'is_active'];

    public function category()
    {
        return $this->belongsTo(SuratCategory::class, 'category_id');
    }
}
