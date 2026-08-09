<?php
// =============================================
// EXERCICE ATELIER 13 — CategoryRepositoryInterface
// Consignes dans README.md (§6)
// =============================================
interface CategoryRepositoryInterface
{
    public function findAll(): array;
    public function create(string $libelle, string $description): bool;
}
