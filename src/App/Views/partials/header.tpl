<header class="container nav">
  <div><strong>Walu</strong> <small class="subtitle">{{ $title ?? '' }}</small></div>
  <nav>
    <a href="/">Home</a>
    <a href="/posts">Posts</a>
    <a href="/posts/create">New Post</a>
    @if(sentinel()->hasPermission('admin.access'))
      <a href="/admin">Admin</a>
    @endif
    @if(isset($auth_user) && $auth_user)
      <span>Hi {{ $auth_user['name'] ?? 'User' }}</span>
      <form method="post" action="/logout" style="display:inline">
        <button class="button secondary" type="submit">Logout</button>
      </form>
    @else
      <a href="/login">Login</a>
      <a href="/register">Register</a>
    @endif
  </nav>
</header>
