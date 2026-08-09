<?php
// =============================================
// EXERCICE ATELIER 16 — interface + repository + controller
// Consignes dans README.md (§5)
// =============================================
interface BookRepositoryInterface
{
    public function findAll(): array;
}

class InMemoryBookRepository implements BookRepositoryInterface
{
    private array $livres = [
        ['id' => 1, 'titre' => 'Le Petit Prince', 'quantite' => 5],
        ['id' => 2, 'titre' => '1984', 'quantite' => 0],
    ];

    public function findAll(): array
    {
        return $this->livres;
    }
}

class BookController
{
    public function __construct(private BookRepositoryInterface $repository) {}

    public function liste(): array
    {
        return $this->repository->findAll();
    }
}
