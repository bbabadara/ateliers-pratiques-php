<?php
// =============================================
// EXERCICE ATELIER 10 — CategoryService (App\Services)
// Consignes dans README.md (§5)
// =============================================
namespace App\Services;

use App\Models\Category;

class CategoryService
{
    // TODO : méthode decrire(Category $categorie): string
    public function decrire(Category $categorie): string
    {
        return "Catégorie : {$categorie->libelle}";
    }
}
