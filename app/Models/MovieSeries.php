<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovieSeries extends Model
{
    protected $table = 'movie_series';

    protected $fillable = [
        'name',
        'classification',
        'release_date',
        'general_review',
        'season'
    ];

    public function characters()
    {
        return $this->belongsToMany(Character::class, 'character_movie_series');
    }
}