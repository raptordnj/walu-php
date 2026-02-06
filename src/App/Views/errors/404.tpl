@extends('layouts/base')

@section('content')
  <h1 class="title">Page Not Found</h1>
  <p class="subtitle">The page you requested could not be found.</p>
  @isset($trace_id)
    <p class="subtitle">Error ID: {{ $trace_id }}</p>
  @endisset
@endsection
