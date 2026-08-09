# Atelier 21 — Cloudinary (stockage distant)

**Objectif** : envoyer une image vers un **stockage distant dans le cloud**
(Cloudinary), comprendre la **signature** de sécurité, l'envoi avec **cURL**,
et mettre en place un **fallback local** quand le service n'est pas configuré.

---

## 1. Le problème

L'atelier 20 enregistre les images **sur le disque du serveur** : cela sature
l'espace, demande une sauvegarde, et limite l'application à un seul serveur.
Solution : confier les images à un service distant (CDN) comme **Cloudinary**,
qui offre aussi des **transformations d'images à la volée** (redimensionner,
recadrer, compresser…) directement dans l'URL.

## 2. Créer un compte et récupérer les identifiants

1. Inscrivez-vous sur https://cloudinary.com/ (offre gratuite).
2. Sur le **Dashboard**, relevez trois valeurs :

| Identifiant   | Rôle                                                    |
|---------------|---------------------------------------------------------|
| `cloud_name`  | identifie **votre** espace de stockage                  |
| `api_key`     | clé publique du compte                                  |
| `api_secret`  | clé secrète (ne jamais l'exposer côté client)           |

## 3. L'endpoint d'upload

L'API REST s'appelle par **HTTP POST** multipart :

```
https://api.cloudinary.com/v1_1/{cloud_name}/image/upload
```

Paramètres envoyés :

- `file` → le fichier (objet `CURLFile` en PHP) ;
- `api_key` → votre clé publique ;
- `timestamp` → l'heure Unix (anti-rejeu) ;
- `signature` → la preuve que la requête vient bien de vous.

## 4. La signature HMAC/SHA1

Sans signature, n'importe qui pourrait uploader dans votre compte. On calcule :

```php
$signature = sha1('timestamp=' . $timestamp . $api_secret);
```

Le `api_secret` est **concatené** aux paramètres triés, puis **haché SHA-1**.
Le serveur refait le calcul de son côté : si les deux signatures diffèrent,
la requête est refusée. (Version simplifiée : on ne signe que `timestamp`.
La version complète signe *tous* les paramètres triés par ordre alphabétique.)

## 5. L'envoi avec cURL (multipart)

```php
$ch = curl_init('https://api.cloudinary.com/v1_1/' . $cloudName . '/image/upload');
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POSTFIELDS     => [
        'file'      => new \CURLFile($tmpName),
        'api_key'   => $apiKey,
        'timestamp' => (string) $timestamp,
        'signature' => $signature,
    ],
]);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
echo $data['secure_url']; // https://res.cloudinary.com/…
```

`CURLOPT_POSTFIELDS` avec un tableau + un `CURLFile` produit un corps
**multipart/form-data** automatiquement.

## 6. La réponse et les transformations

La réponse JSON contient entre autres : `secure_url` (URL HTTPS), `public_id`,
`format`, `width`, `height`…

```json
{
  "secure_url": "https://res.cloudinary.com/moncloud/image/upload/v1712345678/abc123.jpg",
  "public_id": "abc123",
  "format": "jpg",
  "width": 640,
  "height": 480
}
```

Les **transformations** se font dans l'URL, sans aucun traitement local :

```html
<img src="https://res.cloudinary.com/moncloud/image/upload/w_400,q_auto/couverture.jpg" alt="…">
```

→ `w_400` redimensionne à 400 px, `q_auto` choisit la meilleure compression.

## 7. Le fallback local (stratégie du projet final)

Le service ne doit pas être obligatoire. Dans `bibliotheque/`, le
`UploadService` teste si Cloudinary est configuré :

```php
if ($this->isCloudinaryConfigured()) {
    return $this->uploadToCloudinary($tmpName); // URL https://…
}
return $this->uploadLocally($tmpName);          // /uploads/nom.jpg
```

Sans identifiants → stockage local ; avec identifiants → stockage distant.
L'application fonctionne **dans les deux cas**.

## 8. Exercice guidé

**Objectif** : compléter `exercice/upload.php` (avec `exercice/config.php`) pour
envoyer une image vers Cloudinary quand c'est configuré, sinon en local.

1. Remplissez vos identifiants dans `config.php`.
2. Dans `upload.php`, traitez le POST :
   - `// TODO 1` : chargez la config et calculez `$timestamp` et la `$signature`
     (`sha1('timestamp=' . $timestamp . $apiSecret)`) ;
   - `// TODO 2` : préparez `curl_init('https://api.cloudinary.com/v1_1/…/image/upload')`
     avec `CURLOPT_POSTFIELDS` contenant `file` (`new \CURLFile($tmpName)`),
     `api_key`, `timestamp`, `signature` ;
   - `// TODO 3` : exécutez, décodez la réponse et affichez `secure_url` ;
   - `// TODO 4` (fallback) : si la config est vide, enregistrez localement
     avec `move_uploaded_file()` comme à l'atelier 20.
3. Testez : une image → URL `res.cloudinary.com` ; puis videz `config.php`
   (ou mettez `enabled => false`) → l'image part dans `uploads/`.

### Solution

```php
$config = require __DIR__ . '/config.php';

if ($config['enabled'] && $config['cloud_name'] !== '') {
    // TODO 1
    $timestamp = time();
    $signature = sha1('timestamp=' . $timestamp . $config['api_secret']);

    // TODO 2
    $ch = curl_init('https://api.cloudinary.com/v1_1/' . $config['cloud_name'] . '/image/upload');
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS     => [
            'file'      => new \CURLFile($fichier['tmp_name']),
            'api_key'   => (string) $config['api_key'],
            'timestamp' => (string) $timestamp,
            'signature' => $signature,
        ],
    ]);

    // TODO 3
    $response = curl_exec($ch);
    curl_close($ch);
    $data = json_decode((string) $response, true);
    $imageEnvoyee = $data['secure_url'] ?? null;
} else {
    // TODO 4 — fallback local (atelier 20)
    $nom = bin2hex(random_bytes(16)) . '.jpg';
    move_uploaded_file($fichier['tmp_name'], __DIR__ . '/uploads/' . $nom);
    $imageEnvoyee = 'uploads/' . $nom;
}
```

## Ce qu'il faut retenir

- Un service distant (CDN) évite la saturation du disque et permet les
  **transformations dans l'URL** (`w_400`, `q_auto`…).
- `cloud_name`, `api_key` et `api_secret` viennent du Dashboard du compte.
- La requête est **signée** : `sha1('timestamp=' . $timestamp . $api_secret)`.
- L'envoi multipart se fait avec **cURL** + `CURLFile`.
- Toujours prévoir un **fallback local** : l'app doit fonctionner sans le service.
