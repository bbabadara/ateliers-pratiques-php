<?php
// =============================================
// EXERCICE ATELIER 07 — Simuler un emprunt avec le stock
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/Book.php';

$book = new Book(3);

$messages = [];
$messages[] = "Stock initial : {$book->getQuantite()}";

// On emprunte un livre
$book->decrementer(1);
$messages[] = "Après emprunt : {$book->getQuantite()} — disponible ? " . ($book->estDisponible() ? 'oui' : 'non');

// On retourne le livre
$book->incrementer(1);
$messages[] = "Après retour : {$book->getQuantite()}";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 07 — Interfaces</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow p-8">
        <h1 class="text-2xl font-bold text-slate-800">Gestion du stock via l'interface</h1>
        <div class="mt-4 space-y-2">
            <?php foreach ($messages as $msg): ?>
                <p class="bg-slate-50 rounded-lg px-4 py-2 text-slate-700"><?= $msg ?></p>
            <?php endforeach; ?>
        </div>
        <p class="mt-4 text-sm text-slate-500">
            Le <code>LoginManager</code> de l'exemple accepte tout objet qui implémente
            l'interface — essayez de passer un <code>Book</code> à
            <code>connecter()</code> : c'est refusé par le typage ! 🛑
        </p>
    </div>
</body>
</html>
