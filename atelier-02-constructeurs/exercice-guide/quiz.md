# Quiz — Atelier 02 : Constructeurs

## Questions

**Q1.** Quel est le nom de la méthode constructeur en PHP ?
- [ ] `construct()`
- [ ] `__construct()`
- [ ] `constructor()`
- [ ] `init()`

**Q2.** Quel est le rôle d'un constructeur ?
- [ ] Détruire un objet
- [ ] Initialiser un objet lors de sa création
- [ ] Copier un objet
- [ ] Comparer deux objets

**Q3.** Peut-on avoir plusieurs constructeurs dans une même classe en PHP ?
- [ ] Oui
- [ ] Non, un seul constructeur par classe
- [ ] Uniquement si la classe est abstraite
- [ ] Uniquement si elle hérite d'une autre

**Q4.** Qu'est-ce que la promotion de propriétés en PHP 8+ ?
- [ ] Déclarer les propriétés directement dans les paramètres du constructeur
- [ ] Promouvoir une classe vers une interface
- [ ] Augmenter la visibilité des propriétés
- [ ] Créer des propriétés statiques

**Q5.** Un constructeur peut-il avoir des paramètres ?
- [ ] Non
- [ ] Oui
- [ ] Uniquement s'il est statique
- [ ] Uniquement s'il est privé

---

## Corrigé

| Question | Réponse | Explication |
|----------|---------|-------------|
| Q1 | **b)** `__construct()` | La méthode `__construct()` est le constructeur en PHP |
| Q2 | **b)** Initialiser un objet lors de sa création | Le constructeur est appelé automatiquement avec `new` |
| Q3 | **b)** Non, un seul constructeur par classe | PHP ne permet pas la surcharge de constructeurs |
| Q4 | **a)** Déclarer les propriétés directement dans les paramètres du constructeur | La promotion de propriétés permet de déclarer et initialiser en une ligne |
| Q5 | **b)** Oui | Un constructeur peut avoir des paramètres pour initialiser l'objet |

**Score :** 5/5 = Maîtrise des constructeurs PHP