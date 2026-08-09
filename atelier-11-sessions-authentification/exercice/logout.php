<?php
// =============================================
// EXERCICE ATELIER 11 — logout.php
// Consignes dans README.md (§6)
// =============================================
session_start();

require_once __DIR__ . '/AuthController.php';

$users = require __DIR__ . '/auth.php';
$auth = new AuthController($users);

$auth->logout();

header('Location: login.php');
exit;
