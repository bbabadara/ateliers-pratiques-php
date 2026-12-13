# Quiz — Atelier 18 : Hachage des mots de passe

## Questions

**Q1.** Quelle fonction PHP hache un mot de passe de façon sécurisée ?
- [ ] `md5()`
- [ ] `sha1()`
- [ ] `password_hash()`
- [ ] `crypt()`

**Q2.** Quelle fonction vérifie un mot de passe contre son hachage ?
- [ ] `password_check()`
- [ ] `password_verify()`
- [ ] `password_match()`
- [ ] `verify_password()`

**Q3.** Pourquoi ne doit-on pas utiliser `md5()` ou `sha1()` pour les mots de passe ?
- [ ] Ils sont trop lents
- [ ] Ils sont trop rapides et vulnérables aux attaques par table de hachage arc-en-ciel
- [ ] Ils ne fonctionnent pas en PHP
- [ ] Ils ne retournent pas de chaîne

**Q4.** Quel est le rôle du "sel" (salt) dans le hachage de mot de passe ?
- [ ] Rendre le hachage plus rapide
- [ ] Rendre chaque hachage unique même pour des mots de passe identiques
- [ ] Chiffrer le mot de passe de manière réversible
- [ ] Supprimer le mot de passe

**Q5.** Quelle constante PHP spécifie l'algorithme de hachage par défaut ?
- [ ] `PASSWORD_DEFAULT`
- [ ] `PASSWORD_BCRYPT`
- [ ] `PASSWORD_ARGON2I`
- [ ] `PASSWORD_ARGON2ID`

---

## Corrigé

| Question | Réponse | Explication |
|----------|---------|-------------|
| Q1 | **c)** `password_hash()` | Utilise un algorithme fort (bcrypt/argon2) avec sel automatique |
| Q2 | **b)** `password_verify()` | Vérifie si un mot de passe correspond à son hachage stocké |
| Q3 | **b)** Ils sont trop rapides et vulnérables aux attaques par table de hachage arc-en-ciel | md5 et sha1 sont trop rapides pour être sûrs pour les mots de passe |
| Q4 | **b)** Rendre chaque hachage unique même pour des mots de passe identiques | Le sel ajoute du caractère aléatoire à chaque hachage |
| Q5 | **a)** `PASSWORD_DEFAULT` | Utilise l'algorithme recommandé par PHP (actuellement bcrypt ou argon2) |

**Score :** 5/5 = Maîtrise du hachage des mots de passe PHP