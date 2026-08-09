<?php
declare(strict_types=1);
require_once __DIR__ . '/Book.php';

$livres = [];

$livre1 = new Book();
$livre1->titre = 'Le Petit Prince';
$livre1->auteur = 'Antoine de Saint-Exupéry';
$livre1->quantite = 5;
$livres[] = $livre1;

$livre2 = new Book();
$livre2->titre = '1984';
$livre2->auteur = 'George Orwell';
$livre2->quantite = 0;
$livres[] = $livre2;

$livre3 = new Book();
$livre3->titre = 'L\'Alchimiste';
$livre3->auteur = 'Paulo Coelho';
$livre3->quantite = 2;
$livres[] = $livre3;

function couleurStatut(string $statut): string
{
    return match ($statut) {
        'En stock' => 'bg-green-100 text-green-700',
        'Stock faible' => 'bg-amber-100 text-amber-700',
        default => 'bg-red-100 text-red-700',
    };
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Atelier 01 — Classes et objets</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <header class="bg-indigo-700 text-white px-6 py-8">
        <div class="max-w-4xl mx-auto">
            <span class="text-indigo-200 text-sm font-semibold uppercase tracking-wider">Atelier 01</span>
            <h1 class="text-2xl font-bold mt-1">Classes et objets — la classe Book</h1>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-8">
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php foreach ($livres as $livre): ?>
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                    <h2 class="font-semibold text-lg text-slate-800"><?= $livre->titre ?></h2>
                    <p class="text-sm text-slate-500"><?= $livre->auteur ?></p>
                    <div class="mt-3 space-y-1.5 text-sm">
                        <p>Quantité : <span class="font-semibold"><?= $livre->quantite ?></span></p>
                        <p>Disponible : <span class="font-semibold"><?= $livre->estDisponible() ? 'Oui' : 'Non' ?></span></p>
                    </div>
                    <span class="inline-block mt-3 px-2.5 py-1 rounded-full text-xs font-semibold <?= couleurStatut($livre->afficherStatut()) ?>">
                        <?= $livre->afficherStatut() ?>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-8 bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-700 mb-2">Le code de la classe Book</h2>
            <pre class="bg-slate-900 text-green-300 text-sm p-4 rounded-lg overflow-x-auto"><?= htmlspecialchars(file_get_contents(__DIR__ . '/Book.php')) ?></pre>
        </div>
    </main>
</body>
</html>
