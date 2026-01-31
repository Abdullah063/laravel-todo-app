@extends('layouts.app')
@section('content')

<h1>Todos List</h1>
<a href="{{ route('todos.create') }}" class="btn btn-primary mb-3">Create Todo</a>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Category</th>
                <th>Status</th>
                <th>Priority</th>
                <th>Due Date</th>
                <th>Completed At</th>
                <th>Is Starred</th>
                <th>Check</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($todos as $todo)
            <tr>
                <th>{{ $todo->id }}</th>
                <td><a href="{{ route('todos.show', $todo->id) }}">{{ $todo->title }}</a></td>
                <td>{{ $todo->category?->name ?? 'N/A' }}</td>
                <td>{{ $todo->status }}</td>
                <td>{{ $todo->priority }}</td>
                <td>{{ $todo->due_date }}</td>
                <td>{{ $todo->completed_at }}</td>
                <td>{{ $todo->is_starred ? 'Yes' : 'No' }}</td>
                <td>
                    <form action="{{ route('todos.check', $todo->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="checkbox" name="checked" value="1" {{ $todo->status == 'completed' ? 'checked' : '' }} onchange="this.form.submit()">
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{ $todos->appends(request()->query())->links('pagination::bootstrap-5')  }}

@endsection
