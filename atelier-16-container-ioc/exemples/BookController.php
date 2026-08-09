<?php
declare(strict_types=1);
require_once __DIR__ . '/BookRepositoryInterface.php';

class BookController
{
    public function __construct(
        private BookRepositoryInterface $repository,
    ) {}

    public function liste(): array
    {
        return $this->repository->findAll();
    }
}
