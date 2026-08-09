<?php
declare(strict_types=1);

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
