<?php
// =============================================
// EXERCICE ATELIER 06 — Afficher les rôles + erreur d'instanciation
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/Admin.php';
require_once __DIR__ . '/Bibliothecaire.php';
require_once __DIR__ . '/Lecteur.php';

// Tentez d'instancier Personne dans un try/catch pour constater l'erreur :
// try { $p = new Personne('X', 'Y', 'z@z.fr'); } catch (Error $e) { $erreur = $e->getMessage(); }

$personnes = [
    new Admin('Dupont', 'Alice', 'alice@biblio.fr'),
    new Bibliothecaire('Martin', 'Bob', 'bob@biblio.fr'),
    new Lecteur('Durand', 'Claire', 'claire@biblio.fr'),
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 06 — Classes abstraites</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold text-slate-800 mb-6">Personne ne peut être instanciée…</h1>
        <?php if (isset($erreur)): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 mb-4"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>
        <div class="grid sm:grid-cols-3 gap-4">
            <?php foreach ($personnes as $p): ?>
                <div class="bg-white rounded-xl shadow p-5">
                    <span class="inline-block bg-indigo-100 text-indigo-700 text-xs font-semibold px-2.5 py-1 rounded-full"><?= $p->getRole() ?></span>
                    <h2 class="mt-3 font-semibold"><?= $p->nomComplet() ?></h2>
                    <p class="text-sm text-slate-500"><?= $p->getEmail() ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
