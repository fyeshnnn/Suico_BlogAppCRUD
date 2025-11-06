@extends('layout')

@section('content')
<div class="container mt-4">
    <h1>{{ $post->title }}</h1>
    <p class="text-muted">Posted on {{ $post->created_at->format('F d, Y') }}</p>

    <div class="card mb-3">
        <div class="card-body">
            <p>{{ $post->body }}</p>
        </div>
    </div>

    <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning">Edit</a>

    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger">Delete</button>
    </form>

    <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back to All Posts</a>
</div>
@endsection
