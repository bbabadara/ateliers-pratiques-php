<?php
// =============================================
// EXERCICE ATELIER 00 — Créer une page de présentation
// Consignes dans README.md (§5)
// =============================================
$nom = "VotreNom";
$prenom = "VotrePrenom";
$anneeNaissance = 2000;
$age = 2026 - $anneeNaissance;
$livres = ["Livre 1", "Livre 2", "Livre 3"];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ma présentation</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 flex items-center justify-center min-h-screen">
    <div class="bg-white rounded-2xl shadow-lg p-8 max-w-md w-full">
        <h1 class="text-2xl font-bold text-indigo-700"><?= $prenom ?> <?= $nom ?></h1>
        <p class="mt-2 text-slate-600">J'ai <?= $age ?> ans.</p>
        <!-- Affichez ici vos livres préférés avec une boucle foreach -->
    </div>
</body>
</html>
