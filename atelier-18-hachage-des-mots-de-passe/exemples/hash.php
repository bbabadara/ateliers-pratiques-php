<?php
declare(strict_types=1);

// Deux hash du même mot de passe : ils sont DIFFÉRENTS (sel aléatoire).
$hashA = password_hash('secret123', PASSWORD_DEFAULT);
$hashB = password_hash('secret123', PASSWORD_DEFAULT);

// Vérification : password_verify re-hache et compare.
$verifOK  = password_verify('secret123', $hashA);   // true
$verifKO  = password_verify('mauvais',  $hashA);    // false

// md5 : même mot de passe => TOUJOURS le même hash (attaque par dictionnaire).
$md5A = md5('secret123');
$md5B = md5('secret123');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Hachage — Atelier 18</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow p-8">
        <h1 class="text-2xl font-bold text-slate-800">Hacher & vérifier un mot de passe</h1>

        <div class="mt-6 space-y-5 text-sm">
            <div>
                <p class="font-semibold text-slate-700">Mot de passe d'origine</p>
                <p class="mt-1 bg-slate-100 rounded-lg px-3 py-2 font-mono">secret123</p>
            </div>

            <div>
                <p class="font-semibold text-slate-700">password_hash() — appel n°1</p>
                <p class="mt-1 bg-slate-900 text-green-300 rounded-lg px-3 py-2 font-mono text-xs break-all"><?= htmlspecialchars($hashA) ?></p>
            </div>
            <div>
                <p class="font-semibold text-slate-700">password_hash() — appel n°2</p>
                <p class="mt-1 bg-slate-900 text-green-300 rounded-lg px-3 py-2 font-mono text-xs break-all"><?= htmlspecialchars($hashB) ?></p>
                <p class="mt-1 text-slate-500">Deux hash <strong>différents</strong> pour le même mot de passe : le sel aléatoire est inclus dans le hash.</p>
            </div>

            <div class="grid sm:grid-cols-2 gap-3">
                <div class="<?= $verifOK ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200' ?> border rounded-lg p-3">
                    password_verify('secret123') → <strong><?= $verifOK ? 'true ✅' : 'false ❌' ?></strong>
                </div>
                <div class="<?= $verifKO ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200' ?> border rounded-lg p-3">
                    password_verify('mauvais') → <strong><?= $verifKO ? 'true ✅' : 'false ❌' ?></strong>
                </div>
            </div>

            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                <p class="font-semibold text-red-700">Pourquoi md5 est interdit ❌</p>
                <p class="mt-1 text-red-600">
                    md5('secret123') = <code class="font-mono"><?= $md5A ?></code><br>
                    md5('secret123') = <code class="font-mono"><?= $md5B ?></code> — toujours identique, calculable
                    des milliards de fois par seconde (brute-force / dictionnaire).
                </p>
            </div>
        </div>

        <a href="index.php" class="inline-block mt-6 text-sm text-slate-500 hover:text-slate-700">&larr; Retour à l'atelier</a>
    </div>
</body>
</html>
