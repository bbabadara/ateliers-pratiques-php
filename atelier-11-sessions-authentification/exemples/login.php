<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/AuthController.php';

$users = require __DIR__ . '/auth.php';
$auth = new AuthController($users);

// Déjà connecté ? On va directement au dashboard.
if ($auth->check()) {
    header('Location: dashboard.php');
    exit;
}

$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($auth->login($email, $password)) {
        header('Location: dashboard.php');
        exit;
    }
    $erreur = 'Identifiants incorrects.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion — Atelier 11</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-2xl shadow-lg p-8 w-full max-w-sm">
        <h1 class="text-2xl font-bold text-slate-800">Connexion</h1>
        <p class="text-sm text-slate-500 mt-1">Espace de la bibliothèque</p>

        <?php if ($erreur): ?>
            <div class="mt-4 bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 text-sm">
                <?= htmlspecialchars($erreur) ?>
            </div>
        <?php endif; ?>

        <form method="post" class="mt-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700">Email</label>
                <input type="email" name="email" required
                       class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Mot de passe</label>
                <input type="password" name="password" required
                       class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>
            <button type="submit" class="w-full bg-indigo-600 text-white font-semibold py-2 rounded-lg hover:bg-indigo-700">
                Se connecter
            </button>
        </form>

        <div class="mt-6 bg-slate-50 rounded-lg p-3 text-xs text-slate-600">
            <strong>Comptes de test :</strong>
            <ul class="mt-1 space-y-0.5">
                <li>alice@biblio.fr / secret123 (admin)</li>
                <li>bob@biblio.fr / livres2024 (bibliothécaire)</li>
                <li>claire@biblio.fr / lecture1 (lecteur)</li>
            </ul>
        </div>
    </div>
</body>
</html>
