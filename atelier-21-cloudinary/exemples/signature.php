<?php
declare(strict_types=1);

$config = require __DIR__ . '/config.php';

// Si la config est vide, on montre le calcul avec des valeurs d'exemple.
$cloudName = $config['cloud_name'] !== '' ? $config['cloud_name'] : 'votre-cloud-name';
$apiSecret = $config['api_secret'] !== '' ? $config['api_secret'] : 'VOTRE_API_SECRET';
$apiKey    = $config['api_key'] !== '' ? $config['api_key'] : 'VOTRE_API_KEY';

$configVide = $config['cloud_name'] === '';

$timestamp = time();
$signature = sha1('timestamp=' . $timestamp . $apiSecret);
$url       = 'https://api.cloudinary.com/v1_1/' . $cloudName . '/image/upload';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Signature — Atelier 21</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow p-8">
        <h1 class="text-2xl font-bold text-slate-800">🔏 La signature de la requête</h1>

        <?php if ($configVide): ?>
            <div class="mt-4 bg-amber-50 border border-amber-200 rounded-lg p-4 text-sm text-amber-800">
                Config vide : calcul démonstratif avec des valeurs factices. Renseignez
                <code class="font-mono">config.php</code> pour vos vraies valeurs.
            </div>
        <?php endif; ?>

        <div class="mt-6 space-y-5 text-sm">
            <div>
                <p class="font-semibold text-slate-700">1. Le timestamp</p>
                <p class="mt-1 bg-slate-100 rounded-lg px-3 py-2 font-mono"><?= $timestamp ?></p>
                <p class="mt-1 text-slate-500">Heure Unix actuelle : elle empêche de rejouer une ancienne requête.</p>
            </div>

            <div>
                <p class="font-semibold text-slate-700">2. La chaîne à signer</p>
                <p class="mt-1 bg-slate-100 rounded-lg px-3 py-2 font-mono break-all">timestamp=<?= $timestamp ?> + api_secret</p>
            </div>

            <div>
                <p class="font-semibold text-slate-700">3. La signature (SHA-1)</p>
                <p class="mt-1 bg-slate-900 text-sky-300 rounded-lg px-3 py-2 font-mono text-xs break-all"><?= $signature ?></p>
                <p class="mt-1 text-slate-500"><code class="font-mono">sha1('timestamp=' . $timestamp . $apiSecret)</code> — le serveur refait le même calcul et compare.</p>
            </div>

            <div>
                <p class="font-semibold text-slate-700">4. L'URL de destination</p>
                <p class="mt-1 bg-slate-100 rounded-lg px-3 py-2 font-mono break-all"><?= htmlspecialchars($url) ?></p>
            </div>

            <div>
                <p class="font-semibold text-slate-700">5. La requête envoyée (multipart)</p>
                <pre class="mt-1 bg-slate-900 text-emerald-300 rounded-lg px-3 py-2 font-mono text-xs overflow-x-auto">POST <?= htmlspecialchars($url) ?> HTTP/1.1
Content-Type: multipart/form-data

file:      photo.jpg        (contenu binaire)
api_key:   <?= htmlspecialchars($apiKey) ?>

timestamp: <?= $timestamp ?>

signature: <?= $signature ?></pre>
            </div>
        </div>

        <a href="index.php" class="inline-block mt-6 text-sm text-slate-500 hover:text-slate-700">&larr; Retour à l'atelier</a>
    </div>
</body>
</html>
