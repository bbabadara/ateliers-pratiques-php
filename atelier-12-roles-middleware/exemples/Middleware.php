<?php
declare(strict_types=1);

class Middleware
{
    public static function checkAuth(): void
    {
        if (!isset($_SESSION['user'])) {
            header('Location: login.php');
            exit;
        }
    }

    public static function checkRole(string $role): void
    {
        $roleUser = $_SESSION['user']['role'] ?? null;
        if ($roleUser !== $role) {
            header('Location: refuse.php');
            exit;
        }
    }

    public static function checkRoles(array $roles): void
    {
        $roleUser = $_SESSION['user']['role'] ?? null;
        if (!in_array($roleUser, $roles, true)) {
            header('Location: refuse.php');
            exit;
        }
    }
}
