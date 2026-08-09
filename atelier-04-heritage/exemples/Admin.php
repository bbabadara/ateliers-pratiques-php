<?php
declare(strict_types=1);
require_once __DIR__ . '/User.php';

class Admin extends User
{
    public function __construct(string $nom, string $prenom, string $email)
    {
        parent::__construct($nom, $prenom, $email, 'admin');
    }

    public function gererUtilisateurs(): string
    {
        return 'Peut créer, modifier et supprimer des utilisateurs';
    }
}
