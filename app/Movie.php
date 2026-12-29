<?php

namespace App;

use willvincent\Rateable\Rateable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Movie extends Model
{

    use Rateable;

    protected $guarded = [];

    protected $appends = ['poster', 'cover', 'is_favored'];

    public function getPosterAttribute()
    {
        return Storage::url('images/' . $this->poster_path);
    }
    public function getCoverAttribute()
    {
        return Storage::url('images/' . $this->cover_path);
    }

    public function getIsFavoredAttribute()
    {
        if (auth()->user()) {
            return (bool)$this->users()->where('user_id', auth()->user()->id)->count();
        }

        return false;
    }


    public function users()
    {
        return $this->belongsToMany(User::class, 'favorites');

    }// end of users


    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function genres()
    {
        return $this->belongsToMany(Genre::class, 'movies_genres');
    }

    public function stars()
    {
        return $this->belongsToMany(Star::class, 'movies_stars');
    }

    public function directors()
    {
        return $this->belongsToMany(Director::class, 'movies_directors');
    }

    public function writers()
    {
        return $this->belongsToMany(Writer::class, 'movies_writers');
    }


    public function comments()
    {
        return $this->morphMany(Comment::class, 'commentable')->whereNull('parent_id');
    }


    public function scopeWhenSearch($query, $search)
    {
        return $query->when($search, function ($q) use ($search) {
            return $q->where('name', 'like', "%$search%");
        });
    }

    public function scopeWhenGenre($query, $genre)
    {
        return $query->when($genre, function ($q) use ($genre) {
            return $q->whereHas('genres', function ($qu) use ($genre) {
                return $qu->whereIn('genre_id', (array)$genre)
                    ->orWhereIn('name', (array)$genre);
            });
        });
    }
    public function scopeWhenCountry($query, $country)
    {
        return $query->where('country_id', $country);
    }

    public function scopeWhenWorker($query, $worker, $type)
    {
        return $query->when($worker, function ($q) use ($worker, $type) {
        return $q->whereHas($type.'s', function ($qu) use ($worker, $type) {
            return $qu->whereIn($type.'_id', (array)$worker)
                ->orWhereIn('name', (array)$worker);
        });
    });
    }

    public function scopeWhenFavorite($query, $favorite)
    {
        return $query->when($favorite, function ($q) {

            return $q->whereHas('users', function ($qu) {

                return $qu->where('user_id', auth()->user()->id);
            });
        });
    }
}
