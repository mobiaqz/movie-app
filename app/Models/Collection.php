<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Collection extends Model
{
    protected $table = 'collection';

    protected $fillable = ['title', 'image'];

    public function movies(): BelongsToMany
    {
        return $this->belongsToMany(Movie::class);
    }
}