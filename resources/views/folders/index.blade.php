@extends('layouts.bootstrap')

@section('content')
<h1 class="mb-4">My Folders</h1>

<!-- Create New Folder -->
<form method="POST" action="{{ route('folders.store') }}" class="mb-4 d-flex gap-2">
    @csrf
    <input
        type="text"
        name="name"
        class="form-control"
        placeholder="New folder name"
        required
    >
    <button class="btn btn-primary">
        Create
    </button>
</form>

@if ($folders->isEmpty())
    <p>No folders yet.</p>
@else
    <div class="list-group">
        @foreach ($folders as $folder)
            <div class="d-flex justify-content-between align-items-center mb-1">
                <a href="{{ route('folders.show', $folder) }}"
                   class="list-group-item list-group-item-action flex-grow-1">
                    Folder {{ $folder->name }}
                    <span class="badge bg-secondary ms-2">{{ $folder->notes_count }} notes</span>
                </a>

                <!-- Delete Folder Form -->
                <form action="{{ route('folders.destroy', $folder) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this folder?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm ms-2">Delete</button>
                </form>
            </div>
        @endforeach
    </div>
@endif
@endsection
