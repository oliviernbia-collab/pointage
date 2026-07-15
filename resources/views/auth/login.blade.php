<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Pointage SHINYGOLD-CI</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="page-connexion">
    <div class="carte-connexion">
        <div class="logo"><i class="fa-solid fa-clock"></i></div>
        <h1>Pointage en ligne</h1>
        <p class="sous-titre">SHINYGOLD-CI</p>

        @if($errors->any())
            <div class="alerte alerte-danger">
                <i class="fa-solid fa-circle-exclamation"></i>
                <div>{{ $errors->first() }}</div>
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf
            <div class="groupe-champ champ-icone">
                <label for="email">Adresse e-mail</label>
                <i class="fa-solid fa-envelope"></i>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="vous@shinygold-ci.com">
            </div>

            <div class="groupe-champ champ-icone champ-mot-de-passe">
                <label for="password">Mot de passe</label>
                <i class="fa-solid fa-lock"></i>
                <input type="password" id="password" name="password" required placeholder="••••••••">
                <button type="button" class="btn-oeil" data-cible="password" tabindex="-1">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>

            <button type="submit" class="btn btn-primaire btn-large">
                <i class="fa-solid fa-right-to-bracket"></i> Se connecter
            </button>
        </form>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
