# Atelier 10 — Autoloading

**Objectif** : charger automatiquement les classes sans empiler les `require_once`.

---

## 1. Le problème

À l'atelier 09, chaque fichier devait être importé à la main :

```php
require_once 'App/Models/Book.php';
require_once 'App/Models/User.php';
require_once 'App/Services/BorrowService.php';
```

Avec 50 classes, c'est insoutenable, on oublie des fichiers et tout explose. Et si l'on
pouvait dire à PHP : « quand on utilise `App\Services\BorrowService`, charge automatiquement
le fichier `App/Services/BorrowService.php` » ?

## 2. `spl_autoload_register`

PHP appelle automatiquement une fonction d'autoload dès qu'une classe inconnue est utilisée.
On enregistre la nôtre avec `spl_autoload_register` :

```php
spl_autoload_register(function (string $classe): void {
    // Transformer App\Services\BorrowService en App/Services/BorrowService.php
    $fichier = __DIR__ . '/' . str_replace('\\', '/', $classe) . '.php';

    if (file_exists($fichier)) {
        require $fichier;
    }
});
```

## 3. La convention PSR-4

C'est exactement la logique que suit Composer (le gestionnaire de dépendances de Laravel).

**Convention PSR-4** :
1. Le namespace d'une classe correspond à son dossier (`App\Services` → `App/Services`).
2. Le nom de fichier = nom de la classe + `.php`.
3. Le préfixe de namespace est mappé sur un dossier de base (ici `App` → racine du projet).

Grâce à cela, `use App\Services\BorrowService;` puis `new BorrowService()` charge
automatiquement `App/Services/BorrowService.php`. **Plus aucun `require_once`.**

## 4. Et Composer ?

Dans un vrai projet (et Laravel), Composer génère lui-même l'autoloader :

```bash
composer install
# puis dans chaque fichier :
require __DIR__ . '/vendor/autoload.php';
```

Notre `autoload.php` maison reproduit le même principe, en miniature.

## 5. Exercice guidé

**Objectif** : créer votre propre autoloader PSR-4.

1. Créez `exercice/autoload.php` qui charge `App\X\Classe` depuis `App/X/Classe.php`
   (préfixe `App` → dossier `exercice/`).
2. Créez 2 classes avec namespaces (ex : `App\Models\Category`, `App\Services\CategoryService`).
3. Dans `index.php`, ne mettez **qu'un seul** `require_once 'autoload.php'`, utilisez
   les classes normalement, et affichez le résultat.

### Solution

```php
// autoload.php
spl_autoload_register(function (string $classe): void {
    $prefixe = 'App\\';
    if (str_starts_with($classe, $prefixe)) {
        $chemin = __DIR__ . '/' . str_replace('\\', '/', substr($classe, strlen($prefixe))) . '.php';
        if (file_exists($chemin)) {
            require $chemin;
        }
    }
});

// index.php
require_once __DIR__ . '/autoload.php';

use App\Models\Category;
use App\Services\CategoryService;

$categorie = new Category('Science-Fiction');
$service = new CategoryService();
echo $service->decrire($categorie); // "Catégorie : Science-Fiction"
```

## Ce qu'il faut retenir

- `spl_autoload_register` permet de charger les classes à la demande.
- La convention **PSR-4** associe namespace ↔ dossier, classe ↔ fichier.
- Composer fait exactement ça via `vendor/autoload.php`.
- Fini les `require_once` à la chaîne : on ne charge que ce qui sert.
