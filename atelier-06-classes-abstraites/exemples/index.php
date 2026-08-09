<?php
declare(strict_types=1);
require_once __DIR__ . '/Admin.php';
require_once __DIR__ . '/Bibliothecaire.php';
require_once __DIR__ . '/Lecteur.php';

$personnes = [
    new Admin('Dupont', 'Alice', 'alice@biblio.fr'),
    new Bibliothecaire('Martin', 'Bob', 'bob@biblio.fr'),
    new Lecteur('Durand', 'Claire', 'claire@biblio.fr'),
];

$capacites = [
    'admin' => fn (Admin $p) => $p->gererUtilisateurs(),
    'bibliothecaire' => fn (Bibliothecaire $p) => $p->gererLivres(),
    'lecteur' => fn (Lecteur $p) => $p->emprunterLivre(),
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
    <title>Atelier 06 — Classes abstraites</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <header class="bg-indigo-700 text-white px-6 py-8">
        <div class="max-w-4xl mx-auto">
            <span class="text-indigo-200 text-sm font-semibold uppercase tracking-wider">Atelier 06</span>
            <h1 class="text-2xl font-bold mt-1">Classes abstraites — Personne (non instanciable)</h1>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-8">
        <div class="grid sm:grid-cols-3 gap-4">
            <?php foreach ($personnes as $personne): ?>
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                    <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold <?= badgeRole($personne->getRole()) ?>">
                        <?= $personne->getRole() ?>
                    </span>
                    <h2 class="mt-3 font-semibold text-lg text-slate-800"><?= $personne->nomComplet() ?></h2>
                    <p class="text-sm text-slate-500"><?= $personne->getEmail() ?></p>
                    <p class="mt-3 text-sm bg-slate-50 rounded-lg p-3"><?= $capacites[$personne->getRole()]($personne) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-6 bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-700 mb-2">Et si on instancie Personne ?</h2>
            <p class="text-sm text-slate-600">Décommentez la ligne suivante pour voir l'erreur fatale :</p>
            <pre class="mt-2 bg-slate-900 text-green-300 text-sm p-4 rounded-lg overflow-x-auto">// $p = new Personne('X', 'Y', 'z@z.fr'); // ❌ Fatal error: Cannot instantiate abstract class</pre>
        </div>

        <div class="mt-6 bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-700 mb-2">La classe abstraite Personne</h2>
            <pre class="bg-slate-900 text-green-300 text-sm p-4 rounded-lg overflow-x-auto"><?= htmlspecialchars(file_get_contents(__DIR__ . '/Personne.php')) ?></pre>
        </div>
    </main>
</body>
</html>
