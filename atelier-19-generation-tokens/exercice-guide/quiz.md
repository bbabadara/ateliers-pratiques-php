# Quiz — Atelier 19 : Génération de tokens

## Questions

**Q1.** Quelle fonction PHP génère des octets aléatoires de manière cryptographiquement sécurisée ?
- [ ] `rand()`
- [ ] `mt_rand()`
- [ ] `random_bytes()`
- [ ] `uniqid()`

**Q2.** Quelle fonction crée une empreinte SHA-256 en PHP ?
- [ ] `md5()`
- [ ] `sha1()`
- [ ] `hash('sha256', $data)`
- [ ] `crypt()`

**Q3.** Quel est le rôle d'un token "se souvenir de moi" ?
- [ ] Rester connecté plus longtemps sans devoir se réauthentifier
- [ ] Chiffrer le mot de passe
- [ ] Générer des clés API
- [ ] Hacher les données utilisateur

**Q4.** Quelle est la durée de validité typique d'un token "se souvenir de moi" ?
- [ ] Quelques secondes
- [ ] Plusieurs jours ou semaines
- [ ] Quelques millisecondes
- [ ] Il n'a pas de date d'expiration

**Q5.** Que doit-on faire avec un token lors de la déconnexion ?
- [ ] Le garder pour une utilisation future
- [ ] Le révoquer (le marquer comme invalide)
- [ ] Le dupliquer
- [ ] Le chiffrer avec une clé différente

---

## Corrigé

| Question | Réponse | Explication |
|----------|---------|-------------|
| Q1 | **c)** `random_bytes()` | Génère des octets aléatoires de manière cryptographiquement sécurisée |
| Q2 | **c)** `hash('sha256', $data)` | Crée une empreinte SHA-256 |
| Q3 | **a)** Rester connecté plus longtemps sans devoir se réauthentifier | Le token "se souvenir de moi" permet une authentification persistante |
| Q4 | **b)** Plusieurs jours ou semaines | Un token "se souvenir de moi" a généralement une durée de vie longue |
| Q5 | **b)** Le révoquer (le marquer comme invalide) | Lors de la déconnexion, le token doit être rendu inutilisable |

**Score :** 5/5 = Maîtrise de la génération de tokens PHP