<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActiveUser extends Model
{
    protected $table = 'active_users';

    protected $fillable = [
        'nama',
        'pasar',
        'login_time',
        'status',
        'last_active_ms',
    ];

    protected $casts = [
        'login_time' => 'datetime',
    ];
}