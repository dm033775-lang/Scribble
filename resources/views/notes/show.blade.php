@extends('layouts.bootstrap')

@section('content')
<div class="container-fluid mt-4">
    <div class="row">
        <!-- Sidebar -->
        <div id="sidebar" class="col-md-3 border-end">
            <h5 class="mb-2">My Notes</h5>

            @foreach ($folders as $folder)
                <h6 class="mt-3">{{ $folder->name }}</h6>

                <div class="list-group mb-2">
                    @foreach ($folder->notes as $n)
                        <a href="{{ route('notes.show', $n) }}"
                           class="list-group-item list-group-item-action {{ $n->id === $note->id ? 'active' : '' }}">
                            {{ $n->subject }} - {{ Str::limit($n->title, 30) }}
                        </a>
                    @endforeach
                </div>
            @endforeach
        </div>

        <!-- Main content -->
        <div class="col-md-9" id="mainContent">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <!-- Toggle button -->
                <button id="toggleSidebar" class="btn btn-sm btn-outline-secondary me-2">Hide Sidebar</button>

                <div>
                    <!-- Back button -->
                    <a href="{{ $note->folder_id ? route('folders.show', $note->folder_id) : route('folders.index') }}"
                       class="btn btn-secondary me-2">
                        Back
                    </a>

                    <!-- Edit / Delete -->
                    <a href="{{ route('notes.edit', $note) }}" class="btn btn-warning me-1">Edit</a>
                    <form action="{{ route('notes.destroy', $note) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Are you sure you want to delete this note?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>

            <!-- Note content -->
            <div class="card p-4 shadow-sm">
                <h4>{{ $note->subject }} ({{ $note->period }})</h4>
                <div class="mt-3 border rounded p-3 bg-light">
                    {!! $note->content !!}
                </div>

                @if($note->attachment)
                    <div class="mt-3">
                        <strong>Attachment:</strong>
                        <a href="{{ asset('storage/' . $note->attachment) }}" target="_blank">
                            {{ basename($note->attachment) }}
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Sidebar toggle script -->
<script>
    const toggleBtn = document.getElementById('toggleSidebar');
    const sidebar = document.getElementById('sidebar');
    const main = document.getElementById('mainContent');

    toggleBtn.addEventListener('click', function () {
        if (sidebar.style.display === 'none') {
            sidebar.style.display = 'block';
            main.classList.remove('col-md-12');
            main.classList.add('col-md-9');
            toggleBtn.textContent = 'Hide Sidebar';
        } else {
            sidebar.style.display = 'none';
            main.classList.remove('col-md-9');
            main.classList.add('col-md-12');
            toggleBtn.textContent = 'Show Sidebar';
        }
    });
</script>
@endsection
