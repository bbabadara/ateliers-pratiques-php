<?php
declare(strict_types=1);

session_start();

$fichierTokens = __DIR__ . '/tokens.json';
$tokens        = json_decode((string) file_get_contents($fichierTokens), true) ?? [];

// 1. On révoque le token en base (ou fichier).
$cookie = $_COOKIE['remember_me'] ?? '';
if ($cookie !== '') {
    $empreinte = hash('sha256', $cookie);
    unset($tokens[$empreinte]);
    file_put_contents($fichierTokens, json_encode($tokens, JSON_PRETTY_PRINT));
}

// 2. On expire le cookie côté navigateur.
setcookie('remember_me', '', [
    'expires'  => time() - 3600,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

// 3. On détruit la session.
session_unset();
session_destroy();

header('Location: login.php');
exit;
