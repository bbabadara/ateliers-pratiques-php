<?php
// =============================================
// EXERCICE ATELIER 12 — biblio.php (admin + bibliothécaire)
// Consignes dans README.md (§6)
// =============================================
session_start();

require_once __DIR__ . '/Middleware.php';

Middleware::checkAuth();
// TODO : autoriser admin ET bibliothecaire via checkRoles
Middleware::checkRoles(['admin', 'bibliothecaire']);

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Livres — Exercice 12</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">
    <nav class="bg-indigo-700 text-white px-6 py-4 flex items-center justify-between">
        <a href="index.php" class="font-bold">📚 Bibliothèque</a>
        <a href="logout.php" class="bg-indigo-900/50 px-4 py-1.5 rounded-lg text-sm font-semibold">Déconnexion</a>
    </nav>
    <main class="max-w-3xl mx-auto px-6 py-10">
        <div class="bg-white rounded-2xl shadow p-8">
            <h1 class="text-2xl font-bold text-slate-800">Gestion des livres</h1>
            <p class="mt-2 text-slate-600">Connecté : <?= htmlspecialchars($user['nom']) ?> (<?= htmlspecialchars($user['role']) ?>)</p>
            <p class="mt-4 text-sm text-slate-500">Accessible aux admins et bibliothécaires.</p>
        </div>
    </main>
</body>
</html>
