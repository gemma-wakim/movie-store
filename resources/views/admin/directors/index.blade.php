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

                        <a href="{{ route('admin.directors.create') }}" class="btn btn-outline-primary"><i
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
                @foreach ($directors as $director)
                    <tr>
                        <td>{{ $director->id }} </td>
                        <td>{{ $director->name }} </td>
                        <td>{{ $director->movies->count() }} </td>
                        <td style="  display: flex;">
                            <a class="btn btn-outline-warning" style="display: inline-block"
                                href="{{ route('admin.directors.edit', $director->id) }}">
                                <i class="fa fa-edit"></i>
                                Edit</a>
                            <form action="{{ route('admin.directors.destroy', $director->id) }}" method="POST">
                                @method('Delete')
                                @csrf
                                <button class="btn btn-outline-danger" style="display: inline-block" type="submit"><i class="fa fa-trash"></i> delete</button>
                        </td>
                    </tr>

                    </form>
                @endforeach
            </tbody>
        </table>
        {{$directors->links()}}
    </div>
@endsection
