@extends('layouts.app')
@section('title', 'Edit Student')

@section('content')
<h1>Edit Student</h1>

<form action="/students/{{ $student->id }}" method="POST">
    @method('PUT')
    @include('student._form')
    <button type="submit">Update Student</button>
</form>

<br>
<a href="/students">Back to Students</a>
@endsection
