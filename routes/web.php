<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', 'HomeController@index');
Route::get('/movie/{id}', 'Home\FilmController@show')->name('movie.show');
Route::get('/genres/{id}', 'Home\FilmController@show_genre')->name('movie.genres');
Route::get('/country/{id}', 'Home\FilmController@show_country')->name('movie.country');
// increment_views
Route::post('/movies/{movie}/increment_views', 'Home\MovieController@increment_views')->name('movies.increment_views');

// rate
//rating
Route::post('/rating', 'Home\FilmController@rateMovie')->name('rating');


// comment routes
Route::post('/comment/store', 'Home\CommentController@store')->name('comment.store');
Route::post('/comment/replyStore', 'Home\CommentController@replyStore')->name('comment.reply');
Route::get('/comment/destroy/{id}', 'Home\CommentController@destroy')->name('comment.destroy');
Route::get('/comment/report/{id}', 'Home\CommentController@report')->name('comment.report');

// share
Route::get('social-share', 'Home\SocialShareController@index');

// search
Route::get('/search', 'HomeController@search')->name('search');
Route::get('/searchGenre', 'HomeController@searchGenre')->name('searchGenre');
Route::get('/searchCountry', 'HomeController@searchCountry')->name('searchCountry');
Route::get('/searchDirectors', 'HomeController@searchDirectors')->name('searchDirectors');
Route::get('/searchWriters', 'HomeController@searchWriters')->name('searchWriters');
Route::get('/searchStars', 'HomeController@searchStars')->name('searchStars');
//
// download
Route::get('/download/{id}', 'Home\FilmController@download')->name('download');

// favorite
Route::get('/favorite', 'Home\FilmController@show_favorite')->name('favorite');

//toggle_favorite
Route::get('/movies/{movie}/toggle_favorite', 'Home\FilmController@toggle_favorite')->name('movies.toggle_favorite');

// stars
Route::get('/stars', 'Home\WorkerController@show_stars')->name('stars');
Route::get('/stars/{id}', 'Home\WorkerController@show_star')->name('stars.show');

// directors
Route::get('/directors', 'Home\WorkerController@show_directors')->name('directors');
Route::get('/directors/{id}', 'Home\WorkerController@show_director')->name('directors.show');

// writers
Route::get('/writers', 'Home\WorkerController@show_writers')->name('writers');
Route::get('/writers/{id}', 'Home\WorkerController@show_writer')->name('writers.show');
Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
