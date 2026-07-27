<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterUsaha extends Model
{
    protected $table = 'master_usaha';

    protected $fillable = [
        'pasar',
        'nama_usaha',
    ];
}