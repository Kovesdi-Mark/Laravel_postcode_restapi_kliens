<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+" crossorigin="anonymous"></script>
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

                <a href="{{ route('show-login-form') }}" class="nav-link">
                    <span>👤</span>
                    Bejelentkezés
                </a>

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