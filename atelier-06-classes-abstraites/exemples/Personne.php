<?php
declare(strict_types=1);

abstract class Personne
{
    public function __construct(
        protected string $nom,
        protected string $prenom,
        protected string $email,
    ) {}

    abstract public function getRole(): string;

    public function nomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }
}
