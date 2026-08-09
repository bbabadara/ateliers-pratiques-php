<?php
// =============================================
// EXERCICE ATELIER 02 — User avec constructeur
// Consignes dans README.md (§5)
// =============================================
class User
{
    // TODO : constructeur avec promotion de propriétés
    // nom, prenom, email, role (défaut 'lecteur')
    public function __construct(
        public string $nom,
        public string $prenom,
        public string $email,
        public string $role = 'lecteur',
    ) {}

    public function nomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }
}
