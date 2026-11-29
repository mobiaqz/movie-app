<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cast extends Model
{
    protected $table = 'cast';

    protected $fillable = [
        'full_name',
        'image',
        'description',
        'role',
    ];
}