<?php
// =============================================
// EXERCICE ATELIER 03 — Encapsuler la classe User
// Consignes dans README.md (§5)
// =============================================
class User
{
    private string $nom;
    private string $prenom;
    private string $email;
    private string $role;

    public function __construct(string $nom, string $prenom, string $email, string $role = 'lecteur')
    {
        $this->setNom($nom);
        $this->setPrenom($prenom);
        $this->setEmail($email);
        $this->setRole($role);
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function setNom(string $nom): void
    {
        if ($nom === '') {
            throw new InvalidArgumentException('Le nom ne peut pas être vide.');
        }
        $this->nom = $nom;
    }

    public function setPrenom(string $prenom): void
    {
        if ($prenom === '') {
            throw new InvalidArgumentException('Le prénom ne peut pas être vide.');
        }
        $this->prenom = $prenom;
    }

    // TODO : setEmail() doit valider avec filter_var(..., FILTER_VALIDATE_EMAIL)
    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function setRole(string $role): void
    {
        $rolesValides = ['admin', 'bibliothecaire', 'lecteur'];
        if (!in_array($role, $rolesValides, true)) {
            throw new InvalidArgumentException("Rôle invalide : $role");
        }
        $this->role = $role;
    }

    public function nomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }
}
