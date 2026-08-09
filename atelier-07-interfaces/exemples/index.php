<?php
declare(strict_types=1);
require_once __DIR__ . '/User.php';
require_once __DIR__ . '/LoginManager.php';

$alice = new User('alice@biblio.fr', 'secret123', 'Alice Dupont');
$loginManager = new LoginManager();

$tests = [
    ['alice@biblio.fr', 'secret123'],
    ['alice@biblio.fr', 'mauvais-mdp'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Atelier 07 — Interfaces</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <header class="bg-indigo-700 text-white px-6 py-8">
        <div class="max-w-4xl mx-auto">
            <span class="text-indigo-200 text-sm font-semibold uppercase tracking-wider">Atelier 07</span>
            <h1 class="text-2xl font-bold mt-1">Interfaces — le contrat AuthentifiableInterface</h1>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-8">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-700 mb-2">LoginManager : programme contre l'interface</h2>
            <pre class="bg-slate-900 text-green-300 text-sm p-4 rounded-lg overflow-x-auto">public function connecter(AuthentifiableInterface $user, string $email, string $password): bool
{
    return $user->connexion($email, $password);
}</pre>
            <p class="mt-3 text-sm text-slate-600">
                Ce code fonctionne avec <strong>n'importe quelle</strong> classe implémentant
                <code>AuthentifiableInterface</code> : on peut ajouter <code>Admin</code>,
                <code>ApiUser</code>… sans rien modifier ici.
            </p>
        </div>

        <div class="mt-6 grid sm:grid-cols-2 gap-4">
            <?php foreach ($tests as [$email, $password]): ?>
                <?php $ok = $loginManager->connecter($alice, $email, $password); ?>
                <div class="<?= $ok ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200' ?> border rounded-xl p-5">
                    <p class="font-semibold"><?= htmlspecialchars($email) ?></p>
                    <p class="text-sm mt-1 <?= $ok ? 'text-green-700' : 'text-red-700' ?>">
                        <?= $ok ? 'Connexion réussie ✅' : 'Identifiants incorrects ❌' ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-8 bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-700 mb-2">L'interface et sa classe User</h2>
            <?php foreach (['AuthentifiableInterface.php', 'User.php'] as $f): ?>
                <details class="mb-3">
                    <summary class="cursor-pointer text-indigo-600 font-semibold"><?= $f ?></summary>
                    <pre class="mt-2 bg-slate-900 text-green-300 text-sm p-4 rounded-lg overflow-x-auto"><?= htmlspecialchars(file_get_contents(__DIR__ . '/' . $f)) ?></pre>
                </details>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>
