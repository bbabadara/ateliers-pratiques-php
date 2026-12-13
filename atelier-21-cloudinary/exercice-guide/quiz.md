# Quiz — Atelier 21 : Cloudinary

## Questions

**Q1.** Qu'est-ce que Cloudinary ?
- [ ] Un service de stockage et d'optimisation d'images dans le cloud
- [ ] Un framework PHP
- [ ] Une base de données NoSQL
- [ ] Un serveur web

**Q2.** Quelle méthode d'authentification Cloudinary utilise-t-elle pour signer les requêtes ?
- [ ] SHA-1
- [ ] MD5
- [ ] SHA-256
- [ ] Aucun, elle n'utilise pas d'authentification

**Q3.** Quelle bibliothèque PHP est recommandée pour interagir avec Cloudinary ?
- [ ] `cloudinary/cloudinary_php`
- [ ] `guzzlehttp/guzzle`
- [ ] `symfony/http-client`
- [ ] `curl` uniquement

**Q4.** Quel est l'avantage de stocker des images sur Cloudinary plutôt qu'en local ?
- [ ] Plus de stockage local nécessaire, optimisation automatique des images, CDN
- [ ] Plus rapide en local
- [ ] Plus sécurisé
- [ ] Moins de code à écrire

**Q5.** Quelle est la stratégie de fallback recommandée si Cloudinary est indisponible ?
- [ ] Stocker localement en fallback
- [ ] Afficher une erreur
- [ ] Ne pas permettre l'upload
- [ ] Utiliser une autre API cloud

---

## Corrigé

| Question | Réponse | Explication |
|----------|---------|-------------|
| Q1 | **a)** Un service de stockage et d'optimisation d'images dans le cloud | Cloudinary est un service cloud pour la gestion d'images et vidéos |
| Q2 | **a)** SHA-1 | Cloudinary utilise SHA-1 pour signer les requêtes d'upload |
| Q3 | **a)** `cloudinary/cloudinary_php` | Le SDK officiel PHP de Cloudinary |
| Q4 | **a)** Plus de stockage local nécessaire, optimisation automatique des images, CDN | Cloudinary gère le stockage, l'optimisation et la diffusion via CDN |
| Q5 | **a)** Stocker localement en fallback | En cas d'indisponibilité de Cloudinary, on peut stocker localement en attendant |

**Score :** 5/5 = Maîtrise de Cloudinary PHP