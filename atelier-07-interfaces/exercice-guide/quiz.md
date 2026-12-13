# Quiz — Atelier 07 : Interfaces

## Questions

**Q1.** Quel mot-clé permet à une classe d'implémenter une interface en PHP ?
- [ ] `extends`
- [ ] `implements`
- [ ] `inherits`
- [ ] `uses`

**Q2.** Une classe peut-elle implémenter plusieurs interfaces en PHP ?
- [ ] Non
- [ ] Oui
- [ ] Uniquement si elles sont dans le même namespace
- [ ] Uniquement si elles sont abstraites

**Q3.** Quel modificateur d'accès ont les méthodes d'une interface par défaut ?
- [ ] `private`
- [ ] `public`
- [ ] `protected`
- [ ] `default`

**Q4.** Une classe peut-elle hériter d'une classe et implémenter une interface en même temps ?
- [ ] Non
- [ ] Oui
- [ ] Uniquement si l'interface est abstraite
- [ ] Uniquement si la classe est finale

**Q5.** Quelle est la différence entre une classe abstraite et une interface en PHP ?
- [ ] Aucune, ce sont la même chose
- [ ] Une classe abstraite peut avoir des attributs et un constructeur, une interface non
- [ ] Une interface peut avoir des attributs, une classe abstraite non
- [ ] Une classe abstraite ne peut pas avoir de méthodes concrètes

---

## Corrigé

| Question | Réponse | Explication |
|----------|---------|-------------|
| Q1 | **b)** `implements` | Le mot-clé `implements` permet d'implémenter une interface |
| Q2 | **b)** Oui | Une classe peut implémenter plusieurs interfaces (séparées par des virgules) |
| Q3 | **b)** `public` | Toutes les méthodes d'une interface sont `public` par défaut |
| Q4 | **b)** Oui | Une classe peut hériter d'une classe ET implémenter des interfaces |
| Q5 | **b)** Une classe abstraite peut avoir des attributs et un constructeur, une interface non | Différence fondamentale entre les deux |

**Score :** 5/5 = Maîtrise des interfaces PHP