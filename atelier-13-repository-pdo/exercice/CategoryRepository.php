<?php
// =============================================
// EXERCICE ATELIER 13 — CategoryRepository
// Consignes dans README.md (§6)
// =============================================
require_once __DIR__ . '/CategoryRepositoryInterface.php';

class CategoryRepository implements CategoryRepositoryInterface
{
    public function __construct(private PDO $pdo) {}

    // TODO : findAll() — SELECT toutes les catégories triées par libelle
    public function findAll(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM categories ORDER BY libelle');
        return $stmt->fetchAll();
    }

    // TODO : create() — INSERT avec requête préparée
    public function create(string $libelle, string $description): bool
    {
        $stmt = $this->pdo->prepare('INSERT INTO categories (libelle, description) VALUES (?, ?)');
        return $stmt->execute([$libelle, $description]);
    }
}
