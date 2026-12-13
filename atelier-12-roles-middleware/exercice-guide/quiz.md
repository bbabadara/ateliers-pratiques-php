# Quiz — Atelier 12 : Rôles et middleware

## Questions

**Q1.** Quel est le rôle d'un middleware en PHP ?
- [ ] Traiter une requête avant qu'elle n'atteigne le contrôleur
- [ ] Générer du HTML
- [ ] Se connecter à la base de données
- [ ] Afficher des erreurs

**Q2.** Quelle fonction de hachage est recommandée pour les mots de passe en PHP ?
- [ ] `md5()`
- [ ] `sha1()`
- [ ] `password_hash()`
- [ ] `crypt()`

**Q3.** Quel rôle peut généralement gérer les utilisateurs ?
- [ ] Lecteur
- [ ] Administrateur
- [ ] Invitée
- [ ] Anonyme

**Q4.** Quel est l'objectif d'une protection de route ?
- [ ] Empêcher l'accès à certaines pages selon le rôle de l'utilisateur
- [ ] Accélérer le chargement des pages
- [ ] Réduire l'utilisation de mémoire
- [ ] Améliorer le design

**Q5.** Quelle fonction vérifie un mot de passe contre son hachage ?
- [ ] `password_check()`
- [ ] `password_verify()`
- [ ] `password_match()`
- [ ] `verify_password()`

---

## Corrigé

| Question | Réponse | Explication |
|----------|---------|-------------|
| Q1 | **a)** Traiter une requête avant qu'elle n'atteigne le contrôleur | Le middleware intercepte les requêtes HTTP |
| Q2 | **c)** `password_hash()` | Utilise un algorithme fort (bcrypt/argon2) avec sel automatique |
| Q3 | **b)** Administrateur | Seul l'administrateur peut généralement gérer les utilisateurs |
| Q4 | **a)** Empêcher l'accès à certaines pages selon le rôle de l'utilisateur | La protection de route filtre l'accès selon les droits |
| Q5 | **b)** `password_verify()` | Vérifie si un mot de passe correspond à son hachage stocké |

**Score :** 5/5 = Maîtrise des rôles et middleware PHP