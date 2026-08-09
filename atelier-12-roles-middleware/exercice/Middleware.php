<?php
// =============================================
// EXERCICE ATELIER 12 — Middleware à compléter
// Consignes dans README.md (§6)
// =============================================
class Middleware
{
    // TODO : checkAuth() — rediriger vers login.php si pas connecté
    public static function checkAuth(): void
    {
        if (!isset($_SESSION['user'])) {
            header('Location: login.php');
            exit;
        }
    }

    // TODO : checkRole() — rediriger vers refuse.php si rôle différent
    public static function checkRole(string $role): void
    {
        $roleUser = $_SESSION['user']['role'] ?? null;
        if ($roleUser !== $role) {
            header('Location: refuse.php');
            exit;
        }
    }

    // TODO : checkRoles() — autoriser plusieurs rôles
    public static function checkRoles(array $roles): void
    {
        $roleUser = $_SESSION['user']['role'] ?? null;
        if (!in_array($roleUser, $roles, true)) {
            header('Location: refuse.php');
            exit;
        }
    }
}
