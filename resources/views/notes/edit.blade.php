@extends('layouts.bootstrap')

@section('content')
<div class="container mt-4">
    <h2>Edit Note</h2>

    <form action="{{ route('notes.update', $note) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Folder ID -->
        <input type="hidden" name="folder_id" value="{{ $note->folder_id }}">

        <!-- Year / Semester -->
        <div class="mb-3">
            <label class="form-label fw-bold">Year / Semester</label>
            <input type="text" class="form-control" value="Year {{ $year }} / Semester {{ $semester }}" readonly>
        </div>

        <!-- Subject Selection -->
        <div class="mb-3">
            <label for="subject" class="form-label fw-bold">Subject</label>
            <select name="subject" id="subject" class="form-select" required>
                @foreach($subjects as $subject)
                    <option value="{{ $subject }}" {{ old('subject', $note->subject) == $subject ? 'selected' : '' }}>
                        {{ $subject }}
                    </option>
                @endforeach
                <option value="Other" {{ old('subject', $note->subject) == 'Other' ? 'selected' : '' }}>Other</option>
            </select>
            <input type="text" name="subject_other" id="subject_other" class="form-control mt-2" placeholder="Enter subject" style="display:none;" 
                value="{{ old('subject_other', $note->subject == 'Other' ? $note->subject : '') }}">
        </div>

        <!-- Submission Period -->
        <div class="mb-3">
            <label for="period" class="form-label fw-bold">Submission Period</label>
            <select name="period" id="period" class="form-select" required>
                <option value="Prelim" {{ old('period', $note->period) == 'Prelim' ? 'selected' : '' }}>Prelim</option>
                <option value="Midterm" {{ old('period', $note->period) == 'Midterm' ? 'selected' : '' }}>Midterm</option>
                <option value="Semi-finals" {{ old('period', $note->period) == 'Semi-finals' ? 'selected' : '' }}>Semi-finals</option>
                <option value="Finals" {{ old('period', $note->period) == 'Finals' ? 'selected' : '' }}>Finals</option>
            </select>
        </div>

        <!-- Title -->
        <div class="mb-3">
            <label for="title" class="form-label fw-bold">Title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $note->title) }}" required>
        </div>

        <!-- Note Content -->
        <div class="mb-3">
            <label for="content" class="form-label fw-bold">Note Content</label>
            <textarea name="content" id="noteContent" class="form-control" rows="6" required>{{ old('content', $note->content) }}</textarea>
        </div>

        <!-- Attach File -->
<div class="mb-3">
    <label for="attachment" class="form-label fw-bold">Attach File</label>
    
    <!-- Show current attachment -->
    @if($note->attachment)
        <div class="mb-2">
            Current file: 
            <a href="{{ asset('storage/' . $note->attachment) }}" target="_blank">
                {{ basename($note->attachment) }}
            </a>
        </div>
    @endif

    <!-- File input to replace -->
    <input type="file" name="attachment" id="attachment" class="form-control">
</div>


        <!-- Submit -->
        <button type="submit" class="btn btn-success">Update Note</button>
        <a href="{{ $note->folder_id ? route('folders.show', $note->folder_id) : route('folders.index') }}" class="btn btn-secondary ms-2">
            Cancel
        </a>
    </form>
</div>

<!-- CKEditor -->
<script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('noteContent');

    // Show/hide "Other" subject input
    const subjectSelect = document.getElementById('subject');
    const subjectOther = document.getElementById('subject_other');

    function toggleSubjectOther() {
        if (subjectSelect.value === 'Other') {
            subjectOther.style.display = 'block';
            subjectOther.required = true;
        } else {
            subjectOther.style.display = 'none';
            subjectOther.required = false;
        }
    }

    // Initial check
    toggleSubjectOther();

    // Listen for changes
    subjectSelect.addEventListener('change', toggleSubjectOther);
</script>
@endsection
