<?php
declare(strict_types=1);
require_once __DIR__ . '/AuthentifiableInterface.php';

class LoginManager
{
    public function connecter(AuthentifiableInterface $user, string $email, string $password): bool
    {
        if ($user->connexion($email, $password)) {
            return true;
        }
        return false;
    }
}
