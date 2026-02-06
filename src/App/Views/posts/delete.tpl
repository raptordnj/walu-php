@extends('layouts/base')

@section('content')
  <h1 class="title">Delete Post</h1>
  <div class="card">
    <p>Are you sure you want to delete "{{ $post['title'] ?? 'this post' }}"?</p>
    <form method="post" action="/posts/{{ $post['id'] }}/delete">
      <button class="button" type="submit">Yes, delete</button>
      <a class="button secondary" href="/posts/{{ $post['id'] }}">Cancel</a>
    </form>
  </div>
@endsection
