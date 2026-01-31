@extends('layouts.app')
@section('content')
<h1>Todo Details</h1>
<a href="{{ route('todos.index') }}" class="btn btn-dark">Back</a>
<br><br>
<div class="card" style="width: 18rem;">
    <div class="card-body">
        <h5 class="card-title">{{ $todo->title }}</h5>
        <h6 class="card-subtitle mb-2 text-body-secondary">{{ $todo->status }}</h6> 
        <p class="card-text">{{ $todo->description }}</p>
        <p class="card-text">Category ID: {{ $todo->category_id }}</p>
        <p class="card-text">Priority: {{ $todo->priority }}</p>
        <p class="card-text">Due Date: {{ $todo->due_date }}</p>
        <p class="card-text">Completed At: {{ $todo->completed_at }}</p>
        <p class="card-text">Is Starred: {{ $todo->is_starred ? 'Yes' : 'No' }}</p>
        <a href="{{ route('todos.edit', $todo->id) }}" class="btn btn-primary">Edit</a>
        <form action="{{ route('todos.destroy', $todo->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete</button>
@endsection