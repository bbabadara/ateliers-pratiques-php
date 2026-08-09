<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Book;

class BorrowService
{
    public function emprunter(Book $book): string
    {
        if ($book->quantite <= 0) {
            return "« {$book->titre} » est indisponible.";
        }
        return "« {$book->titre} » emprunté avec succès !";
    }
}
