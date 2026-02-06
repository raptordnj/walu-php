@extends('layouts/base')

@section('content')
  <h1 class="title">{{ $post['title'] ?? 'Post' }}</h1>
  <div class="card">
    <p>{{ $post['body'] ?? '' }}</p>
  </div>
  <a class="button" href="/posts/{{ $post['id'] }}/edit">Edit</a>
  <a class="button secondary" href="/posts/{{ $post['id'] }}/delete">Delete</a>
@endsection
