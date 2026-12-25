# CovoitGo – Plateforme de covoiturage

## Présentation

**CovoitGo** est une application web de covoiturage qui permet aux utilisateurs de publier des trajets, rechercher des destinations, réserver des places et partager leurs expériences à travers des avis et des évaluations.

L'application propose deux types d'utilisateurs : les conducteurs, qui peuvent publier et gérer leurs trajets, et les passagers, qui peuvent consulter les trajets disponibles et effectuer des réservations.

L'objectif est de faciliter les déplacements partagés tout en offrant une expérience simple, intuitive et sécurisée.

## Aperçu de l'application

<img width="1829" height="982" alt="image" src="https://github.com/user-attachments/assets/42031b01-f059-433f-89eb-0006e9a3ae40" />



## ✨ Fonctionnalités

- **Authentification :** Créer un compte, se connecter et se déconnecter.
- **Gestion des utilisateurs :** Distinguer les conducteurs et les passagers selon leur type de compte.
- **Gestion des trajets :** Publier, consulter, modifier et supprimer les trajets.
- **Recherche des trajets :** Consulter les trajets disponibles et rechercher selon les villes de départ et d'arrivée.
- **Détails des trajets :** Afficher les informations détaillées d'un trajet et les informations concernant le conducteur.
- **Gestion des réservations :** Réserver une ou plusieurs places sur un trajet disponible.
- **Suivi des réservations :** Consulter les réservations et leurs différents statuts (En attente, Confirmée, Refusée, Annulée).
- **Espace conducteur :** Consulter les trajets publiés et les réservations reçues.
- **Espace passager :** Consulter ses réservations et suivre leur état.
- **Gestion des avis :** Permettre aux passagers de laisser une note et un commentaire après un trajet effectué.
- **Évaluation des conducteurs :** Afficher les commentaires des passagers et calculer la note moyenne du conducteur.
- **Validation des formulaires :** Vérifier les informations saisies et empêcher les inscriptions avec un email ou un téléphone déjà utilisé.
- **Sécurité :** Utiliser les sessions PHP, les requêtes préparées et le hachage des mots de passe.

## 🛠️ Technologies utilisées

- HTML5       : Structure des pages web.
- CSS3        : Mise en forme et design de l'application.
- JavaScript  : Interactions et dynamisme des interfaces.
- PHP         : Traitement des données côté serveur.
- MySQL       : Gestion de la base de données relationnelle.
- MySQLi      : Connexion à la base de données et exécution des requêtes SQL.
- SQL         : Manipulation des données, jointures et agrégations.

## 🗄️ Base de données

Le projet utilise une base de données relationnelle MySQL contenant exactement quatre tables :

- **users :** Stockage des informations des utilisateurs (nom, email, téléphone, mot de passe et type de compte).
- **trips :** Stockage des informations des trajets (villes de départ et d'arrivée, date, heure, prix et places disponibles).
- **reservations :** Gestion des réservations effectuées par les passagers et suivi de leurs statuts.
- **reviews :** Stockage des commentaires et des évaluations laissés par les passagers.

Les relations entre les tables sont assurées par des clés étrangères :

- Un utilisateur peut publier plusieurs trajets.
- Un trajet peut recevoir plusieurs réservations.
- Un passager peut effectuer plusieurs réservations.
- Une réservation peut être associée à un avis.

## Schéma ERD
<img width="796" height="863" alt="image" src="https://github.com/user-attachments/assets/ca6fddd4-c458-4969-8886-c31478a2f983" />


## Diagramme de cas d'utilisation (Use Case)

<img width="758" height="847" alt="image" src="https://github.com/user-attachments/assets/7088d05d-5acd-48a5-94f6-507515cd5a30" />


## 🔐 Sécurité et validation

L'application applique plusieurs mesures pour protéger les données :

- Utilisation de `password_hash()` et `password_verify()` pour sécuriser les mots de passe.
- Utilisation de requêtes préparées MySQLi pour limiter les risques d'injection SQL.
- Validation des données reçues depuis les formulaires.
- Utilisation de `htmlspecialchars()` pour sécuriser l'affichage des données.
- Gestion des sessions PHP pour contrôler l'accès aux pages selon le type d'utilisateur.
- Vérification des places disponibles avant chaque réservation.
- Interdiction pour un conducteur de réserver son propre trajet.
- Vérification de la réservation et de la participation au trajet avant de publier un avis.

## ⚙️ Installation et lancement

### 1. Cloner le projet

```bash
git clone https://github.com/Bajbouji-Mariem/CovoitGo-Application-de-covoiturage.git CovoitGo
```

### 2. Accéder au dossier

```bash
cd CovoitGo
```

### 3. Configurer la base de données

- Démarrer le serveur MySQL.
- Créer la base de données CovoitGo.
- Importer le fichier SQL contenant la structure et les données de test.
- Configurer les informations de connexion dans `backend/config.php`.

### 4. Configurer la connexion

Vérifier les paramètres suivants dans `backend/config.php` :

- Nom de l'hôte MySQL.
- Nom de la base de données.
- Nom d'utilisateur.
- Mot de passe.

### 5. Lancer le serveur PHP

Depuis le dossier principal du projet :

```bash
php -S localhost:8000
```

### 6. Accéder à l'application

Ouvrir le navigateur et accéder à :

```text
http://localhost:8000/front-end/index.php
```

## 📁 Structure du projet

```text
CovoitGo/
│
├── backend/
│   └── config.php
│
├── front-end/
│   ├── index.php
│   ├── login.php
│   ├── register.php
│   ├── logout.php
│   ├── trips.php
│   ├── trip-details.php
│   ├── reservations.php
│   ├── dashboard.php
│   └── style.css
│
├── Data-Bases/
│   ├── database.sql
│   ├── data.sql
│   ├── queries.sql
│  
├── images/
│   ├── use-case.png
│   ├── use-case.png
│   ├── use-case.png
│
└── README.md
```

## 📊 Gestion des données

L'application permet de manipuler les données à travers plusieurs opérations SQL :

- **CRUD :** Création, consultation, modification et suppression des données.
- **INNER JOIN et LEFT JOIN :** Relier les utilisateurs, les trajets, les réservations et les avis.
- **COUNT et AVG :** Calculer le nombre de réservations et la note moyenne des conducteurs.
- **GROUP BY :** Regrouper les données pour produire des statistiques.
- **ORDER BY :** Trier les trajets et les avis selon différents critères.
- **WHERE :** Filtrer les trajets et les réservations selon les besoins de l'utilisateur.

## 🎯 Objectif du projet

Ce projet a pour objectif de mettre en pratique le développement Back-End avec PHP et MySQL, la conception d'une base de données relationnelle, la gestion des relations entre les tables et la sécurisation des données.

Il permet également de développer des fonctionnalités interactives adaptées aux différents types d'utilisateurs tout en respectant les bonnes pratiques de développement web.

---

**CovoitGo – Partageons la route, simplifions les déplacements.**  
**Mariem Bajbouji**
