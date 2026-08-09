<?php
declare(strict_types=1);

require_once __DIR__ . '/App/Models/Book.php';
require_once __DIR__ . '/App/Models/User.php';
require_once __DIR__ . '/App/Services/BorrowService.php';

use App\Models\Book;
use App\Models\User;
use App\Services\BorrowService;

$livres = [
    new Book('Le Petit Prince', 'Saint-Exupéry', 5),
    new Book('1984', 'Orwell', 0),
];

$alice = new User('Dupont', 'Alice', 'admin');
$service = new BorrowService();

$resumes = [];
foreach ($livres as $livre) {
    $resumes[] = [
        'titre' => $livre->titre,
        'message' => $service->emprunter($livre),
        'ok' => str_contains($service->emprunter($livre), 'succès'),
    ];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Atelier 09 — Namespaces</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <header class="bg-indigo-700 text-white px-6 py-8">
        <div class="max-w-4xl mx-auto">
            <span class="text-indigo-200 text-sm font-semibold uppercase tracking-wider">Atelier 09</span>
            <h1 class="text-2xl font-bold mt-1">Namespaces — App\Models et App\Services</h1>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-8">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-700 mb-2">Le FQCN des classes utilisées</h2>
            <pre class="bg-slate-900 text-green-300 text-sm p-4 rounded-lg overflow-x-auto">use App\Models\Book;        // -> App\Models\Book
use App\Models\User;        // -> App\Models\User
use App\Services\BorrowService; // -> App\Services\BorrowService

$livre = new Book('1984', 'Orwell', 0);</pre>
        </div>

        <div class="mt-6 space-y-3">
            <?php foreach ($resumes as $r): ?>
                <div class="<?= $r['ok'] ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200' ?> border rounded-xl p-4">
                    <p class="<?= $r['ok'] ? 'text-green-700' : 'text-red-700' ?> font-semibold"><?= htmlspecialchars($r['message']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-6 bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <h2 class="font-semibold text-slate-700 mb-2">La classe BorrowService (namespace App\Services)</h2>
            <pre class="bg-slate-900 text-green-300 text-sm p-4 rounded-lg overflow-x-auto"><?= htmlspecialchars(file_get_contents(__DIR__ . '/App/Services/BorrowService.php')) ?></pre>
        </div>
    </main>
</body>
</html>
