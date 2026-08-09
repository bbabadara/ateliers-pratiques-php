<?php
declare(strict_types=1);
require_once __DIR__ . '/LimiteEmpruntException.php';
require_once __DIR__ . '/StockException.php';

class Book
{
    public function __construct(private int $quantite) {}

    public function getQuantite(): int
    {
        return $this->quantite;
    }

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
