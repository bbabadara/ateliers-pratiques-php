# Atelier 01 — Classes et objets

**Objectif** : comprendre ce qu'est une classe, un objet, une propriété et une méthode.

---

## 1. Le problème du PHP procédural

Avec des tableaux, chaque livre est un "paquet" de données sans comportement :

```php
$livre = ['titre' => '1984', 'auteur' => 'Orwell', 'quantite' => 5];
```

Pour afficher son statut, on écrit une fonction *ailleurs* :

```php
function afficherStatut($quantite) { /* ... */ }
```

Si l'on doit gérer 5 types d'entités (livres, users, emprunts…), le code devient un gros fouillis : les données et les fonctions qui s'y rapportent sont **séparées**.

## 2. La classe : un plan de fabrication

Une **classe** est un plan (un moule). Elle décrit :
- les **propriétés** (les données / attributs) ;
- les **méthodes** (les comportements / actions).

```php
class Book
{
    public string $titre;
    public string $auteur;
    public int $quantite;

    public function estDisponible(): bool
    {
        return $this->quantite > 0;
    }
}
```

- `public` = accessible de partout (la visibilité est étudiée à l'atelier 03).
- `$this` représente **l'objet courant** (celui qui appelle la méthode).

## 3. L'objet : une instance de la classe

Un **objet** est une réalisation concrète du plan, créée avec le mot-clé `new`.

```php
$livre = new Book();
$livre->titre = '1984';
$livre->auteur = 'Orwell';
$livre->quantite = 5;

var_dump($livre->estDisponible()); // true
```

- On accède à une propriété avec `->` : `$livre->titre`
- On appelle une méthode avec `->` et des parenthèses : `$livre->estDisponible()`
- Chaque objet a sa **propre copie** des propriétés.

## 4. Exemple exécutable

Ouvrez `exemples/index.php` : deux objets `Book` sont créés et affichés dans une grille.

## 5. Exercice guidé

**Objectif** : créer la classe `User` (utilisateur de la bibliothèque).

1. Dans `exercice/`, créez `User.php` avec les propriétés `public` :
   `nom`, `prenom`, `email`, `role`.
2. Ajoutez une méthode `nomComplet(): string` qui retourne `"Prénom Nom"`.
3. Dans `exercice/index.php`, créez **2 objets** `User` (ex : un admin et un lecteur),
   définissez leurs propriétés et affichez-les dans une carte Tailwind
   (nom complet + email + badge de rôle).

### Solution

`exercice/User.php` :

```php
<?php
class User
{
    public string $nom;
    public string $prenom;
    public string $email;
    public string $role;

    public function nomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }
}
```

`exercice/index.php` :

```php
<?php
require_once 'User.php';

$admin = new User();
$admin->nom = 'Dupont';
$admin->prenom = 'Alice';
$admin->email = 'alice@biblio.fr';
$admin->role = 'admin';

$lecteur = new User();
$lecteur->nom = 'Martin';
$lecteur->prenom = 'Bob';
$lecteur->email = 'bob@biblio.fr';
$lecteur->role = 'lecteur';
?>
<!-- affichage en cartes Tailwind avec foreach -->
```

## Ce qu'il faut retenir

- Une **classe** décrit un plan ; un **objet** est une instance de ce plan.
- `new Classe()` crée un objet.
- `->` permet d'accéder aux propriétés et méthodes d'un objet.
- `$this` désigne l'objet courant à l'intérieur de la classe.
