# Atelier 06 — Classes abstraites

**Objectif** : modéliser un concept générique qui ne doit pas être instancié, et forcer les enfants à implémenter certaines méthodes.

---

## 1. Le problème

Une classe `Personne` regroupe le code commun (nom, prénom, email). Mais créer
`new Personne('X', 'Y', 'Z')` n'a **aucun sens** : quelle est la capacité d'une "personne générique" ?
On ne sait pas si c'est un admin, un bibliothécaire ou un lecteur.

Il faut un outil pour dire : *« cette classe sert de modèle, on ne peut pas l'instancier »*.

## 2. La classe abstraite

```php
abstract class Personne
{
    public function __construct(
        protected string $nom,
        protected string $prenom,
        protected string $email,
    ) {}

    // Méthode abstraite : NÉCÉSSITE une implémentation chez les enfants.
    abstract public function getRole(): string;

    public function nomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }
}
```

Deux règles imposées par `abstract` :

1. **On ne peut pas instancier la classe abstraite** :
   `new Personne(...)` → erreur fatale.
2. Toute classe enfant **doit** implémenter les méthodes abstraites
   (ici `getRole()`), sinon elle doit elle-même être `abstract`.

```php
class Admin extends Personne
{
    public function getRole(): string
    {
        return 'admin';
    }
}
```

## 3. Abstraction ≠ polymorphisme

- Le **polymorphisme** (atelier 05) autorise la redéfinition d'une méthode.
- L'**abstraction** la **force** : si l'enfant oublie `getRole()`, c'est une erreur au chargement.

Résultat : l'enfant peut avoir des méthodes concrètes en plus,
mais il est **obligé** de fournir les morceaux abstraits.

## 4. Pourquoi c'est utile ?

- On évite `new Personne()` (concept incohérent).
- On garantit qu'une méthode clé existe partout (contrat minimal).
- C'est très utilisé dans les frameworks : classes de base `Controller`, `Model`, `Migration`…

## 5. Exercice guidé

**Objectif** : construire la hiérarchie abstraite `Personne`.

1. Créez `exercice/Personne.php` (abstract) avec :
   - promotion de propriétés `nom`, `prenom`, `email` (protected) ;
   - `nomComplet()` concret ;
   - méthode abstraite `getRole(): string`.
2. Créez `Admin`, `Bibliothecaire`, `Lecteur` avec `extends Personne`
   et implémentez `getRole()`.
3. Dans `index.php`, tentez `new Personne(...)` dans un try/catch pour **constater l'erreur**, puis affichez les 3 rôles.

### Solution

```php
abstract class Personne
{
    public function __construct(
        protected string $nom,
        protected string $prenom,
        protected string $email,
    ) {}

    abstract public function getRole(): string;

    public function nomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }
}

class Admin extends Personne
{
    public function getRole(): string { return 'admin'; }
}
// idem Bibliothecaire -> 'bibliothecaire', Lecteur -> 'lecteur'
```

## Ce qu'il faut retenir

- `abstract class` = classe qui ne peut **pas** être instanciée.
- `abstract public function` = méthode sans corps, **obligatoire** chez les enfants.
- La classe abstraite exprime « je suis un modèle, complétez-moi ».
