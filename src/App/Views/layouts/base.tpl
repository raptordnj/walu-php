<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'Walu' }}</title>
  {!! vite('resources/ts/main.ts') !!}
</head>
<body>
  @include('partials/header')
  <main class="container">
    @yield('content')
  </main>
  <div class="container footer">Walu PHP Framework</div>
</body>
</html>
