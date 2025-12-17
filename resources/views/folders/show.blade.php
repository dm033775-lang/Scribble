@extends('layouts.bootstrap')

@section('content')
<h2 class="mb-4">{{ $folder->name }}</h2>

<a href="{{ route('notes.create', ['folder' => $folder->id]) }}" class="btn btn-primary mb-3">
    Create Note
</a>

@if ($notes->isEmpty())
    <p>No notes in this folder.</p>
@else
    <div class="list-group">
        @foreach ($notes as $note)
            <div class="card mb-2">
                <div class="card-body">
                    <h5 class="mb-1">
                        <a href="{{ route('notes.show', $note) }}" class="text-decoration-none">
                            {{ $note->title }}
                        </a>
                    </h5>

                    <small class="text-muted d-block mb-2">{{ $note->subject }}</small>

                    @if($note->attachment)
                        <div class="mb-2">
                            <strong>Attachment:</strong>
                            <a href="{{ asset('storage/' . $note->attachment) }}" target="_blank">
                                {{ basename($note->attachment) }}
                            </a>
                        </div>
                    @endif

                    <a href="{{ route('notes.edit', $note) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('notes.destroy', $note) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Are you sure you want to delete this note?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@endif

<a href="{{ route('folders.index') }}" class="btn btn-secondary mt-3">
    ← Back to folders
</a>
@endsection
