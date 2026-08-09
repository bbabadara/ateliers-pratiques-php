<?php
// =============================================
// EXERCICE ATELIER 15 — Assembler via l'injection
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/BookRepositoryInterface.php';
require_once __DIR__ . '/InMemoryBookRepository.php';
require_once __DIR__ . '/BookController.php';

// TODO : créer le contrôleur avec l'implémentation en mémoire
$controller = new BookController(new InMemoryBookRepository());
$livres = $controller->liste();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 15 — Injection de dépendances</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow p-8">
        <h1 class="text-2xl font-bold text-slate-800">Injection de dépendances</h1>
        <p class="mt-2 text-sm text-slate-500">Le contrôleur reçoit son repository de l'extérieur : remplacez l'implémentation sans toucher au contrôleur !</p>
        <ul class="mt-4 space-y-2">
            <?php foreach ($livres as $l): ?>
                <li class="bg-slate-50 rounded-lg px-4 py-2">• <?= htmlspecialchars($l['titre']) ?> <span class="text-slate-400">(<?= $l['quantite'] ?>)</span></li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>
