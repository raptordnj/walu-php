@extends('layouts/base')

@section('content')
  <h1 class="title">Register</h1>
  <p class="subtitle">Create your account to get started.</p>

  @if(!empty($errors))
    <div class="errors">
      @foreach($errors as $field => $messages)
        @foreach($messages as $message)
          <div>{{ $message }}</div>
        @endforeach
      @endforeach
    </div>
  @endif

  <form method="post" action="/register" class="card">
    <label>Name</label>
    <input class="form-control" type="text" name="name" value="{{ $old['name'] ?? '' }}" required>

    <label>Email</label>
    <input class="form-control" type="email" name="email" value="{{ $old['email'] ?? '' }}" required>

    <label>Password</label>
    <input class="form-control" type="password" name="password" required>

    <button class="button" type="submit">Register</button>
  </form>
@endsection
