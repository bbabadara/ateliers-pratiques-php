<?php
// =============================================
// EXERCICE ATELIER 12 — refuse.php (page d'accès refusé)
// Consignes dans README.md (§6)
// =============================================
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accès refusé — Exercice 12</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-2xl shadow-lg p-10 max-w-sm text-center">
        <div class="text-5xl">🚫</div>
        <h1 class="mt-4 text-2xl font-bold text-slate-800">Accès refusé</h1>
        <p class="mt-2 text-slate-600">Vous n'avez pas les droits nécessaires pour accéder à cette page.</p>
        <a href="index.php" class="inline-block mt-6 bg-indigo-600 text-white font-semibold px-5 py-2 rounded-lg hover:bg-indigo-700">Retour à l'accueil</a>
    </div>
</body>
</html>
