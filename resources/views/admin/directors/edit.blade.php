@extends('admin.layouts._app')

@section('content')
    <div class="tile mb-4">

        <div class="col-md-10">
            <div class="card">
                <div class="card-header card-header-info">
                    <h4 class="card-title">Edit Director</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.directors.update',$director->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @include('admin.layouts._error')


                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" name="name" id="name" value="{{ old('name',$director->name) }}"
                                aria-describedby="helpId" placeholder="">
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary"><i class="fa fa-plus" aria-hidden="true"></i>
                                Add</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
            @endsection
