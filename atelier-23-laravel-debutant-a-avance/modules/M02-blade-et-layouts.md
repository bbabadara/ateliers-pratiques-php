# M02 — Blade & layouts (débutant)

**Durée** : 60 min  
**Livrable** : layout commun + navigation entre pages

---

## Défi

1. Créez un layout `layouts/app.blade.php` (header + `@yield('content')`).
2. Faites hériter `home` et `about` de ce layout.
3. Affichez une variable `$titre` avec `{{ }}`.
4. Ajoutez un menu avec `route('home')` et `route('about')`.

---

## Notions clés

| Syntaxe Blade | Rôle |
|---------------|------|
| `{{ $var }}` | échappement HTML (XSS) |
| `{!! $html !!}` | HTML brut (à éviter sauf confiance) |
| `@extends` / `@section` / `@yield` | héritage de layouts |
| `@include` | fragment réutilisable |
| `@foreach` / `@if` | structures de contrôle |

---

## Solution guidée

`resources/views/layouts/app.blade.php` :

```blade
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Bibliothèque')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <nav class="bg-indigo-700 text-white px-6 py-4 flex gap-4">
        <a href="{{ route('home') }}">Accueil</a>
        <a href="{{ route('about') }}">À propos</a>
    </nav>
    <main class="max-w-4xl mx-auto p-6">
        @yield('content')
    </main>
</body>
</html>
```

`resources/views/home.blade.php` :

```blade
@extends('layouts.app')

@section('title', $titre)

@section('content')
    <h1 class="text-3xl font-bold">{{ $titre }}</h1>
    <p class="mt-2">Bienvenue dans la bibliothèque numérique.</p>
@endsection
```

---

## Checklist

- [ ] Les deux pages partagent le même menu
- [ ] Le titre de l’onglet change selon la page
- [ ] Aucun HTML dupliqué dans le header

## Réflexion

Comparez Blade à vos `View::render()` de l’atelier 17 : quels avantages gagnez-vous ?
