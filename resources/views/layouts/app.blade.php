{{--
    Main layout for logged-in users.
    It contains the top navbar, the sidebar and the main content area.
    Child views fill the content area with @section('content').

    On small screens the sidebar is hidden and opened with the menu button
    (Bootstrap's "collapse" component; no custom JavaScript needed).
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    {{-- Top navbar --}}
    <nav class="navbar navbar-dark bg-dark px-3 sticky-top">
        <div class="d-flex align-items-center">
            {{-- Menu button, only visible on small screens --}}
            <button class="navbar-toggler d-md-none me-2" type="button"
                    data-bs-toggle="collapse" data-bs-target="#sidebar"
                    aria-controls="sidebar" aria-expanded="false" aria-label="Open menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="bi bi-check2-square"></i> {{ config('app.name') }}
            </a>
        </div>

        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('profile.edit') }}" class="text-white small text-decoration-none d-none d-sm-inline">
                <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">

            {{-- Sidebar: "collapse" hides it on phones, "d-md-block" always shows it on bigger screens --}}
            <aside id="sidebar" class="col-md-3 col-lg-2 bg-white border-end py-3 collapse d-md-block">
                <div class="list-group list-group-flush">
                    <a href="{{ route('dashboard') }}"
                       class="list-group-item list-group-item-action {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                    <a href="{{ route('projects.index') }}"
                       class="list-group-item list-group-item-action {{ request()->routeIs('projects.*') ? 'active' : '' }}">
                        <i class="bi bi-folder me-2"></i>Projects
                    </a>
                    <a href="{{ route('tasks.index') }}"
                       class="list-group-item list-group-item-action {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                        <i class="bi bi-list-check me-2"></i>Tasks
                    </a>
                    <a href="{{ route('categories.index') }}"
                       class="list-group-item list-group-item-action {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <i class="bi bi-tags me-2"></i>Categories
                    </a>
                    <a href="{{ route('profile.edit') }}"
                       class="list-group-item list-group-item-action {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <i class="bi bi-person me-2"></i>My Profile
                    </a>
                </div>
            </aside>

            {{-- Main content --}}
            <main class="col-md-9 col-lg-10 py-4 px-md-4" style="min-height: calc(100vh - 56px);">
                @include('partials.alerts')

                {{-- General notice when a form has validation errors (details are shown under each field) --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Please fix the highlighted fields below and try again.
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
