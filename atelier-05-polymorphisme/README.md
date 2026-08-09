# Atelier 05 — Polymorphisme

**Objectif** : faire qu'un même appel de méthode produise des comportements différents selon l'objet.

---

## 1. Définition

Le mot *polymorphisme* vient du grec : « plusieurs formes ».

En POO, c'est la capacité pour une méthode **définie dans la classe parente** à être
**réécrite (redéfinie)** dans les classes enfants, et pour le programme de choisir
automatiquement la bonne version selon l'objet réel.

## 2. Exemple : la méthode `permissions()`

```php
class User
{
    public function permissions(): string
    {
        return 'Consulter le catalogue';
    }
}

class Admin extends User
{
    public function permissions(): string
    {
        return parent::permissions() . ' + gérer les utilisateurs';
    }
}

class Lecteur extends User
{
    // N'hérite pas, garde la version parente.
}
```

Même appel `->permissions()`, résultat différent selon l'objet :

```php
$users = [new Admin(...), new Lecteur(...)];
foreach ($users as $user) {
    echo $user->permissions(); // comportement différent à chaque tour !
}
```

## 3. `parent::` : réutiliser puis étendre

Dans `Admin::permissions()`, `parent::permissions()` appelle la version du parent,
puis on ajoute du texte. C'est le pattern *étendre sans dupliquer*.

## 4. Typage avec la classe parente

Le polymorphisme fonctionne avec le **typage** : une fonction qui attend un `User`
accepte n'importe quelle sous-classe (`Admin`, `Lecteur`…) :

```php
function afficherPermissions(User $user): string
{
    return $user->permissions(); // le bon comportement est choisi automatiquement
}
```

C'est exactement le mécanisme utilisé par les frameworks (ex : un middleware, un mailer…).

## 5. Exercice guidé

**Objectif** : créer une méthode polymorphique `afficherAction()`.

1. Dans `User` (parent), ajoutez `afficherAction(): string` qui retourne `"Consulte le catalogue"`.
2. Redéfinissez-la dans :
   - `Admin` → retourne `"Gère les utilisateurs"` en appelant `parent::afficherAction()` au début ;
   - `Bibliothecaire` → retourne `"Gère les livres et les emprunts"` ;
   - `Lecteur` → n'hérite pas (version parente).
3. Dans `index.php`, créez une fonction `decrire(User $user): string` qui retourne
   `nomComplet() + afficherAction()`, puis affichez les 3 rôles avec un `foreach`.
4. **Question** : que retourne `decrire($admin)` sans toucher à la fonction ? → Le polymorphisme s'occupe de tout.

### Solution

```php
// User
public function afficherAction(): string
{
    return 'Consulte le catalogue';
}

// Admin
public function afficherAction(): string
{
    return parent::afficherAction() . ' et gère les utilisateurs';
}

// Bibliothecaire
public function afficherAction(): string
{
    return 'Gère les livres et les emprunts';
}

// index.php
function decrire(User $user): string
{
    return $user->nomComplet() . ' → ' . $user->afficherAction();
}
```

## Ce qu'il faut retenir

- Une méthode parente peut être **redéfinie** dans une classe enfant.
- C'est le **type réel de l'objet** qui décide quelle version s'exécute.
- `parent::` permet de réutiliser le comportement du parent avant d'ajouter le sien.
- Grâce au polymorphisme, un même code (`decrire(User $user)`) traite des objets différents sans modification.
