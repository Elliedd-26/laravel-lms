@extends('layouts.admin')

@section('content')
<h2 class="mb-4">Student Details</h2>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">{{ $student->name }}</h5>
        <p class="card-text"><strong>Email:</strong> {{ $student->email }}</p>
        <p class="card-text"><strong>Age:</strong> {{ $student->age }}</p>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>
@endsection
