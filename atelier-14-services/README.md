# Atelier 14 — Services

**Objectif** : isoler la logique métier dans des classes dédiées (« Services »), indépendantes du Web et des bases.

---

## 1. Le problème

Les règles de la bibliothèque sont nombreuses :
- un lecteur ne peut pas emprunter plus de 3 livres ;
- on ne peut pas emprunter un livre indisponible ;
- on ne peut pas emprunter le même livre deux fois simultanément ;
- l'emprunt décrémente le stock, le retour l'incrémente.

Si ces règles sont éparpillées dans les pages (vues) et les contrôleurs, elles seront
dupliquées, incohérentes et impossibles à tester.

## 2. La couche Service

Un **Service** regroupe la **logique métier** d'un domaine, indépendamment du transport
(HTTP, CLI) et du stockage (MySQL, mémoire).

```
Contrôleur (HTTP) ──> Service (règles métier) ──> Repository (données)
```

Exemple : `BorrowService` est le seul endroit qui sait **emprunter et retourner** correctement.

## 3. Un service qui vérifie les règles

```php
class BorrowService
{
    private array $emprunts = []; // stockage simulé (remplacé par un repo plus tard)

    public function emprunter(Book $livre, string $lecteurEmail): void
    {
        $this->verifierLimite($lecteurEmail);          // max 3
        $this->verifierStock($livre);                  // disponible
        $this->verifierDoublon($livre, $lecteurEmail); // pas 2x le même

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
    // … + les vérifications privées
}
```

Les règles sont **lisibles** dans des méthodes dédiées (`verifierLimite`, `verifierStock`, `verifierDoublon`),
chacune pouvant lever une exception métier (atelier 08).

## 4. Pourquoi séparer Service / Repository ?

| | Service | Repository |
|---|---|---|
| Rôle | **Règles métier** | **Accès aux données** |
| Question | *« Est-ce qu'on a le droit ? »* | *« Où sont les données ? »* |
| Dépend de | rien d'autre que le métier | PDO / MySQL |

Cela permet de tester les règles sans base de données, et de changer la base sans toucher aux règles.

## 5. Exercice guidé

**Objectif** : implémenter `BorrowService` complet.

1. Reproduisez `Book.php` (avec `decrementer`/`incrementer`) dans `exercice/`.
2. Créez `BorrowService` avec les 4 règles de la section 3 :
   - `verifierLimite()` (max 3, exception `LimiteEmpruntException`) ;
   - `verifierStock()` (exception `StockException`) ;
   - `verifierDoublon()` (exception `DoublonEmpruntException`) ;
   - `emprunter()` et `retourner()` qui mettent à jour le stock.
3. Dans `index.php`, testez : emprunt réussi → doublon refusé → 4e emprunt refusé → retour qui incrémente le stock.

### Solution

Voir `exemples/BorrowService.php` (fichier commenté). La méthode clé :

```php
public function emprunter(Book $livre, string $lecteurEmail): void
{
    $this->verifierLimite($lecteurEmail);
    $this->verifierStock($livre);
    $this->verifierDoublon($livre, $lecteurEmail);

    $livre->decrementer(1);
    $this->emprunts[] = ['lecteur' => $lecteurEmail, 'livre' => $livre->getTitre(), 'date' => date('Y-m-d')];
}
```

## Ce qu'il faut retenir

- La **logique métier** vit dans les Services, pas dans les pages.
- Une règle = une méthode = un message d'erreur cohérent.
- Les Services ne dépendent ni du HTTP, ni de la base : testables et réutilisables.
- C'est la couche qui « orchestre » dans Laravel (et que les Controllers appellent).
