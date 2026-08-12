# M00 — Installation & Artisan (débutant)

**Durée** : 45–60 min  
**Livrable** : projet Laravel qui démarre + première commande Artisan

---

## Défi (à vous de jouer)

Sans lire la suite :

1. Créez un projet nommé `bibliotheque-laravel`.
2. Lancez le serveur de développement.
3. Affichez la liste des commandes Artisan.
4. Créez un contrôleur vide `HomeController`.

Notez ce que vous avez tapé dans le terminal.

---

## Notions clés

- **Composer** installe Laravel et ses dépendances.
- **Artisan** = CLI du framework (`php artisan …`).
- Structure importante :
  - `app/` → code métier
  - `routes/` → URLs
  - `resources/views/` → Blade
  - `database/migrations/` → schéma SQL
  - `public/` → seul dossier public

---

## Solution guidée

```bash
composer create-project laravel/laravel bibliotheque-laravel
cd bibliotheque-laravel
cp .env.example .env   # Windows : copy .env.example .env
php artisan key:generate
php artisan serve
```

Dans un autre terminal :

```bash
php artisan list
php artisan make:controller HomeController
```

Fichier créé : `app/Http/Controllers/HomeController.php`.

### SQLite rapide (optionnel)

Dans `.env` :

```env
DB_CONNECTION=sqlite
# commentez DB_HOST, DB_DATABASE, etc. si besoin
```

```bash
# créez database/database.sqlite (fichier vide)
php artisan migrate
```

---

## Checklist

- [ ] `php artisan serve` affiche la page d’accueil Laravel
- [ ] `HomeController` existe
- [ ] Je sais expliquer le rôle de `public/` vs `app/`

## Réflexion (2 min)

En quoi `artisan make:controller` ressemble-t-il à ce que vous faisiez à la main en atelier 17 ?
