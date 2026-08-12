# M10 — API REST & Sanctum (avancé)

**Durée** : 100–120 min  
**Livrable** : API JSON livres + auth token (lien ateliers 19 & 22)

---

## Défi

1. Installez **Laravel Sanctum**.
2. Endpoints :
   - `POST /api/login` → token
   - `GET /api/books` → liste (publique ou auth)
   - `POST /api/books` → création (admin/biblio + auth)
   - `POST /api/logout` → révocation token
3. Format JSON homogène : `{ "data": … }` / `{ "error": …, "code": … }`.
4. Testez avec `curl` ou Thunder Client.

---

## Notions clés

```bash
composer require laravel/sanctum
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
```

Sur `User` : `use HasApiTokens;`

```php
// routes/api.php
Route::post('/login', [AuthApiController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/books', [BookApiController::class, 'index']);
    Route::post('/books', [BookApiController::class, 'store']);
    Route::post('/logout', [AuthApiController::class, 'logout']);
});
```

Login :

```php
$token = $user->createToken('api')->plainTextToken;
return response()->json(['data' => ['token' => $token, 'user' => $user]]);
```

Appel :

```bash
curl -H "Authorization: Bearer VOTRE_TOKEN" http://127.0.0.1:8000/api/books
```

---

## Solution guidée (réponse uniforme)

Trait ou helper :

```php
return response()->json(['data' => $books]);
return response()->json(['error' => 'Non autorisé', 'code' => 403], 403);
```

Resources Eloquent (optionnel) :

```bash
php artisan make:resource BookResource
```

---

## Checklist

- [ ] Login renvoie un token
- [ ] Sans token → 401
- [ ] CRUD API aligné sur les rôles
- [ ] Logout invalide le token

## Bonus actif

Ajoutez une page Blade qui charge `/api/books` avec `fetch` (comme atelier 22).
