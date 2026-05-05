<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Character extends Model
{
    protected $fillable = [
        'name',
        'picture',
        'general_description'
    ];

    public function movieSeries()
    {
        return $this->belongsToMany(MovieSeries::class, 'character_movie_series');
    }
}