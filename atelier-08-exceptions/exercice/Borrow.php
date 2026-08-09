<?php
// =============================================
// EXERCICE ATELIER 08 — Borrow avec règles métier
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/LimiteEmpruntException.php';
require_once __DIR__ . '/StockException.php';

class Book
{
    public function __construct(private int $quantite) {}

    public function getQuantite(): int
    {
        return $this->quantite;
    }

    // TODO : decrementer() qui lève StockException si stock insuffisant
    public function decrementer(int $n = 1): void
    {
        if ($this->quantite - $n < 0) {
            throw new StockException();
        }
        $this->quantite -= $n;
    }
}

class Borrow
{
    private array $livresEmpruntes = [];

    public function emprunter(Book $livre): void
    {
        // TODO : lève LimiteEmpruntException si 3 livres déjà empruntés
        if (count($this->livresEmpruntes) >= 3) {
            throw new LimiteEmpruntException();
        }
        $livre->decrementer(1);
        $this->livresEmpruntes[] = $livre;
    }

    public function nombreLivresEmpruntes(): int
    {
        return count($this->livresEmpruntes);
    }
}
