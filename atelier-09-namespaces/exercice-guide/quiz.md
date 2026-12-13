# Quiz — Atelier 09 : Namespaces

## Questions

**Q1.** Quel mot-clé déclare un namespace en PHP ?
- [ ] `package`
- [ ] `namespace`
- [ ] `module`
- [ ] `import`

**Q2.** Quel mot-clé importe une classe depuis un autre namespace ?
- [ ] `include`
- [ ] `use`
- [ ] `require`
- [ ] `import`

**Q3.** Quel est le séparateur de namespace en PHP ?
- [ ] `.`
- [ ] `\`
- [ ] `::`
- [ ] `->`

**Q4.** Peut-on avoir plusieurs namespaces dans un même fichier ?
- [ ] Non
- [ ] Oui, séparés par des déclarations `namespace`
- [ ] Uniquement si elles sont dans des fichiers différents
- [ ] Uniquement si elles héritent d'une classe abstraite

**Q5.** Quel est l'avantage principal des namespaces ?
- [ ] Accélérer l'exécution du code
- [ ] Éviter les conflits de noms entre classes
- [ ] Réduire l'utilisation de mémoire
- [ ] Améliorer le design visuel

---

## Corrigé

| Question | Réponse | Explication |
|----------|---------|-------------|
| Q1 | **b)** `namespace` | Le mot-clé `namespace` déclare un namespace en PHP |
| Q2 | **b)** `use` | Le mot-clé `use` importe une classe depuis un autre namespace |
| Q3 | **b)** `\` | Le séparateur de namespace en PHP est l'anti-slash `\` |
| Q4 | **b)** Oui, séparés par des déclarations `namespace` | PHP permet plusieurs namespaces dans un même fichier |
| Q5 | **b)** Éviter les conflits de noms entre classes | Les namespaces permettent d'isoler les noms de classes |

**Score :** 5/5 = Maîtrise des namespaces PHP