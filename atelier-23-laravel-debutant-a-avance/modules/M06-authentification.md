# M06 — Authentification (intermédiaire)

**Durée** : 70–90 min  
**Livrable** : inscription / connexion / déconnexion (Breeze ou Auth manuel)

---

## Défi

1. Installez **Laravel Breeze** (Blade) **ou** construisez un auth minimal (sessions).
2. Protégez les routes CRUD livres : seuls les utilisateurs connectés y accèdent.
3. Affichez le nom de l’utilisateur dans le layout.

---

## Notions clés

Avec Breeze (recommandé pour aller vite) :

```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install && npm run build
php artisan migrate
```

Middleware `auth` :

```php
Route::middleware('auth')->group(function () {
    Route::resource('books', BookController::class);
});
```

Équivalent de vos ateliers 11 / 18 : session + `password_hash` gérés par Laravel (`Hash` / `Auth`).

---

## Solution guidée (repères)

- Modèle `User` déjà fourni par Laravel.
- Vues auth générées par Breeze dans `resources/views/auth/`.
- Helper `auth()->user()` / `@auth` / `@guest` en Blade.

```blade
@auth
    <span>{{ auth()->user()->name }}</span>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Déconnexion</button>
    </form>
@endauth
```

---

## Checklist

- [ ] Je peux m’inscrire et me connecter
- [ ] `/books` redirige vers login si non connecté
- [ ] Déconnexion fonctionne

## Lien fil rouge

Ajoutez les champs `prenom`, `telephone`, `role` à `users` (migration) — utilisés en M07.
