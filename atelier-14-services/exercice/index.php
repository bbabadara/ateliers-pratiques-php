<?php
// =============================================
// EXERCICE ATELIER 14 — index.php : tester le service
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/Book.php';
require_once __DIR__ . '/BorrowService.php';

$service = new BorrowService();
$livre = new Book('Le Petit Prince', 1);
$lecteur = 'claire@biblio.fr';

$resultats = [];

function tenter(callable $fn, string $label, array &$resultats): void
{
    try {
        $fn();
        $resultats[] = ['ok' => true, 'label' => $label, 'message' => 'Opération réussie.'];
    } catch (Exception $e) {
        $resultats[] = ['ok' => false, 'label' => $label, 'message' => $e->getMessage()];
    }
}

// Cas 1 : emprunt réussi
tenter(fn () => $service->emprunter($livre, $lecteur), 'Emprunt du Petit Prince', $resultats);

// Cas 2 : doublon
tenter(fn () => $service->emprunter($livre, $lecteur), 'Ré-emprunt du même livre', $resultats);

// Cas 3 : 4e livre (limite)
for ($i = 0; $i < 3; $i++) {
    tenter(fn () => $service->emprunter(new Book("Livre $i", 5), $lecteur), "Emprunt du Livre $i", $resultats);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 14 — Services</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold text-slate-800 mb-6">Les règles d'emprunt</h1>
        <div class="space-y-3">
            <?php foreach ($resultats as $r): ?>
                <div class="<?= $r['ok'] ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200' ?> border rounded-xl p-4">
                    <p class="text-sm font-semibold text-slate-500"><?= $r['label'] ?></p>
                    <p class="<?= $r['ok'] ? 'text-green-700' : 'text-red-700' ?> font-semibold"><?= htmlspecialchars($r['message']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
