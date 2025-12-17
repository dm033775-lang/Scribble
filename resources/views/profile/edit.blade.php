@extends('layouts.bootstrap')

@section('content')
<div class="container mt-4">
    <h2>Edit Profile</h2>

    <form action="{{ route('profile.update') }}" method="POST">
    @csrf
    @method('PATCH')

    <div class="mb-3">
    <label class="form-label fw-bold">Year Level</label>
    <select name="year_level" class="form-select">
        <option value="1" {{ old('year_level', auth()->user()->year_level) == 1 ? 'selected' : '' }}>1st Year</option>
        <option value="2" {{ old('year_level', auth()->user()->year_level) == 2 ? 'selected' : '' }}>2nd Year</option>
        <option value="3" {{ old('year_level', auth()->user()->year_level) == 3 ? 'selected' : '' }}>3rd Year</option>
        <option value="4" {{ old('year_level', auth()->user()->year_level) == 4 ? 'selected' : '' }}>4th Year</option>
    </select>
</div>

<div class="mb-3">
    <label class="form-label fw-bold">Semester</label>
    <select name="semester" class="form-select">
        <option value="1" {{ old('semester', auth()->user()->semester) == 1 ? 'selected' : '' }}>1st Semester</option>
        <option value="2" {{ old('semester', auth()->user()->semester) == 2 ? 'selected' : '' }}>2nd Semester</option>
    </select>
</div>



        <button type="submit" class="btn btn-primary">Save Changes</button>
    </form>
</div>
@endsection
