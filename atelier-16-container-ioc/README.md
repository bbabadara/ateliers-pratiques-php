# Atelier 16 — Container IoC (Inversion de Contrôle)

**Objectif** : automatiser l'assemblage des objets avec un conteneur qui résout les dépendances à votre place.

---

## 1. Le problème

À l'atelier 15, l'assemblage se fait à la main :

```php
$controller = new BookController(new BookRepository(Database::connect()));
```

Avec 20 classes et leurs dépendances croisées, c'est ingérable :
- qui crée quoi ?
- dans quel ordre ?
- et si `BookRepository` a besoin d'un `Database` qui a besoin d'un `Logger`…

Il faut un **assembleur central** : le **container d'injection de dépendances** (ou IoC).

## 2. Inversion de contrôle (IoC)

**Inversion de contrôle** = « ne cherchez pas vos dépendances, recevez-les ».
C'est le container qui décide comment construire chaque objet.

```
SANS container : BookController → crée lui-même BookRepository
AVEC container : container → construit BookRepository → l'injecte dans BookController
```

L'application ne crée plus rien elle-même : elle **demande au container**.

## 3. Le container : `bind` et `make`

```php
class Container
{
    private array $bindings = [];

    // Enregistre : « quand on demande une interface X, fabrique-la ainsi »
    public function bind(string $abstract, callable $factory): void
    {
        $this->bindings[$abstract] = $factory;
    }

    // Résout : « donne-moi un objet de type T, construis-le si besoin »
    public function make(string $class): object
    {
        if (isset($this->bindings[$class])) {
            return ($this->bindings[$class])($this);
        }
        return $this->resolve($class); // construction automatique
    }
}
```

Enregistrement :

```php
$container = new Container();
$container->bind(BookRepositoryInterface::class, fn ($c) => new InMemoryBookRepository());
```

Résolution :

```php
$controller = $container->make(BookController::class); // tout est construit automatiquement !
```

## 4. Le « auto-wiring » avec la Réflexion

Grâce à la **Réflexion** (`ReflectionClass`), le container peut inspecter le constructeur
d'une classe et construire chaque paramètre automatiquement :

```php
private function resolve(string $class): object
{
    $reflection = new ReflectionClass($class);
    $constructor = $reflection->getConstructor();

    if ($constructor === null) {
        return $reflection->newInstance();
    }

    $dependencies = [];
    foreach ($constructor->getParameters() as $param) {
        $type = $param->getType();
        if ($type === null || $type->isBuiltin()) {
            throw new Exception("Paramètre non résoluble : {$param->getName()}");
        }
        $dependencies[] = $this->make($type->getName());
    }

    return $reflection->newInstanceArgs($dependencies);
}
```

`$container->make(BookController::class)` :
1. lit le constructeur → il attend `BookRepositoryInterface` ;
2. demande `make(BookRepositoryInterface::class)` → trouve le binding → `InMemoryBookRepository` ;
3. instancie le contrôleur avec ce repository.

C'est exactement le principe du **service container** de Laravel.

## 5. Exercice guidé

**Objectif** : faire fonctionner `$container->make()` sans assembly manuel.

1. Reproduisez `Container.php` dans `exercice/`.
2. Créez `BookRepositoryInterface`, `InMemoryBookRepository`, `BookController`
   (comme à l'atelier 15).
3. Dans `index.php` :
   - créez le container ;
   - enregistrez le binding de l'interface vers `InMemoryBookRepository` ;
   - résolvez `BookController::class` **sans appeler `new BookController`** ;
   - affichez les livres.

### Solution

```php
$container = new Container();
$container->bind(BookRepositoryInterface::class, fn ($c) => new InMemoryBookRepository());

$controller = $container->make(BookController::class); // pas de new !
$livres = $controller->liste();
```

## Ce qu'il faut retenir

- Le **container** enregistre des fabriques (`bind`) et résout des objets (`make`).
- L'**auto-wiring** utilise la réflexion pour construire les dépendances automatiquement.
- L'**inversion de contrôle** : l'application reçoit ses objets, elle ne les fabrique plus.
- C'est le cœur de Laravel : tout passe par le `app()` container.
