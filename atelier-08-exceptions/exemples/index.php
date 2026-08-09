<?php
declare(strict_types=1);
require_once __DIR__ . '/Borrow.php';

function tenterEmprunt(Borrow $emprunt, Book $livre, string $titre): array
{
    try {
        $emprunt->emprunter($livre);
        return ['ok' => true, 'message' => "« $titre » emprunté avec succès."];
    } catch (LimiteEmpruntException $e) {
        return ['ok' => false, 'message' => $e->getMessage()];
    } catch (StockException $e) {
        return ['ok' => false, 'message' => $e->getMessage()];
    }
}

$livreDispo = new Book(1);
$livreEpuise = new Book(0);
$emprunt = new Borrow();

$resultats = [
    tenterEmprunt($emprunt, $livreDispo, 'Le Petit Prince'),
    tenterEmprunt($emprunt, $livreEpuise, '1984'),
];

for ($i = 0; $i < 3; $i++) {
    $resultats[] = tenterEmprunt($emprunt, new Book(5), "Livre $i");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Atelier 08 — Exceptions</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <header class="bg-indigo-700 text-white px-6 py-8">
        <div class="max-w-4xl mx-auto">
            <span class="text-indigo-200 text-sm font-semibold uppercase tracking-wider">Atelier 08</span>
            <h1 class="text-2xl font-bold mt-1">Exceptions — try/catch et exceptions métier</h1>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-8">
        <div class="space-y-3">
            <?php foreach ($resultats as $r): ?>
                <div class="<?= $r['ok'] ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200' ?> border rounded-xl p-4">
                    <p class="<?= $r['ok'] ? 'text-green-700' : 'text-red-700' ?> font-semibold">
                        <?= $r['ok'] ? '✅' : '🚫' ?> <?= htmlspecialchars($r['message']) ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-6 bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-700 mb-2">Les exceptions personnalisées</h2>
            <pre class="bg-slate-900 text-green-300 text-sm p-4 rounded-lg overflow-x-auto"><?= htmlspecialchars(file_get_contents(__DIR__ . '/LimiteEmpruntException.php')) ?></pre>
        </div>
    </main>
</body>
</html>
