<?php
declare(strict_types=1);
require_once __DIR__ . '/Personne.php';

class Lecteur extends Personne
{
    public function getRole(): string
    {
        return 'lecteur';
    }

    public function emprunterLivre(): string
    {
        return 'Peut consulter et emprunter les livres';
    }
}
