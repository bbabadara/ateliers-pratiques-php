<?php
declare(strict_types=1);
require_once __DIR__ . '/BookRepositoryInterface.php';

class InMemoryBookRepository implements BookRepositoryInterface
{
    private array $livres = [
        ['id' => 1, 'titre' => 'Le Petit Prince', 'auteur' => 'Saint-Exupéry', 'quantite' => 5],
        ['id' => 2, 'titre' => '1984', 'auteur' => 'Orwell', 'quantite' => 0],
        ['id' => 3, 'titre' => "L'Alchimiste", 'auteur' => 'Coelho', 'quantite' => 2],
    ];

    public function findAll(): array
    {
        return $this->livres;
    }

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
