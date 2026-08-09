<?php
declare(strict_types=1);
require_once __DIR__ . '/Personne.php';

class Admin extends Personne
{
    public function getRole(): string
    {
        return 'admin';
    }

    public function gererUtilisateurs(): string
    {
        return 'Gère les utilisateurs';
    }
}
