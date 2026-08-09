<?php
declare(strict_types=1);
require_once __DIR__ . '/BookRepositoryInterface.php';
require_once __DIR__ . '/InMemoryBookRepository.php';
require_once __DIR__ . '/BookController.php';

// Le même contrôleur, avec DEUX implémentations différentes de l'interface.
// Aucune modification du contrôleur n'est nécessaire : la dépendance est injectée.

$controllerMemoire = new BookController(new InMemoryBookRepository());
$livresMemoire = $controllerMemoire->liste();

$detail = $controllerMemoire->detail(2);

// Version MySQL (optionnelle — nécessite l'import du schéma de l'atelier 13)
$controllerMysql = null;
$livresMysql = null;
if (file_exists(__DIR__ . '/../atelier-13-repository-pdo/exemples/Database.php')) {
    require_once __DIR__ . '/../atelier-13-repository-pdo/exemples/Database.php';
    require_once __DIR__ . '/../atelier-13-repository-pdo/exemples/BookRepository.php';
    try {
        $controllerMysql = new BookController(new BookRepository(Database::connect()));
        $livresMysql = $controllerMysql->liste();
    } catch (PDOException) {
        $controllerMysql = null;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Atelier 15 — Injection de dépendances</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <header class="bg-indigo-700 text-white px-6 py-8">
        <div class="max-w-4xl mx-auto">
            <span class="text-indigo-200 text-sm font-semibold uppercase tracking-wider">Atelier 15</span>
            <h1 class="text-2xl font-bold mt-1">Injection de dépendances — le contrôleur ne fabrique rien</h1>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-8">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-700 mb-2">Le même contrôleur, deux implémentations injectées</h2>
            <pre class="bg-slate-900 text-green-300 text-sm p-4 rounded-lg overflow-x-auto">$controllerMemoire = new BookController(new InMemoryBookRepository());
$controllerMysql   = new BookController(new BookRepository(Database::connect()));

// Aucune différence dans BookController !</pre>
        </div>

        <div class="mt-6 grid sm:grid-cols-2 gap-4">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                <h3 class="font-bold text-slate-700">📦 Repository en mémoire</h3>
                <ul class="mt-3 space-y-1.5 text-sm">
                    <?php foreach ($livresMemoire as $l): ?>
                        <li>• <?= htmlspecialchars($l['titre']) ?> <span class="text-slate-400">(<?= $l['quantite'] ?>)</span></li>
                    <?php endforeach; ?>
                </ul>
                <p class="mt-3 text-xs text-slate-500">Détail du livre #2 : <strong><?= $detail ? htmlspecialchars($detail['titre']) : 'introuvable' ?></strong></p>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                <h3 class="font-bold text-slate-700">🗄️ Repository MySQL (atelier 13)</h3>
                <?php if ($livresMysql !== null): ?>
                    <ul class="mt-3 space-y-1.5 text-sm">
                        <?php foreach ($livresMysql as $l): ?>
                            <li>• <?= htmlspecialchars($l['titre']) ?> <span class="text-slate-400">(<?= $l['quantite'] ?>)</span></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="mt-3 text-sm text-slate-500">Base non configurée — importez le schéma de l'atelier 13 pour voir cette colonne.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
