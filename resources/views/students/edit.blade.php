@extends('layouts.admin')

@section('content')
<h2 class="mb-4">Edit Student</h2>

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

<form action="{{ route('students.update', $student->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="name" class="form-label">Name:</label>
        <input 
            type="text" 
            name="name" 
            id="name"
            class="form-control" 
            value="{{ old('name', $student->name) }}" 
            required
        >
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email:</label>
        <input 
            type="email" 
            name="email" 
            id="email"
            class="form-control" 
            value="{{ old('email', $student->email) }}" 
            required
        >
    </div>

    <div class="mb-3">
        <label for="age" class="form-label">Age:</label>
        <input 
            type="number" 
            name="age" 
            id="age"
            class="form-control" 
            value="{{ old('age', $student->age) }}" 
            required
        >
    </div>

<div class="mb-3">
    <label class="form-label">Select Courses:</label>
    @foreach ($courses as $course)
        <div class="form-check">
            <input 
                class="form-check-input"
                type="checkbox" 
                name="courses[]" 
                value="{{ $course->id }}"
                id="course_{{ $course->id }}"
                {{ in_array($course->id, old('courses', $student->courses->pluck('id')->toArray())) ? 'checked' : '' }}
            >
            <label class="form-check-label" for="course_{{ $course->id }}">
                {{ $course->name }}
            </label>
        </div>
    @endforeach
</div>
