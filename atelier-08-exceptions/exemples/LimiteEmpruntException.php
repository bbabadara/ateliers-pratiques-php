<?php
declare(strict_types=1);

class LimiteEmpruntException extends Exception
{
    public function __construct()
    {
        parent::__construct('Un lecteur ne peut pas emprunter plus de 3 livres.');
    }
}
