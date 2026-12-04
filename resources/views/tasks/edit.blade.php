@extends('layouts.app')

@section('content')
    <h1>Edit Task</h1>

    <form action = "{{ route('tasks.update', $task) }}" method = "POST">
        @csrf
        @method('PUT')
        @include('tasks._form')
        <button type="submit" class="btn btn-primary">Edit Task</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection