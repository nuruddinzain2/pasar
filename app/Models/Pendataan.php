<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendataan extends Model
{
    protected $table = 'pendataan';

    protected $fillable = [
        'old_id',
        'pasar',
        'petugas',
        'nama_usaha',
        'alamat_blok',
        'status',
        'no_urut',
        'tanggal_input',
        'link_foto',
        'latitude',
        'longitude',
        'diedit_oleh',
        'tanggal_diedit',
        'link_kuesioner',
        'metode_kuesioner',
        'detail_kuesioner',
        'kuesioner_selesai_at',
    ];

    protected $casts = [
        'detail_kuesioner' => 'array',
        'tanggal_input' => 'datetime',
        'tanggal_diedit' => 'datetime',
        'kuesioner_selesai_at' => 'datetime',
        'latitude' => 'decimal:6',
        'longitude' => 'decimal:6',
    ];
}