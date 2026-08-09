<?php
declare(strict_types=1);

$motDePasse = 'secret123';
$hash = password_hash($motDePasse, PASSWORD_DEFAULT);

$verifOK = password_verify('secret123', $hash);
$verifKO = password_verify('mauvais', $hash);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Hachage — Atelier 11</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow p-8">
        <h1 class="text-2xl font-bold text-slate-800">Hachage des mots de passe</h1>

        <div class="mt-6 space-y-4 text-sm">
            <div>
                <p class="font-semibold text-slate-700">Mot de passe d'origine</p>
                <p class="mt-1 bg-slate-100 rounded-lg px-3 py-2 font-mono"><?= htmlspecialchars($motDePasse) ?></p>
            </div>
            <div>
                <p class="font-semibold text-slate-700">Hash généré par password_hash()</p>
                <p class="mt-1 bg-slate-900 text-green-300 rounded-lg px-3 py-2 font-mono text-xs break-all"><?= htmlspecialchars($hash) ?></p>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div class="<?= $verifOK ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200' ?> border rounded-lg p-3">
                    password_verify('secret123') → <strong><?= $verifOK ? 'true ✅' : 'false ❌' ?></strong>
                </div>
                <div class="<?= $verifKO ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200' ?> border rounded-lg p-3">
                    password_verify('mauvais') → <strong><?= $verifKO ? 'true ✅' : 'false ❌' ?></strong>
                </div>
            </div>
        </div>

        <p class="mt-6 text-sm text-slate-500">
            On ne stocke <strong>que le hash</strong> en base. Le hash est irréversible :
            impossible de retrouver le mot de passe à partir de lui.
        </p>
        <a href="login.php" class="inline-block mt-6 bg-indigo-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-indigo-700">Tester la connexion</a>
    </div>
</body>
</html>
