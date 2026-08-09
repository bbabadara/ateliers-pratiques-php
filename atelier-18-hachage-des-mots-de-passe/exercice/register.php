<?php
// =============================================
// EXERCICE ATELIER 18 — register.php à compléter
// Consignes dans README.md (§7)
// =============================================
declare(strict_types=1);

session_start();

$fichier = __DIR__ . '/utilisateurs.json';
$utilisateurs = json_decode((string) file_get_contents($fichier), true) ?? [];

$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom        = trim($_POST['nom'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['password'] ?? '';

    if (isset($utilisateurs[$email])) {
        $message = 'Cet e-mail est déjà utilisé.';
    } else {
        // TODO : hacher le mot de passe avant de le stocker
        // Indice : password_hash($motDePasse, PASSWORD_DEFAULT)
        $hash = 'REMPLACER';

        $utilisateurs[$email] = ['nom' => $nom, 'password' => $hash];
        file_put_contents($fichier, json_encode($utilisateurs, JSON_PRETTY_PRINT));

        $message = 'Compte créé ! Ouvrez utilisateurs.json pour vérifier le stockage.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription — Exercice 18</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-2xl shadow-lg p-8 w-full max-w-sm">
        <h1 class="text-2xl font-bold text-slate-800">Inscription</h1>

        <?php if ($message): ?>
            <div class="mt-4 bg-indigo-50 border border-indigo-200 text-indigo-700 rounded-lg p-3 text-sm">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="post" class="mt-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700">Nom</label>
                <input type="text" name="nom" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Email</label>
                <input type="email" name="email" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Mot de passe</label>
                <input type="password" name="password" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
            </div>
            <button type="submit" class="w-full bg-indigo-600 text-white font-semibold py-2 rounded-lg hover:bg-indigo-700">Créer le compte</button>
        </form>

        <a href="login.php" class="block mt-4 text-center text-sm text-indigo-600 hover:underline">Déjà inscrit ? Se connecter</a>
    </div>
</body>
</html>
