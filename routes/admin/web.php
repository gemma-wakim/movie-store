<?php
use Illuminate\Support\Facades\Route;


Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:super_admin|admin'])
    ->group(function () {
        // Route::get('/dashboard', function () {
        //     return view('admin.index');
        // })->name('dashboard');

        Route::get('/dashboard','DahboardController@index')->name('dashboard');
        Route::resource('genres','GenreController');
        Route::resource('countries','CountryController');
        Route::resource('users','UserController');
        Route::resource('stars','StarController');
        Route::resource('directors','DirectorController');
        Route::resource('writers','WriterController');

        Route::post('ban/{id}', 'UserController@ban')->name('users.ban');
        Route::post('unban/{id}', 'UserController@unban')->name('users.unban');

        Route::get('/reports', 'ReportController@reports')->name('reports');
        Route::get('/reportCheck/{id}', 'ReportController@reportCheck')->name('reportCheck');

        Route::get('/destroy2/{id}','GenreController@destroy2')->name('genres.destroy2');


        Route::resource('movies', 'MovieController');



    });
