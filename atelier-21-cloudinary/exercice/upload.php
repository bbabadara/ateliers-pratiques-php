<?php
// =============================================
// EXERCICE ATELIER 21 — upload.php à compléter
// Consignes dans README.md (§8)
// =============================================
declare(strict_types=1);

$config = require __DIR__ . '/config.php';

$erreur       = null;
$imageEnvoyee = null;
$source       = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fichier = $_FILES['couverture'] ?? null;

    if (!$fichier || $fichier['error'] !== UPLOAD_ERR_OK) {
        $erreur = "L'envoi a échoué.";
    } elseif ($fichier['size'] > 2 * 1024 * 1024) {
        $erreur = 'Image trop volumineuse (2 Mo max).';
    } elseif ($config['enabled'] && $config['cloud_name'] !== '') {
        // --- Upload distant vers Cloudinary ---

        // TODO 1 : calculer le timestamp et la signature.
        // $timestamp = time();
        // $signature = sha1('timestamp=' . $timestamp . $config['api_secret']);

        // TODO 2 : préparer la requête cURL avec CURLOPT_POSTFIELDS contenant
        // 'file' => new \CURLFile($fichier['tmp_name']), 'api_key', 'timestamp', 'signature'.
        // $ch = curl_init('https://api.cloudinary.com/v1_1/' . $config['cloud_name'] . '/image/upload');
        // curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_POSTFIELDS => […]]);

        // TODO 3 : exécuter (curl_exec), fermer (curl_close), décoder la réponse
        // et afficher $data['secure_url'] dans $imageEnvoyee (source = 'cloud').
    } else {
        // --- TODO 4 : fallback local (atelier 20) ---
        // Détectez le type avec finfo, refusez si ce n'est pas une image,
        // générez un nom avec bin2hex(random_bytes(16)), puis move_uploaded_file()
        // vers __DIR__ . '/uploads/' et stockez 'uploads/' . $nom dans $imageEnvoyee.
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Upload — Exercice 21</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow p-8">
        <h1 class="text-2xl font-bold text-slate-800">Exercice : upload Cloudinary</h1>

        <?php if ($erreur): ?>
            <div class="mt-4 bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 text-sm">
                <?= htmlspecialchars($erreur) ?>
            </div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data" class="mt-6 space-y-4">
            <div>
                <label class="block text-sm font-medium text-slate-700">Image (2 Mo max)</label>
                <input type="file" name="couverture" accept="image/*" class="mt-1 w-full">
            </div>
            <button type="submit" class="bg-sky-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-sky-700">Envoyer</button>
        </form>

        <?php if ($imageEnvoyee): ?>
            <div class="mt-6">
                <p class="text-sm text-slate-500">
                    Stocké <strong><?= $source === 'cloud' ? 'sur Cloudinary ☁️' : 'en local 💾' ?></strong> :
                </p>
                <p class="mt-1 text-sm font-mono text-slate-700 break-all"><?= htmlspecialchars($imageEnvoyee) ?></p>
                <img src="<?= htmlspecialchars($imageEnvoyee) ?>" alt="Image envoyée" class="mt-2 max-h-48 rounded-lg border">
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
