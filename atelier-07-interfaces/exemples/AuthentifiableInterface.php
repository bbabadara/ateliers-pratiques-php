<?php
declare(strict_types=1);

interface AuthentifiableInterface
{
    public function connexion(string $email, string $password): bool;
    public function deconnexion(): void;
}
