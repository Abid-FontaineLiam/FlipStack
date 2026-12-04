<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'FlipStack' }} — FlipStack</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body>
    <header class="site-header">
        <nav class="nav">
            <a href="/" class="brand">FlipStack</a>
            <a href="/">Accueil</a>
            <a href="/decks">Paquets</a>

            <div class="nav-right">
                @if (Auth::check())
                    <a href="/dashboard">Mes paquets</a>
                    <a href="/decks/create" class="btn btn-small">Nouveau paquet</a>
                    <span class="user">{{ Auth::user()->name }}</span>
                    <form method="POST" action="/logout" class="inline">
                        @csrf
                        <button type="submit" class="btn btn-small btn-ghost">Déconnexion</button>
                    </form>
                @else
                    <a href="/login">Connexion</a>
                    <a href="/register" class="btn btn-small">Inscription</a>
                @endif
            </div>
        </nav>
    </header>

    <main class="container">
        {{ $slot }}
    </main>

    <footer class="site-footer">
        FlipStack — projet Laravel S5
    </footer>
</body>
</html>
