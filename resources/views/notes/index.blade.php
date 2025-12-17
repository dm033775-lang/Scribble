@extends('layouts.bootstrap')

@section('content')
<h1 class="mb-4">My Notes</h1>

<!-- Search Bar -->
<form method="GET" action="{{ route('notes.index') }}" class="mb-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search notes..." class="form-control">
</form>

<a href="{{ route('notes.create') }}" class="btn btn-primary mb-3">Add Note</a>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if ($notes->isEmpty())
    <p>No notes yet!</p>
@else
    <table class="table table-striped table-hover align-middle mb-4">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>
                    <a href="{{ route('notes.index', [
                        'sort' => 'subject',
                        'direction' => request('direction') === 'asc' && request('sort') === 'subject' ? 'desc' : 'asc',
                        'search' => request('search')
                    ]) }}" class="text-white text-decoration-none">
                        Subject
                        @if (request('sort') === 'subject')
                            <small>{{ request('direction') === 'asc' ? '^' : 'v' }}</small>
                        @endif
                    </a>
                </th>
                <th>
                    <a href="{{ route('notes.index', [
                        'sort' => 'period',
                        'direction' => request('direction') === 'asc' && request('sort') === 'period' ? 'desc' : 'asc',
                        'search' => request('search')
                    ]) }}" class="text-white text-decoration-none">
                        Period
                        @if (request('sort') === 'period')
                            <small>{{ request('direction') === 'asc' ? '^' : 'v' }}</small>
                        @endif
                    </a>
                </th>
                <th>Content</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($notes as $index => $note)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $note->title }}</td>
                    <td>
                        <a href="{{ route('notes.show', $note) }}" class="text-decoration-none">
                            {{ $note->subject }}
                        </a>
                    </td>
                    <td>{{ $note->period }}</td>
                    <td>{{ Str::limit($note->content, 80) }}</td>
                    <td class="text-end">
                        <a href="{{ route('notes.edit', $note) }}" class="btn btn-sm btn-warning">Edit</a>

                        <!-- Delete Button triggers modal -->
                        <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal{{ $note->id }}">
                            Delete
                        </button>

                        <!-- Delete Modal -->
                        <div class="modal fade" id="confirmDeleteModal{{ $note->id }}" tabindex="-1" aria-labelledby="confirmDeleteLabel{{ $note->id }}" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="confirmDeleteLabel{{ $note->id }}">Confirm Delete</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Are you sure you want to delete this note?
                                    </div>
                                    <div class="modal-footer">
                                        <form method="POST" action="{{ route('notes.destroy', $note) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                        </form>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="row d-none" id="cardView">
        @foreach ($notes as $note)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $note->title }}</h5>
                        <h6 class="card-subtitle mb-2 text-muted">{{ $note->subject }} ({{ $note->period }})</h6>
                        <p class="card-text">{{ Str::limit($note->content, 120) }}</p>
                        <a href="{{ route('notes.show', $note) }}" class="btn btn-primary btn-sm">View</a>
                        <a href="{{ route('notes.edit', $note) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('notes.destroy', $note) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Are you sure?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ================= PAGINATION ================= --}}
    <div class="pagination-container">
        {{ $notes->onEachSide(1)->links('pagination::bootstrap-4') }}
    </div>
@endif
@endsection
