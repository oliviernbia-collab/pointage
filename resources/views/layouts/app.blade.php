<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titre', 'Pointage') - SHINYGOLD-CI</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="layout">
        <aside class="sidebar">
            <div class="marque">
                <i class="fa-solid fa-clock"></i>
                <span>Pointage SHINYGOLD-CI</span>
            </div>
            <nav>
                <a href="{{ route('accueil') }}" class="{{ request()->routeIs('accueil') ? 'actif' : '' }}">
                    <i class="fa-solid fa-house"></i> Accueil
                </a>

                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'actif' : '' }}">
                    <i class="fa-solid fa-gauge"></i> Tableau de bord
                </a>

                @if(auth()->user()->isEmploye())
                    <a href="{{ route('absences.index') }}" class="{{ request()->routeIs('absences.*') ? 'actif' : '' }}">
                        <i class="fa-solid fa-plane-departure"></i> Mes absences
                    </a>
                @endif

                @if(auth()->user()->isAdmin() || auth()->user()->isManager())
                    <a href="{{ route('absences.index') }}" class="{{ request()->routeIs('absences.*') ? 'actif' : '' }}">
                        <i class="fa-solid fa-plane-departure"></i> Absences
                    </a>
                    <a href="{{ route('rapports.index') }}" class="{{ request()->routeIs('rapports.*') ? 'actif' : '' }}">
                        <i class="fa-solid fa-file-lines"></i> Rapports
                    </a>
                @endif

                @if(auth()->user()->isAdmin())
                    <a href="{{ route('employes.index') }}" class="{{ request()->routeIs('employes.*') ? 'actif' : '' }}">
                        <i class="fa-solid fa-users"></i> Employés
                    </a>
                    <a href="{{ route('departments.index') }}" class="{{ request()->routeIs('departments.*') ? 'actif' : '' }}">
                        <i class="fa-solid fa-building"></i> Départements
                    </a>
                    <a href="{{ route('actualites.index') }}" class="{{ request()->routeIs('actualites.*') ? 'actif' : '' }}">
                        <i class="fa-solid fa-newspaper"></i> Actualités
                    </a>
                    <a href="{{ route('parametres.edit') }}" class="{{ request()->routeIs('parametres.*') ? 'actif' : '' }}">
                        <i class="fa-solid fa-gear"></i> Paramètres
                    </a>
                @endif
            </nav>
        </aside>

        <div class="contenu">
            <header class="topbar">
                <div class="titre-page">
                    <button type="button" class="btn-icone-menu"><i class="fa-solid fa-bars"></i></button>
                    <span>@yield('titre', 'Tableau de bord')</span>
                </div>
                <div class="utilisateur">
                    <div class="texte-attenue" style="text-align:right;">
                        <div style="color: var(--texte); font-weight:600;">{{ auth()->user()->name }}</div>
                        <span class="badge badge-{{ auth()->user()->role }}">{{ ucfirst(auth()->user()->role) }}</span>
                    </div>
                    <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-contour" title="Déconnexion">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </button>
                    </form>
                </div>
            </header>

            <main class="zone-principale">
                @if(session('succes'))
                    <div class="alerte alerte-succes"><i class="fa-solid fa-circle-check"></i> {{ session('succes') }}</div>
                @endif

                @if($errors->any())
                    <div class="alerte alerte-danger">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <div>
                            @foreach($errors->all() as $erreur)
                                <div>{{ $erreur }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @yield('contenu')
            </main>
        </div>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
