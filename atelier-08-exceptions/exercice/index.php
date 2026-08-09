<?php
// =============================================
// EXERCICE ATELIER 08 — Tester les 3 cas dans des try/catch
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/Borrow.php';

$resultats = [];

// Cas 1 : succès
try {
    $livre = new Book(1);
    $emprunt = new Borrow();
    $emprunt->emprunter($livre);
    $resultats[] = ['ok' => true, 'message' => 'Emprunt réussi.'];
} catch (Exception $e) {
    $resultats[] = ['ok' => false, 'message' => $e->getMessage()];
}

// Cas 2 : stock épuisé
try {
    $livre = new Book(0);
    $emprunt = new Borrow();
    $emprunt->emprunter($livre);
    $resultats[] = ['ok' => true, 'message' => 'Emprunt réussi.'];
} catch (Exception $e) {
    $resultats[] = ['ok' => false, 'message' => $e->getMessage()];
}

// Cas 3 : limite de 3 livres atteinte
try {
    $emprunt = new Borrow();
    for ($i = 0; $i < 4; $i++) {
        $emprunt->emprunter(new Book(5));
    }
    $resultats[] = ['ok' => true, 'message' => 'Emprunt réussi.'];
} catch (Exception $e) {
    $resultats[] = ['ok' => false, 'message' => $e->getMessage()];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 08 — Exceptions</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold text-slate-800 mb-6">Les règles d'emprunt</h1>
        <div class="space-y-3">
            <?php foreach ($resultats as $r): ?>
                <div class="<?= $r['ok'] ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200' ?> border rounded-xl p-4">
                    <p class="<?= $r['ok'] ? 'text-green-700' : 'text-red-700' ?> font-semibold"><?= htmlspecialchars($r['message']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
