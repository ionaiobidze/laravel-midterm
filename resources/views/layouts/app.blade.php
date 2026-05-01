<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Tasks') · KIU</title>
  <link rel="icon" type="image/svg+xml" href="/favicon.svg">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;550;600;700&display=swap">
  <link rel="stylesheet" href="/css/hig.css">
</head>
<body>

<nav class="hig-navbar">
  <div class="hig-navbar-inner">
    <a href="{{ route('tasks.index') }}" class="hig-navbar-brand">KIU Student Task Manager</a>
    <a href="{{ route('tasks.create') }}" class="btn-hig btn-primary">
      <svg width="13" height="13" viewBox="0 0 16 16" fill="none" aria-hidden="true">
        <path d="M8 3V13M3 8H13" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
      </svg>
      New Task
    </a>
  </div>
</nav>

<main class="hig-container" style="padding-bottom: 48px;">

  @if(session('success'))
  <div class="hig-flash hig-flash-success mt-4" role="alert">
    <span>{{ session('success') }}</span>
    <button class="hig-flash-close" onclick="this.parentElement.remove()" aria-label="Dismiss">&times;</button>
  </div>
  @endif

  @if(session('error'))
  <div class="hig-flash hig-flash-error mt-4" role="alert">
    <span>{{ session('error') }}</span>
    <button class="hig-flash-close" onclick="this.parentElement.remove()" aria-label="Dismiss">&times;</button>
  </div>
  @endif

  @yield('content')
</main>

<footer class="hig-footer">KIU · Student Task Manager</footer>

</body>
</html>
