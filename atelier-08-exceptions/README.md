# Atelier 08 — Exceptions

**Objectif** : gérer proprement les erreurs métier avec `try/catch` et créer des exceptions personnalisées.

---

## 1. Le problème

Sans gestion d'erreur, un emprunt impossible (stock nul, limite dépassée) plante la page :

```
Fatal error: Uncaught Exception: Stock insuffisant
```

L'utilisateur ne voit rien d'explicite et le code s'arrête brutalement. Il faut un mécanisme
pour **signaler** un problème et le **rattraper** là où on peut l'afficher joliment.

## 2. Lancer une exception : `throw`

```php
public function emprunter(): void
{
    if ($this->quantite === 0) {
        throw new RuntimeException('Ce livre est indisponible.');
    }
    $this->quantite--;
}
```

`throw` interrompt l'exécution et propage l'exception vers un éventuel `catch`.

## 3. Rattraper : `try / catch / finally`

```php
try {
    $emprunt = new Borrow($lecteur, $livre);
    $emprunt->enregistrer();
    echo 'Emprunt enregistré.';
} catch (RuntimeException $e) {
    echo 'Erreur : ' . $e->getMessage();   // affiché proprement à l'utilisateur
} finally {
    echo 'Opération terminée.';            // toujours exécuté
}
```

- `try` : code à risque.
- `catch (Type $e)` : récupère les exceptions **de ce type ou d'un sous-type**.
- `finally` : s'exécute dans tous les cas (fermer une connexion, logger…).

## 4. Les exceptions métier personnalisées

On crée des exceptions dédiées pour exprimer clairement la règle violée :

```php
class LimiteEmpruntException extends Exception
{
    public function __construct()
    {
        parent::__construct('Un lecteur ne peut pas emprunter plus de 3 livres.');
    }
}
```

Avantages :
- message pré-rempli et cohérent ;
- on peut capturer **spécifiquement** ce cas : `catch (LimiteEmpruntException $e) { ... }` ;
- le code métier devient lisible (« si ça échoue, c'est parce que… »).

## 5. Exercice guidé

**Objectif** : implémenter les règles d'emprunt avec des exceptions.

1. Créez `exercice/LimiteEmpruntException.php` et `exercice/StockException.php`
   (les deux étendent `Exception`, messages pré-remplis).
2. Créez `exercice/Borrow.php` avec un lecteur (array de livres empruntés) et un livre.
   Méthodes :
   - `verifierLimite()` → lève `LimiteEmpruntException` si déjà 3 livres ;
   - `verifierStock()` → lève `StockException` si quantité = 0 ;
   - `emprunter()` → appelle les vérifications puis décrémente le stock.
3. Dans `index.php`, affichez les résultats des 3 cas (succès, limite, stock) avec des alertes colorées.

### Solution

```php
class Borrow
{
    private array $livresEmpruntes = [];

    public function __construct(private Book $livre) {}

    public function emprunter(Book $livre): void
    {
        $this->verifierLimite();
        $livre->decrementer(1);
        $this->livresEmpruntes[] = $livre;
    }

    private function verifierLimite(): void
    {
        if (count($this->livresEmpruntes) >= 3) {
            throw new LimiteEmpruntException();
        }
    }
}
```

## Ce qu'il faut retenir

- `throw` signale une erreur, `try/catch` la rattrape.
- `finally` s'exécute toujours.
- On capture par **type** : `catch (StockException $e)`.
- Les exceptions métier rendent le code lisible et les messages cohérents.
