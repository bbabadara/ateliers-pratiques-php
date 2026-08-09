# Atelier 20 — Upload de fichiers

**Objectif** : recevoir un fichier (image, document…) depuis un formulaire HTML,
le **valider** correctement et l'enregistrer **en toute sécurité** sur le serveur.

---

## 1. Le problème

Un utilisateur veut envoyer une image de couverture pour son livre. Depuis le
navigateur, un formulaire peut envoyer un **fichier binaire** — mais celui-ci
doit être traité avec beaucoup de précautions :

- on ne fait **jamais confiance** au navigateur (nom, type, taille déclarés) ;
- un fichier trop gros sature le disque ;
- un fichier mal nommé peut **écraser** un fichier existant ;
- un fichier piégé (`.php`, `.exe`) peut être **exécuté** par le serveur → prise de contrôle.

## 2. Le formulaire HTML

Deux choses obligatoires :

1. `method="post"` et `enctype="multipart/form-data"` ;
2. un champ `<input type="file" name="couverture">`.

```html
<form method="post" enctype="multipart/form-data">
    <input type="file" name="couverture" accept="image/*">
    <button type="submit">Envoyer</button>
</form>
```

C'est `enctype="multipart/form-data"` qui permet d'envoyer le contenu binaire.
Sans lui, seul le nom du fichier arrive et `$_FILES` est vide.

## 3. La superglobale `$_FILES`

Chaque champ reçoit un tableau :

```php
$_FILES['couverture'] = [
    'name'     => 'photo.jpg',     // nom d'origine (à NE PAS utiliser tel quel)
    'type'     => 'image/jpeg',    // type déclaré PAR LE NAVIGATEUR (falsifiable)
    'tmp_name' => 'C:\xampp\tmp\phpXXXX.tmp', // fichier temporaire sur le serveur
    'error'    => 0,               // code d'erreur (0 = UPLOAD_ERR_OK)
    'size'     => 48213,           // taille en octets (déclarée par le navigateur)
];
```

Le fichier est déposé dans un dossier **temporaire** ; il faut le **déplacer**
vers sa destination définitive avant la fin de la requête.

`error` peut valoir `UPLOAD_ERR_OK` (0), `UPLOAD_ERR_INI_SIZE` (1, dépasse
`upload_max_filesize`), `UPLOAD_ERR_FORM_SIZE` (2, dépasse `MAX_FILE_SIZE`),
`UPLOAD_ERR_PARTIAL` (3, upload interrompu), `UPLOAD_ERR_NO_FILE` (4, aucun fichier)…

## 4. Valider le fichier

### 4.1 Le code d'erreur

```php
if ($_FILES['couverture']['error'] !== UPLOAD_ERR_OK) {
    // afficher un message d'erreur, arrêter
}
```

### 4.2 La taille

La limite côté client (`MAX_FILE_SIZE`) n'est qu'une indication. On **re-vérifie
toujours côté serveur** :

```php
if ($_FILES['couverture']['size'] > 2 * 1024 * 1024) { // 2 Mo
    throw new ValidationException('Image trop volumineuse.');
}
```

### 4.3 Le type réel : `finfo`

❌ `$_FILES['couverture']['type']` vient du navigateur → **falsifiable**.
✅ `finfo` **lit le contenu** du fichier et détecte le vrai type MIME :

```php
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime  = finfo_file($finfo, $_FILES['couverture']['tmp_name']);
finfo_close($finfo);

$autorises = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
if (!in_array($mime, $autorises, true)) {
    throw new ValidationException('Le fichier doit être une image.');
}
```

Un fichier `texte.php` renommé `texte.png` sera détecté comme `text/x-php` et refusé.
C'est **cette** valeur qu'on utilise, jamais l'extension ni `$_FILES['type']`.

## 5. Enregistrer le fichier

### 5.1 `move_uploaded_file()`

Seule cette fonction garantit que le fichier provient bien de l'upload :
`move_uploaded_file($tmpName, $destination)`. Ne pas utiliser `rename()` ou
`file_put_contents()` sur `tmp_name`.

### 5.2 Un nom unique

Le nom d'origine peut contenir `../`, des caractères bizarres, ou écraser un
fichier. On génère donc **notre propre nom** :

```php
$extension = array_search($mime, $autorises, true); // 'jpg', 'png'…
$filename  = bin2hex(random_bytes(16)) . '.' . $extension; // ex. 3f9c2a…d1.png
move_uploaded_file($tmpName, __DIR__ . '/uploads/' . $filename);
```

On déduit l'extension du **type MIME détecté**, pas de l'extension fournie par l'utilisateur.

## 6. Sécurité : résumé des règles d'or

- Toujours vérifier `error === UPLOAD_ERR_OK`.
- Re-vérifier la **taille** côté serveur.
- Détecter le type avec **`finfo`** (contenu), jamais avec `$_FILES['type']` ni l'extension.
- N'utiliser **jamais** le nom client : générer un nom aléatoire + extension issue du MIME.
- N'accepter qu'une **liste blanche** de types (images ici) et d'extensions.
- Utiliser `move_uploaded_file()`.
- Idéalement, stocker hors de la racine web et servir via un script de contrôle.
- S'appuyer sur l'atelier 19 pour nommer les fichiers : `bin2hex(random_bytes(16))`.

## 7. Exercice guidé

**Objectif** : écrire `exercice/upload.php` qui accepte uniquement des images
(JPG, PNG, GIF, WebP) de 2 Mo max et les enregistre dans `exercice/uploads/`.

1. Reproduisez le formulaire (`enctype="multipart/form-data"`, champ `image`).
2. Traitez le POST :
   - `// TODO 1` : refusez si `error !== UPLOAD_ERR_OK` (message « L'envoi a échoué. ») ;
   - `// TODO 2` : refusez si `size > 2 Mo` ;
   - `// TODO 3` : détectez le type avec `finfo` et refusez s'il n'est pas dans la liste blanche ;
   - `// TODO 4` : générez un nom unique (`random_bytes` + extension issue du MIME) et `move_uploaded_file()` vers `uploads/` ;
   - affichez l'image uploadée (ou le message d'erreur).
3. Testez : envoyez un vrai PNG (OK), un fichier `.txt` renommé `.png` (refusé ✅), et un gros fichier (refusé ✅).

### Solution

```php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fichier = $_FILES['image'] ?? null;
    $erreur  = null;

    // TODO 1
    if (!$fichier || $fichier['error'] !== UPLOAD_ERR_OK) {
        $erreur = "L'envoi a échoué.";
    } elseif ($fichier['size'] > 2 * 1024 * 1024) { // TODO 2
        $erreur = 'Image trop volumineuse (2 Mo max).';
    } else {
        // TODO 3
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $fichier['tmp_name']);
        finfo_close($finfo);

        $autorises = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];

        if (!isset($autorises[$mime])) {
            $erreur = 'Le fichier doit être une image (JPG, PNG, GIF ou WebP).';
        } else {
            // TODO 4
            $filename = bin2hex(random_bytes(16)) . '.' . $autorises[$mime];
            $chemin   = __DIR__ . '/uploads/' . $filename;
            move_uploaded_file($fichier['tmp_name'], $chemin);
            $imageEnvoyee = 'uploads/' . $filename;
        }
    }
}
```

## Ce qu'il faut retenir

- `enctype="multipart/form-data"` est obligatoire pour envoyer un fichier.
- `$_FILES` contient un **fichier temporaire** à déplacer avec `move_uploaded_file()`.
- Type et taille annoncés par le navigateur sont **falsifiables** : `finfo` lit le vrai contenu, on re-vérifie la taille.
- On ne reprend jamais le nom client : nom aléatoire + extension issue du **MIME détecté**.
