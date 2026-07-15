<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titre', 'Accueil') - SHINYGOLD-CI</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="entete-publique">
        <div class="entete-publique-barre">
            <a href="{{ route('accueil') }}" class="marque-publique">
                <i class="fa-solid fa-clock"></i> Pointage SHINYGOLD-CI
            </a>

            <button type="button" class="btn-menu-public" aria-label="Ouvrir le menu">
                <i class="fa-solid fa-bars"></i>
            </button>

            <nav class="nav-publique">
                <a href="{{ route('accueil') }}" class="{{ request()->routeIs('accueil') ? 'actif' : '' }}">
                    <i class="fa-solid fa-house"></i> Accueil
                </a>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primaire"><i class="fa-solid fa-gauge"></i> Tableau de bord</a>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-contour" title="Déconnexion">
                            <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primaire"><i class="fa-solid fa-right-to-bracket"></i> Se connecter</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="zone-publique">
        @if(session('succes'))
            <div class="alerte alerte-succes"><i class="fa-solid fa-circle-check"></i> {{ session('succes') }}</div>
        @endif

        @yield('contenu')
    </main>

    <footer class="pied-publique">
        &copy; {{ now()->year }} SHINYGOLD-CI &mdash; Application de pointage en ligne
    </footer>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
