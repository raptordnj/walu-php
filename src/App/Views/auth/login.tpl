@extends('layouts/base')

@section('content')
  <h1 class="title">Login</h1>
  <p class="subtitle">Welcome back. Sign in to continue.</p>

  @if(!empty($errors))
    <div class="errors">
      @foreach($errors as $field => $messages)
        @foreach($messages as $message)
          <div>{{ $message }}</div>
        @endforeach
      @endforeach
    </div>
  @endif

  <form method="post" action="/login" class="card">
    <label>Email</label>
    <input class="form-control" type="email" name="email" value="{{ $old['email'] ?? '' }}" required>

    <label>Password</label>
    <input class="form-control" type="password" name="password" required>

    <button class="button" type="submit">Login</button>
  </form>
@endsection
