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

function decrire(User $user): string
{
    return $user->nomComplet() . ' → ' . $user->afficherAction();
}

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
    <title>Atelier 05 — Polymorphisme</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <header class="bg-indigo-700 text-white px-6 py-8">
        <div class="max-w-4xl mx-auto">
            <span class="text-indigo-200 text-sm font-semibold uppercase tracking-wider">Atelier 05</span>
            <h1 class="text-2xl font-bold mt-1">Polymorphisme — un même appel, des comportements différents</h1>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-8">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-700 mb-2">La fonction <code>decrire(User $user)</code> n'a jamais changé…</h2>
            <pre class="bg-slate-900 text-green-300 text-sm p-4 rounded-lg overflow-x-auto">function decrire(User $user): string
{
    return $user->nomComplet() . ' → ' . $user->afficherAction();
}</pre>
        </div>

        <div class="mt-6 grid sm:grid-cols-3 gap-4">
            <?php foreach ($users as $user): ?>
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                    <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold <?= badgeRole($user->getRole()) ?>">
                        <?= $user->getRole() ?>
                    </span>
                    <p class="mt-3 text-slate-800"><?= decrire($user) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-4 bg-slate-200 text-slate-700 rounded-xl p-4 text-sm">
            <strong>À remarquer :</strong> chaque carte appelle la <strong>même fonction</strong>
            <code>decrire()</code> et le <strong>même appel</strong> <code>afficherAction()</code>.
            C'est le polymorphisme qui choisit automatiquement la bonne version
            (définie dans <code>Admin</code>, <code>Bibliothecaire</code> ou héritée du parent).
        </div>

        <div class="mt-8 bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-700 mb-2">Les méthodes afficherAction()</h2>
            <pre class="bg-slate-900 text-green-300 text-sm p-4 rounded-lg overflow-x-auto">// User (parent)
public function afficherAction(): string { return 'Consulte le catalogue'; }

// Admin
public function afficherAction(): string
{
    return parent::afficherAction() . ' et gère les utilisateurs';
}

// Bibliothecaire
public function afficherAction(): string { return 'Gère les livres et les emprunts'; }

// Lecteur : n'hérite pas, garde la version du parent.</pre>
        </div>
    </main>
</body>
</html>
