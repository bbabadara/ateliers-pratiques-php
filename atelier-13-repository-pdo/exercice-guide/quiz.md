# Quiz — Atelier 13 : Repository + PDO

## Questions

**Q1.** Que signifie l'acronyme PDO ?
- [ ] PHP Data Objects
- [ ] PHP Database Operation
- [ ] PHP Database Object
- [ ] PHP Data Orientation

**Q2.** Quelle méthode exécute une requête SELECT et retourne toutes les lignes ?
- [ ] `query()`
- [ ] `fetchAll()`
- [ ] `execute()`
- [ ] `prepare()`

**Q3.** Quel est l'avantage principal des requêtes préparées ?
- [ ] Elles s'exécutent plus vite
- [ ] Elles protègent contre les injections SQL
- [ ] Elles retournent plus de données
- [ ] Elles n'ont pas besoin de connexion

**Q4.** Quelle méthode retourne l'ID de la dernière ligne insérée ?
- [ ] `lastInsertId()`
- [ ] `lastId()`
- [ ] `getLastId()`
- [ ] `insertId()`

**Q5.** Quel est le rôle d'un Repository ?
- [ ] Afficher du HTML
- [ ] Accéder aux données et les retourner sous forme d'objets
- [ ] Générer des formulaires
- [ ] Gérer les sessions

---

## Corrigé

| Question | Réponse | Explication |
|----------|---------|-------------|
| Q1 | **a)** PHP Data Objects | PDO est l'interface d'accès aux bases de données en PHP |
| Q2 | **b)** `fetchAll()` | Retourne toutes les lignes d'un résultat |
| Q3 | **b)** Elles protègent contre les injections SQL | Les paramètres sont envoyés séparément de la structure SQL |
| Q4 | **a)** `lastInsertId()` | Retourne l'ID de la dernière ligne insérée |
| Q5 | **b)** Accéder aux données et les retourner sous forme d'objets | Le Repository abstrait l'accès aux données |

**Score :** 5/5 = Maîtrise de Repository et PDO