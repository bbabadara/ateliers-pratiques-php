<?php
// =============================================
// EXERCICE ATELIER 07 — StockableInterface
// Consignes dans README.md (§5)
// =============================================
interface StockableInterface
{
    public function getQuantite(): int;
    public function estDisponible(): bool;
    public function decrementer(int $n): void;
    public function incrementer(int $n): void;
}
