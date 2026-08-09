<?php
// =============================================
// EXERCICE ATELIER 18 — login.php à compléter
// Consignes dans README.md (§7)
// =============================================
declare(strict_types=1);

session_start();

$fichier = __DIR__ . '/utilisateurs.json';
$utilisateurs = json_decode((string) file_get_contents($fichier), true) ?? [];

$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email      = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['password'] ?? '';

    // TODO : vérifier le mot de passe avec password_verify()
    // Indice : password_verify($motDePasse, $utilisateurs[$email]['password'])
    if (isset($utilisateurs[$email]) && 'REMPLACER') {
        $_SESSION['user'] = $utilisateurs[$email]['nom'];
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
    <title>Connexion — Exercice 18</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-2xl shadow-lg p-8 w-full max-w-sm">
        <h1 class="text-2xl font-bold text-slate-800">Connexion</h1>

        <?php if ($erreur): ?>
            <div class="mt-4 bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 text-sm">
                <?= htmlspecialchars($erreur) ?>
            </div>
        <?php endif; ?>

        <form method="post" class="mt-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700">Email</label>
                <input type="email" name="email" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Mot de passe</label>
                <input type="password" name="password" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>
            <button type="submit" class="w-full bg-indigo-600 text-white font-semibold py-2 rounded-lg hover:bg-indigo-700">Se connecter</button>
        </form>

        <a href="register.php" class="block mt-4 text-center text-sm text-indigo-600 hover:underline">Pas encore inscrit ?</a>
    </div>
</body>
</html>
