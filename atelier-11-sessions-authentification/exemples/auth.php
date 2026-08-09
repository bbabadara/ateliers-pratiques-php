<?php
declare(strict_types=1);

// Les "utilisateurs" de la base (simulée). En production, ces données
// viennent d'une base de données et le mot de passe est TOUJOURS haché.
return [
    [
        'nom' => 'Alice Dupont',
        'email' => 'alice@biblio.fr',
        'password' => password_hash('secret123', PASSWORD_DEFAULT),
        'role' => 'admin',
    ],
    [
        'nom' => 'Bob Martin',
        'email' => 'bob@biblio.fr',
        'password' => password_hash('livres2024', PASSWORD_DEFAULT),
        'role' => 'bibliothecaire',
    ],
    [
        'nom' => 'Claire Durand',
        'email' => 'claire@biblio.fr',
        'password' => password_hash('lecture1', PASSWORD_DEFAULT),
        'role' => 'lecteur',
    ],
];
