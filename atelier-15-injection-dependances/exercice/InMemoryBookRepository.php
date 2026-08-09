<?php
// =============================================
// EXERCICE ATELIER 15 — InMemoryBookRepository
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/BookRepositoryInterface.php';

class InMemoryBookRepository implements BookRepositoryInterface
{
    private array $livres = [
        ['id' => 1, 'titre' => 'Le Petit Prince', 'auteur' => 'Saint-Exupéry', 'quantite' => 5],
        ['id' => 2, 'titre' => '1984', 'auteur' => 'Orwell', 'quantite' => 0],
    ];

    public function findAll(): array
    {
        return $this->livres;
    }

    // TODO : findById() — retourner le livre correspondant ou null
    public function findById(int $id): ?array
    {
        foreach ($this->livres as $livre) {
            if ($livre['id'] === $id) {
                return $livre;
            }
        }
        return null;
    }
}
