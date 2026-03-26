<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donasi extends Model
{
    protected $fillable = [
    'nama_donatur',
    'nominal',
    'program_id',
    'pesan',
    'tanggal',
    'status',
    ];

    // Relasi ke program
    public function program()
    {
        return $this->belongsTo(Program::class);
    }
}