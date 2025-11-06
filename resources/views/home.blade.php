@extends('layout')

@section('content')
<div class="text-center mt-5">
    <h1>Welcome to My Blog App</h1>
    <p class="lead">A simple Laravel CRUD project.</p>
    <a href="{{ route('posts.index') }}" class="btn btn-primary">Go to Posts</a>
</div>
@endsection
