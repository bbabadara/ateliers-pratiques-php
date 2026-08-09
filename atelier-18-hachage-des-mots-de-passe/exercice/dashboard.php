<?php
// =============================================
// EXERCICE ATELIER 18 — dashboard.php
// Page protégée : redirige vers login.php si non connecté.
// =============================================
declare(strict_types=1);

session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil — Exercice 18</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-2xl shadow-lg p-8 w-full max-w-sm text-center">
        <h1 class="text-2xl font-bold text-slate-800">Bienvenue, <?= htmlspecialchars($_SESSION['user']) ?> 👋</h1>
        <p class="mt-2 text-sm text-slate-500">Vous êtes connecté avec un mot de passe correctement haché.</p>
        <a href="logout.php" class="mt-6 inline-block bg-slate-800 text-white font-semibold px-4 py-2 rounded-lg hover:bg-slate-700">Se déconnecter</a>
    </div>
</body>
</html>
