# M04 — CRUD Livres (débutant → intermédiaire)

**Durée** : 90–120 min  
**Livrable** : liste / création / édition / suppression des livres

---

## Défi

Implémentez le CRUD complet des livres :

| Méthode | URI | Action |
|---------|-----|--------|
| GET | `/books` | index |
| GET | `/books/create` | create |
| POST | `/books` | store |
| GET | `/books/{book}/edit` | edit |
| PUT/PATCH | `/books/{book}` | update |
| DELETE | `/books/{book}` | destroy |

Utilisez un **resource controller** et le **route model binding**.

---

## Notions clés

```bash
php artisan make:controller BookController --resource
```

```php
Route::resource('books', BookController::class);
```

Dans `store` / `update`, validez minimalement (titre et auteur requis) — la Form Request arrive en M05.

---

## Solution guidée (extraits)

```php
public function index()
{
    $books = Book::with('category')->latest()->paginate(10);
    return view('books.index', compact('books'));
}

public function store(Request $request)
{
    $data = $request->validate([
        'titre' => 'required|string|max:255',
        'auteur' => 'required|string|max:255',
        'isbn' => 'nullable|string|unique:books,isbn',
        'category_id' => 'required|exists:categories,id',
    ]);
    $data['disponible'] = true;
    Book::create($data);
    return redirect()->route('books.index')->with('success', 'Livre ajouté.');
}

public function destroy(Book $book)
{
    $book->delete();
    return redirect()->route('books.index')->with('success', 'Livre supprimé.');
}
```

Relation à ajouter dans `Book` :

```php
public function category()
{
    return $this->belongsTo(Category::class);
}
```

Vues attendues : `books/index`, `books/create`, `books/edit` (formulaires Blade + `@csrf` + `@method('PUT')`).

---

## Checklist

- [ ] Liste paginée avec catégorie
- [ ] Création + édition + suppression
- [ ] Message flash affiché dans le layout (`session('success')`)
- [ ] `@csrf` présent sur tous les formulaires

## Débrief actif

Expliquez à un camarade pourquoi `Book $book` dans `destroy` remplace un `findOrFail($id)` manuel.
