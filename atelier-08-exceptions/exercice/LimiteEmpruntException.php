<?php
// =============================================
// EXERCICE ATELIER 08 — LimiteEmpruntException
// Consignes dans README.md (§5)
// =============================================
class LimiteEmpruntException extends Exception
{
    public function __construct()
    {
        parent::__construct('Un lecteur ne peut pas emprunter plus de 3 livres.');
    }
}
