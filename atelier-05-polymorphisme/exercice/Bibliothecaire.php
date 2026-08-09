<?php
// =============================================
// EXERCICE ATELIER 05 — Bibliothecaire (redéfinition)
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/User.php';

class Bibliothecaire extends User
{
    public function __construct(string $nom, string $prenom, string $email)
    {
        parent::__construct($nom, $prenom, $email, 'bibliothecaire');
    }

    // TODO : redéfinir afficherAction() -> 'Gère les livres et les emprunts'
    public function afficherAction(): string
    {
        return 'Gère les livres et les emprunts';
    }
}
