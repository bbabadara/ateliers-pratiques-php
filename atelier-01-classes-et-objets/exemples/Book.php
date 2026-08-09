<?php
declare(strict_types=1);

class Book
{
    public string $titre;
    public string $auteur;
    public int $quantite;

    public function estDisponible(): bool
    {
        return $this->quantite > 0;
    }

    public function afficherStatut(): string
    {
        if ($this->quantite === 0) {
            return 'Rupture de stock';
        }
        return $this->quantite <= 3 ? 'Stock faible' : 'En stock';
    }
}
