<?php
declare(strict_types=1);

// Token sûr : 32 octets cryptographiquement aléatoires.
$token   = random_bytes(32);
$tokenHex = bin2hex($token);

// Empreinte stockée : on ne garde JAMAIS le token en clair.
$empreinte = hash('sha256', $tokenHex);

// À ne jamais faire : rand() / mt_rand() pour la sécurité.
$tokenFaible = bin2hex(random_bytes(2)); // simulé volontairement petit pour la démo
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Générer un token — Atelier 19</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow p-8">
        <h1 class="text-2xl font-bold text-slate-800">Générer un token imprévisible</h1>

        <div class="mt-6 space-y-5 text-sm">
            <div>
                <p class="font-semibold text-slate-700">Token brut (celui du cookie)</p>
                <p class="mt-1 bg-slate-900 text-green-300 rounded-lg px-3 py-2 font-mono text-xs break-all"><?= htmlspecialchars($tokenHex) ?></p>
                <p class="mt-1 text-slate-500"><code>bin2hex(random_bytes(32))</code> → 64 caractères hexadécimaux (256 bits).</p>
            </div>

            <div>
                <p class="font-semibold text-slate-700">Empreinte SHA-256 (celle stockée en base)</p>
                <p class="mt-1 bg-slate-900 text-emerald-300 rounded-lg px-3 py-2 font-mono text-xs break-all"><?= htmlspecialchars($empreinte) ?></p>
                <p class="mt-1 text-slate-500">On ne peut pas retrouver le token à partir de cette empreinte : une base volée ne permet pas d'usurper le compte.</p>
            </div>

            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <p class="font-semibold text-red-700">Pourquoi rand() / mt_rand() sont interdits ❌</p>
                <p class="mt-1 text-red-600">
                    Ces générateurs sont <strong>prévisibles</strong> : l'état interne peut être deviné, donc le
                    « token » aussi. Un token de session doit être issu de <code class="font-mono">random_bytes()</code> et
                    faire au moins 32 octets.
                </p>
            </div>
        </div>

        <a href="index.php" class="inline-block mt-6 text-sm text-slate-500 hover:text-slate-700">&larr; Retour à l'atelier</a>
    </div>
</body>
</html>
