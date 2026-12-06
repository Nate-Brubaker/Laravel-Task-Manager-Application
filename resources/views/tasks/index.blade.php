@extends('layouts.app')

@section('content')
    <div class="table-responsive">
        <table class="table table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>Title</th>
                    <th>Creation Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tasks as $task)
                    <tr class="{{ $task->status === 'completed' ? 'text-muted' : '' }}">
                        <td>{{ $task->title }}</td>
                        <td>{{ $task->created_at->format('M j, Y') }}</td>
                        <td>
                            @if ($task->status === 'completed')
                                <span class="badge badge-success">Completed</span>
                            @else
                                <span class="badge badge-warning">Pending</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('tasks.toggle', $task) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-success">
                                    {{ $task->status === 'completed' ? 'Mark Pending' : 'Mark Completed' }}
                                </button>
                            </form>
                            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <button type="button" class="btn btn-sm btn-outline-danger"
                                data-toggle="modal" data-target="#deleteModal-{{ $task->id }}">
                                Delete
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan = "4" class = "text-center text-muted">No tasks yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Delete confirmation modals --}}
    @foreach($tasks as $task)
        <div class="modal fade" id="deleteModal-{{ $task->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Delete Task</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to delete <strong>{{ $task->title }}</strong>? This cannot be undone.
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    {{ $tasks->links('pagination::bootstrap-4') }}
    <a href="{{ route('tasks.create') }}" class="btn btn-primary">Create Task</a>
@endsection