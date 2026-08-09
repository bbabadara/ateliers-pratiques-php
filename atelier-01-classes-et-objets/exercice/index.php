<?php
// =============================================
// EXERCICE ATELIER 01 — Afficher des objets User
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/User.php';

$admin = new User();
$admin->nom = 'Dupont';
$admin->prenom = 'Alice';
$admin->email = 'alice@biblio.fr';
$admin->role = 'admin';

$lecteur = new User();
$lecteur->nom = 'Martin';
$lecteur->prenom = 'Bob';
$lecteur->email = 'bob@biblio.fr';
$lecteur->role = 'lecteur';

$users = [$admin, $lecteur];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 01 — Users</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold text-slate-800 mb-6">Les utilisateurs</h1>
        <div class="grid sm:grid-cols-2 gap-4">
            <?php foreach ($users as $user): ?>
                <div class="bg-white rounded-xl shadow p-5">
                    <!-- TODO : afficher nomComplet(), email et un badge du rôle -->
                    <h2 class="font-semibold"><?= $user->nomComplet() ?></h2>
                    <p class="text-sm text-slate-500"><?= $user->email ?></p>
                    <span class="inline-block mt-2 bg-indigo-100 text-indigo-700 text-xs font-semibold px-2.5 py-1 rounded-full"><?= $user->role ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
