@extends('layouts/base')

@section('content')
  <h1 class="title">Access Denied</h1>
  <p class="subtitle">You don’t have permission to access this page.</p>
  @isset($trace_id)
    <p class="subtitle">Error ID: {{ $trace_id }}</p>
  @endisset
@endsection
