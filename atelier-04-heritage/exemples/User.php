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

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function nomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function description(): string
    {
        return "{$this->nomComplet()} ({$this->role})";
    }
}
