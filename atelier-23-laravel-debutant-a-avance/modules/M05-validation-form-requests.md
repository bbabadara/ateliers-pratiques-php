# M05 — Validation & Form Requests (intermédiaire)

**Durée** : 60 min  
**Livrable** : `StoreBookRequest` / `UpdateBookRequest` hors du contrôleur

---

## Défi

1. Extrayez la validation de `store` et `update` vers des Form Requests.
2. Affichez les erreurs dans Blade avec `$errors`.
3. Conservez les anciennes valeurs avec `old('titre')`.

---

## Notions clés

```bash
php artisan make:request StoreBookRequest
php artisan make:request UpdateBookRequest
```

Le contrôleur devient plus mince :

```php
public function store(StoreBookRequest $request)
{
    Book::create($request->validated());
    return redirect()->route('books.index')->with('success', 'Livre ajouté.');
}
```

---

## Solution guidée

`StoreBookRequest` :

```php
public function authorize(): bool
{
    return true; // affiné en M07 / M10
}

public function rules(): array
{
    return [
        'titre' => ['required', 'string', 'max:255'],
        'auteur' => ['required', 'string', 'max:255'],
        'isbn' => ['nullable', 'string', 'unique:books,isbn'],
        'category_id' => ['required', 'exists:categories,id'],
    ];
}
```

Pour `UpdateBookRequest`, ignorez l’ISBN du livre courant :

```php
'isbn' => ['nullable', 'string', Rule::unique('books', 'isbn')->ignore($this->book)],
```

Dans la vue :

```blade
@error('titre')
    <p class="text-red-600 text-sm">{{ $message }}</p>
@enderror

<input name="titre" value="{{ old('titre', $book->titre ?? '') }}">
```

---

## Checklist

- [ ] Plus de `validate()` dans le contrôleur
- [ ] Erreurs visibles sous les champs
- [ ] Après erreur, les champs sont re-remplis

## Question active

Pourquoi séparer les règles dans une classe plutôt que dans le contrôleur ?
