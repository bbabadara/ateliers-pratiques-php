<?php
declare(strict_types=1);

function calculerPrixTTC(float $prixHT, float $tva = 0.20): float
{
    return $prixHT * (1 + $tva);
}

function categorieSelonStock(int $quantite): string
{
    if ($quantite === 0) {
        return 'indisponible';
    }
    return $quantite <= 3 ? 'faible' : 'disponible';
}

$livres = [
    ['titre' => 'Le Petit Prince', 'prixHT' => 7.50, 'quantite' => 5],
    ['titre' => '1984', 'prixHT' => 12.00, 'quantite' => 0],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Les fonctions</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow p-8">
        <h1 class="text-2xl font-bold text-slate-800">Les fonctions</h1>
        <p class="mt-2 text-slate-500">Type de retour déclaré, paramètre par défaut, code réutilisable.</p>

        <div class="mt-6 space-y-2">
            <?php foreach ($livres as $livre): ?>
                <div class="flex items-center justify-between bg-slate-50 rounded-lg px-4 py-2.5">
                    <span class="font-medium"><?= $livre['titre'] ?></span>
                    <span class="text-sm text-slate-500"><?= calculerPrixTTC($livre['prixHT']) ?> € TTC</span>
                    <span class="text-sm font-semibold
                        <?= categorieSelonStock($livre['quantite']) === 'disponible' ? 'text-green-600' : 'text-red-600' ?>">
                        <?= categorieSelonStock($livre['quantite']) ?>
                    </span>
                </div>
            <?php endforeach; ?>
        </div>

        <a href="index.php" class="inline-block mt-8 text-indigo-600 font-semibold">← Retour</a>
    </div>
</body>
</html>
