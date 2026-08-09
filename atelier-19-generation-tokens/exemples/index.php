<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Atelier 19 — Génération de tokens</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <header class="bg-emerald-700 text-white px-6 py-8">
        <div class="max-w-4xl mx-auto">
            <span class="text-emerald-200 text-sm font-semibold uppercase tracking-wider">Atelier 19</span>
            <h1 class="text-2xl font-bold mt-1">Génération de tokens</h1>
            <p class="mt-2 text-emerald-100">random_bytes, empreinte SHA-256 et cookie sécurisé (« Se souvenir de moi »).</p>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-8 grid sm:grid-cols-2 gap-4">
        <a href="token.php" class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:border-emerald-300 transition">
            <h2 class="font-bold text-lg text-slate-800">🎲 Générer un token</h2>
            <p class="mt-1 text-sm text-slate-500">random_bytes(32), empreinte SHA-256, et pourquoi rand() est interdit.</p>
        </a>
        <a href="login.php" class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:border-emerald-300 transition">
            <h2 class="font-bold text-lg text-slate-800">🔐 Se souvenir de moi</h2>
            <p class="mt-1 text-sm text-slate-500">Démo complète : connexion, cookie 30 jours, reconnexion automatique.</p>
        </a>
    </main>
</body>
</html>
