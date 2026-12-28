# Kraya — Application de gestion d'une agence de location de voitures

## 1. Présentation du projet

Kraya est une agence de location de voitures située à Nador. Ce projet consiste à développer une application web permettant de numériser et de centraliser la gestion de l'agence.

L'application répond aux besoins de trois utilisateurs :

- **Hassan — Gérant :** suivre les réservations, les paiements et les entretiens des véhicules.
- **Salma — Agent d'accueil :** créer les réservations et suivre leur statut.
- **Youssef — Apprenti :** enregistrer les paiements et comprendre les erreurs sans compromettre les données.

Toutes les données personnelles utilisées dans le projet sont fictives.

## 2. Objectifs pédagogiques

Ce projet permet de mettre en pratique :

- La programmation PHP procédurale.
- L'utilisation des superglobales `$_GET` et `$_POST`.
- La connexion à une base de données avec PDO.
- L'utilisation des requêtes préparées.
- L'implémentation d'opérations CRUD sur des tables liées.
- La validation des données avec `filter_var()`.
- La protection contre les attaques XSS avec `htmlspecialchars()`.
- La gestion des erreurs avec `try/catch`.
- L'utilisation de Git et GitHub pour le suivi du développement.

## 3. Fonctionnalités

### US-01 — Connexion PDO et structure

- Configuration de la connexion à la base de données.
- Création d'une connexion PDO réutilisable.
- Activation de `PDO::ERRMODE_EXCEPTION`.
- Création des fonctions réutilisables :
  - `db()` : connexion à la base de données.
  - `redirect()` : redirection vers une autre page.
  - `e()` : échappement des données affichées.
- Gestion des erreurs de connexion sans exposer les informations sensibles.

### US-02 — Gestion des clients et véhicules

**Clients :**
- Afficher la liste des clients.
- Ajouter un client.
- Modifier les informations d'un client.
- Supprimer un client.
- Vérifier l'existence de réservations avant suppression.

**Véhicules :**
- Afficher la liste des véhicules.
- Ajouter un véhicule.
- Modifier les informations d'un véhicule.
- Supprimer un véhicule.
- Vérifier l'existence de réservations avant suppression.

**Règles de validation :**
- Nom : entre 2 et 40 caractères.
- Téléphone : format `06XXXXXXXX`.
- Immatriculation : format `12345-A-6`.
- Prix journalier : entier entre 20 000 et 80 000 centimes.
- Refus de suppression d'un client ou véhicule ayant des réservations.

### US-03 — Gestion des réservations

- Créer une réservation.
- Sélectionner un client et un véhicule existants.
- Définir les dates de début et de fin.
- Calculer le prix de la réservation.
- Définir la caution et le statut.
- Afficher la liste des réservations avec les informations du client et du véhicule grâce aux jointures SQL.
- Modifier le statut d'une réservation.

**Règles de gestion :**
- La date de fin doit être postérieure à la date de début.
- Le client et le véhicule doivent exister.
- Les statuts autorisés sont :
  - `en_attente`
  - `confirmee`
  - `en_cours`
  - `terminee`
  - `annulee`

### US-04 — Paiements et entretiens

**Paiements :**
- Ajouter un paiement associé à une réservation.
- Enregistrer le montant, la date et le mode de paiement.
- Calculer le total déjà payé avec `SUM()`.
- Refuser un paiement supérieur au reste dû.

**Entretiens :**
- Ajouter un entretien associé à un véhicule.
- Enregistrer le type d'entretien, la date et le coût.
- Afficher l'historique des entretiens par véhicule.

### US-05 — Sécurité et gestion des erreurs

- Utiliser des requêtes préparées pour toutes les interactions avec la base de données.
- Empêcher les injections SQL.
- Échapper les données utilisateur avec `htmlspecialchars()`.
- Valider les entrées avec `filter_var()`.
- Encadrer les opérations sensibles avec `try/catch`.
- Afficher des messages d'erreur compréhensibles.
- Ne jamais exposer les identifiants de connexion ou les erreurs SQL aux utilisateurs.
- Tester la protection contre les injections SQL dans la recherche de clients.

## 4. Règles générales de gestion des données

| Donnée | Règle |
|---|---|
| Dates | Format AAAA-MM-JJ |
| Montants | Entiers en centimes |
| Téléphones | 06XXXXXXXX |
| Immatriculations | 12345-A-6 |
| Prix journalier | 20 000 à 80 000 centimes |
| Statuts | en_attente, confirmee, en_cours, terminee, annulee |

Les montants sont enregistrés en centimes afin d'éviter les problèmes de précision liés aux nombres décimaux.

## 5. Technologies utilisées

- PHP procédural
