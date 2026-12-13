# Quiz — Atelier 15 : Injection de dépendances

## Questions

**Q1.** Qu'est-ce que l'injection de dépendances ?
- [ ] Créer des dépendances à l'intérieur d'une classe
- [ ] Fournir les dépendances à une classe depuis l'extérieur (généralement par constructeur)
- [ ] Supprimer toutes les dépendances
- [ ] Utiliser des variables globales

**Q2.** Quel est l'avantage principal de l'injection de dépendances ?
- [ ] Plus de code à écrire
- [ ] Faciliter les tests unitaires et découpler les classes
- [ ] Exécution plus rapide
- [ ] Moins de mémoire utilisée

**Q3.** Quelle est la meilleure façon d'injecter une dépendance en PHP ?
- [ ] Utiliser une variable globale
- [ ] Passer la dépendance par le constructeur
- [ ] Utiliser `require` à l'intérieur de la méthode
- [ ] Utiliser un singleton

**Q4.** Une classe qui dépend d'une autre classe créée en son sein est :
- [ ] Faiblement couplée
- [ ] Fortement couplée
- [ ] Indépendante
- [ ] Abstraite

**Q5.** L'inversion de contrôle (IoC) signifie :
- [ ] Le contrôle est inversé (le framework appelle votre code, pas l'inverse)
- [ ] Le contrôle est entre les mains du développeur uniquement
- [ ] Il n'y a pas de contrôle
- [ ] Le contrôle est partagé équitablement

---

## Corrigé

| Question | Réponse | Explication |
|----------|---------|-------------|
| Q1 | **b)** Fournir les dépendances à une classe depuis l'extérieur (généralement par constructeur) | Définition de l'injection de dépendances |
| Q2 | **b)** Faciliter les tests unitaires et découpler les classes | L'ID permet de remplacer facilement les dépendances par des mocks |
| Q3 | **b)** Passer la dépendance par le constructeur | C'est la méthode recommandée et la plus propre |
| Q4 | **b)** Fortement couplée | Une classe qui crée elle-même ses dépendances est difficilement testable |
| Q5 | **a)** Le contrôle est inversé (le framework appelle votre code, pas l'inverse) | Définition de l'Inversion de Contrôle |

**Score :** 5/5 = Maîtrise de l'injection de dépendances PHP