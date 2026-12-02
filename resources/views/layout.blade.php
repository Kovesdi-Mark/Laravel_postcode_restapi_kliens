<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <title>Postoffice</title>
</head>
<body>
    <header class="site-header">
        <div class="header-container">
    
            <a href="{{ route('home') }}" class="logo">
                <span class="logo-icon">✉</span>
                <span class="logo-text">PostOffice</span>
            </a>
    
            <nav class="main-nav">
                <a class="nav-link">
                    <span>🏙️</span>
                    Városok
                </a>
    
                <a href="{{ route('counties.index') }}" class="nav-link">
                    <span>🗺️</span>
                    Megyék
                </a>

                @if (!session('api_token'))
                <a href="{{ route('show-login-form') }}" class="nav-link">
                    <span>👤</span>
                    Bejelentkezés
                </a>
                @endif

                @if (session('api_token'))
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-link">Kijelentkezés</button>
                </form>
                @endif

            </nav>
    
            <div class="header-title">
                @yield('title')
            </div>
    
        </div>
    </header>
    <main>
        @yield('content')
    </main>
    <footer>

    </footer>
</body>
</html>