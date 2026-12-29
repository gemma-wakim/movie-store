<?php

namespace App\Http\Controllers\Admin;

use App\Writer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WriterController extends Controller
{
     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $writers=Writer::orderBy('name', 'asc')->whenSearch(request()->search)
        ->withCount('movies')->paginate(5);
        return view('admin.writers.index',compact('writers'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.writers.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',

        ]);

        Writer::create([
            'name'=>$request->name
        ]);
        return redirect()->route('admin.writers.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $writer=Writer::find($id);
        return view('admin.writers.edit', compact('writer'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'=>'required',

        ]);
        $writer=Writer::find($id);
        $writer->update([
            'name'=>$request->name
        ]);
        return redirect()->route('admin.writers.index');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $writer=Writer::find($id);
        $writer->delete();
        return redirect()->route('admin.writers.index');

    }
}
