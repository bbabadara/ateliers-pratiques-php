# Atelier 02 — Constructeurs

**Objectif** : initialiser proprement un objet à sa création grâce à `__construct()`.

---

## 1. Le problème

À l'atelier 01, créer un livre demandait 4 lignes :

```php
$livre = new Book();
$livre->titre = '1984';
$livre->auteur = 'Orwell';
$livre->quantite = 5;
```

Problèmes :
- on peut **oublier** de définir une propriété ;
- on répète le même code pour chaque livre ;
- on ne peut pas **forcer** des valeurs obligatoires.

## 2. Le constructeur `__construct`

Le constructeur est une méthode **spéciale** appelée automatiquement lors du `new`. Il permet de passer les valeurs dès la création.

```php
class Book
{
    public string $titre;
    public string $auteur;
    public int $quantite;

    public function __construct(string $titre, string $auteur, int $quantite)
    {
        $this->titre = $titre;
        $this->auteur = $auteur;
        $this->quantite = $quantite;
    }
}
```

Création en **une seule ligne** :

```php
$livre = new Book('1984', 'Orwell', 5);
```

## 3. La promotion de propriétés (PHP 8)

PHP 8 simplifie encore : si une propriété est déclarée **directement dans le constructeur**, elle est créée automatiquement. C'est la **promotion de propriétés**.

```php
class Book
{
    public function __construct(
        public string $titre,
        public string $auteur,
        public int $quantite = 1,   // valeur par défaut
    ) {}
}
```

Cette version est **strictement équivalente** à la précédente, mais plus courte.

## 4. Valeurs par défaut et objets en état valide

Un constructeur peut aussi **pré-calculer** des choses :

```php
class Borrow
{
    public function __construct(
        public string $utilisateur,
        public string $livre,
        public DateTimeImmutable $dateEmprunt,
        public ?DateTimeImmutable $dateRetour = null,
    ) {}
}
```

## 5. Exercice guidé

**Objectif** : construire la classe `User` avec un constructeur.

1. Créez `exercice/User.php` avec la **promotion de propriétés** :
   `nom`, `prenom`, `email`, `role` (valeur par défaut `'lecteur'`).
2. Ajoutez une méthode `nomComplet(): string`.
3. Dans `exercice/index.php`, créez **3 utilisateurs** en une ligne chacun
   (un admin, un bibliothécaire, un lecteur) et affichez-les.

### Solution

```php
class User
{
    public function __construct(
        public string $nom,
        public string $prenom,
        public string $email,
        public string $role = 'lecteur',
    ) {}

    public function nomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }
}

$admin = new User('Dupont', 'Alice', 'alice@biblio.fr', 'admin');
$biblio = new User('Martin', 'Bob', 'bob@biblio.fr', 'bibliothecaire');
$lecteur = new User('Durand', 'Claire', 'claire@biblio.fr'); // rôle par défaut
```

## Ce qu'il faut retenir

- `__construct()` est appelé automatiquement au moment du `new`.
- Le constructeur garantit un objet **initialisé correctement**.
- La **promotion de propriétés** (PHP 8) évite de répéter déclaration + affectation.
