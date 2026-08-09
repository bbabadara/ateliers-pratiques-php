<?php
declare(strict_types=1);

// 🛡️ VERSION SÉCURISÉE : validation complète avant enregistrement.

const MAX_SIZE = 2 * 1024 * 1024; // 2 Mo
const TYPES = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/gif'  => 'gif',
    'image/webp' => 'webp',
];

$erreur       = null;
$imageEnvoyee = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fichier = $_FILES['couverture'] ?? null;

    if (!$fichier || $fichier['error'] === UPLOAD_ERR_NO_FILE) {
        $erreur = 'Choisissez un fichier.';
    } elseif ($fichier['error'] !== UPLOAD_ERR_OK) {
        $erreur = "L'envoi a échoué.";
    } elseif ($fichier['size'] > MAX_SIZE) {
        $erreur = 'Image trop volumineuse (2 Mo max).';
    } else {
        // Type réel détecté dans le contenu du fichier (pas de confiance au navigateur).
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = $finfo === false ? '' : finfo_file($finfo, $fichier['tmp_name']);
        if ($finfo !== false) {
            finfo_close($finfo);
        }

        if (!isset(TYPES[$mime])) {
            $erreur = 'Le fichier doit être une image (JPG, PNG, GIF ou WebP).';
        } else {
            // Nom unique + extension issue du MIME détecté.
            $filename = bin2hex(random_bytes(16)) . '.' . TYPES[$mime];
            $chemin   = __DIR__ . '/uploads/' . $filename;

            if (move_uploaded_file($fichier['tmp_name'], $chemin)) {
                $imageEnvoyee = 'uploads/' . $filename;
            } else {
                $erreur = "Impossible d'enregistrer l'image.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Upload sécurisé — Atelier 20</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow p-8">
        <h1 class="text-2xl font-bold text-slate-800">🛡️ Upload sécurisé</h1>

        <div class="mt-4 bg-emerald-50 border border-emerald-200 rounded-lg p-4 text-sm text-emerald-700">
            <p><strong>Ce qui est vérifié :</strong> code d'erreur, taille (2 Mo), type réel
            via <code class="font-mono">finfo</code> (liste blanche), nom aléatoire
            <code class="font-mono">bin2hex(random_bytes(16))</code>, déplacement avec
            <code class="font-mono">move_uploaded_file()</code>.</p>
        </div>

        <?php if ($erreur): ?>
            <div class="mt-4 bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 text-sm">
                <?= htmlspecialchars($erreur) ?>
            </div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="mt-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700">Image (JPG, PNG, GIF, WebP — 2 Mo max)</label>
                <input type="file" name="couverture" accept="image/*" class="mt-1 w-full">
            </div>
            <button type="submit" class="bg-emerald-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-emerald-700">Envoyer (sécurisé)</button>
        </form>

        <?php if ($imageEnvoyee): ?>
            <div class="mt-6">
                <p class="text-sm text-slate-500">Enregistré sous : <code class="font-mono"><?= htmlspecialchars($imageEnvoyee) ?></code></p>
                <img src="<?= htmlspecialchars($imageEnvoyee) ?>" alt="Image uploadée" class="mt-2 max-h-48 rounded-lg border">
            </div>
        <?php endif; ?>

        <a href="index.php" class="inline-block mt-6 text-sm text-slate-500 hover:text-slate-700">&larr; Retour à l'atelier</a>
    </div>
</body>
</html>
