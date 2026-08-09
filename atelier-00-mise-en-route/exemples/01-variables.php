<?php
declare(strict_types=1);
$titre = "Le Petit Prince";
$auteur = "Antoine de Saint-Exupéry";
$annee = 1943;
$prix = 7.50;
$disponible = true;
$genres = ["Conte", "Philosophie", "Jeunesse"];

$description = "$titre de $auteur paru en $annee.";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Les variables</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow p-8">
        <h1 class="text-2xl font-bold text-slate-800">Les variables et les types</h1>
        <div class="mt-4 space-y-3 text-slate-700">
            <p><code class="bg-slate-100 px-2 py-0.5 rounded">string</code> : <?= $titre ?></p>
            <p><code class="bg-slate-100 px-2 py-0.5 rounded">int</code> : <?= $annee ?></p>
            <p><code class="bg-slate-100 px-2 py-0.5 rounded">float</code> : <?= $prix ?> €</p>
            <p><code class="bg-slate-100 px-2 py-0.5 rounded">bool</code> : <?= $disponible ? 'disponible' : 'indisponible' ?></p>
            <p><code class="bg-slate-100 px-2 py-0.5 rounded">array</code> : <?= implode(', ', $genres) ?></p>
        </div>
        <div class="mt-6 bg-indigo-50 border border-indigo-200 rounded-xl p-4 text-indigo-800">
            <strong>Interpolation :</strong> <?= $description ?>
        </div>
        <a href="index.php" class="inline-block mt-6 text-indigo-600 font-semibold">← Retour</a>
    </div>
</body>
</html>
