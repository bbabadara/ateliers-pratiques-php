<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/Middleware.php';

// Accueil : accessible à TOUT utilisateur connecté.
Middleware::checkAuth();

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil — Atelier 12</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">
    <nav class="bg-indigo-700 text-white px-6 py-4 flex items-center justify-between">
        <span class="font-bold">📚 Bibliothèque</span>
        <div class="flex items-center gap-4 text-sm">
            <span><?= htmlspecialchars($user['nom']) ?> (<?= htmlspecialchars($user['role']) ?>)</span>
            <a href="logout.php" class="bg-indigo-900/50 px-4 py-1.5 rounded-lg font-semibold">Déconnexion</a>
        </div>
    </nav>

    <main class="max-w-3xl mx-auto px-6 py-10">
        <h1 class="text-2xl font-bold text-slate-800">Bienvenue sur l'accueil</h1>
        <p class="mt-2 text-slate-600">Cette page est protégée par <code class="bg-slate-200 px-1.5 py-0.5 rounded">Middleware::checkAuth()</code>.</p>

        <div class="mt-8 grid sm:grid-cols-2 gap-4">
            <?php if ($user['role'] === 'admin'): ?>
                <a href="admin.php" class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:border-indigo-300 transition">
                    <h2 class="font-bold">👥 Gestion des utilisateurs</h2>
                    <p class="text-sm text-slate-500 mt-1">Réservé aux admins (checkRole).</p>
                </a>
            <?php endif; ?>
            <?php if (in_array($user['role'], ['admin', 'bibliothecaire'], true)): ?>
                <a href="biblio.php" class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 hover:border-indigo-300 transition">
                    <h2 class="font-bold">📖 Gestion des livres</h2>
                    <p class="text-sm text-slate-500 mt-1">Réservé aux admins et bibliothécaires (checkRoles).</p>
                </a>
            <?php endif; ?>
            <div class="bg-slate-100 border border-dashed border-slate-300 rounded-xl p-6 text-slate-500">
                <h2 class="font-bold">🔒 Page réservée aux admins</h2>
                <p class="text-sm mt-1">Essayez d'aller sur <code>admin.php</code> avec un autre compte → redirection vers <code>refuse.php</code>.</p>
            </div>
        </div>
    </main>
</body>
</html>
