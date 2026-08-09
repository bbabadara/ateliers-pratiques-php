<?php
declare(strict_types=1);

// Mesure du temps : le coût doit donner ~100 ms.
function mesure(string $motDePasse, string $algorithme = PASSWORD_DEFAULT, array $options = []): array
{
    $debut = microtime(true);
    $hash = password_hash($motDePasse, $algorithme, $options);
    $duree = (microtime(true) - $debut) * 1000;

    return [$hash, $duree];
}

[$hashBcrypt, $tempsBcrypt] = mesure('secret123', PASSWORD_DEFAULT, ['cost' => 10]);
[$hashArgon, $tempsArgon]   = mesure('secret123', PASSWORD_ARGON2ID);
[$hashCout12, $tempsCout12] = mesure('secret123', PASSWORD_DEFAULT, ['cost' => 12]);

// password_needs_rehash : détecte un hash « obsolète » par rapport aux réglages actuels.
$ancienHash = password_hash('secret123', PASSWORD_DEFAULT, ['cost' => 8]);
$doitRehacher = password_needs_rehash($ancienHash, PASSWORD_DEFAULT, ['cost' => 12]);
$nouveauHash = $doitRehacher ? password_hash('secret123', PASSWORD_DEFAULT, ['cost' => 12]) : $ancienHash;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Coût & mise à niveau — Atelier 18</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow p-8">
        <h1 class="text-2xl font-bold text-slate-800">Coût du hachage & mise à niveau</h1>

        <div class="mt-6 space-y-4 text-sm">
            <div class="grid sm:grid-cols-3 gap-3">
                <div class="border border-slate-200 rounded-lg p-4">
                    <p class="font-semibold text-slate-700">bcrypt, coût 10</p>
                    <p class="mt-1 font-mono text-xs text-slate-500"><?= round($tempsBcrypt, 1) ?> ms</p>
                </div>
                <div class="border border-slate-200 rounded-lg p-4">
                    <p class="font-semibold text-slate-700">argon2id</p>
                    <p class="mt-1 font-mono text-xs text-slate-500"><?= round($tempsArgon, 1) ?> ms</p>
                </div>
                <div class="border border-slate-200 rounded-lg p-4">
                    <p class="font-semibold text-slate-700">bcrypt, coût 12</p>
                    <p class="mt-1 font-mono text-xs text-slate-500"><?= round($tempsCout12, 1) ?> ms</p>
                </div>
            </div>
            <p class="text-slate-500">Plus le coût est élevé, plus le hachage est lent… et plus un attaquant met de temps à tester des mots de passe. Viser ~100 ms.</p>

            <div class="bg-slate-50 border border-slate-200 rounded-lg p-4">
                <p class="font-semibold text-slate-700">password_needs_rehash()</p>
                <p class="mt-1">
                    Ancien hash (coût 8) : <code class="font-mono text-xs break-all"><?= htmlspecialchars($ancienHash) ?></code>
                </p>
                <p class="mt-1">
                    Coût actuel (12) ? → <strong><?= $doitRehacher ? 'oui, il faut re-hacher ✅' : 'non' ?></strong>
                </p>
                <p class="mt-2 text-slate-600">
                    À chaque connexion, on peut re-hacher silencieusement et mettre à jour en base :
                    <code class="font-mono text-xs">password_needs_rehash($hash, PASSWORD_DEFAULT, ['cost' =&gt; 12])</code>
                </p>
            </div>
        </div>

        <a href="index.php" class="inline-block mt-6 text-sm text-slate-500 hover:text-slate-700">&larr; Retour à l'atelier</a>
    </div>
</body>
</html>
