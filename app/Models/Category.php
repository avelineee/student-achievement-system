<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Category extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    public function achievements(): HasMany   //1 KATEGORI BISA MEMUAT BANYAK PRESTASI
    {
        return $this->hasMany(Achievement::class);
    }           
}
