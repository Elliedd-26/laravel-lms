@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>Edit Course</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> Please fix the following errors:
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('courses.update', $course) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Name:</label>
            <input type="text" name="name" class="form-control" value="{{ $course->name }}" required>
        </div>
        <div class="mb-3">
            <label>Description:</label>
            <textarea name="description" class="form-control" rows="4">{{ $course->description }}</textarea>
        </div>

            <div class="mb-3">
    <label for="professor_id" class="form-label">Assign Professor:</label>
    <select name="professor_id" id="professor_id" class="form-select">
        <option value="">-- Select Professor --</option>
        @foreach ($professors as $professor)
          <option 
            value="{{ $professor->id }}"
            {{ (old('professor_id') == $professor->id || (isset($course) && $course->professor_id == $professor->id)) ? 'selected' : '' }}>
            {{ $professor->name }}
          </option>
        @endforeach
    </select>
    </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
