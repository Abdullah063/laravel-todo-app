<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top" id="mainNav">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#page-top">Todo App</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive"
      aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    
    <div class="collapse navbar-collapse" id="navbarResponsive">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        @guest
        <li class="nav-item mx-2"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
        <li class="nav-item mx-2"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
        @endguest

        @auth
        <li class="nav-item mx-2"><a class="nav-link" href="{{ route('todos.index') }}">Todos</a></li>
        <li class="nav-item mx-2"><a class="nav-link" href="{{ route('categories.index') }}">Categories</a></li>

        <li class="nav-item mx-2 d-none d-lg-block">
          <form class="d-flex" role="search" method="GET" action="{{ route('todos.index') }}">
            <input class="form-control me-2" type="search" placeholder="Search" name="search" value="{{ request('search') }}">
            <button class="btn btn-light" type="submit">Search</button>
          </form>
        </li>

        <li class="nav-item mx-2">
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-light">Logout ({{ auth()->user()->name }})</button>
          </form>
        </li>
        @endauth
      </ul>
    </div>
  </div>
</nav>
