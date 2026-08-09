<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/AuthController.php';

$users = require __DIR__ . '/auth.php';
$auth = new AuthController($users);

// Page PROTÉGÉE : si personne n'est connecté, on redirige vers le login.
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
    <title>Tableau de bord — Atelier 11</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">
    <nav class="bg-indigo-700 text-white px-6 py-4 flex items-center justify-between">
        <span class="font-bold">📚 Bibliothèque</span>
        <a href="logout.php" class="bg-indigo-900/50 hover:bg-indigo-900/70 px-4 py-1.5 rounded-lg text-sm font-semibold">Déconnexion</a>
    </nav>

    <main class="max-w-3xl mx-auto px-6 py-10">
        <div class="bg-white rounded-2xl shadow p-8">
            <h1 class="text-2xl font-bold text-slate-800">Bonjour, <?= htmlspecialchars($user['nom']) ?> 👋</h1>
            <p class="mt-2 text-slate-600">
                Vous êtes connecté en tant que
                <span class="font-semibold text-indigo-700"><?= htmlspecialchars($user['role']) ?></span>.
            </p>
            <div class="mt-6 bg-slate-50 rounded-xl p-4 text-sm text-slate-700">
                <p><strong>Session active :</strong> <?= htmlspecialchars(session_id()) ?></p>
                <p class="mt-1"><strong>Contenu de $_SESSION :</strong></p>
                <pre class="mt-2 bg-slate-900 text-green-300 p-3 rounded-lg text-xs overflow-x-auto"><?= htmlspecialchars(print_r($_SESSION, true)) ?></pre>
            </div>
        </div>
    </main>
</body>
</html>
