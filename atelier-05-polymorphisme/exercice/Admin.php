<?php
// =============================================
// EXERCICE ATELIER 05 — Admin (redéfinition)
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/User.php';

class Admin extends User
{
    public function __construct(string $nom, string $prenom, string $email)
    {
        parent::__construct($nom, $prenom, $email, 'admin');
    }

    // TODO : redéfinir afficherAction() en appelant parent::afficherAction()
    public function afficherAction(): string
    {
        return parent::afficherAction() . ' et gère les utilisateurs';
    }
}
