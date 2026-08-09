# Atelier 15 — Injection de dépendances

**Objectif** : fournir à une classe ses dépendances **de l'extérieur** (constructeur) au lieu de les créer elle-même.

---

## 1. Le problème : le couplage fort

Si un contrôleur crée lui-même ses dépendances, il est **rigide** :

```php
class BookController
{
    private BookRepository $repository;

    public function __construct()
    {
        $this->repository = new BookRepository(Database::connect());
        // ❌ couplage : on ne pourra jamais remplacer cette implémentation,
        //    ni tester le contrôleur sans base de données.
    }
}
```

## 2. L'injection par constructeur

On **injecte** la dépendance : la classe la reçoit, elle ne la fabrique pas.

```php
class BookController
{
    public function __construct(
        private BookRepositoryInterface $repository,
    ) {}
}
```

Et à l'extérieur, on assemble les pièces :

```php
$controller = new BookController(new BookRepository(Database::connect()));
```

Le contrôleur n'a plus **aucune idée** de comment les livres sont stockés.
Il connaît seulement l'**interface** `BookRepositoryInterface`.

## 3. Pourquoi c'est puissant ?

**1. Échangeabilité.** On peut fournir une autre implémentation sans toucher au contrôleur :

```php
$controller = new BookController(new InMemoryBookRepository());
```

**2. Testabilité.** En tests, on injecte un faux repository :

```php
class FakeBookRepository implements BookRepositoryInterface { /* données fixes */ }

$controller = new BookController(new FakeBookRepository());
```

**3. Séparation des préoccupations.** La classe se concentre sur son métier,
l'assemblage se fait ailleurs (le « composeur de l'application » → atelier 16).

## 4. Le principe d'inversion de dépendances (DIP)

> « Les classes de haut niveau ne doivent pas dépendre des classes de bas niveau.
> Les deux doivent dépendre d'abstractions (interfaces). »

Le contrôleur (haut niveau) dépend de l'**interface** (abstraction),
pas de la classe concrète `BookRepository` (bas niveau). L'injection de dépendances
est le moyen technique d'appliquer ce principe.

## 5. Exercice guidé

**Objectif** : rendre `BookController` interchangeable.

1. Créez `exercice/BookRepositoryInterface.php` (voir exemples).
2. Créez `exercice/InMemoryBookRepository.php` : une implémentation sans base de données
   (tableau de livres en dur), qui retourne les mêmes données.
3. Créez `exercice/BookController.php` avec l'interface injectée par constructeur,
   et une méthode `liste(): array` qui appelle `findAll()`.
4. Dans `index.php`, créez le contrôleur avec l'implémentation en mémoire,
   puis avec la vraie implémentation MySQL (si disponible) et affichez les deux résultats.

### Solution

```php
class BookController
{
    public function __construct(private BookRepositoryInterface $repository) {}

    public function liste(): array
    {
        return $this->repository->findAll();
    }
}

// index.php
$controllerMemoire = new BookController(new InMemoryBookRepository());
$controllerMysql   = new BookController(new BookRepository(Database::connect()));
```

## Ce qu'il faut retenir

- Les dépendances sont **injectées** (par constructeur), jamais créées en interne.
- On dépend des **interfaces**, pas des classes concrètes (principe DIP).
- Résultat : code échangeable, testable, découplé.
- L'atelier 16 automatisera l'assemblage avec un **Container IoC**.
