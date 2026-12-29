<?php

namespace App\Http\Controllers\Admin;

use App\Genre;
use App\Country;
use App\Director;
use App\Http\Controllers\Controller;
use App\Movie;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use Session;
use App\Jobs\StreamMovie;

use App\Http\Requests\StoreVideoRequest;
use App\Star;
use App\Writer;

class MovieController extends Controller
{

    public function __construct()
    {
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {


        $genres=Genre::all();
        $movies=Movie::latest()
            ->whenSearch(request()->search)
            ->whenGenre(request()->category)
            ->with('genres')
            ->paginate(5);


        return view('admin.movies.index',compact('movies', 'genres'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $genres=Genre::all();
        $stars=Star::all();
        $directors=Director::all();
        $writers=Writer::all();
        $countries=Country::all();
        $movie=Movie::create([]);
        return view('admin.movies.create',compact('genres', 'stars', 'directors', 'writers', 'countries', 'movie'));

    }
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {


        $movie = Movie::FindOrFail($request->movie_id);

        if (!$request->movie->isValid()) {
            throw new \Exception('Error on upload file: '.$request->movie->getErrorMessage());
        }
        $movie->update([
            'name' => $request->name,
            'movie_path' => $request->file('movie')->store('public/movies_upload'),
        ]);

        // dd($movie->path);
        //the job in background
        $this->dispatch(new StreamMovie($movie));

        return $movie;
        Session::flash('success','Successfully Created !');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Movie $movie)
    {
        return $movie;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Movie $movie)
    {
        $genres = Genre::all();
        $stars=Star::all();
        $directors=Director::all();
        $writers=Writer::all();
        $countries = Country::all();
        return view('admin.movies.edit', compact('genres', 'stars', 'directors', 'writers', 'countries', 'movie'));

    }//end of edit

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */


    public function update(Request $request, Movie $movie)
    {

        $request_data = $request->except(['poster', 'cover','genres','stars','directors','writers']);

        if ($request->type == 'publish') {

            //publish
            $request->validate([
                'name' => 'required|unique:movies,name,' . $movie->id,
                'description' => 'required',
                'poster' => 'required|image',
                'cover' => 'required|image',
                'genres' => 'required|array',
                'country_id' => 'required',
                'directors' => 'required|array',
                'writers' => 'required|array',
                'stars' => 'required|array',
                'year' => 'required',
                'rating' => 'required',
            ]);

        } else {

            //update
            $request->validate([
                'name' => 'required|unique:movies,name,' . $movie->id,
                'description' => 'required',
                'poster' => 'sometimes|nullable|image',
                'cover' => 'sometimes|nullable|image',
                'genres' => 'required|array',
                'country_id' => 'required',
                'directors' => 'required|array',
                'writers' => 'required|array',
                'stars' => 'required|array',
                'year' => 'required',
                'rating' => 'required',
            ]);


        }//end of else



        if ($request->poster) {

            $this->remove_previous('poster', $movie);

            $poster = Image::make($request->poster)
                ->resize(255, 378)
                ->encode('jpg');

            Storage::disk('local')->put('public/images/' . $request->poster->hashName(), (string)$poster, 'public');
            $request_data['poster_path'] = $request->poster->hashName();

        }//end of if

        if ($request->cover) {

            $this->remove_previous('cover', $movie);

            $cover = Image::make($request->cover)
                ->encode('jpg', 50);

            Storage::disk('local')->put('public/images/' . $request->cover->hashName(), (string)$cover, 'public');
            $request_data['cover_path'] = $request->cover->hashName();

        }//end of if

        $movie->update($request_data);
        $movie->genres()->sync($request->genres);
        $movie->stars()->sync($request->stars);
        $movie->directors()->sync($request->directors);
        $movie->writers()->sync($request->writers);

        Session::flash('success','Successfully updated !');
        return redirect()->route('admin.movies.index');

    }//end of update

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Movie $movie)
    {
        Storage::disk('local')->delete('public/images/' . $movie->poster);
        Storage::disk('local')->delete('public/images/' . $movie->image);
        Storage::disk('local')->delete($movie->path);

        Storage::disk('local')->deleteDirectory('public/movies/' . $movie->id);

        $movie->delete();
        Session::flash('success','Successfully deleted !');
        return redirect()->route('admin.movies.index');
    }

    private function remove_previous($image_type, $movie)
    {
        if ($image_type == 'poster') {

            if ($movie->poster != null)
                Storage::disk('local')->delete('public/images/' . $movie->poster_path);

        } else {

            if ($movie->cover != null)
                Storage::disk('local')->delete('public/images/' . $movie->cover_path);

        }//end of else

    }// end of remove_previous
}
