<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Мои Рецепты')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background-color: #1a1a1a; 
            color: #e0e0e0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar {
            background: linear-gradient(135deg, #2d2d2d 0%, #1a1a1a 100%) !important;
            border-bottom: 2px solid #404040;
        }
        .card {
            background-color: #2d2d2d;
            border: 1px solid #404040;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
        }
        .card-title {
            color: #ffffff;
        }
        .form-check-label {
            color: #cccccc;
        }
        .text-muted {
            color: #999999 !important;
        }
        .badge {
            font-weight: 500;
        }
        .recipe-img { 
            height: 200px; 
            object-fit: cover;
            filter: brightness(0.9);
        }
        footer {
            background-color: #0d0d0d;
            border-top: 1px solid #404040;
            color: #888;
        }
        a {
            color: #4da6ff;
        }
        a:hover {
            color: #66b3ff;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">RecipeBook</a>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <footer class="text-center py-4 mt-5">
        <p class="mb-0">&copy; 2026 RecipeBook. Все права защищены.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>