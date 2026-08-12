# M12 — Tests, seeders & qualité (avancé)

**Durée** : 90–120 min  
**Livrable** : tests Feature + seeder complet + checklist de livraison

---

## Défi

1. Seeder : catégories, livres, 3 utilisateurs (1 par rôle).
2. Tests Feature :
   - un lecteur ne peut pas créer un livre (403) ;
   - un bibliothécaire peut créer un livre (302/201) ;
   - emprunter un livre indisponible échoue.
3. Lancez `php artisan test` au vert.
4. Documentez en 10 lignes comment démarrer le projet (README du projet Laravel).

---

## Notions clés

```bash
php artisan make:seeder BibliothequeSeeder
php artisan db:seed --class=BibliothequeSeeder

php artisan make:test BookAuthorizationTest
php artisan make:test BorrowServiceTest --unit
php artisan test
```

Exemple Feature :

```php
public function test_lecteur_ne_peut_pas_creer_un_livre(): void
{
    $lecteur = User::factory()->create(['role' => 'lecteur']);

    $response = $this->actingAs($lecteur)->post(route('books.store'), [
        'titre' => 'Test',
        'auteur' => 'Auteur',
        'category_id' => Category::factory()->create()->id,
    ]);

    $response->assertForbidden();
}
```

Factories :

```bash
php artisan make:factory BookFactory --model=Book
```

---

## Solution guidée (qualité)

Avant de « livrer » :

```bash
php artisan test
php artisan route:list
php artisan migrate:fresh --seed
```

Vérifiez `.env.example` (pas de secrets), `.gitignore`, et que `APP_DEBUG=false` en prod.

---

## Checklist

- [ ] `migrate:fresh --seed` recrée un jeu de démo
- [ ] Au moins 3 tests verts
- [ ] README projet : install / migrate / serve / comptes démo
- [ ] Journal d’apprentissage rempli

## Capstone (synthèse active)

En binôme, présentez en 5 minutes :

1. Architecture des dossiers Laravel utilisés
2. Une règle métier (emprunt) et où elle vit
3. Différence web vs API
4. Ce que vous feriez en plus (upload couverture, Cloudinary, stats…)
