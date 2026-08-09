<?php
declare(strict_types=1);
require_once __DIR__ . '/BookRepositoryInterface.php';

class BookRepository implements BookRepositoryInterface
{
    public function __construct(private PDO $pdo) {}

    public function findAll(): array
    {
        $stmt = $this->pdo->query('SELECT b.*, c.libelle AS categorie FROM books b LEFT JOIN categories c ON c.id = b.categorie_id ORDER BY b.titre');
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM books WHERE id = ?');
        $stmt->execute([$id]);
        $livre = $stmt->fetch();
        return $livre === false ? null : $livre;
    }

    public function findByTitre(string $terme): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM books WHERE titre LIKE ? ORDER BY titre');
        $stmt->execute(['%' . $terme . '%']);
        return $stmt->fetchAll();
    }

    public function create(array $donnees): bool
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO books (isbn, titre, auteur, description, quantite, categorie_id) VALUES (?, ?, ?, ?, ?, ?)'
        );
        return $stmt->execute([
            $donnees['isbn'],
            $donnees['titre'],
            $donnees['auteur'],
            $donnees['description'] ?? '',
            $donnees['quantite'],
            $donnees['categorie_id'] ?? null,
        ]);
    }
}
