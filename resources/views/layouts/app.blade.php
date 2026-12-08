<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titre', 'FitTrack — Ton coach, ton programme, tes résultats')</title>
    <meta name="description" content="@yield('meta_description', 'FitTrack accompagne tes objectifs sportifs avec des programmes structurés et des coachs certifiés.')">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <a class="lien-evitement" href="#contenu">Aller au contenu</a>

    @include('partials.navigation')

    <main id="contenu" class="conteneur page">
        @include('partials.flash')
        @include('partials.erreurs')

        @yield('contenu')
    </main>

    @include('partials.pied-de-page')

    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
