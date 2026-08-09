<?php
declare(strict_types=1);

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
