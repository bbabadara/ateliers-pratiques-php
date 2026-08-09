# Atelier 04 — Héritage

**Objectif** : factoriser le code commun grâce à une classe parente et ses classes enfants.

---

## 1. Le problème : duplication

Dans notre bibliothèque, `Admin`, `Bibliothecaire` et `Lecteur` partagent presque tout :
nom, prénom, email, getters, setters…

Recopier la classe trois fois = **duplication** (et un cauchemar à maintenir).

## 2. Le principe de l'héritage

On crée une classe **parente** (`User`) avec le code commun, puis des classes **enfants**
avec `extends` qui héritent automatiquement de tout.

```php
class User
{
    protected string $nom;
    protected string $email;

    public function getNom(): string { return $this->nom; }
    // ...
}

class Admin extends User
{
    // Hérite de nom, email, getNom()…
    public function gererUtilisateurs(): void
    {
        echo 'Gestion des utilisateurs';
    }
}

$admin = new Admin();
$admin->getNom(); // ✅ hérité
$admin->gererUtilisateurs(); // ✅ spécifique
```

## 3. `protected` : la visibilité intermédiaire

Un attribut `protected` est :
- inaccessible depuis l'extérieur (comme `private`) ;
- accessible dans la classe **et** dans les classes enfants.

`private` ne serait pas accessible aux enfants → on utilise `protected` pour le code hérité.

## 4. Le constructeur parent

Une classe enfant peut avoir son propre constructeur, mais elle **doit** appeler celui du parent
pour garantir l'initialisation complète :

```php
class Admin extends User
{
    public function __construct(string $nom, string $prenom, string $email)
    {
        parent::__construct($nom, $prenom, $email, 'admin');
    }
}
```

Le parent force le rôle `admin` : impossible d'oublier ou de se tromper.

## 5. Exercice guidé

**Objectif** : construire la hiérarchie des rôles.

1. Créez `exercice/User.php` (classe parente, propriétés `protected`,
   constructeur avec `role` en paramètre, `nomComplet()`).
2. Créez `Admin`, `Bibliothecaire`, `Lecteur` avec `extends` :
   chacun appelle `parent::__construct(..., 'son_role')`.
3. Ajoutez une méthode spécifique à chaque rôle :
   - `Admin::gererUtilisateurs()`
   - `Bibliothecaire::gererLivres()`
   - `Lecteur::emprunterLivre()`
4. Dans `index.php`, créez les 3 rôles et affichez nom complet, rôle, et la capacité spécifique.

### Solution

```php
class User
{
    public function __construct(
        protected string $nom,
        protected string $prenom,
        protected string $email,
        protected string $role,
    ) {}

    public function nomComplet(): string { return $this->prenom . ' ' . $this->nom; }
    public function getRole(): string { return $this->role; }
}

class Admin extends User
{
    public function __construct(string $nom, string $prenom, string $email)
    {
        parent::__construct($nom, $prenom, $email, 'admin');
    }
    public function gererUtilisateurs(): string { return 'Gère les utilisateurs'; }
}

// idem pour Bibliothecaire ('bibliothecaire', gererLivres)
// et Lecteur ('lecteur', emprunterLivre)
```

## Ce qu'il faut retenir

- `extends` fait hériter une classe enfant de la classe parente.
- `protected` est la visibilité adaptée au code destiné à être hérité.
- `parent::__construct(...)` appelle le constructeur du parent.
- L'héritage **factorise** le code commun et évite la duplication.
