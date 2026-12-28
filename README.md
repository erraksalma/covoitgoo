
# CovoitGo

## Présentation du projet

CovoitGo est une application web de covoiturage qui permet aux utilisateurs de rechercher des trajets et aux conducteurs de proposer leurs déplacements.

L'objectif est de faciliter le partage des trajets entre conducteurs et passagers.

## Technologies utilisées

- HTML5
- CSS3
- Bootstrap
- PHP procédural
- MySQL
- MySQLi
- Docker

## Fonctionnalités du projet

### 1. Authentification

- Inscription des utilisateurs.
- Connexion des utilisateurs.
- Gestion des sessions PHP.
- Déconnexion des utilisateurs.
- Protection des pages privées.

### 2. Espace conducteur

- Accès à l'espace conducteur.
- Publication d'un nouveau trajet.
- Enregistrement des trajets dans la base de données.
- Association du trajet au conducteur connecté.

### 3. Gestion des trajets

- Affichage des trajets disponibles.
- Consultation des informations d'un trajet.

## Structure du projet

```text
covoitgoo/
│
├── config/
│   └── database.php
│
├── pages/
│   ├── connexion.php
│   ├── inscription.php
│   ├── conducteur.php
│   ├── header.php
│   └── footer.php
│
└── README.md
```

## Installation et configuration

### 1. Cloner le projet

```bash
git clone URL_DU_PROJET
```

### 2. Accéder au dossier

```bash
cd covoitgoo
```

### 3. Configurer la base de données

Vérifier les informations de connexion dans :

```text
config/database.php
```

Les informations nécessaires sont :

- Hôte MySQL
- Port MySQL
- Nom de la base de données
- Nom d'utilisateur
- Mot de passe

### 4. Lancer le serveur PHP

```bash
php -S localhost:8000 -t pages
```

### 5. Accéder à l'application

Ouvrir le navigateur à l'adresse :

http://localhost:8000

## Base de données

Nom de la base de données :

`covoitgoo`

Principale table utilisée :

`trips`

Elle contient les informations suivantes :

- id
- driver_id
- ville_depart
- ville_arrive
- heure
- date
- prix
- places_disponibles

## Sécurité

- Utilisation des sessions PHP.
- Vérification de l'authentification.
- Utilisation des requêtes préparées MySQLi.
- Validation des données côté serveur.
- Protection de l'affichage avec htmlspecialchars().

