<?php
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
        // --- Upload distant vers Cloudinary -----------------------------
        $timestamp = time();
        $signature = sha1('timestamp=' . $timestamp . $config['api_secret']);

        $ch = curl_init('https://api.cloudinary.com/v1_1/' . $config['cloud_name'] . '/image/upload');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS     => [
                'file'      => new \CURLFile($fichier['tmp_name']),
                'api_key'   => (string) $config['api_key'],
                'timestamp' => (string) $timestamp,
                'signature' => $signature,
            ],
        ]);

        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error !== '' || !is_string($response)) {
            $erreur = 'Échec de la communication avec Cloudinary.';
        } else {
            $data = json_decode($response, true);
            if (is_array($data) && !empty($data['secure_url'])) {
                $imageEnvoyee = (string) $data['secure_url'];
                $source       = 'cloud';
            } else {
                $erreur = 'Cloudinary a refusé l\'image : ' . ($data['error']['message'] ?? 'réponse inconnue');
            }
        }
    } else {
        // --- Fallback local (atelier 20) --------------------------------
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = $finfo === false ? '' : finfo_file($finfo, $fichier['tmp_name']);
        if ($finfo !== false) {
            finfo_close($finfo);
        }

        $autorises = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
        if (!isset($autorises[$mime])) {
            $erreur = 'Le fichier doit être une image.';
        } else {
            $nom = bin2hex(random_bytes(16)) . '.' . $autorises[$mime];
            if (move_uploaded_file($fichier['tmp_name'], __DIR__ . '/uploads/' . $nom)) {
                $imageEnvoyee = 'uploads/' . $nom;
                $source       = 'local';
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
    <title>Upload distant — Atelier 21</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow p-8">
        <h1 class="text-2xl font-bold text-slate-800">📤 Upload distant (ou local)</h1>

        <?php if (!$config['enabled'] || $config['cloud_name'] === ''): ?>
            <div class="mt-4 bg-amber-50 border border-amber-200 rounded-lg p-4 text-sm text-amber-800">
                Cloudinary n'est pas configuré → <strong>fallback local</strong> dans
                <code class="font-mono">uploads/</code>. Renseignez <code class="font-mono">config.php</code>
                (voir README.md §2) pour tester l'upload distant.
            </div>
        <?php endif; ?>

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

                <?php if ($source === 'cloud'): ?>
                    <p class="mt-3 text-sm font-semibold text-slate-700">Transformation dans l'URL (w_400) :</p>
                    <?php $transformee = str_replace('/image/upload/', '/image/upload/w_400,q_auto/', $imageEnvoyee); ?>
                    <img src="<?= htmlspecialchars($transformee) ?>" alt="Image redimensionnée par Cloudinary" class="mt-2 max-h-48 rounded-lg border">
                <?php else: ?>
                    <img src="<?= htmlspecialchars($imageEnvoyee) ?>" alt="Image locale" class="mt-2 max-h-48 rounded-lg border">
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <a href="index.php" class="inline-block mt-6 text-sm text-slate-500 hover:text-slate-700">&larr; Retour à l'atelier</a>
    </div>
</body>
</html>
