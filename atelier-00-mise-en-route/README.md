# Atelier 00 — Mise en route

**Objectif** : installer et configurer votre environnement, comprendre la structure du cours et revoir les bases de PHP avant d'attaquer la POO.

---

## 1. L'environnement de travail

Ce cours fonctionne avec un serveur local de type **XAMPP**, **WAMP** ou **Laragon**.

1. Installez XAMPP : https://www.apachefriends.org
2. Lancez **Apache** (et **MySQL** pour les ateliers à partir du 13).
3. Copiez le dossier `cours-php` dans le dossier `htdocs` de XAMPP
   (`C:\xampp\htdocs\cours-php`).
4. Ouvrez votre navigateur : `http://localhost/cours-php/index.php`

Le **portail** s'affiche avec la liste des 18 ateliers.

## 2. Structure du cours

```
cours-php/
├── index.php                 ← portail des ateliers
├── README.md                 ← guide du cours
├── atelier-00-mise-en-route/
│   ├── README.md             ← explications + exercice
│   └── exemples/             ← code à exécuter
│       ├── index.php
│       ├── 01-variables.php
│       ├── 02-conditions.php
│       ├── 03-boucles.php
│       └── 04-fonctions.php
├── atelier-01-classes-et-objets/
│   └── ...
└── bibliotheque/             ← projet final
```

## 3. PHP et le navigateur

Un fichier PHP exécuté par Apache peut produire du HTML. Le PHP est encadré par
`<?php ... ?>`. Tout ce qui est en dehors de ces balises est du HTML pur.

```php
<!DOCTYPE html>
<html>
<body>
    <h1><?php echo "Bonjour !"; ?></h1>
</body>
</html>
```

## 4. Rappels de base

Ouvrez les fichiers `exemples/01-variables.php`, `02-conditions.php`,
`03-boucles.php` et `04-fonctions.php` dans le navigateur pour revoir :

- les **variables** et les types (string, int, float, bool, array)
- les **conditions** (`if`, `elseif`, `else`, `match`)
- les **boucles** (`for`, `foreach`, `while`)
- les **fonctions** (`function`, paramètres, valeur de retour)

## 5. Exercice guidé

**Objectif** : créer votre première page PHP stylée avec Tailwind.

1. Dans `exercice/`, créez le fichier `presentation.php`.
2. Écrivez une page HTML avec Tailwind (CDN) qui affiche :
   - votre nom et prénom
   - votre âge calculé avec une variable PHP
   - une liste (boucle `foreach`) de vos 3 livres préférés
3. Ouvrez la page dans le navigateur.

### Solution

`exercice/presentation.php` :

```php
<?php
$nom = "Dupont";
$prenom = "Marie";
$anneeNaissance = 2005;
$age = 2026 - $anneeNaissance;
$livres = ["Le Petit Prince", "1984", "L'Alchimiste"];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ma présentation</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-2xl shadow-lg p-8 max-w-md w-full">
        <h1 class="text-2xl font-bold text-indigo-700"><?= $prenom ?> <?= $nom ?></h1>
        <p class="mt-2 text-slate-600">J'ai <span class="font-semibold"><?= $age ?></span> ans.</p>
        <h2 class="mt-6 font-semibold text-slate-700">Mes livres préférés</h2>
        <ul class="mt-2 space-y-1">
            <?php foreach ($livres as $livre): ?>
                <li class="bg-indigo-50 text-indigo-700 px-3 py-1.5 rounded-lg"><?= $livre ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>
```

## Ce qu'il faut retenir

- Apache exécute le PHP et renvoie du HTML au navigateur.
- On utilise `<?php ... ?>` pour ouvrir/fermer le PHP.
- `<?= $x ?>` est un raccourci de `<?php echo $x; ?>`.
- Tailwind est chargé via un CDN : `<script src="https://cdn.tailwindcss.com"></script>`.
