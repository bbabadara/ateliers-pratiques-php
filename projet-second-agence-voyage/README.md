# 🏖️ Projet Second — Agence de voyage (PHP POO)

Ce projet est une application complète de gestion d'agence de voyage, indépendante du projet bibliothèque. Elle met en pratique la POO PHP, l'architecture en couches et l'architecture type Laravel.

## Fonctionnalités attendues

| Domaine | Entités | Fonctionnalités |
|---------|---------|-----------------|
| **Destinations** | Destination, Pays, Continent | Gérer le catalogue des destinations, chercher par pays/continent |
| **Voyages** | Voyage, Type voyage (séjour, circuit, croisière) | Créer, modifier, supprimer des voyages, gérer les disponibilités |
| **Réservations** | Réservation, Client, Paiement | Réserver un voyage, suivre les réservations, gérer les paiements |
| **Utilisateurs** | Utilisateur, Rôle (Client, Agent, Admin) | Authentification, gestion de compte, droits d'accès |

## Rôles et permissions

| Rôle | Peut créer un voyage | Peut réserver | Peut gérer les utilisateurs | Peut voir les stats |
|------|---------------------|---------------|----------------------------|---------------------|
| Client | ❌ | ✅ | ❌ | ❌ |
| Agent | ✅ | ✅ | ❌ | ✅ (partielles) |
| Admin | ✅ | ✅ | ✅ | ✅ (complètes) |

## Règles métier

- Un voyage ne peut pas être réservé si sa capacité est atteinte.
- Un client ne peut pas avoir plus de 5 réservations actives simultanément.
- Le paiement doit être validé avant que la réservation soit confirmée.
- Une annulation de voyage rembourse le client selon les conditions d'annulation.

## Architecture attendue

```
agence-voyage/
├── index.php              # Contrôleur frontal
├── config.php             # Connexion PDO
├── modeles/
│   ├── Destination.php
│   ├── Voyage.php
│   ├── Reservation.php
│   └── Utilisateur.php
├── controleurs/
│   ├── DestinationControleur.php
│   ├── VoyageControleur.php
│   ├── ReservationControleur.php
│   └── UtilisateurControleur.php
├── vues/
│   ├── layout/
│   ├── destinations/
│   ├── voyages/
│   ├── reservations/
│   └── utilisateurs/
└── public/
    └── style.css
```

## Exercices associés

Cet exercice peut être réalisé en parallèle des ateliers 01 à 23 du cours PHP POO. Chaque atelier peut être appliqué à ce projet au lieu (ou en complément) du projet bibliothèque.

---

*Ce projet est un exercice d'application indépendant. Il n'est pas lié au projet bibliothèque du cours principal.*