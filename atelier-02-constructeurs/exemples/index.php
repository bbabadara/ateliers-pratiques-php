<?php
declare(strict_types=1);
require_once __DIR__ . '/Book.php';

$livres = [
    new Book('Le Petit Prince', 'Antoine de Saint-Exupéry', 5),
    new Book('1984', 'George Orwell'),
    new Book("L'Alchimiste", 'Paulo Coelho', 2),
];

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
    <title>Atelier 02 — Constructeurs</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <header class="bg-indigo-700 text-white px-6 py-8">
        <div class="max-w-4xl mx-auto">
            <span class="text-indigo-200 text-sm font-semibold uppercase tracking-wider">Atelier 02</span>
            <h1 class="text-2xl font-bold mt-1">Constructeurs — un objet créé en une ligne</h1>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-8">
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php foreach ($livres as $livre): ?>
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                    <h2 class="font-semibold text-lg text-slate-800"><?= $livre->titre ?></h2>
                    <p class="text-sm text-slate-500"><?= $livre->auteur ?></p>
                    <div class="mt-3 text-sm text-slate-600">
                        Quantité : <span class="font-semibold"><?= $livre->quantite ?></span>
                    </div>
                    <span class="inline-block mt-3 px-2.5 py-1 rounded-full text-xs font-semibold <?= couleurStatut($livre->afficherStatut()) ?>">
                        <?= $livre->afficherStatut() ?>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-4 bg-slate-200 text-slate-700 rounded-xl p-4 text-sm">
            <strong>À remarquer :</strong> le deuxième livre a été créé sans quantité
            (<code>new Book('1984', 'Orwell')</code>) → la valeur par défaut <code>1</code> s'applique.
        </div>

        <div class="mt-8 bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-700 mb-2">La classe Book (promotion de propriétés)</h2>
            <pre class="bg-slate-900 text-green-300 text-sm p-4 rounded-lg overflow-x-auto"><?= htmlspecialchars(file_get_contents(__DIR__ . '/Book.php')) ?></pre>
        </div>
    </main>
</body>
</html>
