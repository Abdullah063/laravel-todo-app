@extends('layouts.app')

@section('content')
<h1>Categories List</h1>

<a href="{{ route('categories.create') }}" class="btn btn-primary">Create Category</a>


<table class="table table-striped">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">First</th>
            <th scope="col">Last</th>
            <th scope="col">Handle</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($categories as $category)
        <tr>
            <th scope="row">{{ $category->id }}</th>
            <td><a href="{{ route('categories.show', $category->id) }}">{{ $category->name }}</a></td>
            <td>{{ $category->description }}</td>
            <td>@mdo</td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $categories->appends(request()->query())->links('pagination::bootstrap-5') }}
@endsection