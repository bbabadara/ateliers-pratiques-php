<?php
// =============================================
// EXERCICE ATELIER 10 — Votre autoloader PSR-4
// Consignes dans README.md (§5)
// =============================================
spl_autoload_register(function (string $classe): void {
    $prefixe = 'App\\';
    if (str_starts_with($classe, $prefixe)) {
        $chemin = __DIR__ . '/' . str_replace('\\', '/', substr($classe, strlen($prefixe))) . '.php';
        if (file_exists($chemin)) {
            require $chemin;
        }
    }
});
