<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EditLock extends Model
{
    protected $table = 'edit_locks';

    protected $fillable = [
        'record_id',
        'nama_pengedit',
        'pasar',
        'sejak',
        'sejak_ms',
    ];

    protected $casts = [
        'sejak' => 'datetime',
    ];
}