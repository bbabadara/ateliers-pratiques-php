<?php
declare(strict_types=1);

session_start();

$fichierUtilisateurs = __DIR__ . '/utilisateurs.json';
$fichierTokens       = __DIR__ . '/tokens.json';

$utilisateurs = json_decode((string) file_get_contents($fichierUtilisateurs), true) ?? [];
$tokens       = json_decode((string) file_get_contents($fichierTokens), true) ?? [];

$erreur = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email      = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['password'] ?? '';
    $remember   = isset($_POST['remember']);

    if (isset($utilisateurs[$email]) && password_verify($motDePasse, $utilisateurs[$email]['password'])) {
        $_SESSION['user'] = $utilisateurs[$email]['nom'];

        // Case « Se souvenir de moi » cochée : on crée un token.
        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $tokens[hash('sha256', $token)] = [
                'user'    => $email,
                'expires' => date('Y-m-d H:i:s', time() + 30 * 24 * 3600),
            ];
            file_put_contents($fichierTokens, json_encode($tokens, JSON_PRETTY_PRINT));

            setcookie('remember_me', $token, [
                'expires'  => time() + 30 * 24 * 3600,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }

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
    <title>Connexion — Atelier 19</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-2xl shadow-lg p-8 w-full max-w-sm">
        <h1 class="text-2xl font-bold text-slate-800">Connexion</h1>
        <p class="mt-1 text-sm text-slate-500">admin@exemple.fr / secret123 — lecteur@exemple.fr / motdepasse</p>

        <?php if ($erreur): ?>
            <div class="mt-4 bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 text-sm">
                <?= htmlspecialchars($erreur) ?>
            </div>
        <?php endif; ?>

        <form method="post" class="mt-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700">Email</label>
                <input type="email" name="email" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Mot de passe</label>
                <input type="password" name="password" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300">
                Se souvenir de moi (30 jours)
            </label>
            <button type="submit" class="w-full bg-emerald-600 text-white font-semibold py-2 rounded-lg hover:bg-emerald-700">Se connecter</button>
        </form>

        <p class="mt-6 text-xs text-slate-400 text-center">Cochez la case, fermez le navigateur, puis rouvrez dashboard.php : vous resterez connecté.</p>
    </div>
</body>
</html>
