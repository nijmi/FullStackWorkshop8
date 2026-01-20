@extends('layouts.master')

@section('content')

<form method="post" action="?page=update&id={{ $student['id'] }}">
<input type="text" name="name" value="{{ $student['name'] }}"><br>
<input type="email" name="email" value="{{ $student['email'] }}"><br>
<input type="text" name="course" value="{{ $student['course'] }}"><br>
<button>Update</button>
</form>

@endsection
