# Atelier 19 — Génération de tokens (« Se souvenir de moi »)

**Objectif** : créer un jeton aléatoire sûr, le stocker proprement et s'en servir pour
reconnecter automatiquement un utilisateur (fonctionnalité « Se souvenir de moi »).

---

## 1. Le problème

Une session expire (fermeture du navigateur, durée dépassée). Comment garder
l'utilisateur **connecté** sans lui redemander son mot de passe à chaque visite ?
Réponse : un **token** stocké dans un cookie et associé au compte.

Mais un token mal généré ou mal stocké est dangereux :

- token **prévisible** → un attaquant peut le deviner ;
- token **stocké en clair en base** → une fuite compromet tous les comptes.

## 2. Générer un token imprévisible

PHP fournit `random_bytes()` : un générateur **cryptographiquement sûr**.

```php
$token = random_bytes(32);                 // 32 octets aléatoires
$tokenHex = bin2hex($token);               // 64 caractères hexadécimaux
echo $tokenHex;                            // ex. f3a9c1d4e5b6…
```

À comparer avec `rand()` / `mt_rand()` : **prévisibles** et à **jamais** utiliser
pour de la sécurité. Un token de session doit faire au moins 32 octets (256 bits).

Autres encodages possibles : `base64_encode()` ou `base64url` pour des URLs.

## 3. Stocker le hash, pas le token

Si la base est volée, un token en clair permet à l'attaquant de **usurper** le compte
(c'est l'équivalent d'un mot de passe). On applique donc la même règle que l'atelier 18 :
on stocke l'**empreinte SHA-256** du token, jamais le token lui-même.

```php
// Le token part dans le cookie du navigateur…
setcookie('remember_me', $tokenHex, [...]);

// … mais on ne stocke que son empreinte en base.
$empreinte = hash('sha256', $tokenHex);
// INSERT INTO remember_tokens (token_hash, user_id, expires_at) VALUES (?, ?, ?)
```

À la reconnexion :

```php
$empreinte = hash('sha256', $_COOKIE['remember_me'] ?? '');
// SELECT user_id FROM remember_tokens WHERE token_hash = ? AND expires_at > NOW()
```

## 4. Le cookie sécurisé

```php
setcookie('remember_me', $tokenHex, [
    'expires'  => time() + 30 * 24 * 3600, // 30 jours
    'path'     => '/',
    'secure'   => false,                   // true si HTTPS obligatoire
    'httponly' => true,                    // invisible pour JavaScript (anti-XSS)
    'samesite' => 'Lax',                   // anti-CSRF
]);
```

- `httponly` : le cookie n'est **pas accessible depuis JavaScript** → vol par XSS impossible.
- `samesite=Lax` : le cookie n'est pas envoyé sur des requêtes **cross-site** → anti-CSRF.
- Ajoutez une **expiration** et révoquez le token à la déconnexion.

## 5. Le flux complet (« se souvenir de moi »)

1. **Connexion** (case cochée) : on génère un token, on stocke son hash + expiration, on pose le cookie.
2. **Chaque requête** : si la session est vide mais que le cookie est présent et valide → reconnexion automatique.
3. **Déconnexion** : suppression du token en base + expiration du cookie.
4. Un token **ne se réutilise pas** : à chaque nouvelle connexion, on en génère un nouveau.

## 6. Exercice guidé

**Objectif** : reproduire la fonctionnalité « Se souvenir de moi » (stockage démo en JSON).

1. Reproduisez `exemples/` dans `exercice/` :
   - `login.php` : complétez le `// TODO` — quand la case est cochée, générez un token avec
     `random_bytes(32)` + `bin2hex`, stockez son **hash SHA-256** (avec utilisateur et date
     d'expiration) dans `tokens.json`, puis posez le cookie `remember_me` (httponly + samesite) ;
   - `dashboard.php` : complétez le `// TODO` — si pas de session mais cookie présent,
     vérifiez l'empreinte du cookie dans `tokens.json` et reconnectez l'utilisateur ;
   - `logout.php` : retirez le token du fichier et expirez le cookie.
2. Connectez-vous en cochant la case, fermez le navigateur, rouvrez `dashboard.php` : vous êtes reconnecté.
3. Vérifiez `tokens.json` : seul le **hash** apparaît, jamais le token brut.

### Solution

```php
// login.php — création du token
$token = bin2hex(random_bytes(32));
$tokens[hash('sha256', $token)] = [
    'user'    => $email,
    'expires' => date('Y-m-d H:i:s', time() + 30 * 24 * 3600),
];
file_put_contents('tokens.json', json_encode($tokens));
setcookie('remember_me', $token, ['expires' => time() + 30*24*3600, 'httponly' => true, 'samesite' => 'Lax']);

// dashboard.php — reconnexion automatique
$token = $_COOKIE['remember_me'] ?? '';
$entree = $tokens[hash('sha256', $token)] ?? null;
if ($entree && $entree['expires'] > date('Y-m-d H:i:s')) {
    $_SESSION['user'] = $entree['user'];   // ✅ reconnecté
}
```

## Ce qu'il faut retenir

- `random_bytes(32)` → **seul** générateur sûr ; jamais `rand()`/`mt_rand()` pour la sécurité.
- On stocke l'**empreinte SHA-256** du token, pas le token en clair.
- Cookie : `httponly` + `samesite=Lax` + expiration.
- On révoque le token à la déconnexion.
