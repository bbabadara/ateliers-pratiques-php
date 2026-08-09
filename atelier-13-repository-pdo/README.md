# Atelier 13 — Repository + PDO

**Objectif** : accéder proprement à MySQL avec PDO et isoler les requêtes SQL dans des `Repository`.

---

## 1. Le problème

Écrire `mysqli_query(...)` et concaténer des chaînes dans chaque page = :
- injection SQL (failles de sécurité !) ;
- duplication du SQL partout ;
- code illisible et difficile à tester.

Deux réponses :
1. **PDO** : la couche d'accès aux bases de PHP (requêtes préparées, paramètres typés).
2. **Pattern Repository** : on regroupe TOUT le SQL d'une entité dans une classe dédiée.

## 2. PDO en bref

```php
$pdo = new PDO(
    'mysql:host=localhost;dbname=bibliotheque',
    'root',
    '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);
```

Les **requêtes préparées** séparent le SQL des valeurs → plus d'injection SQL :

```php
$stmt = $pdo->prepare('SELECT * FROM books WHERE titre LIKE ?');
$stmt->execute(['%' . $terme . '%']);
$livres = $stmt->fetchAll();
```

## 3. La classe Database (connexion partagée)

```php
class Database
{
    private static ?PDO $pdo = null;

    public static function connect(): PDO
    {
        if (self::$pdo === null) {
            self::$pdo = new PDO(/* ... */);
        }
        return self::$pdo;
    }
}
```

Toutes les classes réutilisent la **même** connexion.

## 4. Le pattern Repository

Un Repository regroupe les opérations d'accès aux données **pour une seule entité** :

```php
class BookRepository
{
    public function __construct(private PDO $pdo) {}

    public function findAll(): array { /* SELECT * FROM books */ }
    public function findById(int $id): ?array { /* SELECT ... WHERE id = ? */ }
    public function findByTitre(string $terme): array { /* recherche */ }
    public function create(array $donnees): bool { /* INSERT */ }
    public function update(int $id, array $donnees): bool { /* UPDATE */ }
    public function delete(int $id): bool { /* DELETE */ }
}
```

Le contrôleur / la vue ne voient plus **aucun SQL** : ils demandent des données à un objet.

## 5. Interface + implémentation

On peut déclarer le contrat via une interface (atelier 07) :

```php
interface BookRepositoryInterface
{
    public function findAll(): array;
    public function findById(int $id): ?array;
}
```

Et l'implémenter pour MySQL (aujourd'hui) ou un autre stockage (demain) :
c'est la porte d'entrée vers l'injection de dépendances (atelier 15).

## 6. Exercice guidé

**Objectif** : créer le `CategoryRepository`.

1. Reproduisez `Database.php` dans `exercice/` (adaptez le nom de base).
2. Créez `CategoryRepositoryInterface` et `CategoryRepository` avec :
   - `findAll(): array`
   - `create(string $libelle, string $description): bool`
3. Créez la table `categories` (voir `schema.sql`) et testez dans `index.php`
   : liste des catégories + insertion d'une nouvelle catégorie.

### Solution

```php
class CategoryRepository
{
    public function __construct(private PDO $pdo) {}

    public function findAll(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM categories ORDER BY libelle');
        return $stmt->fetchAll();
    }

    public function create(string $libelle, string $description): bool
    {
        $stmt = $this->pdo->prepare('INSERT INTO categories (libelle, description) VALUES (?, ?)');
        return $stmt->execute([$libelle, $description]);
    }
}
```

## Ce qu'il faut retenir

- **PDO** = accès aux bases avec requêtes préparées (sécurité + lisibilité).
- **Repository** = toutes les requêtes d'une entité regroupées au même endroit.
- L'**interface** permet de changer de stockage sans changer le reste du code.
- C'est le premier pas vers l'architecture en couches de Laravel (Eloquent = repository "tout-en-un").
