<?php
// =============================================
// EXERCICE ATELIER 16 — Résoudre sans « new »
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/Container.php';
require_once __DIR__ . '/Classes.php';

$container = new Container();

// TODO : enregistrer le binding de l'interface vers InMemoryBookRepository
$container->bind(BookRepositoryInterface::class, fn ($c) => new InMemoryBookRepository());

// TODO : résoudre BookController via le container (pas de « new » !)
$controller = $container->make(BookController::class);
$livres = $controller->liste();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 16 — Container IoC</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow p-8">
        <h1 class="text-2xl font-bold text-slate-800">Container IoC</h1>
        <p class="mt-2 text-sm text-slate-500">Le contrôleur a été construit par le container, sans <code>new BookController</code>.</p>
        <ul class="mt-4 space-y-2">
            <?php foreach ($livres as $l): ?>
                <li class="bg-slate-50 rounded-lg px-4 py-2">• <?= htmlspecialchars($l['titre']) ?> <span class="text-slate-400">(<?= $l['quantite'] ?>)</span></li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>
