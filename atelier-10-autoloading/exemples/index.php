<?php
declare(strict_types=1);
require_once __DIR__ . '/autoload.php';

use App\Models\Category;
use App\Models\Book;
use App\Services\CategoryService;

$categories = [
    new Category('Science-Fiction'),
    new Category('Roman'),
    new Category('Jeunesse'),
];

$livres = [
    new Book('Dune', 'Frank Herbert', 'Science-Fiction'),
    new Book('1984', 'George Orwell', 'Roman'),
];

$service = new CategoryService();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Atelier 10 — Autoloading</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <header class="bg-indigo-700 text-white px-6 py-8">
        <div class="max-w-4xl mx-auto">
            <span class="text-indigo-200 text-sm font-semibold uppercase tracking-wider">Atelier 10</span>
            <h1 class="text-2xl font-bold mt-1">Autoloading — un seul require_once, tout est chargé</h1>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-8">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-700 mb-2">Le seul require du fichier</h2>
            <pre class="bg-slate-900 text-green-300 text-sm p-4 rounded-lg overflow-x-auto">require_once __DIR__ . '/autoload.php';

use App\Models\Category;
use App\Models\Book;
use App\Services\CategoryService;

// Aucun require supplémentaires : tout est chargé automatiquement !</pre>
        </div>

        <div class="mt-6 grid sm:grid-cols-2 gap-4">
            <?php foreach ($categories as $cat): ?>
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                    <p class="font-semibold text-indigo-700"><?= $service->decrire($cat) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-6 bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-700 mb-2">Notre autoloader PSR-4</h2>
            <pre class="bg-slate-900 text-green-300 text-sm p-4 rounded-lg overflow-x-auto"><?= htmlspecialchars(file_get_contents(__DIR__ . '/autoload.php')) ?></pre>
        </div>
    </main>
</body>
</html>
