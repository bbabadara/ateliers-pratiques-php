<?php
declare(strict_types=1);
require_once __DIR__ . '/AuthentifiableInterface.php';

class User implements AuthentifiableInterface
{
    public function __construct(
        private string $email,
        private string $password,
        private string $nom,
    ) {}

    public function getNom(): string
    {
        return $this->nom;
    }

    public function connexion(string $email, string $password): bool
    {
        return $this->email === $email && $this->password === $password;
    }

    public function deconnexion(): void
    {
        session_destroy();
    }
}
