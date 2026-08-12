# M03 — Migrations & Eloquent (débutant)

**Durée** : 70–90 min  
**Livrable** : tables `categories` et `books` + modèles Eloquent

---

## Défi

1. Créez le modèle `Category` **avec** migration.
2. Créez le modèle `Book` avec migration (titre, auteur, isbn, disponible, category_id).
3. Migrez la base.
4. Créez 1 catégorie et 2 livres via `php artisan tinker`.

---

## Notions clés

- **Migration** = versioning du schéma SQL.
- **Eloquent** = ORM (chaque modèle ≈ une table).
- Convention : modèle `Book` → table `books`.

```bash
php artisan make:model Category -m
php artisan make:model Book -m
php artisan migrate
```

---

## Solution guidée

Migration `categories` :

```php
Schema::create('categories', function (Blueprint $table) {
    $table->id();
    $table->string('nom')->unique();
    $table->timestamps();
});
```

Migration `books` :

```php
Schema::create('books', function (Blueprint $table) {
    $table->id();
    $table->string('titre');
    $table->string('auteur');
    $table->string('isbn')->nullable()->unique();
    $table->boolean('disponible')->default(true);
    $table->foreignId('category_id')->constrained()->cascadeOnDelete();
    $table->timestamps();
});
```

Modèles (mass assignment) :

```php
// Category.php
protected $fillable = ['nom'];

// Book.php
protected $fillable = ['titre', 'auteur', 'isbn', 'disponible', 'category_id'];
```

Tinker :

```bash
php artisan tinker
```

```php
$cat = App\Models\Category::create(['nom' => 'Roman']);
App\Models\Book::create([
    'titre' => '1984',
    'auteur' => 'George Orwell',
    'isbn' => '978-2070368228',
    'disponible' => true,
    'category_id' => $cat->id,
]);
```

---

## Checklist

- [ ] `migrate` sans erreur
- [ ] Deux livres visibles en base (`Book::all()`)
- [ ] Je sais annuler : `php artisan migrate:rollback`

## Piège fréquent

Oublier `$fillable` → `MassAssignmentException`. C’est **voulu** (sécurité).
