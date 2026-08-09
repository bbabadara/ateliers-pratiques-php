<?php
declare(strict_types=1);
require_once __DIR__ . '/Admin.php';
require_once __DIR__ . '/Bibliothecaire.php';
require_once __DIR__ . '/Lecteur.php';

$users = [
    new Admin('Dupont', 'Alice', 'alice@biblio.fr'),
    new Bibliothecaire('Martin', 'Bob', 'bob@biblio.fr'),
    new Lecteur('Durand', 'Claire', 'claire@biblio.fr'),
];

$capacites = [
    'admin' => fn (Admin $u) => $u->gererUtilisateurs(),
    'bibliothecaire' => fn (Bibliothecaire $u) => $u->gererLivres(),
    'lecteur' => fn (Lecteur $u) => $u->emprunterLivre(),
];

function badgeRole(string $role): string
{
    return match ($role) {
        'admin' => 'bg-red-100 text-red-700',
        'bibliothecaire' => 'bg-amber-100 text-amber-700',
        default => 'bg-green-100 text-green-700',
    };
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Atelier 04 — Héritage</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <header class="bg-indigo-700 text-white px-6 py-8">
        <div class="max-w-4xl mx-auto">
            <span class="text-indigo-200 text-sm font-semibold uppercase tracking-wider">Atelier 04</span>
            <h1 class="text-2xl font-bold mt-1">Héritage — User → Admin, Bibliothecaire, Lecteur</h1>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-8">
        <div class="grid sm:grid-cols-3 gap-4">
            <?php foreach ($users as $user): ?>
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                    <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold <?= badgeRole($user->getRole()) ?>">
                        <?= $user->getRole() ?>
                    </span>
                    <h2 class="mt-3 font-semibold text-lg text-slate-800"><?= $user->nomComplet() ?></h2>
                    <p class="text-sm text-slate-500"><?= $user->getEmail() ?></p>
                    <p class="mt-3 text-sm text-slate-700 bg-slate-50 rounded-lg p-3">
                        <?= $capacites[$user->getRole()]($user) ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-4 bg-slate-200 text-slate-700 rounded-xl p-4 text-sm">
            <strong>À remarquer :</strong> les 3 classes enfants héritent de
            <code>nomComplet()</code>, <code>getEmail()</code>, <code>getRole()</code>…
            et définissent chacune une méthode spécifique. Le constructeur parent force le rôle.
        </div>

        <div class="mt-8 bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-700 mb-2">Les classes</h2>
            <?php foreach (['User.php', 'Admin.php', 'Bibliothecaire.php', 'Lecteur.php'] as $f): ?>
                <details class="mb-3">
                    <summary class="cursor-pointer text-indigo-600 font-semibold"><?= $f ?></summary>
                    <pre class="mt-2 bg-slate-900 text-green-300 text-sm p-4 rounded-lg overflow-x-auto"><?= htmlspecialchars(file_get_contents(__DIR__ . '/' . $f)) ?></pre>
                </details>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>
