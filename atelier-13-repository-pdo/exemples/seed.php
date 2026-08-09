<?php
declare(strict_types=1);
require_once __DIR__ . '/Database.php';

// À exécuter APRÈS l'import de schema.sql dans phpMyAdmin.
$pdo = Database::connect();

// Rôles
$stmt = $pdo->prepare('INSERT INTO roles (libelle) VALUES (?)');
foreach (['admin', 'bibliothecaire', 'lecteur'] as $role) {
    $stmt->execute([$role]);
}

// Catégories
$stmt = $pdo->prepare('INSERT INTO categories (libelle, description) VALUES (?, ?)');
$categories = [
    ['Science-Fiction', 'Romans de science-fiction'],
    ['Roman', 'Romans et littérature'],
    ['Jeunesse', 'Livres pour enfants et adolescents'],
];
foreach ($categories as [$libelle, $description]) {
    $stmt->execute([$libelle, $description]);
}

// Livres
$stmt = $pdo->prepare(
    'INSERT INTO books (isbn, titre, auteur, description, quantite, categorie_id) VALUES (?, ?, ?, ?, ?, ?)'
);
$livres = [
    ['9782070612758', 'Le Petit Prince', 'Antoine de Saint-Exupéry', 'Conte philosophique', 5, 3],
    ['9782070368228', '1984', 'George Orwell', 'Dystopie', 3, 2],
    ['9782266129129', 'Dune', 'Frank Herbert', 'Épopée de science-fiction', 2, 1],
];
foreach ($livres as $livre) {
    $stmt->execute($livre);
}

// Utilisateurs de test
$stmt = $pdo->prepare('INSERT INTO users (nom, prenom, email, password, role_id) VALUES (?, ?, ?, ?, ?)');
$users = [
    ['Dupont', 'Alice', 'alice@biblio.fr', password_hash('secret123', PASSWORD_DEFAULT), 1],
    ['Martin', 'Bob', 'bob@biblio.fr', password_hash('livres2024', PASSWORD_DEFAULT), 2],
    ['Durand', 'Claire', 'claire@biblio.fr', password_hash('lecture1', PASSWORD_DEFAULT), 3],
];
foreach ($users as $user) {
    $stmt->execute($user);
}

echo "Seed terminé ✅\n";
