<?php
// =============================================
// EXERCICE ATELIER 04 — Bibliothecaire
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/User.php';

class Bibliothecaire extends User
{
    public function __construct(string $nom, string $prenom, string $email)
    {
        parent::__construct($nom, $prenom, $email, 'bibliothecaire');
    }

    public function gererLivres(): string
    {
        return 'Peut gérer les livres et les emprunts';
    }
}
