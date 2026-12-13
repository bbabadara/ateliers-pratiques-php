# Quiz — Atelier 11 : Sessions et authentification

## Questions

**Q1.** Quelle fonction démarre une session en PHP ?
- [ ] `start_session()`
- [ ] `session_start()`
- [ ] `session_begin()`
- [ ] `open_session()`

**Q2.** Où sont stockées les données de session par défaut ?
- [ ] Dans le navigateur (cookies uniquement)
- [ ] Sur le serveur, avec un identifiant dans un cookie
- [ ] Dans la base de données uniquement
- [ ] Dans un fichier texte côté client

**Q3.** Quelle superglobale contient les données de session ?
- [ ] `$_GET`
- [ ] `$_POST`
- [ ] `$_SESSION`
- [ ] `$_COOKIE`

**Q4.** Quelle fonction détruit une session complète ?
- [ ] `session_close()`
- [ ] `session_end()`
- [ ] `session_destroy()`
- [ ] `session_kill()`

**Q5.** Quel est le rôle du hachage de mot de passe ?
- [ ] Rendre le mot de passe lisible par tous
- [ ] Stocker le mot de passe de manière irréversible et sécurisée
- [ ] Chiffrer le mot de passe de manière réversible
- [ ] Supprimer le mot de passe

---

## Corrigé

| Question | Réponse | Explication |
|----------|---------|-------------|
| Q1 | **b)** `session_start()` | Démarre ou reprend une session PHP |
| Q2 | **b)** Sur le serveur, avec un identifiant dans un cookie | Les données sont côté serveur, l'identifiant est dans un cookie |
| Q3 | **c)** `$_SESSION` | Contient les données de session |
| Q4 | **c)** `session_destroy()` | Détruit toutes les données de session |
| Q5 | **b)** Stocker le mot de passe de manière irréversible et sécurisée | Le hachage ne permet pas de retrouver le mot de passe original |

**Score :** 5/5 = Maîtrise des sessions et authentification PHP