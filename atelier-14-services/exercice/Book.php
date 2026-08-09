<?php
// =============================================
// EXERCICE ATELIER 14 — Book (avec gestion de stock)
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/Exceptions.php';

class Book
{
    public function __construct(
        private string $titre,
        private int $quantite,
    ) {}

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function getQuantite(): int
    {
        return $this->quantite;
    }

    public function estDisponible(): bool
    {
        return $this->quantite > 0;
    }

    // TODO : decrementer() avec vérification de stock
    public function decrementer(int $n = 1): void
    {
        if ($this->quantite - $n < 0) {
            throw new StockException();
        }
        $this->quantite -= $n;
    }

    public function incrementer(int $n = 1): void
    {
        $this->quantite += $n;
    }
}
