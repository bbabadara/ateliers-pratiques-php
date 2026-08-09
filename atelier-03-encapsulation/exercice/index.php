<?php
// =============================================
// EXERCICE ATELIER 03 — Tester l'encapsulation
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/User.php';

$users = [];
try {
    $users[] = new User('Dupont', 'Alice', 'alice@biblio.fr', 'admin');
    $users[] = new User('Martin', 'Bob', 'bob@biblio.fr', 'bibliothecaire');
    $users[] = new User('Durand', 'Claire', 'claire@biblio.fr');
} catch (InvalidArgumentException $e) {
    $erreurCreation = $e->getMessage();
}

$erreurEmail = null;
try {
    $users[] = new User('Test', 'Test', 'pas-un-email');
} catch (InvalidArgumentException $e) {
    $erreurEmail = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 03 — Encapsulation</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold text-slate-800 mb-6">Les utilisateurs (encapsulés)</h1>

        <?php if (!empty($erreurCreation)): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-4">
                <strong>Erreur :</strong> <?= htmlspecialchars($erreurCreation) ?>
            </div>
        <?php endif; ?>

        <div class="grid sm:grid-cols-3 gap-4">
            <?php foreach ($users as $user): ?>
                <div class="bg-white rounded-xl shadow p-5">
                    <h2 class="font-semibold"><?= $user->nomComplet() ?></h2>
                    <p class="text-sm text-slate-500"><?= $user->getEmail() ?></p>
                    <span class="inline-block mt-2 bg-indigo-100 text-indigo-700 text-xs font-semibold px-2.5 py-1 rounded-full"><?= $user->getRole() ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($erreurEmail): ?>
            <div class="mt-4 bg-red-50 border border-red-200 text-red-700 rounded-xl p-4">
                <strong>Email invalide rejeté :</strong> <?= htmlspecialchars($erreurEmail) ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
