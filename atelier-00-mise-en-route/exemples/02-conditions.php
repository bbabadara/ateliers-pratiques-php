<?php
declare(strict_types=1);
$quantite = 2;
$role = "bibliothecaire";

if ($quantite === 0) {
    $statut = "Rupture de stock";
} elseif ($quantite <= 3) {
    $statut = "Stock faible";
} else {
    $statut = "En stock";
}

$acces = match ($role) {
    'admin' => "Accès total à l'application",
    'bibliothecaire' => "Gestion des livres et des emprunts",
    'lecteur' => "Consultation et emprunt",
    default => "Aucun accès",
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Les conditions</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow p-8">
        <h1 class="text-2xl font-bold text-slate-800">if / elseif / else et match</h1>

        <h2 class="mt-6 font-semibold text-slate-700">Avec if / elseif</h2>
        <p class="mt-2">Quantité = <?= $quantite ?></p>
        <?php
        $couleur = match ($statut) {
            'En stock' => 'bg-green-100 text-green-700',
            'Stock faible' => 'bg-amber-100 text-amber-700',
            default => 'bg-red-100 text-red-700',
        };
        ?>
        <span class="inline-block mt-2 px-3 py-1 rounded-full font-semibold <?= $couleur ?>"><?= $statut ?></span>

        <h2 class="mt-8 font-semibold text-slate-700">Avec match (PHP 8)</h2>
        <p class="mt-2">Rôle : <code class="bg-slate-100 px-2 py-0.5 rounded"><?= $role ?></code></p>
        <p class="mt-2 text-indigo-700 font-semibold"><?= $acces ?></p>

        <a href="index.php" class="inline-block mt-8 text-indigo-600 font-semibold">← Retour</a>
    </div>
</body>
</html>
