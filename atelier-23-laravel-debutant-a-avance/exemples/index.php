<?php
declare(strict_types=1);

$modules = [
    ['A', 'M00', 'Installation & Artisan', 'Créer le projet, servir, première commande', 'debutant', 'M00-installation-et-artisan.md'],
    ['A', 'M01', 'Routes & Controllers', 'URLs nommées, HomeController', 'debutant', 'M01-routes-et-controllers.md'],
    ['A', 'M02', 'Blade & layouts', 'Héritage de vues, menu, {{ }}', 'debutant', 'M02-blade-et-layouts.md'],
    ['A', 'M03', 'Migrations & Eloquent', 'Tables categories / books, tinker', 'debutant', 'M03-migrations-et-eloquent.md'],
    ['A', 'M04', 'CRUD Livres', 'Resource controller, binding, flash', 'debutant', 'M04-crud-livres.md'],
    ['B', 'M05', 'Validation Form Requests', 'Règles hors contrôleur, old(), erreurs', 'intermediaire', 'M05-validation-form-requests.md'],
    ['B', 'M06', 'Authentification', 'Breeze / sessions, middleware auth', 'intermediaire', 'M06-authentification.md'],
    ['B', 'M07', 'Middleware & rôles', 'Admin, Bibliothécaire, Lecteur', 'intermediaire', 'M07-middleware-et-roles.md'],
    ['B', 'M08', 'Relations Eloquent', 'hasMany, belongsTo, emprunts, eager load', 'intermediaire', 'M08-relations-eloquent.md'],
    ['C', 'M09', 'Services & emprunts', 'Règles métier, transactions', 'avance', 'M09-services-et-emprunts.md'],
    ['C', 'M10', 'API & Sanctum', 'Tokens Bearer, JSON, fetch', 'avance', 'M10-api-sanctum.md'],
    ['C', 'M11', 'Policies / Events / Jobs', 'Autorisation fine, découplage', 'avance', 'M11-policies-events-jobs.md'],
    ['C', 'M12', 'Tests & qualité', 'Seeders, Feature tests, livraison', 'avance', 'M12-tests-et-qualite.md'],
];

$couleurs = [
    'debutant' => 'bg-emerald-100 text-emerald-800',
    'intermediaire' => 'bg-amber-100 text-amber-800',
    'avance' => 'bg-rose-100 text-rose-800',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atelier 23 — Laravel pédagogie active</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">

<header class="bg-indigo-700 text-white">
    <div class="max-w-5xl mx-auto px-6 py-10">
        <p class="text-indigo-200 text-sm font-semibold uppercase tracking-wider">Atelier 23 · Pédagogie active</p>
        <h1 class="text-3xl sm:text-4xl font-bold mt-2">Laravel — du débutant à l’avancé</h1>
        <p class="mt-3 text-indigo-100 max-w-3xl">
            Parcours guidé sur le fil rouge <strong>Bibliothèque du Savoir</strong>.
            Méthode : défi → essai → checklist → solution → réflexion.
        </p>
        <div class="mt-6 flex flex-wrap gap-3 text-sm">
            <a href="../README.md" class="bg-white/15 hover:bg-white/25 px-4 py-2 rounded-lg">Guide du parcours</a>
            <a href="../exercice/checklist-globale.md" class="bg-white/15 hover:bg-white/25 px-4 py-2 rounded-lg">Checklist globale</a>
            <a href="../exercice/journal-apprentissage.md" class="bg-white/15 hover:bg-white/25 px-4 py-2 rounded-lg">Journal</a>
            <a href="../../index.php" class="bg-white text-indigo-800 font-semibold px-4 py-2 rounded-lg">← Portail du cours</a>
        </div>
    </div>
</header>

<main class="max-w-5xl mx-auto px-6 py-10">
    <div class="grid sm:grid-cols-3 gap-4 mb-10">
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-xs font-bold uppercase text-emerald-700">Niveau A</p>
            <p class="mt-1 font-semibold">Débutant</p>
            <p class="text-sm text-slate-500 mt-1">M00 → M04 · fondations</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-xs font-bold uppercase text-amber-700">Niveau B</p>
            <p class="mt-1 font-semibold">Intermédiaire</p>
            <p class="text-sm text-slate-500 mt-1">M05 → M08 · auth & domaine</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <p class="text-xs font-bold uppercase text-rose-700">Niveau C</p>
            <p class="mt-1 font-semibold">Avancé</p>
            <p class="text-sm text-slate-500 mt-1">M09 → M12 · API & qualité</p>
        </div>
    </div>

    <h2 class="text-xl font-bold text-slate-700 mb-4">Modules</h2>
    <div class="space-y-3">
        <?php foreach ($modules as [$niveau, $code, $titre, $desc, $badge, $fichier]) :
            $href = '../modules/' . $fichier;
            ?>
            <a href="<?= htmlspecialchars($href) ?>"
               class="flex flex-col sm:flex-row sm:items-center gap-3 bg-white rounded-xl border border-slate-200 p-4 hover:border-indigo-300 hover:shadow-sm transition">
                <div class="flex items-center gap-3 min-w-[8rem]">
                    <span class="inline-flex items-center justify-center w-12 h-10 rounded-lg bg-indigo-100 text-indigo-800 font-bold text-sm"><?= $code ?></span>
                    <span class="text-xs font-semibold px-2 py-1 rounded <?= $couleurs[$badge] ?>">Niv. <?= $niveau ?></span>
                </div>
                <div class="flex-1">
                    <h3 class="font-semibold text-slate-800"><?= htmlspecialchars($titre) ?></h3>
                    <p class="text-sm text-slate-500"><?= htmlspecialchars($desc) ?></p>
                </div>
                <span class="text-indigo-600 text-sm font-medium">Ouvrir →</span>
            </a>
        <?php endforeach; ?>
    </div>

    <aside class="mt-10 bg-indigo-50 border border-indigo-100 rounded-xl p-6 text-sm text-indigo-950">
        <p class="font-semibold">Rappel méthode active</p>
        <ol class="mt-2 list-decimal list-inside space-y-1 text-indigo-900/90">
            <li>Lire le <em>défi</em> du module</li>
            <li>Coder 15–25 min sans solution</li>
            <li>Valider avec la checklist</li>
            <li>Comparer à la solution, remplir le journal</li>
        </ol>
    </aside>
</main>

</body>
</html>
