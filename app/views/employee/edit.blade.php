@extends('layout')

@section('title', 'Edit Employee')

@section('content')
@if($employee)
<form method="post" action="index.php?action=update">
    <input type="hidden" name="id" value="{{ $employee['id'] }}">
    <input name="name" value="{{ $employee['name'] }}" required><br><br>
    <input name="title" value="{{ $employee['title'] }}" required><br><br>
    <input name="skills" value="{{ $employee['skills'] }}" required><br><br>
    <button type="submit">Update</button>
</form>
@else
<p>Employee not found.</p>
@endif
@endsection
