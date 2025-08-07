<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ecom App')</title>

    {{-- Load compiled CSS/JS from Vite --}}
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>
<body>
    {{-- Navbar --}}
    @include('partials.navbar')

    {{-- Flash Messages --}}
    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
    </div>

    {{-- Main Page Content --}}
    <div class="container mt-4">
        @yield('content')
    </div>
</body>
</html>
