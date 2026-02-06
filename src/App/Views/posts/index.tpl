@extends('layouts/base')

@section('content')
  <h1 class="title">Posts</h1>
  <p class="subtitle">Recent posts from the database.</p>

  @if (empty($posts))
    <div class="card">No posts yet. <a href="/posts/create">Create one</a>.</div>
  @else
    @foreach ($posts as $post)
      <div class="card">
        <h2>{{ $post['title'] ?? 'Untitled' }}</h2>
        <p>{{ $post['body'] ?? '' }}</p>
        <a class="button" href="/posts/{{ $post['id'] }}">View</a>
        <a class="button secondary" href="/posts/{{ $post['id'] }}/edit">Edit</a>
      </div>
    @endforeach
  @endif
@endsection
