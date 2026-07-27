<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DraftAntrian extends Model
{
    protected $table = 'draft_antrian';

    protected $fillable = [
        'no_urut',
        'pasar',
        'petugas',
        'nama_usaha_sementara',
        'sejak',
        'sejak_ms',
    ];

    protected $casts = [
        'sejak' => 'datetime',
    ];
}