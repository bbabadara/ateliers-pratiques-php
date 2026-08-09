<?php
// =============================================
// EXERCICE ATELIER 05 — decrire(User $user)
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/Admin.php';
require_once __DIR__ . '/Bibliothecaire.php';
require_once __DIR__ . '/Lecteur.php';

$users = [
    new Admin('Dupont', 'Alice', 'alice@biblio.fr'),
    new Bibliothecaire('Martin', 'Bob', 'bob@biblio.fr'),
    new Lecteur('Durand', 'Claire', 'claire@biblio.fr'),
];

// TODO : fonction decrire(User $user) qui retourne nomComplet() + afficherAction()
function decrire(User $user): string
{
    return $user->nomComplet() . ' → ' . $user->afficherAction();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 05 — Polymorphisme</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold text-slate-800 mb-6">Un même appel, trois comportements</h1>
        <div class="grid sm:grid-cols-3 gap-4">
            <?php foreach ($users as $user): ?>
                <div class="bg-white rounded-xl shadow p-5">
                    <span class="inline-block bg-indigo-100 text-indigo-700 text-xs font-semibold px-2.5 py-1 rounded-full"><?= $user->getRole() ?></span>
                    <p class="mt-3"><?= decrire($user) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
