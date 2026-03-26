<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'image',
        'target_donasi',
        'dana_terkumpul',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
    ];

    // Relasi ke donasi
    public function donasis()
    {
        return $this->hasMany(Donasi::class);
    }
}