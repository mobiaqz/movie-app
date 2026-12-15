<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = ['title', 'category_id', 'description', 'status', 'country', 'year', 'imdb', 'content', 'time', 'poster'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function galleries()
    {
        return $this->belongsToMany(Gallery::class);
    }

    public function collections()
    {
        return $this->belongsToMany(Collection::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function saves()
    {
        return $this->hasMany(Save::class);
    }

    public function watchlists()
    {
        return $this->hasMany(Watchlist::class);
    }
}