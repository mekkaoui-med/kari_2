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
- PDO
- PostgreSQL
- SQL
- HTML5
- CSS3
- Git et GitHub
- XAMPP
- Ubuntu Linux

**Note technique :** le cahier des charges initial demande MySQL avec PDO. Cette implémentation utilise PostgreSQL avec PDO (`pdo_pgsql`). Il s'agit d'un choix technique différent du brief initial.

## 6. Structure du projet

```text
kari_2/
│
├── config/
│   └── db.php
│
├── clients/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   └── delete.php
│
├── vehicules/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   └── delete.php
│
├── reservations/
│   ├── index.php
│   ├── create.php
│   └── edit.php
│
├── paiements/
│
├── entretiens/
│
├── index.php
├── style.css
├── .env
├── .env.example
├── .gitignore
└── README.md
```

## 7. Installation et configuration

### Prérequis

- PHP avec l'extension PDO PostgreSQL (`pdo_pgsql`).
- PostgreSQL.
- XAMPP avec Apache.
- Git.

### Configuration

1. Cloner le dépôt :

```bash
git clone <repository-url>
```

2. Accéder au projet :

```bash
cd kari_2
```

3. Copier le fichier de configuration :

```bash
cp .env.example .env
```

4. Configurer les informations de connexion à la base de données dans `.env`.

5. Créer la base de données PostgreSQL `kraya` et importer le schéma SQL.

6. Configurer Apache pour accéder au dossier du projet.

7. Démarrer Apache et PostgreSQL.

8. Accéder à l'application :

```text
http://localhost/kari_2/
```

## 8. Sécurité

Les mesures suivantes sont appliquées dans l'application :

- PDO et requêtes préparées pour les opérations SQL.
- Validation des identifiants et des données reçues.
- Échappement des sorties HTML avec `e()`.
- Gestion des exceptions.
- Messages génériques pour les erreurs internes.
- Protection des informations de configuration avec `.gitignore`.

Les données personnelles réelles ne doivent pas être utilisées dans ce projet.

## 9. État d'avancement

| User Story | Description | État |
|---|---|---|
| US-01 | Connexion PDO et structure | Terminée |
| US-02 | CRUD clients et véhicules | Terminée |
| US-03 | Gestion des réservations | Terminée |
| US-04 | Paiements et entretiens | À réaliser |
| US-05 | Sécurité et tests | À finaliser |

## 10. Auteur

**Mohamed Mekkaoui**

Projet pédagogique — Développement Web

