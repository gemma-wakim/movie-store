<?php

namespace App\Http\Controllers\Admin;

use App\Genre;
use App\Country;
use App\Director;
use App\Http\Controllers\Controller;
use App\Movie;
use App\Report;
use App\Star;
use App\User;
use App\Writer;
use Illuminate\Http\Request;

class DahboardController extends Controller
{
    public function index()
    {

        $users=User::count();
        $genres=Genre::count();
        $countries=Country::count();
        $movies=Movie::count();
        $directors=Director::count();
        $writers=Writer::count();
        $stars=Star::count();
        $reports=Report::count();
        return view('admin.index', compact('users' ,'genres', 'countries', 'movies', 'directors', 'writers', 'stars', 'reports'));
    }
}
