# Atelier 23 — Laravel : du débutant à l’avancé (pédagogie active)

**Objectif** : passer de l’architecture « type Laravel » (ateliers 15–22) au **vrai framework Laravel**, en construisant progressivement la **Bibliothèque du Savoir**.

**Méthode** : pédagogie active — vous **faites avant de lire la solution**, vous validez avec des checklists, vous expliquez à voix haute ce que vous avez compris.

---

## Comment travailler (règles d’or)

1. **Lisez le défi** du module (section « À vous de jouer ») **avant** la solution.
2. **Codez 15–25 min** sans regarder la correction.
3. **Vérifiez** avec la checklist du module.
4. **Comparez** ensuite avec la solution proposée.
5. **Notez** en 2 phrases : *ce que je sais faire* / *ce qui reste flou*.

> Prérequis : ateliers 00 → 22 (surtout 13–22 : PDO, services, IoC, router, auth, API).

---

## Prérequis techniques

| Outil | Version conseillée |
|-------|--------------------|
| PHP | 8.2+ |
| Composer | 2.x |
| Node.js + npm | 18+ (pour Vite / assets) |
| MySQL ou SQLite | au choix (SQLite = plus simple en début) |
| Éditeur | VS Code / Cursor |

Installer Laravel (une seule fois, hors de `htdocs` si possible) :

```bash
composer create-project laravel/laravel bibliotheque-laravel
cd bibliotheque-laravel
php artisan serve
```

Ouvrez http://127.0.0.1:8000 — si la page d’accueil Laravel s’affiche, vous êtes prêts.

---

## Carte du parcours

| Niveau | Modules | Compétences |
|--------|---------|-------------|
| **A — Débutant** | M00 → M04 | projet, routes, Blade, migrations, Eloquent, CRUD |
| **B — Intermédiaire** | M05 → M08 | validation, auth, middleware, rôles, relations |
| **C — Avancé** | M09 → M12 | services métier, API Sanctum, policies, events, tests |

Chaque module a son fichier dans `modules/` et un portail dans `exemples/index.php`.

```
atelier-23-laravel-debutant-a-avance/
├── README.md                 ← ce guide
├── exemples/
│   └── index.php             ← portail des 13 modules
├── modules/
│   ├── M00-… → M12-…         ← défis + notions + solutions
└── exercice/
    ├── checklist-globale.md  ← validation de fin de parcours
    └── journal-apprentissage.md
```

---

## Lien avec le fil rouge

Vous recréez en Laravel ce que vous avez déjà bâti en PHP maison :

| Notion PHP maison | Équivalent Laravel |
|-------------------|--------------------|
| `public/index.php` + Router | `routes/web.php` + Kernel HTTP |
| Controllers | `app/Http/Controllers` |
| Views PHP | Blade (`resources/views`) |
| Repository + PDO | Eloquent / Query Builder |
| Services | `app/Services` |
| Container IoC | Container Laravel (facades / DI) |
| Middleware rôles | Middleware + Gates / Policies |
| API JSON + tokens | `routes/api.php` + Sanctum |

---

## Démarrage recommandé

1. Ouvrez le **portail** : `exemples/index.php`
2. Créez le projet Laravel `bibliotheque-laravel` (M00)
3. Enchaînez les modules **dans l’ordre**
4. Tenez à jour `exercice/journal-apprentissage.md`
5. En fin de parcours, cochez `exercice/checklist-globale.md`

---

## Évaluation formative (auto + enseignant)

Pour chaque module, l’étudiant doit pouvoir répondre à :

- **Quoi** : qu’ai-je produit ? (fichier, route, écran)
- **Pourquoi** : quel problème ça résout ?
- **Comment** : quelle commande / classe Laravel ai-je utilisée ?
- **Et si** : que se passe-t-il si je casse X ? (expérience active)

Bonne progression — commencez par **[M00 — Installation](modules/M00-installation-et-artisan.md)**.
