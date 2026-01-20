@extends('layouts.master')

@section('content')

<form method="post" action="?page=store">
<input type="text" name="name" placeholder="Name"><br>
<input type="email" name="email" placeholder="Email"><br>
<input type="text" name="course" placeholder="Course"><br>
<button>Save</button>
</form>

@endsection
