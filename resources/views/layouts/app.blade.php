<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Navbar gradient */
        .navbar-custom {
            background: linear-gradient(90deg, #4e73df, #1cc88a);
        }
        .navbar-brand {
            font-weight: bold;
            color: white !important;
            font-size: 1.3rem;
        }
        .navbar-brand:hover {
            opacity: 0.9;
        }
        /* Logout button style */
        .btn-outline-danger {
            color: white;
            border-color: white;
        }
        .btn-outline-danger:hover {
            background-color: rgba(255, 255, 255, 0.2);
            border-color: white;
            color: white;
        }
        /* Body background */
        body {
            background-color: #f8f9fc;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom px-4 shadow-sm">
        <a class="navbar-brand" href="#">Dashboard Parhan</a>
        <div class="ms-auto">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-danger btn-sm">Logout</button>
            </form>
        </div>
    </nav>

    <main class="py-4">
        @yield('content')
    </main>
</body>
</html>