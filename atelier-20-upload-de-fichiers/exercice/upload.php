<?php
// =============================================
// EXERCICE ATELIER 20 — upload.php à compléter
// Consignes dans README.md (§7)
// =============================================
declare(strict_types=1);

$erreur       = null;
$imageEnvoyee = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fichier = $_FILES['image'] ?? null;

    // TODO 1 : refuser si aucun fichier n'a été envoyé
    // ou si le code d'erreur n'est pas UPLOAD_ERR_OK.
    // $erreur = "L'envoi a échoué.";

    // TODO 2 : refuser si la taille dépasse 2 Mo (2 * 1024 * 1024).
    // $erreur = 'Image trop volumineuse (2 Mo max).';

    // TODO 3 : détecter le type réel avec finfo (FILEINFO_MIME_TYPE) sur
    // $fichier['tmp_name'], puis refuser s'il n'est pas dans la liste blanche :
    // $autorises = ['image/jpeg' => 'jpg', 'image/png' => 'png',
    //               'image/gif' => 'gif', 'image/webp' => 'webp'];
    // $erreur = 'Le fichier doit être une image (JPG, PNG, GIF ou WebP).';

    // TODO 4 : si tout est valide, générer un nom unique avec
    // bin2hex(random_bytes(16)) + l'extension issue du MIME, puis
    // move_uploaded_file($fichier['tmp_name'], __DIR__ . '/uploads/' . $nom);
    // et stocker 'uploads/' . $nom dans $imageEnvoyee.
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Upload — Exercice 20</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow p-8">
        <h1 class="text-2xl font-bold text-slate-800">Exercice : upload sécurisé</h1>

        <?php if ($erreur): ?>
            <div class="mt-4 bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 text-sm">
                <?= htmlspecialchars($erreur) ?>
            </div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="mt-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700">Image (JPG, PNG, GIF, WebP — 2 Mo max)</label>
                <input type="file" name="image" accept="image/*" class="mt-1 w-full">
            </div>
            <button type="submit" class="bg-indigo-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-indigo-700">Envoyer</button>
        </form>

        <?php if ($imageEnvoyee): ?>
            <div class="mt-6">
                <img src="<?= htmlspecialchars($imageEnvoyee) ?>" alt="Image uploadée" class="max-h-48 rounded-lg border">
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
