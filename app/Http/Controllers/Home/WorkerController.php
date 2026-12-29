<?php

namespace App\Http\Controllers\Home;

use App\Country;
use App\Director;
use App\Genre;
use App\Http\Controllers\Controller;
use App\Movie;
use App\Star;
use App\Writer;
use Illuminate\Http\Request;


// controller to get stars & directors & writers
class WorkerController extends Controller
{

    public function show_stars()
    {
        $genres = Genre::all();
        $countries = Country::all();

        $latest_movies = Movie::whereNotNull('name')->latest()
            ->limit(8)
            ->get();
        $top_movies = Movie::orderBy('rating', 'desc')->orderBy('views', 'desc')
            ->latest()
            ->limit(9)
            ->get();

        $stars = Star::all();
        // dd($movies);
        return view('home.stars', compact('stars', 'genres', 'countries', 'latest_movies', 'top_movies'));
    }

    public function show_directors()
    {
        $genres = Genre::all();
        $countries = Country::all();

        $latest_movies = Movie::whereNotNull('name')->latest()
            ->limit(8)
            ->get();
        $top_movies = Movie::orderBy('rating', 'desc')->orderBy('views', 'desc')
            ->latest()
            ->limit(9)
            ->get();

        $directors = Director::all();
        // dd($movies);
        return view('home.directors', compact('directors', 'genres', 'countries', 'latest_movies', 'top_movies'));
    }

    public function show_writers()
    {
        $genres = Genre::all();
        $countries = Country::all();

        $latest_movies = Movie::whereNotNull('name')->latest()
            ->limit(8)
            ->get();
        $top_movies = Movie::orderBy('rating', 'desc')->orderBy('views', 'desc')
            ->latest()
            ->limit(9)
            ->get();

        $writers = Writer::all();
        // dd($movies);
        return view('home.writers', compact('writers', 'genres', 'countries', 'latest_movies', 'top_movies'));
    }


    public function show_director($id)
    {
        $genres = Genre::all();
        $countries = Country::all();

        $latest_movies = Movie::whereNotNull('name')->latest()
            ->limit(8)
            ->get();
        $top_movies = Movie::orderBy('rating', 'desc')->orderBy('views', 'desc')
            ->latest()
            ->limit(9)
            ->get();

        $movies = Movie::whereHas('directors', function ($q) use ($id) {
            return $q->where('director_id', $id);
        })->paginate(8);

        $director = Director::find($id);
        // dd($movies);
        if ($movies) {
            return view('home.director', compact('director', 'movies', 'genres', 'countries', 'latest_movies', 'top_movies'));
        } else {
            abort(404);
        }
    }
        public function show_writer($id)
    {
        $genres = Genre::all();
        $countries = Country::all();

        $latest_movies = Movie::whereNotNull('name')->latest()
            ->limit(8)
            ->get();
        $top_movies = Movie::orderBy('rating', 'desc')->orderBy('views', 'desc')
            ->latest()
            ->limit(9)
            ->get();

        $movies = Movie::whereHas('writers', function ($q) use ($id) {
            return $q->where('writer_id', $id);
        })->paginate(8);

        $writer = Writer::find($id);
        // dd($movies);
        if ($movies) {
            return view('home.writer', compact('writer', 'movies', 'genres', 'countries', 'latest_movies', 'top_movies'));
        } else {
            abort(404);
        }
    }
        public function show_star($id)
    {
        $genres = Genre::all();
        $countries = Country::all();

        $latest_movies = Movie::whereNotNull('name')->latest()
            ->limit(8)
            ->get();
        $top_movies = Movie::orderBy('rating', 'desc')->orderBy('views', 'desc')
            ->latest()
            ->limit(9)
            ->get();

        $movies = Movie::whereHas('stars', function ($q) use ($id) {
            return $q->where('star_id', $id);
        })->paginate(8);

        $star = Star::find($id);
        // dd($movies);
        if ($movies) {
            return view('home.star', compact('star', 'movies', 'genres', 'countries', 'latest_movies', 'top_movies'));
        } else {
            abort(404);
        }
    }
}
