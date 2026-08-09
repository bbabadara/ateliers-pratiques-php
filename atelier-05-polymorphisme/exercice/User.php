<?php
// =============================================
// EXERCICE ATELIER 05 — Polymorphisme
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

    // TODO : afficherAction() -> 'Consulte le catalogue'
    public function afficherAction(): string
    {
        return 'Consulte le catalogue';
    }
}
