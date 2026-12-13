# Quiz — Atelier 03 : Encapsulation

## Questions

**Q1.** Quel modificateur d'accès rend un attribut accessible uniquement dans la classe ?
- [ ] `public`
- [ ] `protected`
- [ ] `private`
- [ ] `default`

**Q2.** Quel est le rôle d'un getter ?
- [ ] Modifier la valeur d'un attribut
- [ ] Lire la valeur d'un attribut privé
- [ ] Supprimer un attribut
- [ ] Créer un nouvel attribut

**Q3.** Quel est le rôle d'un setter ?
- [ ] Lire la valeur d'un attribut
- [ ] Modifier la valeur d'un attribut avec validation
- [ ] Supprimer un attribut
- [ ] Créer un nouvel attribut

**Q4.** Qu'est-ce que l'encapsulation ?
- [ ] Rendre tous les attributs publics
- [ ] Cacher les données internes et contrôler l'accès via des méthodes publiques
- [ ] Créer plusieurs classes dans un même fichier
- [ ] Héritage entre classes

**Q5.** Un objet immuable en PHP :
- [ ] Peut être modifié après sa création
- [ ] Ne peut pas être modifié après sa création
- [ ] Ne peut pas avoir de constructeur
- [ ] Ne peut pas avoir de méthodes

---

## Corrigé

| Question | Réponse | Explication |
|----------|---------|-------------|
| Q1 | **c)** `private` | Rend l'attribut accessible uniquement dans la classe où il est déclaré |
| Q2 | **b)** Lire la valeur d'un attribut privé | Le getter permet d'accéder en lecture à un attribut privé |
| Q3 | **b)** Modifier la valeur d'un attribut avec validation | Le setter permet de modifier un attribut avec contrôle |
| Q4 | **b)** Cacher les données internes et contrôler l'accès via des méthodes publiques | Définition de l'encapsulation |
| Q5 | **b)** Ne peut pas être modifié après sa création | Un objet immuable a un état fixe après construction |

**Score :** 5/5 = Maîtrise de l'encapsulation PHP