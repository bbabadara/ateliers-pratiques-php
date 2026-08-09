# Atelier 03 — Encapsulation

**Objectif** : protéger les données d'un objet en contrôlant leur accès.

---

## 1. Le problème : propriétés publiques

Avec `public`, n'importe qui peut écrire n'importe quoi :

```php
$livre->quantite = -5;      // impossible en réalité !
$user->email = 'pas-un-email'; // invalide !
```

L'objet se retrouve dans un **état incohérent**. Qui doit garantir qu'une quantité
n'est pas négative ? **L'objet lui-même.**

## 2. La visibilité (public, private, protected)

| Mot-clé | Accessible depuis |
|---------|-------------------|
| `public` | Partout (classe + extérieur) |
| `private` | Uniquement **dans** la classe |
| `protected` | Dans la classe **et** les classes héritées (voir atelier 04) |

## 3. Encapsuler : propriétés privées + getters/setters

On rend les propriétés `private`, puis on expose des **méthodes de contrôle** :

```php
class Book
{
    private string $titre;
    private int $quantite;

    public function __construct(string $titre, int $quantite)
    {
        $this->setTitre($titre);
        $this->setQuantite($quantite);
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function getQuantite(): int
    {
        return $this->quantite;
    }

    // Un "setter" peut VALIDER la valeur avant de l'accepter.
    public function setQuantite(int $quantite): void
    {
        if ($quantite < 0) {
            throw new InvalidArgumentException('La quantité ne peut pas être négative.');
        }
        $this->quantite = $quantite;
    }
}
```

- `getTitre()` : lecture contrôlée.
- `setQuantite()` : écriture **validée** → un objet ne peut jamais être incohérent.
- Un setter peut être utilisé par le constructeur : les règles s'appliquent partout.

## 4. Pourquoi encapsuler ?

1. **Intégrité des données** : impossible de mettre une quantité négative.
2. **Flexibilité** : on peut changer l'implémentation interne sans casser le code externe.
3. **Maintenance** : la règle de validation est centralisée en un seul endroit.
4. C'est le premier pas vers les **bonnes pratiques des frameworks** (Laravel utilise massivement des accessors/mutators).

## 5. Exercice guidé

**Objectif** : encapsuler la classe `User`.

1. Rendez `nom`, `prenom`, `email` et `role` `private`.
2. Créez les getters/setters.
3. Le setter `email` doit valider avec `filter_var($email, FILTER_VALIDATE_EMAIL)` et lever une exception sinon.
4. Dans `index.php`, créez 2 users et affichez-les ; testez un email invalide dans un `try/catch` et affichez l'erreur dans une alerte rouge.

### Solution (extraits)

```php
public function setEmail(string $email): void
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException("Email invalide : $email");
    }
    $this->email = $email;
}

// Usage dans index.php
try {
    $user = new User('Durand', 'Claire', 'pas-un-email');
} catch (InvalidArgumentException $e) {
    echo $e->getMessage(); // Email invalide : pas-un-email
}
```

## Ce qu'il faut retenir

- `private` rend la propriété inaccessible depuis l'extérieur.
- Les **getters/setters** contrôlent lecture et écriture.
- Le setter est l'endroit idéal pour **valider** une donnée.
- Un objet encapsulé ne peut jamais être dans un état incohérent.
