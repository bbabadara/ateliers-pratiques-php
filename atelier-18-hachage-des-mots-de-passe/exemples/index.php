<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Atelier 18 — Hachage des mots de passe</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <header class="bg-indigo-700 text-white px-6 py-8">
        <div class="max-w-4xl mx-auto">
            <span class="text-indigo-200 text-sm font-semibold uppercase tracking-wider">Atelier 18</span>
            <h1 class="text-2xl font-bold mt-1">Hachage des mots de passe</h1>
            <p class="mt-2 text-indigo-100">password_hash / password_verify, coût et mise à niveau.</p>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-8 grid sm:grid-cols-2 gap-4">
        <a href="hash.php" class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:border-indigo-300 transition">
            <h2 class="font-bold text-lg text-slate-800">🔑 Hacher & vérifier</h2>
            <p class="mt-1 text-sm text-slate-500">password_hash, password_verify, et pourquoi md5 est interdit.</p>
        </a>
        <a href="rehash.php" class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:border-indigo-300 transition">
            <h2 class="font-bold text-lg text-slate-800">⚙️ Coût & mise à niveau</h2>
            <p class="mt-1 text-sm text-slate-500">Régler le coût, argon2id, password_needs_rehash.</p>
        </a>
    </main>
</body>
</html>
