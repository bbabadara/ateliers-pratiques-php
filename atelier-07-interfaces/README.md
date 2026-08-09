# Atelier 07 — Interfaces

**Objectif** : définir un **contrat** que les classes s'engagent à respecter.

---

## 1. La différence avec la classe abstraite

| | Classe abstraite | Interface |
|---|---|---|
| Rôle | Fournir du **code partagé** (propriétés, méthodes concrètes) | Définir un **contrat** (signatures uniquement) |
| Corps de méthode | Peut contenir des méthodes concrètes | **Aucun corps** : juste la signature |
| Héritage | `extends` (une seule classe) | `implements` (plusieurs interfaces possibles) |
| Propriétés | Oui | Non |

> **Règle de pouce** : « est-ce un modèle de base à partager ? » → classe abstraite.
> « Je veux garantir qu'un objet SAIT faire quelque chose ? » → interface.

## 2. L'interface : une promesse

```php
interface AuthentifiableInterface
{
    public function connexion(string $email, string $password): bool;
    public function deconnexion(): void;
}
```

La classe qui `implements` cette interface **s'engage** à fournir ces deux méthodes :

```php
class User implements AuthentifiableInterface
{
    public function connexion(string $email, string $password): bool
    {
        return $this->email === $email && $this->password === $password;
    }

    public function deconnexion(): void
    {
        // vide la session...
    }
}
```

Si `User` oublie une méthode → **erreur fatale**. Le contrat est vérifié par PHP lui-même.

## 3. Programmer contre l'interface

Le vrai intérêt : on peut écrire du code qui dépend de l'**interface**, pas d'une classe précise.

```php
class LoginManager
{
    public function connecter(AuthentifiableInterface $user, string $email, string $password): bool
    {
        if ($user->connexion($email, $password)) {
            echo 'Connecté !';
            return true;
        }
        echo 'Identifiants incorrects.';
        return false;
    }
}
```

`LoginManager` fonctionne avec **n'importe quelle** classe qui implémente
`AuthentifiableInterface` : `User`, `Admin`, un `ApiUser`… on peut en ajouter sans
toucher au `LoginManager`. C'est le principe **Open/Closed** (extension sans modification).

## 4. Plusieurs interfaces

Une classe peut implémenter plusieurs interfaces :

```php
class User implements AuthentifiableInterface, NotifiableInterface
{
    // doit fournir toutes les méthodes des deux interfaces
}
```

C'est le moyen PHP de compenser l'héritage simple.

## 5. Exercice guidé

**Objectif** : créer l'interface `StockableInterface` (tout objet qui possède un stock).

1. Créez `exercice/StockableInterface.php` avec :
   - `getQuantite(): int`
   - `estDisponible(): bool`
   - `decrementer(int $n): void`
   - `incrementer(int $n): void`
2. Créez `exercice/Book.php` qui `implements StockableInterface` avec un stock privé.
3. Dans `index.php`, simulez un emprunt : décrémentez puis affichez le stock.

### Solution

```php
interface StockableInterface
{
    public function getQuantite(): int;
    public function estDisponible(): bool;
    public function decrementer(int $n): void;
    public function incrementer(int $n): void;
}

class Book implements StockableInterface
{
    private int $quantite;

    public function __construct(int $quantite)
    {
        $this->quantite = $quantite;
    }

    public function getQuantite(): int { return $this->quantite; }

    public function estDisponible(): bool { return $this->quantite > 0; }

    public function decrementer(int $n): void
    {
        if ($this->quantite - $n < 0) {
            throw new InvalidArgumentException('Stock insuffisant.');
        }
        $this->quantite -= $n;
    }

    public function incrementer(int $n): void { $this->quantite += $n; }
}
```

## Ce qu'il faut retenir

- Une interface est un **contrat** : des signatures de méthodes, sans corps.
- `implements` oblige la classe à fournir toutes les méthodes.
- On programme contre l'**interface** pour rendre le code interchangeable et testable.
- C'est la base des **Repositories** (atelier 13) et de l'**injection de dépendances** (atelier 15).
