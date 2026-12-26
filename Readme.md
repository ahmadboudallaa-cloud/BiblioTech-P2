# 📚 MédiathèqueConnect

**MédiathèqueConnect** est une application web de gestion d'une médiathèque développée en PHP et MySQL. Elle permet aux bibliothécaires de gérer les ouvrages, les adhérents, les catégories ainsi que les opérations de prêts et de retours.

L'objectif est de faciliter la gestion quotidienne d'une médiathèque à travers une interface simple, organisée et sécurisée.

## 🚀 Fonctionnalités

### 🔐 Authentification
- Connexion des bibliothécaires.
- Gestion des sessions PHP.
- Protection des pages accessibles uniquement après authentification.
- Déconnexion sécurisée.

### 📖 Gestion des ouvrages
- Ajouter un nouvel ouvrage.
- Consulter la liste des ouvrages.
- Modifier les informations d'un ouvrage.
- Supprimer un ouvrage.
- Associer plusieurs catégories à un ouvrage.
- Rechercher un ouvrage par titre ou auteur.

### 👥 Gestion des adhérents
- Ajouter un adhérent.
- Consulter la liste des adhérents.
- Modifier les informations d'un adhérent.
- Supprimer un adhérent.
- Gérer le statut des adhérents.

### 🏷️ Gestion des catégories
- Ajouter une catégorie.
- Consulter les catégories.
- Modifier une catégorie.
- Supprimer une catégorie.

### 🔄 Gestion des prêts et retours
- Enregistrer un nouveau prêt.
- Associer un ouvrage à un adhérent.
- Enregistrer les dates de prêt et de retour prévu.
- Enregistrer le retour d'un ouvrage.
- Consulter l'historique des prêts.

## 🛠️ Technologies utilisées

| Technologie | Utilisation |
|---|---|
| HTML5 | Structure des pages |
| CSS3 | Mise en forme |
| JavaScript | Interactions côté client |
| PHP | Logique côté serveur |
| MySQL | Gestion de la base de données |
| PDO | Connexion et communication avec la base de données |
| Docker | Environnement de développement |
| Git & GitHub | Gestion du code source |

## 🗄️ Structure de la base de données

La base de données utilisée est **bibliotech**.

Elle contient les principales tables suivantes :

- `ouvrages` : informations sur les ouvrages.
- `adherents` : informations sur les adhérents.
- `categories` : catégories des ouvrages.
- `ouvrage_categorie` : relation entre les ouvrages et les catégories.
- `prets` : gestion des prêts et des retours.

## ⚙️ Installation et configuration

### 1. Cloner le projet

```bash
git clone URL_DU_REPOSITORY
```

Accéder au dossier :

```bash
cd nom-du-projet
```

### 2. Prérequis

- PHP 8.2 ou supérieur.
- MySQL 8.0.
- Extension PDO et PDO MySQL.
- Docker et Docker Compose (si tu utilises l'environnement Docker du projet).

### 3. Configurer la base de données

Créer une base de données nommée :

```sql
CREATE DATABASE bibliotech
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Importer ensuite le fichier `database.sql` dans MySQL pour créer les tables nécessaires.

### 4. Configurer la connexion PDO

Vérifier les paramètres de connexion dans le fichier de configuration de la base de données :

```php
$host = "localhost";
$dbname = "bibliotech";
$username = "root";
$password = "";
```

Adapter ces paramètres selon ton environnement.

### 5. Lancer le projet

Si tu utilises Docker :

```bash
docker compose up -d --build
```

Puis accéder à l'application depuis ton navigateur :

```text
http://localhost:8080
```

## 🔒 Sécurité

L'application utilise plusieurs mécanismes de sécurité :

- Requêtes préparées avec PDO pour limiter les injections SQL.
- `password_hash()` et `password_verify()` pour la gestion sécurisée des mots de passe.
- `htmlspecialchars()` pour échapper les données affichées et limiter les attaques XSS.
- Validation des données côté serveur.
- Gestion des sessions PHP.
- Protection des pages privées.
- Gestion des erreurs avec `try/catch`.

## 👨‍💻 Auteur

**Ahmed Boudallaa**

Projet réalisé dans le cadre de la formation **YouCode – Développement Web Full Stack**.

---

*© 2026 – MédiathèqueConnect. Tous droits réservés.*