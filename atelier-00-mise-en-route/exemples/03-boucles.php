<?php
declare(strict_types=1);
$livres = [
    ['titre' => 'Le Petit Prince', 'auteur' => 'Saint-Exupéry', 'quantite' => 5],
    ['titre' => '1984', 'auteur' => 'Orwell', 'quantite' => 0],
    ['titre' => 'L\'Alchimiste', 'auteur' => 'Coelho', 'quantite' => 2],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Les boucles</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow p-8">
        <h1 class="text-2xl font-bold text-slate-800">Les boucles</h1>

        <h2 class="mt-6 font-semibold text-slate-700">foreach — affichage d'un tableau</h2>
        <div class="mt-3 space-y-2">
            <?php foreach ($livres as $livre): ?>
                <div class="flex items-center justify-between bg-slate-50 rounded-lg px-4 py-2.5">
                    <span class="font-medium"><?= $livre['titre'] ?></span>
                    <span class="text-sm text-slate-500"><?= $livre['auteur'] ?></span>
                    <span class="text-sm <?= $livre['quantite'] > 0 ? 'text-green-600' : 'text-red-600' ?> font-semibold">
                        <?= $livre['quantite'] > 0 ? $livre['quantite'] . ' en stock' : 'Rupture' ?>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>

        <h2 class="mt-8 font-semibold text-slate-700">for — les 5 premiers nombres</h2>
        <div class="mt-3 flex gap-2">
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <span class="w-9 h-9 flex items-center justify-center bg-indigo-600 text-white rounded-full font-bold"><?= $i ?></span>
            <?php endfor; ?>
        </div>

        <h2 class="mt-8 font-semibold text-slate-700">while — compte à rebours</h2>
        <p class="mt-3">
            <?php
            $n = 3;
            while ($n >= 0) {
                echo $n > 0 ? "$n, " : "GO !";
                $n--;
            }
            ?>
        </p>

        <a href="index.php" class="inline-block mt-8 text-indigo-600 font-semibold">← Retour</a>
    </div>
</body>
</html>
