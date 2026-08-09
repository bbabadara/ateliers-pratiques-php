<?php
// =============================================
// EXERCICE ATELIER 10 — Un seul require_once !
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/autoload.php';

use App\Models\Category;
use App\Services\CategoryService;

$categorie = new Category('Science-Fiction');
$service = new CategoryService();
$message = $service->decrire($categorie);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 10 — Autoloading</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-xl mx-auto bg-white rounded-xl shadow p-8">
        <h1 class="text-2xl font-bold text-slate-800">Autoloading</h1>
        <p class="mt-3 text-slate-600"><?= htmlspecialchars($message) ?></p>
        <p class="mt-2 text-sm text-slate-500">Tout est chargé via <code>autoload.php</code> — aucun autre require !</p>
    </div>
</body>
</html>
