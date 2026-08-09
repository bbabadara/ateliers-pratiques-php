<?php
// =============================================
// EXERCICE ATELIER 15 — BookController avec DI
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/BookRepositoryInterface.php';

class BookController
{
    // TODO : injecter BookRepositoryInterface par constructeur
    public function __construct(
        private BookRepositoryInterface $repository,
    ) {}

    public function liste(): array
    {
        return $this->repository->findAll();
    }
}
