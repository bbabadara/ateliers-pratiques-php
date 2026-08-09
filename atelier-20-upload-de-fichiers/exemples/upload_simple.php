<?php
declare(strict_types=1);

// ⚠️ VERSION NAÏVE : ne jamais reproduire ce code en production.
// Elle montre ce qu'il ne faut PAS faire.

$message  = null;
$deplacer = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fichier = $_FILES['couverture'] ?? null;

    if ($fichier && $fichier['error'] === UPLOAD_ERR_OK) {
        $destination = __DIR__ . '/uploads/' . $fichier['name']; // ⚠️ nom client !
        if (move_uploaded_file($fichier['tmp_name'], $destination)) {
            $deplacer = 'uploads/' . $fichier['name'];
            $message  = 'Fichier enregistré : ' . $fichier['name'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Upload naïf — Atelier 20</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow p-8">
        <h1 class="text-2xl font-bold text-slate-800">⚠️ Upload naïf — les failles</h1>

        <div class="mt-4 bg-red-50 border border-red-200 rounded-lg p-4 text-sm text-red-700 space-y-2">
            <p><strong>Ce code fonctionne… mais il est dangereux :</strong></p>
            <ul class="list-disc list-inside">
                <li>Aucune limite de taille → un fichier de 10 Go sature le disque.</li>
                <li>Le nom client est utilisé tel quel → `../../index.php` peut écraser un fichier.</li>
                <li>Le type déclaré n'est pas vérifié → un `.php` masqué en `.png` est exécutable.</li>
                <li>Pas de `finfo` : on croit le navigateur sur parole.</li>
            </ul>
        </div>

        <?php if ($message): ?>
            <div class="mt-4 bg-amber-50 border border-amber-200 rounded-lg p-3 text-sm text-amber-800">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="mt-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700">Fichier</label>
                <input type="file" name="couverture" class="mt-1 w-full">
            </div>
            <button type="submit" class="bg-red-500 text-white font-semibold px-4 py-2 rounded-lg hover:bg-red-600">Envoyer (naïf)</button>
        </form>

        <?php if ($deplacer): ?>
            <div class="mt-6">
                <img src="<?= htmlspecialchars($deplacer) ?>" alt="Fichier uploadé" class="max-h-48 rounded-lg border">
            </div>
        <?php endif; ?>

        <a href="index.php" class="inline-block mt-6 text-sm text-slate-500 hover:text-slate-700">&larr; Retour à l'atelier</a>
    </div>
</body>
</html>
