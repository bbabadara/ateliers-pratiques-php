# Checklist globale — Atelier 23 Laravel

Cochez en fin de parcours. Objectif : **validation formative**, pas un piège.

## A — Débutant

- [ ] Projet Laravel créé et servi (`artisan serve`)
- [ ] Routes nommées + contrôleurs
- [ ] Layout Blade partagé
- [ ] Migrations `categories` / `books`
- [ ] CRUD livres fonctionnel

## B — Intermédiaire

- [ ] Form Requests
- [ ] Authentification (Breeze ou équivalent)
- [ ] Rôles + middleware
- [ ] Relations Eloquent + emprunts en base

## C — Avancé

- [ ] `BorrowService` avec règles métier + transaction
- [ ] API Sanctum (login / books / logout)
- [ ] Policy et/ou Event sur emprunt
- [ ] Seeders + tests Feature verts
- [ ] README de démarrage du projet

## Preuves à montrer à l’enseignant

1. Capture ou démo live : CRUD + rôle lecteur bloqué
2. `php artisan test` (sortie)
3. `curl` API avec Bearer token
4. Journal d’apprentissage (2 phrases / module)

## Note indicative (grille simple)

| Niveau | Critère |
|--------|---------|
| Suffisant | A + auth + rôles |
| Bien | + services emprunts + relations |
| Très bien | + API + tests |
| Excellent | + policies/events + doc claire + bonus fetch JS |
