<?php
// =============================================
// EXERCICE ATELIER 15 — BookRepositoryInterface
// Consignes dans README.md (§5)
// =============================================
interface BookRepositoryInterface
{
    public function findAll(): array;
    public function findById(int $id): ?array;
}
