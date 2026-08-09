<?php
// =============================================
// EXERCICE ATELIER 09 — BorrowService (namespace App\Services)
// Consignes dans README.md (§6)
// =============================================
namespace App\Services;

use App\Models\Book;

class BorrowService
{
    // TODO : méthode emprunter(Book $book): string
    public function emprunter(Book $book): string
    {
        return "« {$book->titre} » emprunté !";
    }
}
