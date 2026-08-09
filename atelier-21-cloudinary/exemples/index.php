<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Atelier 21 — Cloudinary</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <header class="bg-sky-600 text-white px-6 py-8">
        <div class="max-w-4xl mx-auto">
            <span class="text-sky-200 text-sm font-semibold uppercase tracking-wider">Atelier 21</span>
            <h1 class="text-2xl font-bold mt-1">Cloudinary — stockage distant</h1>
            <p class="mt-2 text-sky-100">Signature SHA-1, upload cURL multipart, transformations et fallback local.</p>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-8 grid sm:grid-cols-2 gap-4">
        <a href="signature.php" class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:border-sky-400 transition">
            <h2 class="font-bold text-lg text-slate-800">🔏 Signature & requête</h2>
            <p class="mt-1 text-sm text-slate-500">Calculer la signature SHA-1 et visualiser la requête exacte envoyée.</p>
        </a>
        <a href="upload.php" class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:border-sky-400 transition">
            <h2 class="font-bold text-lg text-slate-800">📤 Upload distant</h2>
            <p class="mt-1 text-sm text-slate-500">Envoyer une image avec cURL, ou retomber en local sans config.</p>
        </a>
    </main>
</body>
</html>
