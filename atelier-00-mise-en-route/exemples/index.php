<?php
declare(strict_types=1);
$message = "Bienvenue dans le cours PHP POO !";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Atelier 00 — Accueil</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-lg p-10 max-w-lg text-center">
        <span class="inline-block bg-indigo-100 text-indigo-700 text-xs font-bold uppercase tracking-wide px-3 py-1 rounded-full">Atelier 00</span>
        <h1 class="mt-4 text-3xl font-bold text-slate-800"><?= $message ?></h1>
        <p class="mt-3 text-slate-500">Ce fichier mélange du HTML et du PHP.</p>
        <div class="mt-6 grid grid-cols-2 gap-3">
            <a href="01-variables.php" class="bg-indigo-600 text-white font-semibold py-2 rounded-lg hover:bg-indigo-700">Variables</a>
            <a href="02-conditions.php" class="bg-indigo-600 text-white font-semibold py-2 rounded-lg hover:bg-indigo-700">Conditions</a>
            <a href="03-boucles.php" class="bg-indigo-600 text-white font-semibold py-2 rounded-lg hover:bg-indigo-700">Boucles</a>
            <a href="04-fonctions.php" class="bg-indigo-600 text-white font-semibold py-2 rounded-lg hover:bg-indigo-700">Fonctions</a>
        </div>
    </div>
</body>
</html>
