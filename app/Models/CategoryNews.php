<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoryNews extends Model
{
    protected $table = 'category_news';

    protected $fillable = [
        'title',
        'description',
        'status',
    ];

    protected $casts = [
        'status' => 'integer',
    ];

    public function news(): HasMany
    {
        return $this->hasMany(News::class, 'category_id');
    }
}