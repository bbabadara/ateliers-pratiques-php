<?php
declare(strict_types=1);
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

tenter(fn () => $service->emprunter($livre, $lecteur), 'Emprunt du Petit Prince (stock 1)', $resultats);
tenter(fn () => $service->emprunter($livre, $lecteur), '2e emprunt du même livre', $resultats);
tenter(fn () => $service->emprunter(new Book('Dune', 0), $lecteur), 'Emprunt de Dune (stock 0)', $resultats);

for ($i = 0; $i < 3; $i++) {
    tenter(fn () => $service->emprunter(new Book("Livre $i", 5), $lecteur), "Emprunt du Livre $i", $resultats);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Atelier 14 — Services</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <header class="bg-indigo-700 text-white px-6 py-8">
        <div class="max-w-4xl mx-auto">
            <span class="text-indigo-200 text-sm font-semibold uppercase tracking-wider">Atelier 14</span>
            <h1 class="text-2xl font-bold mt-1">Services — la logique métier des emprunts</h1>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-8">
        <div class="space-y-3">
            <?php foreach ($resultats as $r): ?>
                <div class="<?= $r['ok'] ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200' ?> border rounded-xl p-4">
                    <p class="text-sm font-semibold text-slate-500"><?= $r['label'] ?></p>
                    <p class="<?= $r['ok'] ? 'text-green-700' : 'text-red-700' ?> font-semibold">
                        <?= $r['ok'] ? '✅' : '🚫' ?> <?= htmlspecialchars($r['message']) ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-6 bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-700 mb-2">La règle d'or de l'emprunt (dans BorrowService)</h2>
            <pre class="bg-slate-900 text-green-300 text-sm p-4 rounded-lg overflow-x-auto">public function emprunter(Book $livre, string $lecteurEmail): void
{
    $this->verifierLimite($lecteurEmail);
    $this->verifierStock($livre);
    $this->verifierDoublon($livre, $lecteurEmail);

    $livre->decrementer(1);
    $this->emprunts[] = [...];
}</pre>
        </div>
    </main>
</body>
</html>
