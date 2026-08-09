# Atelier 12 — Gestion des rôles et Middleware

**Objectif** : protéger des pages en fonction du rôle de l'utilisateur connecté, avec une classe `Middleware`.

---

## 1. Le problème

À l'atelier 11, toutes les pages connectées sont accessibles à tout le monde.
Mais dans la bibliothèque, seuls les admins doivent gérer les utilisateurs,
seuls les bibliothécaires doivent gérer les livres, etc.

Il faut une **couche de contrôle** entre la requête et la page : le **middleware**.

## 2. Qu'est-ce qu'un middleware ?

Un middleware est un code **intercalé** entre la requête et la page protégée :

```
Requête → Middleware (vérifications) → Page protégée
```

Il peut refuser l'accès (redirection) ou laisser passer.

Deux vérifications typiques :
1. **checkAuth()** : l'utilisateur est-il connecté ?
2. **checkRole('admin')** : a-t-il le bon rôle ?

## 3. La classe Middleware

```php
class Middleware
{
    // Vérifie que l'utilisateur est connecté.
    public static function checkAuth(): void
    {
        if (!isset($_SESSION['user'])) {
            header('Location: login.php');
            exit;
        }
    }

    // Vérifie que l'utilisateur a exactement le rôle demandé.
    public static function checkRole(string $role): void
    {
        $roleUser = $_SESSION['user']['role'] ?? null;
        if ($roleUser !== $role) {
            header('Location: refuse.php');
            exit;
        }
    }

    // Vérifie que l'utilisateur a AU MOINS un des rôles autorisés.
    public static function checkRoles(array $roles): void
    {
        $roleUser = $_SESSION['user']['role'] ?? null;
        if (!in_array($roleUser, $roles, true)) {
            header('Location: refuse.php');
            exit;
        }
    }
}
```

> Note : le rôle est stocké dans `$_SESSION['user']` au moment du login (atelier 11).
> On ne le re-tape jamais à la main dans chaque page : c'est le middleware qui décide.

## 4. Utilisation dans une page protégée

```php
session_start();
require_once 'Middleware.php';

Middleware::checkAuth();          // page connectée
Middleware::checkRole('admin');   // page réservée aux admins

// … le reste de la page s'exécute seulement si on est admin.
```

## 5. Matrice des accès (bibliothèque)

| Page | Admin | Bibliothécaire | Lecteur |
|------|:-----:|:--------------:|:-------:|
| `index.php` (accueil) | ✅ | ✅ | ✅ |
| `admin.php` (utilisateurs) | ✅ | ❌ | ❌ |
| `biblio.php` (livres) | ✅ | ✅ | ❌ |

Pour `biblio.php` (admin OU bibliothécaire) on utilise `checkRoles(['admin', 'bibliothecaire'])`.

## 6. Exercice guidé

**Objectif** : reproduire la protection par rôles.

1. Copiez `Middleware.php`, `auth.php` et le login/logout de l'atelier 11 dans `exercice/`.
2. Créez les pages :
   - `index.php` : accessible à tout utilisateur connecté (`checkAuth`) ;
   - `admin.php` : réservée aux admins (`checkRole('admin')`) ;
   - `biblio.php` : réservée aux admins et bibliothécaires (`checkRoles([...])`) ;
   - `refuse.php` : page « Accès refusé ».
3. Connectez-vous avec chaque compte de test et vérifiez les accès.

### Solution

```php
// admin.php
session_start();
require_once 'Middleware.php';
Middleware::checkAuth();
Middleware::checkRole('admin');
```

## Ce qu'il faut retenir

- Le rôle de l'utilisateur est déjà en session (défini au login).
- Le **middleware** centralise les contrôles d'accès (évite la duplication).
- `checkRole` = rôle exact ; `checkRoles` = au moins un rôle parmi la liste.
- C'est le même principe que les middlewares Laravel (`auth`, `role`, `admin`…).
