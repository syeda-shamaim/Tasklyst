{{--
    Shared layout for the custom error pages (403, 404, 419, 500).
    Laravel automatically uses resources/views/errors/{status code}.blade.php
    when that error happens, instead of its default error page.
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 py-5 text-center">
                <i class="bi @yield('icon') display-1 text-secondary"></i>
                <h1 class="h2 mt-3">@yield('title')</h1>
                <p class="text-muted mb-4">@yield('message')</p>

                <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                    <i class="bi bi-house"></i> Go to Dashboard
                </a>
                <a href="{{ url()->previous() }}" class="btn btn-link">Go back</a>

                <p class="text-muted small mt-4 mb-0">Error code: @yield('code')</p>
            </div>
        </div>
    </div>
</body>
</html>
