<?php
// =============================================
// EXERCICE ATELIER 09 — User (namespace App\Models)
// Consignes dans README.md (§6)
// =============================================
namespace App\Models;

class User
{
    public function __construct(
        public string $nom,
        public string $prenom,
        public string $role,
    ) {}

    public function nomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }
}
