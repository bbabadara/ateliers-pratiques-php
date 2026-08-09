<?php
// =============================================
// EXERCICE ATELIER 05 — Lecteur (hérite du parent)
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/User.php';

class Lecteur extends User
{
    public function __construct(string $nom, string $prenom, string $email)
    {
        parent::__construct($nom, $prenom, $email, 'lecteur');
    }
    // N'hérite pas : afficherAction() reste la version du parent.
}
