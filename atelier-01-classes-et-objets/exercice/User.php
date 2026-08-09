<?php
// =============================================
// EXERCICE ATELIER 01 — Créer la classe User
// Consignes dans README.md (§5)
// =============================================
class User
{
    public string $nom;
    public string $prenom;
    public string $email;
    public string $role;

    // TODO : méthode nomComplet() qui retourne "Prénom Nom"
    public function nomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }
}
