<?php
declare(strict_types=1);
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/BookRepository.php';

$erreur = null;
try {
    $repository = new BookRepository(Database::connect());
    $livres = $repository->findAll();

    $recherche = trim($_GET['q'] ?? '');
    if ($recherche !== '') {
        $livres = $repository->findByTitre($recherche);
    }
} catch (PDOException $e) {
    $erreur = $e->getMessage();
    $livres = [];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Atelier 13 — Repository + PDO</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <header class="bg-indigo-700 text-white px-6 py-8">
        <div class="max-w-4xl mx-auto">
            <span class="text-indigo-200 text-sm font-semibold uppercase tracking-wider">Atelier 13</span>
            <h1 class="text-2xl font-bold mt-1">Repository + PDO — les livres depuis MySQL</h1>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-8">
        <?php if ($erreur): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4">
                <strong>Connexion impossible :</strong> <?= htmlspecialchars($erreur) ?>
                <p class="mt-2 text-sm">Importez d'abord <code>schema.sql</code> dans phpMyAdmin puis lancez <code>seed.php</code>.</p>
            </div>
        <?php else: ?>
            <form method="get" class="flex gap-2">
                <input type="text" name="q" value="<?= htmlspecialchars($recherche ?? '') ?>" placeholder="Rechercher un livre…"
                       class="flex-1 rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <button type="submit" class="bg-indigo-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-indigo-700">Rechercher</button>
            </form>

            <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($livres as $livre): ?>
                    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
                        <h2 class="font-semibold text-lg text-slate-800"><?= htmlspecialchars($livre['titre']) ?></h2>
                        <p class="text-sm text-slate-500"><?= htmlspecialchars($livre['auteur']) ?></p>
                        <div class="mt-3 text-sm text-slate-600 space-y-1">
                            <p>ISBN : <?= htmlspecialchars($livre['isbn']) ?></p>
                            <p>Catégorie : <span class="bg-slate-100 px-2 py-0.5 rounded"><?= htmlspecialchars($livre['categorie'] ?? '—') ?></span></p>
                        </div>
                        <span class="inline-block mt-3 px-2.5 py-1 rounded-full text-xs font-semibold <?= $livre['quantite'] > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
                            <?= $livre['quantite'] > 0 ? $livre['quantite'] . ' en stock' : 'Rupture' ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
