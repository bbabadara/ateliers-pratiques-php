<?php
declare(strict_types=1);

class User
{
    public function __construct(
        protected string $nom,
        protected string $prenom,
        protected string $email,
        protected string $role,
    ) {}

    public function nomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function afficherAction(): string
    {
        return 'Consulte le catalogue';
    }
}
