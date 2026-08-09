<?php
// =============================================
// EXERCICE ATELIER 11 — dashboard.php protégé
// Consignes dans README.md (§6)
// =============================================
session_start();

require_once __DIR__ . '/AuthController.php';

$users = require __DIR__ . '/auth.php';
$auth = new AuthController($users);

// TODO : rediriger vers login.php si personne n'est connecté
if (!$auth->check()) {
    header('Location: login.php');
    exit;
}

$user = $auth->user();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard — Exercice 11</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">
    <nav class="bg-indigo-700 text-white px-6 py-4 flex items-center justify-between">
        <span class="font-bold">📚 Bibliothèque</span>
        <a href="logout.php" class="bg-indigo-900/50 px-4 py-1.5 rounded-lg text-sm font-semibold">Déconnexion</a>
    </nav>
    <main class="max-w-3xl mx-auto px-6 py-10">
        <div class="bg-white rounded-2xl shadow p-8">
            <h1 class="text-2xl font-bold text-slate-800">Bonjour, <?= htmlspecialchars($user['nom']) ?> 👋</h1>
            <p class="mt-2 text-slate-600">Rôle : <span class="font-semibold text-indigo-700"><?= htmlspecialchars($user['role']) ?></span></p>
        </div>
    </main>
</body>
</html>
