<?php
// =============================================
// EXERCICE ATELIER 06 — Bibliothecaire extends Personne
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/Personne.php';

class Bibliothecaire extends Personne
{
    // TODO : implémenter getRole() -> 'bibliothecaire'
    public function getRole(): string
    {
        return 'bibliothecaire';
    }
}
