# Quiz — Atelier 14 : Services

## Questions

**Q1.** Quel est le rôle d'un Service dans une architecture ?
- [ ] Afficher du HTML
- [ ] Contenir la logique métier et orchestrer les Repositories
- [ ] Se connecter à la base de données
- [ ] Gérer les sessions

**Q2.** Un Service doit-il accéder directement à la base de données ?
- [ ] Oui, toujours
- [ ] Non, il doit passer par un Repository
- [ ] Uniquement pour les lectures
- [ ] Uniquement pour les écritures

**Q3.** Quel est l'avantage de séparer la logique métier dans des Services ?
- [ ] Plus de code à écrire
- [ ] Séparation des responsabilités, code réutilisable et testable
- [ ] Exécution plus rapide
- [ ] Moins de classes

**Q4.** Un Service peut-il appeler plusieurs Repositories ?
- [ ] Non
- [ ] Oui, il peut orchestrer plusieurs Repositories
- [ ] Uniquement un seul Repository
- [ ] Uniquement des Repositories de la même entité

**Q5.** Quelle est la différence entre un Controller et un Service ?
- [ ] Aucun, ce sont la même chose
- [ ] Le Controller gère les requêtes HTTP, le Service contient la logique métier
- [ ] Le Service gère les requêtes HTTP, le Controller contient la logique métier
- [ ] Le Controller est toujours plus grand que le Service

---

## Corrigé

| Question | Réponse | Explication |
|----------|---------|-------------|
| Q1 | **b)** Contenir la logique métier et orchestrer les Repositories | Le Service contient la logique métier |
| Q2 | **b)** Non, il doit passer par un Repository | Le Service ne doit pas accéder directement à la base de données |
| Q3 | **b)** Séparation des responsabilités, code réutilisable et testable | Principal avantage de la séparation |
| Q4 | **b)** Oui, il peut orchestrer plusieurs Repositories | Un Service peut coordonner plusieurs Repositories |
| Q5 | **b)** Le Controller gère les requêtes HTTP, le Service contient la logique métier | Séparation claire des responsabilités |

**Score :** 5/5 = Maîtrise des Services PHP