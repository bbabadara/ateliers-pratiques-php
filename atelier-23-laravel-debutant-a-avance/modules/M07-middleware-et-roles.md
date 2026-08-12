# M07 — Middleware & rôles (intermédiaire)

**Durée** : 80–100 min  
**Livrable** : rôles Admin / Bibliothécaire / Lecteur + middleware

---

## Défi

Comme dans le TP fil rouge et l’atelier 12 :

1. Colonne `role` sur `users` : `admin`, `bibliothecaire`, `lecteur`.
2. Middleware `EnsureUserHasRole`.
3. Seuls Admin et Bibliothécaire peuvent créer/modifier/supprimer des livres.
4. Les Lecteurs peuvent seulement consulter la liste.

---

## Notions clés

```bash
php artisan make:middleware EnsureUserHasRole
```

Enregistrement (Laravel 11+) dans `bootstrap/app.php` :

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'role' => \App\Http\Middleware\EnsureUserHasRole::class,
    ]);
})
```

```php
public function handle(Request $request, Closure $next, string ...$roles)
{
    $user = $request->user();
    if (!$user || !in_array($user->role, $roles, true)) {
        abort(403);
    }
    return $next($request);
}
```

Routes :

```php
Route::get('/books', [BookController::class, 'index'])->middleware('auth');

Route::middleware(['auth', 'role:admin,bibliothecaire'])->group(function () {
    Route::resource('books', BookController::class)->except(['index', 'show']);
});
```

---

## Solution guidée (seed)

```bash
php artisan make:seeder UserSeeder
```

Créez 3 comptes de démo (mots de passe hashés avec `Hash::make`).

Dans Blade :

```blade
@if(auth()->user()?->role === 'admin')
    <a href="{{ route('books.create') }}">Nouveau livre</a>
@endif
```

---

## Checklist

- [ ] Lecteur → 403 sur `/books/create`
- [ ] Bibliothécaire → CRUD OK
- [ ] Admin → CRUD OK
- [ ] Page 403 personnalisée (optionnel)

## Réflexion

Middleware Laravel vs votre classe `Middleware` de l’atelier 12 : quelles différences d’API ?
