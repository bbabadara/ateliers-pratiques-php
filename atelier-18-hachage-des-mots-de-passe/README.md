# Atelier 18 — Hachage des mots de passe

**Objectif** : comprendre pourquoi et comment hacher un mot de passe avec PHP, en production, de façon sûre.

---

## 1. Le problème

Stocker un mot de passe **en clair** en base de données est une catastrophe :
si la base est volée, tous les comptes sont compromis.

Et « encrypter » ne suffit pas non plus : un chiffrement est **réversible** (il faut
conserver la clé quelque part… à côté des mots de passe). La bonne approche est le
**hachage** : une transformation **irréversible**.

```
mot de passe ──→ hash (chaîne unique, impossible à « dé-hacher »)
```

Pour vérifier la connexion, on ne compare pas les mots de passe : on **re-hache**
le mot de passe saisi et on compare les deux hash.

## 2. Pourquoi ne pas utiliser md5 ou sha1 ?

`md5()` et `sha1()` sont des fonctions de hachage **rapides**… trop rapides :
un attaquant peut tester **des milliards de mots de passe par seconde** avec un GPU.

```php
$hash = md5('secret123');     // ❌ 931e958ce01d…  → calculable en ~1 microseconde
$hash = sha1('secret123');    // ❌ 401974d9…       → idem
```

On dit que ces fonctions sont conçues pour l'**intégrité** (vérifier qu'un fichier
n'est pas corrompu), **pas** pour stocker des mots de passe.

Pour les mots de passe, il faut un hachage **lent et adaptatif** : bcrypt, scrypt ou argon2.

## 3. `password_hash` et `password_verify`

Depuis PHP 5.5, PHP fournit deux fonctions dédiées :

```php
// 1. À l'inscription : on hache le mot de passe AVANT de le stocker.
$hash = password_hash($motDePasse, PASSWORD_DEFAULT);

// 2. À la connexion : on compare le mot de passe saisi au hash stocké.
if (password_verify($motDePasseSaisi, $hash)) {
    // ✅ mot de passe correct
}
```

Ce qu'il faut savoir :

- `PASSWORD_DEFAULT` vaut actuellement **bcrypt** (algorithme lent, mémorisé par PHP) ;
- le **sel** (valeur aléatoire ajoutée au mot de passe) est généré **automatiquement**
  et **inclus dans le hash** — pas besoin de le stocker à part ;
- chaque appel de `password_hash` produit un hash **différent** pour le même mot de passe
  (grâce au sel aléatoire) :
  `$2y$10$...` — l'avant-dernière partie (`10`) est le **coût** (facteur de lenteur).

## 4. Régler le coût et choisir l'algorithme

On peut paramétrer le **coût** (la lenteur) et choisir **argon2id** (recommandé, résistant
au GPU) :

```php
$hash = password_hash($motDePasse, PASSWORD_ARGON2ID, ['memory_cost' => 65536, 'time_cost' => 4]);
$hash = password_hash($motDePasse, PASSWORD_DEFAULT, ['cost' => 12]);   // bcrypt avec coût 12
```

Règle pratique : le coût doit être réglé pour que le hachage prenne **~100 ms** sur
le serveur (ni trop rapide, ni trop lent pour vos utilisateurs).

## 5. `password_needs_rehash` : monter en sécurité sans tout casser

Quand vous augmentez le coût ou changez d'algorithme, les anciens hash restent valides
mais « faibles ». À chaque connexion, on peut re-hacher si besoin :

```php
if (password_needs_rehash($hash, PASSWORD_DEFAULT, ['cost' => 12])) {
    $nouveauHash = password_hash($motDePasseSaisi, PASSWORD_DEFAULT, ['cost' => 12]);
    // … mettre à jour le hash en base
}
```

Cela permet d'améliorer la sécurité **progressivement**, sans inviter les utilisateurs à changer de mot de passe.

## 6. Les règles d'or

1. **Jamais** de mot de passe en clair, ni en base, ni dans les logs.
2. **Jamais** `md5`/`sha1`/`sha256` seuls : trop rapides.
3. Toujours `password_hash` (bcrypt ou argon2id) + `password_verify`.
4. Ne **jamais** inventer son propre sel ou son propre algorithme.
5. Utiliser une connexion **HTTPS** pour que le mot de passe ne circule pas en clair.

## 7. Exercice guidé

**Objectif** : une mini-inscription + connexion où les mots de passe sont stockés hachés.

1. Reproduisez `exemples/` dans `exercice/` :
   - `register.php` : formulaire (nom, email, mot de passe). Complétez le `// TODO`
     pour **hacher** le mot de passe avec `password_hash` avant de l'ajouter au fichier `utilisateurs.json` ;
   - `login.php` : formulaire de connexion. Complétez le `// TODO` pour vérifier le
     mot de passe avec `password_verify` ;
   - `utilisateurs.json` : fichier de stockage (démo, sans base de données).
2. Inscrivez-vous, puis ouvrez `utilisateurs.json` : le mot de passe doit être **haché**.
3. Connectez-vous avec le bon mot de passe, puis avec un mauvais.

### Solution

```php
// register.php — point clé
$hash = password_hash($motDePasse, PASSWORD_DEFAULT);   // ✅ à stocker
$utilisateurs[$email] = ['nom' => $nom, 'password' => $hash];

// login.php — point clé
if (password_verify($motDePasseSaisi, $utilisateurs[$email]['password'])) {
    $_SESSION['user'] = $email;                          // ✅ connexion réussie
}
```

## Ce qu'il faut retenir

- `password_hash($mdp, PASSWORD_DEFAULT)` pour **stocker**, `password_verify($mdp, $hash)` pour **vérifier**.
- Le sel est automatique ; deux hash du même mot de passe sont différents.
- Un mot de passe se **hache**, jamais se chiffre, jamais en `md5`.
- Le coût se règle et peut être monté en sécurité avec `password_needs_rehash`.
