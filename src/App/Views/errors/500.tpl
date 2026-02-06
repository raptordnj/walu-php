@extends('layouts/base')

@section('content')
  <h1 class="title">Server Error</h1>
  <p class="subtitle">Something went wrong while processing your request.</p>
  @isset($trace_id)
    <p class="subtitle">Error ID: {{ $trace_id }}</p>
  @endisset
@endsection
