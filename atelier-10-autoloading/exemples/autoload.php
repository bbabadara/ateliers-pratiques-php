<?php
declare(strict_types=1);

spl_autoload_register(function (string $classe): void {
    $prefixe = 'App\\';
    if (str_starts_with($classe, $prefixe)) {
        $chemin = __DIR__ . '/' . str_replace('\\', '/', substr($classe, strlen($prefixe))) . '.php';
        if (file_exists($chemin)) {
            require $chemin;
        }
    }
});
