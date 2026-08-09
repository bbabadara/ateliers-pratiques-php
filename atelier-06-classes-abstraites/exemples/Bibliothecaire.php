<?php
declare(strict_types=1);
require_once __DIR__ . '/Personne.php';

class Bibliothecaire extends Personne
{
    public function getRole(): string
    {
        return 'bibliothecaire';
    }

    public function gererLivres(): string
    {
        return 'Gère les livres et les emprunts';
    }
}
