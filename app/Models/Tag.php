<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = [
        'title',
        'status',
    ];

    protected $casts = [
        'status' => 'integer',
    ];
    public function movies()
    {
        return $this->belongsToMany(Movie::class);
    }
}