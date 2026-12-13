# Cours PHP POO — De la procédural vers Laravel

Progression pédagogique en **24 ateliers pratiques** pour apprendre la programmation orientée objet en PHP, aboutir à une architecture inspirée de Laravel, puis passer au **vrai framework Laravel** (atelier 23, pédagogie active), appliquée au thème de la **bibliothèque numérique** (`tp.txt`).

## Prérequis

- **XAMPP / WAMP / Laragon** (Apache + PHP 8+ + MySQL)
- Un navigateur
- La zone du serveur : placez ce dossier dans `htdocs` (XAMPP) → accessible via `http://localhost/cours-php/`

## Comment utiliser ce cours

1. Ouvrez le **portail** : `http://localhost/cours-php/index.php`
2. Suivez les ateliers **dans l'ordre** (00 → 23)
3. Chaque atelier contient :
   - **`README.md`** : le rappel du concept, les explications et l'exercice guidé
   - **`exemples/`** : le code fonctionnel à exécuter dans le navigateur
   - **`exercice/`** : le squelette à compléter (solutions dans le README)
4. Le **projet final** `bibliotheque/` regroupe toutes les notions, puis l'**API REST** `api/` les expose en JSON.

## Sommaire des ateliers

| # | Atelier | Notion clé |
|---|---------|-----------|
| 00 | Mise en route | XAMPP, structure, rappels procéduraux |
| 01 | Classes et objets | `class`, `new`, `->`, `$this` |
| 02 | Constructeurs | `__construct`, promotion de propriétés |
| 03 | Encapsulation | visibilité, getters/setters, validation |
| 04 | Héritage | `extends`, `protected`, réutilisation |
| 05 | Polymorphisme | redéfinition, `parent::`, comportement variable |
| 06 | Classes abstraites | `abstract`, méthode abstraite |
| 07 | Interfaces | contrat, `implements` |
| 08 | Exceptions | `try/catch/finally`, exceptions métier |
| 09 | Namespaces | `namespace`, `use` |
| 10 | Autoloading | `spl_autoload_register`, PSR-4 |
| 11 | Sessions & Authentification | `$_SESSION`, hachage des mots de passe |
| 12 | Rôles & Middleware | protection des pages selon le rôle |
| 13 | Repository + PDO | accès propre à MySQL |
| 14 | Services | logique métier découplée |
| 15 | Injection de dépendances | dépendances injectées par constructeur |
| 16 | Container IoC | résolution automatique des dépendances |
| 17 | Architecture type Laravel | Router, Controllers, front-controller |
| 18 | Hachage des mots de passe | `password_hash`, `password_verify`, coût, argon2id |
| 19 | Génération de tokens | `random_bytes`, empreinte SHA-256, cookie sécurisé, « se souvenir de moi » |
| 20 | Upload de fichiers | `$_FILES`, validation `finfo`, `move_uploaded_file` |
| 21 | Cloudinary | stockage distant, signature SHA-1, envoi cURL, fallback local |
| 22 | Routes web et API | pages HTML PHP + endpoints JSON + `fetch` JavaScript |
| 23 | Laravel débutant → avancé | pédagogie active : Artisan, Blade, Eloquent, auth, rôles, services, Sanctum, tests |

## Projet final

Le dossier `bibliotheque/` contient l'application complète de gestion de bibliothèque :
authentification, rôles, middleware, CRUD, emprunts avec règles métier, statistiques,
hachage des mots de passe, « se souvenir de moi » (tokens), upload de couvertures
(en local ou sur Cloudinary).

## API REST

Le dossier `api/` expose la **même application en JSON** (mode headless), avec la même
architecture en couches. Authentification par **token Bearer** (généré avec `random_bytes`,
stocké en empreinte **SHA-256**, expiration 24 h, révoqué à la déconnexion) :
lecture publique des livres et catégories, CRUD livres (Admin), emprunts protégés par rôles.
Réponses uniformes `{"data": …}` / `{"error": …, "code": …}` (voir `api/README.md`).

```bash
cd bibliotheque && php database/seed.php     # base + tables + données de démo
cd api && php database/seed.php              # table api_tokens
cd api && php -S localhost:8001 -t public public/index.php
curl http://localhost:8001/api/books
```

## Atelier 23 — Laravel (pédagogie active)

Après l’architecture « maison », l’atelier `atelier-23-laravel-debutant-a-avance/` propose un parcours **débutant → avancé** (13 modules M00–M12) sur le même fil rouge :

- défis avant solutions, checklists, journal d’apprentissage ;
- CRUD Eloquent, auth, rôles, services d’emprunt, API Sanctum, tests ;
- portail : `atelier-23-laravel-debutant-a-avance/exemples/index.php` ;
- fiche enseignant : `FICHE-ENSEIGNANT.md`.

---

## 🔗 Parcours et liens vers les autres cours

Ce cours fait partie d'un ensemble de 6 supports pédagogiques disponibles dans le dossier parent `cours-php/`.

| Cours | Dossier | Thème principal | Niveau |
|-------|---------|-----------------|--------|
| **PHP Fondamentaux** | `cours-php-fondamentaux/` | Syntaxe, console CLI, procédural, sessions, PDO, fichiers, sécurité, Single Page Application, MVC maison | Débutant → Intermédiaire |
| **Java** | `cours-java/` | POO, architecture en couches, Spring Boot, MVC, JPA, API REST, Security | Intermédiaire → Avancé |
| **Python** | `cours-python/` | POO, architecture en couches console, Flask, SQLAlchemy, API REST, Django | Intermédiaire → Avancé |
| **UML** | `cours-uml/` | Cas d'utilisation, classes, séquences, activités, états, composants, déploiement (StarUML) | Conception |
| **MERISE** | `cours-merise/` | MCD, MLD, MPD, MCT, MLT, MOT | Conception |

### 🗺️ Parcours suggéré depuis ce cours

1. **PHP Fondamentaux** — si vous souhaitez consolider les bases avant la POO avancée
2. **Java** — pour approfondir la POO et découvrir Spring Boot
3. **Python** — pour découvrir Flask et Django
4. **UML / MERISE** — pour modéliser avant de coder (conception)

### 🏗️ Projet interconnecté

Un **projet transversal Médiathèque complète** assemble tous les cours :
- API REST Java (Spring Boot)
- Interface web PHP procédural (consomme l'API Java)
- Scripts Python d'automatisation
- Conception UML et MERISE

Voir : `../projet-intercours/README.md`
