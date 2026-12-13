# Quiz — Atelier 10 : Autoloading

## Questions

**Q1.** Quelle fonction permet d'enregistrer un chargeur automatique de classes en PHP ?
- [ ] `load_class()`
- [ ] `spl_autoload_register()`
- [ ] `autoload()`
- [ ] `include_class()`

**Q2.** Que signifie PSR-4 ?
- [ ] PHP Standard Recommendation 4 (autoloading)
- [ ] PHP Security Rule 4
- [ ] PHP Syntax Rule 4
- [ ] PHP Style Rule 4

**Q3.** Quelle est la correspondance entre un namespace et un dossier dans PSR-4 ?
- [ ] Aucun lien
- [ ] Chaque niveau de namespace correspond à un sous-dossier
- [ ] Uniquement le premier niveau correspond à un dossier
- [ ] Uniquement le dernier niveau correspond à un fichier

**Q4.** Peut-on enregistrer plusieurs autoloaders avec `spl_autoload_register()` ?
- [ ] Non
- [ ] Oui, ils sont appelés dans l'ordre d'enregistrement
- [ ] Uniquement s'ils sont dans le même namespace
- [ ] Uniquement s'ils héritent d'une classe abstraite

**Q5.** Quel est l'avantage de l'autoloading par rapport aux `require` manuels ?
- [ ] Exécution plus rapide
- [ ] Les classes sont chargées uniquement quand elles sont nécessaires
- [ ] Moins de mémoire utilisée
- [ ] Meilleur design visuel

---

## Corrigé

| Question | Réponse | Explication |
|----------|---------|-------------|
| Q1 | **b)** `spl_autoload_register()` | Enregistre un chargeur automatique de classes |
| Q2 | **a)** PHP Standard Recommendation 4 (autoloading) | PSR-4 définit la standard d'autoloading |
| Q3 | **b)** Chaque niveau de namespace correspond à un sous-dossier | La structure des dossiers reflète l'arborescence des namespaces |
| Q4 | **b)** Oui, ils sont appelés dans l'ordre d'enregistrement | Plusieurs autoloaders peuvent être enregistrés |
| Q5 | **b)** Les classes sont chargées uniquement quand elles sont nécessaires | L'autoloading charge à la demande, pas tout au démarrage |

**Score :** 5/5 = Maîtrise de l'autoloading PHP