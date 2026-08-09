# Atelier 09 — Namespaces

**Objectif** : organiser le code dans des espaces de noms et éviter les collisions de noms de classes.

---

## 1. Le problème

Deux bibliothèques (une application et un package) peuvent définir toutes les deux
une classe `Book` :

```php
// deux classes Book dans le même projet → collision fatale !
class Book { /* app */ }
class Book { /* vendor */ }
```

Dans un vrai projet (et surtout avec des dépendances), il faut **qualifier** les noms.

## 2. Le namespace : un « dossier logique »

Un `namespace` préfixe le nom complet d'une classe (son **FQCN** : Fully Qualified Class Name).

```php
// fichier App/Models/Book.php
namespace App\Models;

class Book { /* ... */ }
```

La classe s'appelle en réalité `App\Models\Book`.

## 3. Utiliser une classe : `use`

```php
namespace App\Controllers;   // ce fichier est dans App\Controllers

use App\Models\Book;

$livre = new Book();                 // raccourci : App\Models\Book
$livre = new \App\Models\Book();     // équivalent, écrit en entier
```

- `use X` importe la classe dans le fichier courant.
- `\App\Models\Book` à la racine s'écrit avec un backslash initial.
- Sans `use`, on doit écrire le nom complet à chaque fois.

## 4. Alias : `use ... as`

```php
use App\Models\Book as BookModel;
use Vendor\Library\Book as VendorBook;

$app = new BookModel();
$vendor = new VendorBook();
```

## 5. Convention

La convention **PSR-4** (utilisée par Composer, Laravel…) associe :
- un dossier par namespace (App → `app/`) ;
- le nom de fichier = nom de la classe + `.php` (`Book.php` contient `Book`).

On en parle en détail à l'atelier 10.

## 6. Exercice guidé

**Objectif** : organiser le code en namespaces.

1. Créez `exercice/App/Models/Book.php` avec `namespace App\Models;` et une classe `Book`.
2. Créez `exercice/App/Models/User.php` avec `namespace App\Models;`.
3. Créez `exercice/App/Services/BorrowService.php` avec `namespace App\Services;`
   et une méthode `emprunter(App\Models\Book $book): string`.
4. Dans `index.php` (sans namespace), importez les 3 classes avec `use`
   et affichez le résultat d'un emprunt.

### Solution

```php
// App/Models/Book.php
namespace App\Models;

class Book
{
    public function __construct(public string $titre) {}
}
```

```php
// App/Services/BorrowService.php
namespace App\Services;

use App\Models\Book;

class BorrowService
{
    public function emprunter(Book $book): string
    {
        return "« {$book->titre} » emprunté !";
    }
}
```

```php
// index.php
use App\Models\Book;
use App\Models\User;
use App\Services\BorrowService;

$livre = new Book('1984');
$service = new BorrowService();
echo $service->emprunter($livre);
```

## Ce qu'il faut retenir

- `namespace` donne une identité complète à une classe (FQCN).
- `use` importe la classe dans le fichier courant.
- `as` permet de créer un alias.
- Un dossier par namespace, un fichier par classe : préparation à l'**autoloading**.
