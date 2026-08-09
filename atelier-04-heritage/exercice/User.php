<?php
// =============================================
// EXERCICE ATELIER 04 — Classe parente User
// Consignes dans README.md (§5)
// =============================================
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

    public function getEmail(): string
    {
        return $this->email;
    }
}
