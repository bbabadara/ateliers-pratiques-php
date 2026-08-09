<?php
declare(strict_types=1);

class Book
{
    private string $titre;
    private string $auteur;
    private int $quantite;

    public function __construct(string $titre, string $auteur, int $quantite = 1)
    {
        $this->setTitre($titre);
        $this->setAuteur($auteur);
        $this->setQuantite($quantite);
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function getAuteur(): string
    {
        return $this->auteur;
    }

    public function getQuantite(): int
    {
        return $this->quantite;
    }

    public function setTitre(string $titre): void
    {
        if ($titre === '') {
            throw new InvalidArgumentException('Le titre ne peut pas être vide.');
        }
        $this->titre = $titre;
    }

    public function setAuteur(string $auteur): void
    {
        if ($auteur === '') {
            throw new InvalidArgumentException("L'auteur ne peut pas être vide.");
        }
        $this->auteur = $auteur;
    }

    public function setQuantite(int $quantite): void
    {
        if ($quantite < 0) {
            throw new InvalidArgumentException('La quantité ne peut pas être négative.');
        }
        $this->quantite = $quantite;
    }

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
