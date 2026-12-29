@extends('admin.layouts._app')
@section('content')
<div class="row">
    <div class="col-12">
        <form action="">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <input type="text" class="form-control" name="search" id="search" autofocus
                            value="{{ request()->search }}" aria-describedby="helpId" placeholder="Search">
                    </div>
                </div>

                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-search" aria-hidden="true"></i>
                        Search</button>
                    @if (auth()->user()->hasPermission('create_users'))

                        <a href="{{ route('admin.genres.create') }}" class="btn btn-outline-primary"><i
                                class="fa fa-plus" aria-hidden="true"></i> Add</a>
                    @else
                        <a href="#" class="btn btn-outline-secondary disabled" disabled><i class="fa fa-plus"
                                aria-hidden="true"></i> Add</a>
                    @endif
                </div>
            </div>
        </form>
    </div>


</div>
<div class="card">


        <table class="table table-hover">
            <thead class="text-info">
                <tr>
                    <th>#</th>
                    <th>name</th>
                    <th>movies</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($genres as $category)
                    <tr>
                        <td>{{ $category->id }} </td>
                        <td>{{ $category->name }} </td>
                        <td>{{ $category->movies->count() }} </td>
                        <td style="  display: flex;">
                            <a class="btn btn-outline-warning" style="display: inline-block"
                                href="{{ route('admin.genres.edit', $category->id) }}">
                                <i class="fa fa-edit"></i>
                                Edit</a>
                            <form action="{{ route('admin.genres.destroy', $category->id) }}" method="POST">
                                @method('Delete')
                                @csrf
                                <button class="btn btn-outline-danger" style="display: inline-block" type="submit"><i class="fa fa-trash"></i> delete</button>
                        </td>
                    </tr>

                    </form>
                @endforeach
            </tbody>
        </table>
        {{$genres->links()}}
    </div>
@endsection
