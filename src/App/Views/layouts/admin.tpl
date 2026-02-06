<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'Admin' }}</title>
  {!! vite('resources/ts/admin/main.ts') !!}
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
  @yield('content')
</body>
</html>
