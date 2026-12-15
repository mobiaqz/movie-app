<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Cast extends Model
{
    protected $table = 'cast';
    protected $fillable = ['full_name', 'image', 'description', 'role'];
    public function movies(): BelongsToMany
    {
        return $this->belongsToMany(Movie::class, 'cast_movie', 'cast_id', 'movie_id');
    }
}
