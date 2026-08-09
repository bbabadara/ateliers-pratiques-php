<?php
// =============================================
// EXERCICE ATELIER 19 — logout.php à compléter
// Consignes dans README.md (§6)
// =============================================
declare(strict_types=1);

session_start();

$fichierTokens = __DIR__ . '/tokens.json';
$tokens        = json_decode((string) file_get_contents($fichierTokens), true) ?? [];

$cookie = $_COOKIE['remember_me'] ?? '';

// TODO : révoquer le token et détruire la session.
// 1. Si le cookie n'est pas vide : retirer son empreinte du tableau $tokens
//    (unset($tokens[hash('sha256', $cookie)])) puis sauvegarder tokens.json.
// 2. Expirer le cookie : setcookie('remember_me', '', ['expires' => time() - 3600, …])
// 3. Détruire la session : session_unset(); session_destroy();

header('Location: login.php');
exit;
