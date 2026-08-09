<?php
// =============================================
// EXERCICE ATELIER 09 — index.php avec use
// Consignes dans README.md (§6)
// =============================================
require_once __DIR__ . '/App/Models/Book.php';
require_once __DIR__ . '/App/Models/User.php';
require_once __DIR__ . '/App/Services/BorrowService.php';

use App\Models\Book;
use App\Models\User;
use App\Services\BorrowService;

$livre = new Book('1984');
$user = new User('Dupont', 'Alice', 'admin');
$service = new BorrowService();
$message = $service->emprunter($livre);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 09 — Namespaces</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8">
    <div class="max-w-xl mx-auto bg-white rounded-xl shadow p-8">
        <h1 class="text-2xl font-bold text-slate-800">Namespaces en action</h1>
        <p class="mt-3 text-slate-600"><?= htmlspecialchars($message) ?></p>
        <p class="mt-2 text-slate-600">Emprunté par <strong><?= $user->nomComplet() ?></strong></p>
    </div>
</body>
</html>
