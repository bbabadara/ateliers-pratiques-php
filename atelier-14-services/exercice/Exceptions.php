<?php
// =============================================
// EXERCICE ATELIER 14 — Exceptions métier
// Consignes dans README.md (§5)
// =============================================
class StockException extends Exception
{
    public function __construct()
    {
        parent::__construct('Ce livre est actuellement indisponible.');
    }
}

class LimiteEmpruntException extends Exception
{
    public function __construct()
    {
        parent::__construct('Un lecteur ne peut pas emprunter plus de 3 livres.');
    }
}

class DoublonEmpruntException extends Exception
{
    public function __construct(string $titre)
    {
        parent::__construct("« $titre » est déjà emprunté par ce lecteur.");
    }
}
