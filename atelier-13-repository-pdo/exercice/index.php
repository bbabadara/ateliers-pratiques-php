<?php
// =============================================
// EXERCICE ATELIER 13 — index.php : liste + insertion
// Consignes dans README.md (§6)
// =============================================
require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/CategoryRepository.php';

$repository = new CategoryRepository(Database::connect());

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $repository->create($_POST['libelle'] ?? '', $_POST['description'] ?? '');
}

$categories = $repository->findAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 13 — Repository + PDO</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold text-slate-800 mb-6">Catégories (depuis MySQL)</h1>

        <form method="post" class="bg-white rounded-xl shadow p-5 flex gap-2">
            <input type="text" name="libelle" placeholder="Libellé" required
                   class="flex-1 rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <input type="text" name="description" placeholder="Description"
                   class="flex-1 rounded-lg border border-slate-300 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <button class="bg-indigo-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-indigo-700">Ajouter</button>
        </form>

        <div class="mt-6 space-y-2">
            <?php foreach ($categories as $cat): ?>
                <div class="bg-white rounded-xl shadow px-5 py-3 flex items-center justify-between">
                    <span class="font-medium"><?= htmlspecialchars($cat['libelle']) ?></span>
                    <span class="text-sm text-slate-500"><?= htmlspecialchars($cat['description']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
