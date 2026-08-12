# M01 — Routes & Controllers (débutant)

**Durée** : 50–70 min  
**Livrable** : pages Accueil et À propos via routes nommées

---

## Défi

1. Route `GET /` → `HomeController@index` affiche « Bibliothèque du Savoir ».
2. Route `GET /a-propos` → méthode `about` avec un texte court.
3. Nommez les routes `home` et `about`.
4. Testez dans le navigateur.

---

## Notions clés

```php
// routes/web.php
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');
```

Le contrôleur retourne une **vue** ou une **réponse** :

```php
public function index()
{
    return view('home'); // resources/views/home.blade.php
}
```

---

## Solution guidée

```bash
php artisan make:controller HomeController
```

`app/Http/Controllers/HomeController.php` :

```php
<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'titre' => 'Bibliothèque du Savoir',
        ]);
    }

    public function about()
    {
        return view('about');
    }
}
```

`routes/web.php` :

```php
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/a-propos', [HomeController::class, 'about'])->name('about');
```

Créez `resources/views/home.blade.php` et `about.blade.php` (HTML simple pour l’instant).

Vérifier les routes :

```bash
php artisan route:list
```

---

## Checklist

- [ ] `/` et `/a-propos` fonctionnent
- [ ] `route:list` montre `home` et `about`
- [ ] Je distingue **route** / **contrôleur** / **vue**

## Bonus actif

Ajoutez `GET /contact` qui affiche un formulaire HTML (sans envoi encore).
