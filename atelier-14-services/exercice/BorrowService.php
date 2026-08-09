<?php
// =============================================
// EXERCICE ATELIER 14 — BorrowService à compléter
// Consignes dans README.md (§5)
// =============================================
require_once __DIR__ . '/Exceptions.php';

class BorrowService
{
    private array $emprunts = [];

    public function emprunter(Book $livre, string $lecteurEmail): void
    {
        // TODO : appeler les 3 vérifications puis décrémenter et enregistrer
        $this->verifierLimite($lecteurEmail);
        $this->verifierStock($livre);
        $this->verifierDoublon($livre, $lecteurEmail);

        $livre->decrementer(1);
        $this->emprunts[] = [
            'lecteur' => $lecteurEmail,
            'livre' => $livre->getTitre(),
            'date' => date('Y-m-d'),
        ];
    }

    public function retourner(Book $livre): void
    {
        $livre->incrementer(1);
    }

    public function nombreEmpruntsActifs(string $lecteurEmail): int
    {
        return count(array_filter(
            $this->emprunts,
            fn (array $e) => $e['lecteur'] === $lecteurEmail
        ));
    }

    private function verifierLimite(string $lecteurEmail): void
    {
        if ($this->nombreEmpruntsActifs($lecteurEmail) >= 3) {
            throw new LimiteEmpruntException();
        }
    }

    private function verifierStock(Book $livre): void
    {
        if (!$livre->estDisponible()) {
            throw new StockException();
        }
    }

    private function verifierDoublon(Book $livre, string $lecteurEmail): void
    {
        foreach ($this->emprunts as $emprunt) {
            if ($emprunt['lecteur'] === $lecteurEmail && $emprunt['livre'] === $livre->getTitre()) {
                throw new DoublonEmpruntException($livre->getTitre());
            }
        }
    }
}
