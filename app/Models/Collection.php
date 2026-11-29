<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Collection extends Model
{
    protected $table = 'collection';

    protected $fillable = ['title', 'movie_id', 'image'];

    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }
}
