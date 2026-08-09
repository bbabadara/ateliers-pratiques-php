<?php
// =============================================
// EXERCICE ATELIER 04 — Afficher les 3 rôles
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/Admin.php';
require_once __DIR__ . '/Bibliothecaire.php';
require_once __DIR__ . '/Lecteur.php';

$admin = new Admin('Dupont', 'Alice', 'alice@biblio.fr');
$biblio = new Bibliothecaire('Martin', 'Bob', 'bob@biblio.fr');
$lecteur = new Lecteur('Durand', 'Claire', 'claire@biblio.fr');

$fiches = [
    [$admin->nomComplet(), $admin->getRole(), $admin->getEmail(), $admin->gererUtilisateurs()],
    [$biblio->nomComplet(), $biblio->getRole(), $biblio->getEmail(), $biblio->gererLivres()],
    [$lecteur->nomComplet(), $lecteur->getRole(), $lecteur->getEmail(), $lecteur->emprunterLivre()],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 04 — Héritage</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold text-slate-800 mb-6">Les 3 rôles de la bibliothèque</h1>
        <div class="grid sm:grid-cols-3 gap-4">
            <?php foreach ($fiches as [$nom, $role, $email, $capacite]): ?>
                <div class="bg-white rounded-xl shadow p-5">
                    <h2 class="font-semibold"><?= $nom ?></h2>
                    <p class="text-sm text-slate-500"><?= $email ?></p>
                    <span class="inline-block mt-2 bg-indigo-100 text-indigo-700 text-xs font-semibold px-2.5 py-1 rounded-full"><?= $role ?></span>
                    <p class="mt-3 text-sm bg-slate-50 rounded-lg p-3"><?= $capacite ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
