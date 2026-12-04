@extends("layouts.app")

@section('content')
    <div class="table-responsive">
        <table class="table table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>Title</th>
                    <th>Creation Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tasks as $task)
                    <tr>
                        <td>{{ $task->title }}</td>
                        <td>{{ $task->created_at->format('M j, Y') }}</td>
                        <td>{{ $task->status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan = "3" class = "text-center text-muted">No tasks yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">Create Task</a>
@endsection