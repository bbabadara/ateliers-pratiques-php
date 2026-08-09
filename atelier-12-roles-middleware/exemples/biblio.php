<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/Middleware.php';

// Page réservée aux admins ET bibliothécaires.
Middleware::checkAuth();
Middleware::checkRoles(['admin', 'bibliothecaire']);

$user = $_SESSION['user'];
$livres = [
    ['titre' => 'Le Petit Prince', 'auteur' => 'Saint-Exupéry', 'quantite' => 5],
    ['titre' => '1984', 'auteur' => 'Orwell', 'quantite' => 0],
    ['titre' => "L'Alchimiste", 'auteur' => 'Coelho', 'quantite' => 2],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Livres — Atelier 12</title>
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
            <p class="mt-2 text-sm text-slate-500">
                Accessible aux admins et bibliothécaires :
                <code class="bg-slate-200 px-1.5 py-0.5 rounded">Middleware::checkRoles(['admin', 'bibliothecaire'])</code>
            </p>

            <div class="mt-6 space-y-2">
                <?php foreach ($livres as $livre): ?>
                    <div class="flex items-center justify-between bg-slate-50 rounded-lg px-4 py-2.5">
                        <span class="font-medium"><?= htmlspecialchars($livre['titre']) ?></span>
                        <span class="text-sm text-slate-500"><?= htmlspecialchars($livre['auteur']) ?></span>
                        <span class="text-sm font-semibold <?= $livre['quantite'] > 0 ? 'text-green-600' : 'text-red-600' ?>">
                            <?= $livre['quantite'] > 0 ? $livre['quantite'] . ' en stock' : 'Rupture' ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>
</body>
</html>
