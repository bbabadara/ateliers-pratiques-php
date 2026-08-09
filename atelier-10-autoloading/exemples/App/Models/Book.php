<?php
declare(strict_types=1);

namespace App\Models;

class Book
{
    public function __construct(
        public string $titre,
        public string $auteur,
        public string $categorie,
    ) {}
}
