<?php
declare(strict_types=1);

class Book
{
    public function __construct(
        public string $titre,
        public string $auteur,
        public int $quantite = 1,
    ) {}

    public function estDisponible(): bool
    {
        return $this->quantite > 0;
    }

    public function afficherStatut(): string
    {
        return match (true) {
            $this->quantite === 0 => 'Rupture de stock',
            $this->quantite <= 3 => 'Stock faible',
            default => 'En stock',
        };
    }
}
