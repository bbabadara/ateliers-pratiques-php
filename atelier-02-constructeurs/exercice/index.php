<?php
// =============================================
// EXERCICE ATELIER 02 — Créer des users en une ligne
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/User.php';

$admin = new User('Dupont', 'Alice', 'alice@biblio.fr', 'admin');
$biblio = new User('Martin', 'Bob', 'bob@biblio.fr', 'bibliothecaire');
$lecteur = new User('Durand', 'Claire', 'claire@biblio.fr');

$users = [$admin, $biblio, $lecteur];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 02 — Users</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold text-slate-800 mb-6">Les utilisateurs</h1>
        <div class="grid sm:grid-cols-3 gap-4">
            <?php foreach ($users as $user): ?>
                <div class="bg-white rounded-xl shadow p-5">
                    <h2 class="font-semibold"><?= $user->nomComplet() ?></h2>
                    <p class="text-sm text-slate-500"><?= $user->email ?></p>
                    <span class="inline-block mt-2 bg-indigo-100 text-indigo-700 text-xs font-semibold px-2.5 py-1 rounded-full"><?= $user->role ?></span>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="mt-4 text-sm text-slate-500">Le lecteur a été créé sans rôle : la valeur par défaut <code>lecteur</code> s'applique.</p>
    </div>
</body>
</html>
