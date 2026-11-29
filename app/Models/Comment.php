<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    protected $fillable = [
        'user_id',
        'movie_id',
        'massage',   // ← دقیقاً همین، نه message
    ];

    /**
     * کاربری که نظر داده
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * فیلمی که نظر داده
     */
    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }
}