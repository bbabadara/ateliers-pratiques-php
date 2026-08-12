# M08 — Relations Eloquent (intermédiaire)

**Durée** : 70–90 min  
**Livrable** : relations catégorie ↔ livres ↔ emprunts ↔ utilisateurs

---

## Défi

Modélisez le domaine bibliothèque :

- `Category` **hasMany** `Book`
- `Book` **belongsTo** `Category`
- `User` **hasMany** `Borrow` (emprunts)
- `Book` **hasMany** `Borrow`
- `Borrow` **belongsTo** `User` et `Book`

Créez migration + modèle `Borrow` (`user_id`, `book_id`, `borrowed_at`, `returned_at` nullable).

---

## Notions clés

```php
// Category
public function books() { return $this->hasMany(Book::class); }

// Book
public function category() { return $this->belongsTo(Category::class); }
public function borrows() { return $this->hasMany(Borrow::class); }

// Eager loading (évite le N+1)
$books = Book::with(['category', 'borrows'])->get();
```

---

## Solution guidée

```bash
php artisan make:model Borrow -m
```

Migration :

```php
Schema::create('borrows', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->cascadeOnDelete();
    $table->foreignId('book_id')->constrained()->cascadeOnDelete();
    $table->timestamp('borrowed_at')->useCurrent();
    $table->timestamp('returned_at')->nullable();
    $table->timestamps();
});
```

Affichez sur `/books/{book}` : catégorie + historique d’emprunts.

---

## Checklist

- [ ] `$category->books` retourne une collection
- [ ] Page détail livre sans requête N+1 (`with`)
- [ ] Au moins un emprunt de démo en base

## Challenge

Ajoutez un scope `Borrow::enCours()` où `returned_at` est `null`.
