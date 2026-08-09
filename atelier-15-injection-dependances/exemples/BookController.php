<?php
declare(strict_types=1);
require_once __DIR__ . '/BookRepositoryInterface.php';

class BookController
{
    // Dépendance INJECTÉE par le constructeur : le contrôleur ne sait pas
    // comment les livres sont stockés, il ne connaît que l'interface.
    public function __construct(
        private BookRepositoryInterface $repository,
    ) {}

    public function liste(): array
    {
        return $this->repository->findAll();
    }

    public function detail(int $id): ?array
    {
        return $this->repository->findById($id);
    }
}
