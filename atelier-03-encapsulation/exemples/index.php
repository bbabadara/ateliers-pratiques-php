<?php
declare(strict_types=1);
require_once __DIR__ . '/Book.php';

$livres = [
    new Book('Le Petit Prince', 'Antoine de Saint-Exupéry', 5),
    new Book('1984', 'George Orwell'),
];

function couleurStatut(string $statut): string
{
    return match ($statut) {
        'En stock' => 'bg-green-100 text-green-700',
        'Stock faible' => 'bg-amber-100 text-amber-700',
        default => 'bg-red-100 text-red-700',
    };
}

$erreur = null;
try {
    $livreInvalide = new Book('Test', 'Auteur', -3);
} catch (InvalidArgumentException $e) {
    $erreur = $e->getMessage();
}

$quantiteModifiee = null;
try {
    $livres[0]->setQuantite(-10);
} catch (InvalidArgumentException $e) {
    $quantiteModifiee = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Atelier 03 — Encapsulation</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <header class="bg-indigo-700 text-white px-6 py-8">
        <div class="max-w-4xl mx-auto">
            <span class="text-indigo-200 text-sm font-semibold uppercase tracking-wider">Atelier 03</span>
            <h1 class="text-2xl font-bold mt-1">Encapsulation — propriétés privées, accès contrôlé</h1>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-8">
        <div class="grid sm:grid-cols-2 gap-4">
            <?php foreach ($livres as $livre): ?>
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                    <h2 class="font-semibold text-lg text-slate-800"><?= $livre->getTitre() ?></h2>
                    <p class="text-sm text-slate-500"><?= $livre->getAuteur() ?></p>
                    <div class="mt-3 text-sm text-slate-600">
                        Quantité : <span class="font-semibold"><?= $livre->getQuantite() ?></span>
                    </div>
                    <span class="inline-block mt-3 px-2.5 py-1 rounded-full text-xs font-semibold <?= couleurStatut($livre->afficherStatut()) ?>">
                        <?= $livre->afficherStatut() ?>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-6 space-y-3">
            <?php if ($erreur): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4">
                    <strong>Exception levée (constructeur) :</strong> <?= htmlspecialchars($erreur) ?>
                </div>
            <?php endif; ?>
            <?php if ($quantiteModifiee): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4">
                    <strong>Exception levée (setter) :</strong> <?= htmlspecialchars($quantiteModifiee) ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-4 bg-slate-200 text-slate-700 rounded-xl p-4 text-sm">
            <strong>À remarquer :</strong> accéder à <code>$livre->titre</code> directement est impossible
            (propriété <code>private</code>). On passe obligatoirement par <code>getTitre()</code>.
        </div>

        <div class="mt-8 bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-700 mb-2">La classe Book encapsulée</h2>
            <pre class="bg-slate-900 text-green-300 text-sm p-4 rounded-lg overflow-x-auto"><?= htmlspecialchars(file_get_contents(__DIR__ . '/Book.php')) ?></pre>
        </div>
    </main>
</body>
</html>
