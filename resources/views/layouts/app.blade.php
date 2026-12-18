<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Laravel Admin')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }

        .navbar-brand {
            font-weight: 700;
        }

        .sidebar {
            min-height: calc(100vh - 56px);
            background: #212529;
        }

        .sidebar a {
            color: #ddd;
            text-decoration: none;
            display: block;
            padding: 12px 18px;
        }

        .sidebar a:hover {
            background: #343a40;
            color: white;
        }

        .content-area {
            padding: 25px;
        }

        .stat-card {
            border: 0;
            border-radius: 12px;
        }
    </style>

    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ url('/home') }}">
            Laravel Admin
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            @auth
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <span class="nav-link">
                            {{ Auth::user()->name }}
                        </span>
                    </li>

                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="btn btn-outline-light btn-sm mt-1">
                                Logout
                            </button>
                        </form>
                    </li>
                </ul>
            @else
                <div class="ms-auto">
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
                        Login
                    </a>
                </div>
            @endauth
        </div>
    </div>
</nav>

@if(auth()->check())
    <div class="container-fluid">
        <div class="row">
            <aside class="col-md-2 sidebar p-0">
                <a href="{{ route('home') }}">Dashboard</a>

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
                    <a href="{{ route('admin.users.index') }}">Manage Users</a>
                @endif
            </aside>

            <main class="col-md-10 content-area">
                @yield('content')
            </main>
        </div>
    </div>
@else
    <main class="container py-5">
        @yield('content')
    </main>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')
</body>
</html>