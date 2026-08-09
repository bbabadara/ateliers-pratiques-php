<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Atelier 20 — Upload de fichiers</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <header class="bg-amber-600 text-white px-6 py-8">
        <div class="max-w-4xl mx-auto">
            <span class="text-amber-200 text-sm font-semibold uppercase tracking-wider">Atelier 20</span>
            <h1 class="text-2xl font-bold mt-1">Upload de fichiers</h1>
            <p class="mt-2 text-amber-100">$_FILES, validation avec finfo, move_uploaded_file et sécurité.</p>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-8 grid sm:grid-cols-2 gap-4">
        <a href="upload_simple.php" class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:border-amber-400 transition">
            <h2 class="font-bold text-lg text-slate-800">⚠️ Version naïve</h2>
            <p class="mt-1 text-sm text-slate-500">move_uploaded_file sans validation : observez les failles.</p>
        </a>
        <a href="upload_securise.php" class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:border-amber-400 transition">
            <h2 class="font-bold text-lg text-slate-800">🛡️ Version sécurisée</h2>
            <p class="mt-1 text-sm text-slate-500">finfo, taille max, nom aléatoire : la bonne méthode.</p>
        </a>
    </main>
</body>
</html>
