<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Category;

class CategoryService
{
    public function decrire(Category $categorie): string
    {
        return "Catégorie : {$categorie->libelle}";
    }
}
