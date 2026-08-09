<?php
// =============================================
// EXERCICE ATELIER 06 — Admin extends Personne
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/Personne.php';

class Admin extends Personne
{
    // TODO : implémenter getRole() -> 'admin'
    public function getRole(): string
    {
        return 'admin';
    }
}
