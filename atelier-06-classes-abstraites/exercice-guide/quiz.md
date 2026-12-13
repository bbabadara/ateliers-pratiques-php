# Quiz — Atelier 06 : Classes abstraites

## Questions

**Q1.** Quel mot-clé déclare une classe abstraite en PHP ?
- [ ] `virtual`
- [ ] `abstract`
- [ ] `base`
- [ ] `template`

**Q2.** Peut-on instancier une classe abstraite en PHP ?
- [ ] Oui
- [ ] Non
- [ ] Uniquement si elle n'a pas de méthodes abstraites
- [ ] Uniquement avec `new`

**Q3.** Une classe concrète qui hérite d'une classe abstraite doit :
- [ ] Rien implémenter
- [ ] Implémenter toutes les méthodes abstraites de la parente
- [ ] Supprimer toutes les méthodes de la parente
- [ ] Rendre tous les attributs publics

**Q4.** Une méthode abstraite :
- [ ] A un corps (accolades)
- [ ] N'a pas de corps, se termine par `;`
- [ ] Est toujours `private`
- [ ] Est toujours `final`

**Q5.** Une classe peut-elle être abstraite sans avoir de méthodes abstraites ?
- [ ] Oui, si elle est déclarée `abstract`
- [ ] Non, elle doit avoir au moins une méthode abstraite
- [ ] Uniquement si elle hérite d'une autre classe abstraite
- [ ] Uniquement si elle implémente une interface

---

## Corrigé

| Question | Réponse | Explication |
|----------|---------|-------------|
| Q1 | **b)** `abstract` | Le mot-clé `abstract` déclare une classe abstraite en PHP |
| Q2 | **b)** Non | Une classe abstraite ne peut pas être instanciée directement |
| Q3 | **b)** Implémenter toutes les méthodes abstraites de la parente | Obligatoire pour qu'une classe soit concrète |
| Q4 | **b)** N'a pas de corps, se termine par `;` | Une méthode abstraite n'a que la signature |
| Q5 | **a)** Oui, si elle est déclarée `abstract` | Une classe peut être déclarée abstraite même sans méthodes abstraites |

**Score :** 5/5 = Maîtrise des classes abstraites PHP