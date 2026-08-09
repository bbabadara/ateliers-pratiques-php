<?php
// =============================================
// EXERCICE ATELIER 06 — Personne (classe abstraite)
// Consignes dans README.md (§5)
// =============================================
abstract class Personne
{
    public function __construct(
        protected string $nom,
        protected string $prenom,
        protected string $email,
    ) {}

    // TODO : méthode abstraite getRole(): string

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
