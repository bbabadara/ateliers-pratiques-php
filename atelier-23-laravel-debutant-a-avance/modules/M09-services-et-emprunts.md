# M09 — Services métier & emprunts (avancé)

**Durée** : 90–120 min  
**Livrable** : `BorrowService` avec règles métier (comme atelier 14)

---

## Défi

Implémentez emprunt / retour **hors du contrôleur** :

Règles (fil rouge) :

1. Un livre indisponible ne peut pas être emprunté.
2. Un lecteur a une **limite** d’emprunts en cours (ex. 3).
3. Emprunter passe `disponible` à `false` ; retour à `true`.
4. Lever des exceptions métier claires.

---

## Notions clés

```bash
php artisan make:class Services/BorrowService
```

Injection dans le contrôleur (container Laravel) :

```php
public function __construct(private BorrowService $borrows) {}

public function store(Book $book)
{
    $this->borrows->emprunter(auth()->user(), $book);
    return back()->with('success', 'Emprunt enregistré.');
}
```

Transactions :

```php
return DB::transaction(function () use ($user, $book) {
    // vérifs + create Borrow + update Book
});
```

---

## Solution guidée (structure)

```php
class BorrowService
{
    public function emprunter(User $user, Book $book): Borrow
    {
        if (!$book->disponible) {
            throw new \RuntimeException('Livre indisponible.');
        }
        $enCours = $user->borrows()->whereNull('returned_at')->count();
        if ($enCours >= 3) {
            throw new \RuntimeException('Limite d\'emprunts atteinte.');
        }

        return DB::transaction(function () use ($user, $book) {
            $borrow = Borrow::create([
                'user_id' => $user->id,
                'book_id' => $book->id,
                'borrowed_at' => now(),
            ]);
            $book->update(['disponible' => false]);
            return $borrow;
        });
    }

    public function retourner(Borrow $borrow): void
    {
        DB::transaction(function () use ($borrow) {
            $borrow->update(['returned_at' => now()]);
            $borrow->book->update(['disponible' => true]);
        });
    }
}
```

Dans le contrôleur : `try/catch` → flash d’erreur.

---

## Checklist

- [ ] Emprunt refuse livre déjà emprunté
- [ ] Limite de 3 respectée
- [ ] Retour libère le livre
- [ ] Logique absente du contrôleur (contrôleur mince)

## Réflexion

Comparez avec votre `BorrowService` PHP maison : qu’apporte `DB::transaction` ?
