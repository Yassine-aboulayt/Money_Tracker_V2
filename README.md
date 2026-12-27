# Money Tracker V2

Money Tracker V2 est une application web de finances personnelles. Chaque utilisateur peut suivre ses revenus et ses dépenses, organiser ses catégories et consulter son solde.

## Fonctionnalités

- Création de compte, connexion et déconnexion.
- Tableau de bord avec les revenus, les dépenses, le solde total et le résumé du mois.
- Ajout, modification et suppression des transactions.
- Catégories personnelles pour les revenus et les dépenses.
- Filtrage des transactions par catégorie et période, avec tri par date ou montant.
- Données financières séparées pour chaque utilisateur.

## Technologies

- PHP 8.3 avec PDO.
- MySQL 8.4.
- Tailwind CSS chargé dans les pages PHP.
- Docker Compose.

## Installation

1. Démarrez Docker Desktop.
2. Créez un fichier `.env` à la racine du projet avec ces variables :

```env
DB_DATABASE=money_tracker
DB_USERNAME=money_user
DB_PASSWORD=choisir-un-mot-de-passe-local
MYSQL_ROOT_PASSWORD=choisir-un-autre-mot-de-passe-local
```

3. Lancez l’application depuis la racine du projet :

```bash
docker compose --env-file .env -f docker/compose.yaml up -d --build
```

4. Ouvrez [http://localhost:8080](http://localhost:8080) et créez un compte.

Pour arrêter les conteneurs :

```bash
docker compose --env-file .env -f docker/compose.yaml down
```

Le fichier `.env` est ignoré par Git et ne doit pas être ajouté au dépôt.

## Base de données

`database/schema.sql` définit les tables suivantes :

- `users` : comptes utilisateurs.
- `categories` : catégories liées à un utilisateur et à un type d’opération.
- `transactions` : revenus et dépenses, avec leur catégorie, montant et date.

Docker charge le schéma lors de la première initialisation d’un volume MySQL. Un volume existant est conservé et le schéma n’est pas relancé automatiquement.

## Organisation des fichiers

```text
.
├── .gitignore
├── database/schema.sql
├── docker/compose.yaml
├── docker/Dockerfile
├── docs/diagramme-cas-utilisation.md
├── docs/diagramme-erd.md
├── src/config/database.php
├── src/auth.php
├── src/header.php
├── src/index.php
├── src/login.php
├── src/register.php
├── src/logout.php
├── src/categories.php
├── src/edit_category.php
├── src/transactions.php
└── src/edit_transaction.php
```

## Sécurité

Les mots de passe sont enregistrés avec `password_hash()` et vérifiés avec `password_verify()`. PDO utilise des requêtes préparées. Les pages privées vérifient la session, les formulaires utilisent un jeton CSRF et les valeurs affichées sont échappées pour le HTML.