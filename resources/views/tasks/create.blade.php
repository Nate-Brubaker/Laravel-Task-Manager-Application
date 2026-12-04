@extends("layouts.app")

@section('content')
    <h1>New Task</h1>
    <form action = "{{ route('tasks.store') }}" method = "POST">
        @csrf
        @include('tasks._form')
        <button type="submit" class="btn btn-primary">Create Task</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection