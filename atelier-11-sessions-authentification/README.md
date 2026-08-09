# Atelier 11 — Sessions et Authentification

**Objectif** : connecter un utilisateur, maintenir sa session et protéger des pages.

> ⚠️ Cet atelier **nécessite un serveur web** (XAMPP/WAMP/Laragon) et un navigateur :
> les sessions et les formulaires ne fonctionnent pas en simple CLI.

---

## 1. Le problème

À l'atelier 07, la connexion était vérifiée… puis tout était oublié à la page suivante.
HTTP est **sans état** : chaque requête est indépendante. Comment se souvenir
« l'utilisateur Alice est connecté » entre les pages ?

## 2. La session

PHP stocke des données côté serveur, associées à un identifiant (cookie `PHPSESSID`).

```php
session_start(); // à appeler AVANT tout affichage, en haut du fichier

$_SESSION['user_id'] = 42;
$_SESSION['nom'] = 'Alice';
```

- `$_SESSION` est un tableau persistant pendant toute la navigation.
- Il faut appeler `session_start()` sur **chaque page** qui utilise la session.

## 3. Hacher les mots de passe : `password_hash` / `password_verify`

**Règle d'or : on ne stocke JAMAIS un mot de passe en clair.**

- `password_hash($mdp, PASSWORD_DEFAULT)` : produit un hash irréversible (bcrypt/argon2).
- `password_verify($mdp, $hash)` : vérifie sans jamais comparer les chaînes en clair.

```php
$hash = password_hash('secret123', PASSWORD_DEFAULT); // $2y$10$abc...

if (password_verify('secret123', $hash)) {
    // ✅ mot de passe correct
}
```

## 4. Le flux d'authentification

1. **Formulaire** : l'utilisateur saisit email + mot de passe (POST).
2. **Vérification** : on retrouve l'utilisateur par email, puis `password_verify`.
3. **Ouverture de session** : on enregistre l'utilisateur dans `$_SESSION`.
4. **Protection** : sur les pages privées, on vérifie que `$_SESSION['user']` existe.
5. **Déconnexion** : `session_destroy()` + `session_unset()`.

## 5. Le contrôleur AuthController

```php
class AuthController
{
    public function login(string $email, string $password, array $users): bool
    {
        foreach ($users as $user) {
            if ($user['email'] === $email && password_verify($password, $user['password'])) {
                $_SESSION['user'] = $user;   // mémorise la connexion
                return true;
            }
        }
        return false;
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
    }

    public function check(): bool
    {
        return isset($_SESSION['user']);
    }
}
```

## 6. Exercice guidé

**Objectif** : créer le mini système d'authentification complet.

1. Reproduisez `exemples/` dans `exercice/` :
   - `auth.php` : tableau d'utilisateurs (email + `password_hash` + nom + rôle) ;
   - `AuthController.php` : `login`, `logout`, `check` ;
   - `login.php` : formulaire + traitement POST + messages d'erreur ;
   - `dashboard.php` : page protégée (redirige vers `login.php` si non connecté) ;
   - `logout.php` : déconnexion + redirection.
2. Testez avec les identifiants fournis, puis avec un mauvais mot de passe.
3. **Bonus** : affichez le rôle de l'utilisateur connecté dans le dashboard.

### Solution

Voir le contenu de `exemples/` : chaque fichier est commenté. Le point clé :

```php
// dashboard.php — protection
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
```

## Ce qu'il faut retenir

- `session_start()` en haut de chaque page pour utiliser `$_SESSION`.
- On hache les mots de passe avec `password_hash`, on vérifie avec `password_verify`.
- La présence de `$_SESSION['user']` = indicateur de connexion.
- Un mot de passe ne doit **jamais** apparaître en clair dans le code ou la base.
