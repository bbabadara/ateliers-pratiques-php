<?php
// =============================================
// EXERCICE ATELIER 06 — Lecteur extends Personne
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/Personne.php';

class Lecteur extends Personne
{
    // TODO : implémenter getRole() -> 'lecteur'
    public function getRole(): string
    {
        return 'lecteur';
    }
}
