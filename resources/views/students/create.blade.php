@extends('layouts.admin')

@section('content')
<h2 class="mb-4">Add New Student</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Please fix the following errors:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('students.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Name:</label>
        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
    </div>
    <div class="mb-3">
        <label>Email:</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
    </div>
    <div class="mb-3">
        <label>Age:</label>
        <input type="number" name="age" class="form-control" value="{{ old('age') }}" required>
    </div>
    <label>Select Courses:</label>
@foreach ($courses as $course)
    <div>
        <input 
            type="checkbox" 
            name="courses[]" 
            value="{{ $course->id }}"
            {{ isset($student) && $student->courses->contains($course->id) ? 'checked' : '' }}
        >
        {{ $course->name }}
    </div>
@endforeach
    <button type="submit" class="btn btn-success">Create</button>
    <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
