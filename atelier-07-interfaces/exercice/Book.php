<?php
// =============================================
// EXERCICE ATELIER 07 — Book implements StockableInterface
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/StockableInterface.php';

class Book implements StockableInterface
{
    private int $quantite;

    public function __construct(int $quantite)
    {
        $this->quantite = $quantite;
    }

    public function getQuantite(): int
    {
        return $this->quantite;
    }

    public function estDisponible(): bool
    {
        return $this->quantite > 0;
    }

    // TODO : decrementer() qui vérifie que le stock ne passe pas sous 0
    public function decrementer(int $n): void
    {
        if ($this->quantite - $n < 0) {
            throw new InvalidArgumentException('Stock insuffisant.');
        }
        $this->quantite -= $n;
    }

    public function incrementer(int $n): void
    {
        $this->quantite += $n;
    }
}
