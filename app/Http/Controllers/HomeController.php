<?php

namespace App\Http\Controllers;

use App\Genre;
use App\Country;
use App\Director;
use App\Movie;
use App\Star;
use App\Writer;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {

        $genres = Genre::all();
        //dd($genres);
        $countries = Country::all();
        $latest_movies = Movie::whereNotNull('name')
            ->latest()
            ->limit(6)
            ->get();
        $top_movies = Movie::orderBy('rating', 'desc')->orderBy('views', 'desc')
            ->latest()
            ->limit(12)
            ->get();

            return view('home.index', compact('genres', 'countries', 'latest_movies', 'top_movies'));
    }

    public function search()
    {
        if (request()->ajax()) {
            $values = Movie::whenSearch(request()->search)->get();
            return $values;
        }


        $genres = Genre::all();
        $countries = Country::all();
        $latest_movies = Movie::whereNotNull('name')->latest()
            ->limit(6)
            ->get();
            $top_movies = Movie::orderBy('rating', 'desc')->orderBy('views', 'desc')
            ->latest()
            ->limit(9)
            ->get();

        return view('home', compact('genres', 'countries', 'latest_movies', 'top_movies'));
    }

    public function searchGenre()
    {
        if (request()->ajax()) {
            $values = Movie::whenGenre(request()->category)->whenSearch(request()->search)->get();
            return $values;
        }
    }

    public function searchCountry()
    {
        if (request()->ajax()) {
            $values = Movie::whenCountry(request()->country)->whenSearch(request()->search)->get();
            return $values;
        }
    }

    public function searchDirectors()
    {
        if (request()->ajax()) {
            $values = Director::where('name', 'like',  '%'.request()->search.'%')->get();
            return $values;
        }
    }

    public function searchWriters()
    {
        if (request()->ajax()) {
            $values = Writer::where('name', 'like',  '%'.request()->search.'%')->get();
            return $values;
        }
    }

    public function searchStars()
    {
        if (request()->ajax()) {
            $values = Star::where('name', 'like',  '%'.request()->search.'%')->get();
            return $values;
        }
    }
}
