<?php
// =============================================
// EXERCICE ATELIER 11 — AuthController à compléter
// Consignes dans README.md (§6)
// =============================================
class AuthController
{
    private array $users;

    public function __construct(array $users)
    {
        $this->users = $users;
    }

    // TODO : login() — trouver le user par email et vérifier avec password_verify
    public function login(string $email, string $password): bool
    {
        foreach ($this->users as $user) {
            if ($user['email'] === $email && password_verify($password, $user['password'])) {
                $_SESSION['user'] = $user;
                return true;
            }
        }
        return false;
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
    }

    public function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }
}
