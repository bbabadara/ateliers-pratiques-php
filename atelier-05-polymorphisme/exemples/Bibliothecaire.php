<?php
declare(strict_types=1);
require_once __DIR__ . '/User.php';

class Bibliothecaire extends User
{
    public function __construct(string $nom, string $prenom, string $email)
    {
        parent::__construct($nom, $prenom, $email, 'bibliothecaire');
    }

    public function afficherAction(): string
    {
        return 'Gère les livres et les emprunts';
    }
}
