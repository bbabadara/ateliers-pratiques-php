# Quiz — Atelier 08 : Exceptions

## Questions

**Q1.** Quel bloc permet de protéger du code susceptible de lever une exception ?
- [ ] `catch`
- [ ] `try`
- [ ] `finally`
- [ ] `throw`

**Q2.** Quel bloc attrape une exception spécifique ?
- [ ] `try`
- [ ] `catch`
- [ ] `finally`
- [ ] `throw`

**Q3.** Quel mot-clé lève une exception manuellement en PHP ?
- [ ] `throws`
- [ ] `throw`
- [ ] `raise`
- [ ] `except`

**Q4.** Quelle est la classe parente de toutes les exceptions en PHP ?
- [ ] `Throwable`
- [ ] `Exception`
- [ ] `Error`
- [ ] `RuntimeException`

**Q5.** Quel bloc est toujours exécuté, qu'une exception ait été levée ou non ?
- [ ] `try`
- [ ] `catch`
- [ ] `finally`
- [ ] `throw`

---

## Corrigé

| Question | Réponse | Explication |
|----------|---------|-------------|
| Q1 | **b)** `try` | Le bloc `try` protège le code susceptible de lever une exception |
| Q2 | **b)** `catch` | Le bloc `catch` attrape une exception spécifique |
| Q3 | **b)** `throw` | Le mot-clé `throw` lève une exception manuellement en PHP |
| Q4 | **b)** `Exception` | Toutes les exceptions en PHP héritent de `Exception` |
| Q5 | **c)** `finally` | Le bloc `finally` est toujours exécuté |

**Score :** 5/5 = Maîtrise des exceptions PHP