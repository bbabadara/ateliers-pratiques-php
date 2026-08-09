<?php
// =============================================
// EXERCICE ATELIER 04 — Lecteur
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/User.php';

class Lecteur extends User
{
    public function __construct(string $nom, string $prenom, string $email)
    {
        parent::__construct($nom, $prenom, $email, 'lecteur');
    }

    public function emprunterLivre(): string
    {
        return 'Peut consulter et emprunter les livres';
    }
}
