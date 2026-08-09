<?php
// =============================================
// EXERCICE ATELIER 19 — dashboard.php à compléter
// Consignes dans README.md (§6)
// =============================================
declare(strict_types=1);

session_start();

$fichierUtilisateurs = __DIR__ . '/utilisateurs.json';
$fichierTokens       = __DIR__ . '/tokens.json';

$utilisateurs = json_decode((string) file_get_contents($fichierUtilisateurs), true) ?? [];
$tokens       = json_decode((string) file_get_contents($fichierTokens), true) ?? [];

$reconnecteViaCookie = false;

// Session vide mais cookie « remember_me » présent : reconnexion automatique.
if (empty($_SESSION['user'])) {
    $cookie = $_COOKIE['remember_me'] ?? '';

    // TODO : vérifier le cookie et reconnecter l'utilisateur.
    // 1. Si le cookie est vide, ne rien faire.
    // 2. Calculer l'empreinte : hash('sha256', $cookie)
    // 3. Chercher l'entrée correspondante dans $tokens
    // 4. Si elle existe et que expires > maintenant (date('Y-m-d H:i:s')) :
    //    - reconstituer le nom via $utilisateurs[$entree['user']]['nom']
    //    - $_SESSION['user'] = $nom   (et $reconnecteViaCookie = true)
}

$connecte = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord — Exercice 19</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-2xl shadow-lg p-8 w-full max-w-md">
        <h1 class="text-2xl font-bold text-slate-800">Tableau de bord</h1>

        <?php if ($connecte): ?>
            <div class="mt-4 bg-emerald-50 border border-emerald-200 rounded-lg p-4">
                <p class="text-emerald-700 font-semibold">Bonjour <?= htmlspecialchars($connecte) ?> 👋</p>
                <?php if ($reconnecteViaCookie): ?>
                    <p class="mt-1 text-sm text-emerald-600">Reconnecté automatiquement grâce au cookie ✅</p>
                <?php else: ?>
                    <p class="mt-1 text-sm text-emerald-600">Vous êtes connecté.</p>
                <?php endif; ?>
            </div>
            <a href="logout.php" class="inline-block mt-5 bg-slate-800 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-slate-700">Se déconnecter</a>
        <?php else: ?>
            <div class="mt-4 bg-slate-50 border border-slate-200 rounded-lg p-4">
                <p class="text-slate-600">Vous n'êtes pas connecté.</p>
            </div>
            <a href="login.php" class="inline-block mt-5 bg-emerald-600 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-emerald-700">Se connecter</a>
        <?php endif; ?>
    </div>
</body>
</html>
