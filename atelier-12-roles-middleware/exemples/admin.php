<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/Middleware.php';

// Page réservée aux admins UNIQUEMENT.
Middleware::checkAuth();
Middleware::checkRole('admin');

$user = $_SESSION['user'];
$utilisateurs = [
    ['nom' => 'Alice Dupont', 'email' => 'alice@biblio.fr', 'role' => 'admin'],
    ['nom' => 'Bob Martin', 'email' => 'bob@biblio.fr', 'role' => 'bibliothecaire'],
    ['nom' => 'Claire Durand', 'email' => 'claire@biblio.fr', 'role' => 'lecteur'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin — Atelier 12</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">
    <nav class="bg-indigo-700 text-white px-6 py-4 flex items-center justify-between">
        <a href="index.php" class="font-bold">📚 Bibliothèque</a>
        <a href="logout.php" class="bg-indigo-900/50 px-4 py-1.5 rounded-lg text-sm font-semibold">Déconnexion</a>
    </nav>

    <main class="max-w-3xl mx-auto px-6 py-10">
        <div class="bg-white rounded-2xl shadow p-8">
            <h1 class="text-2xl font-bold text-slate-800">Administration des utilisateurs</h1>
            <p class="mt-2 text-sm text-slate-500">
                Cette page n'est accessible qu'aux admins :
                <code class="bg-slate-200 px-1.5 py-0.5 rounded">Middleware::checkRole('admin')</code>
            </p>

            <table class="mt-6 w-full text-sm text-left">
                <thead class="text-slate-500 uppercase text-xs">
                    <tr>
                        <th class="pb-2">Nom</th>
                        <th class="pb-2">Email</th>
                        <th class="pb-2">Rôle</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($utilisateurs as $u): ?>
                        <tr>
                            <td class="py-2.5 font-medium"><?= htmlspecialchars($u['nom']) ?></td>
                            <td class="py-2.5"><?= htmlspecialchars($u['email']) ?></td>
                            <td class="py-2.5"><span class="bg-indigo-100 text-indigo-700 text-xs px-2 py-0.5 rounded-full"><?= $u['role'] ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
