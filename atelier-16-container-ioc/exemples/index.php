<?php
declare(strict_types=1);
require_once __DIR__ . '/Container.php';
require_once __DIR__ . '/BookRepositoryInterface.php';
require_once __DIR__ . '/InMemoryBookRepository.php';
require_once __DIR__ . '/BookController.php';

$container = new Container();

// Enregistrement : l'interface -> une fabrique.
$container->bind(
    BookRepositoryInterface::class,
    fn ($c) => new InMemoryBookRepository()
);

// Résolution automatique : le container lit le constructeur de BookController,
// voit qu'il faut un BookRepositoryInterface, applique le binding, et construit.
$controller = $container->make(BookController::class);
$livres = $controller->liste();

// Démonstration : une classe sans constructeur.
class Logger
{
    public function log(string $message): string
    {
        return "log: $message";
    }
}
$logger = $container->make(Logger::class);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Atelier 16 — Container IoC</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <header class="bg-indigo-700 text-white px-6 py-8">
        <div class="max-w-4xl mx-auto">
            <span class="text-indigo-200 text-sm font-semibold uppercase tracking-wider">Atelier 16</span>
            <h1 class="text-2xl font-bold mt-1">Container IoC — l'assemblage est automatique</h1>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-8">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-700 mb-2">Aucun « new BookController » dans l'application !</h2>
            <pre class="bg-slate-900 text-green-300 text-sm p-4 rounded-lg overflow-x-auto">$container->bind(BookRepositoryInterface::class, fn ($c) => new InMemoryBookRepository());

// Le container lit le constructeur -> injecte le repository -> construit :
$controller = $container->make(BookController::class);</pre>
        </div>

        <div class="mt-6 grid sm:grid-cols-2 gap-4">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                <h3 class="font-bold text-slate-700">📚 Livres résolus par le container</h3>
                <ul class="mt-3 space-y-1.5 text-sm">
                    <?php foreach ($livres as $l): ?>
                        <li>• <?= htmlspecialchars($l['titre']) ?> <span class="text-slate-400">(<?= $l['quantite'] ?>)</span></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                <h3 class="font-bold text-slate-700">🛠️ Classe sans dépendance</h3>
                <p class="mt-3 text-sm"><?= $logger->log('construite par le container sans constructeur') ?></p>
            </div>
        </div>
    </main>
</body>
</html>
