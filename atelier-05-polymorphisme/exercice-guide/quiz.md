# Quiz — Atelier 05 : Polymorphisme

## Questions

**Q1.** Quelle est la différence entre surcharge et redéfinition en PHP ?
- [ ] Aucune, ce sont des synonymes
- [ ] PHP ne supporte pas la surcharge de méthodes (même nom, même nombre de paramètres)
- [ ] Surcharge = même nom, paramètres différents ; Redéfinition = même nom, mêmes paramètres
- [ ] Seule la surcharge existe en PHP

**Q2.** Quelle annotation ou syntaxe indique qu'une méthode redéfinit une méthode de la parente ?
- [ ] `@Override`
- [ ] Aucune annotation obligatoire en PHP, on redéfinit simplement la méthode
- [ ] `@Parent`
- [ ] `@Inherit`

**Q3.** Quel opérateur teste si un objet est une instance d'une classe ?
- [ ] `==`
- [ ] `instanceof`
- [ ] `is()`
- [ ] `type_of()`

**Q4.** Dans un tableau d'objets de type parent, peut-on stocker des objets de types enfants ?
- [ ] Non
- [ ] Oui, grâce au polymorphisme
- [ ] Uniquement si les classes sont abstraites
- [ ] Uniquement si elles implémentent une interface

**Q5.** Quelle est la visibilité par défaut d'une méthode en PHP si aucun modificateur n'est spécifié ?
- [ ] `private`
- [ ] `public`
- [ ] `protected`
- [ ] `static`

---

## Corrigé

| Question | Réponse | Explication |
|----------|---------|-------------|
| Q1 | **b)** PHP ne supporte pas la surcharge de méthodes (même nom, même nombre de paramètres) | PHP ne permet pas deux méthodes avec le même nom et le même nombre de paramètres |
| Q2 | **b)** Aucune annotation obligatoire en PHP | En PHP, on redéfinit simplement la méthode avec le même nom et signature |
| Q3 | **b)** `instanceof` | Teste si un objet est une instance d'une classe |
| Q4 | **b)** Oui, grâce au polymorphisme | Un tableau de type parent peut contenir des objets de types enfants |
| Q5 | **b)** `public` | La visibilité par défaut en PHP est `public` |

**Score :** 5/5 = Maîtrise du polymorphisme PHP