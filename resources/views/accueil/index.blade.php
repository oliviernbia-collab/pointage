@extends('layouts.public')

@section('titre', 'Accueil')

@section('contenu')
    <div class="hero-entreprise">
        <h1><i class="fa-solid fa-building-columns"></i> SHINYGOLD-CI</h1>
        <p>
            SHINYGOLD-CI accompagne le développement de ses activités avec rigueur et professionnalisme.
            Cette plateforme de pointage en ligne s'inscrit dans notre démarche de modernisation
            de la gestion du personnel : suivi des présences en temps réel, fiabilité des données
            et gain de temps pour l'ensemble de nos équipes.
        </p>

        <div class="liste-activites">
            <div class="activite-item"><i class="fa-solid fa-gem"></i> Extraction et valorisation</div>
            <div class="activite-item"><i class="fa-solid fa-users"></i> Gestion des ressources humaines</div>
            <div class="activite-item"><i class="fa-solid fa-shield-halved"></i> Sécurité et conformité</div>
            <div class="activite-item"><i class="fa-solid fa-chart-line"></i> Suivi de performance</div>
        </div>
    </div>

    <h2 class="section-titre"><i class="fa-solid fa-newspaper"></i> Actualités de l'entreprise</h2>

    <div class="grille-actualites">
        @forelse($actualites as $actualite)
            <div class="carte-actualite">
                @if($actualite->image)
                    <img src="{{ asset('storage/'.$actualite->image) }}" alt="{{ $actualite->titre }}" class="image-actualite">
                @else
                    <div class="image-actualite-vide"><i class="fa-solid fa-image"></i></div>
                @endif
                <div class="contenu-actualite">
                    <div class="date-actualite"><i class="fa-regular fa-calendar"></i> {{ $actualite->date_publication->format('d/m/Y') }}</div>
                    <h3>{{ $actualite->titre }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit($actualite->description, 140) }}</p>
                </div>
            </div>
        @empty
            <p class="texte-attenue">Aucune actualité publiée pour le moment.</p>
        @endforelse
    </div>

    {{ $actualites->links() }}
@endsection
