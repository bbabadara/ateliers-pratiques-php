<?php
declare(strict_types=1);

interface BookRepositoryInterface
{
    public function findAll(): array;
    public function findById(int $id): ?array;
    public function findByTitre(string $terme): array;
}
