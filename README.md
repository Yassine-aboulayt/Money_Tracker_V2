# Money Tracker V2

Money Tracker V2 est une application web de finances personnelles. Elle permet à chaque utilisateur de suivre ses revenus et ses dépenses, d’organiser ses catégories et de consulter son solde.

## Fonctionnalités

- Création de compte, connexion et déconnexion.
- Tableau de bord avec revenus, dépenses, solde total et résumé du mois.
- Ajout, modification et suppression des transactions.
- Catégories personnelles pour les revenus et les dépenses.
- Recherche des transactions par catégorie et période, avec tri par date ou montant.
- Protection des pages privées et séparation des données par utilisateur.

## Technologies

- PHP 8.3 avec PDO.
- MySQL 8.4.
- HTML avec classes Tailwind CSS dans les pages PHP.
- Docker Compose.

## Lancer le projet

Depuis le dossier `Money_Tracker_V2`, démarrez Docker Desktop puis exécutez :

```bash
docker compose -f docker/compose.yaml up -d --build
```

Ouvrez ensuite [http://localhost:8080](http://localhost:8080) et créez un compte.

Pour arrêter les conteneurs :

```bash
docker compose -f docker/compose.yaml down
```

## Base de données

Le fichier `database/schema.sql` définit trois tables :

- `users` contient les comptes.
- `categories` contient les catégories liées à un utilisateur.
- `transactions` contient les revenus et dépenses, leur catégorie, leur montant et leur date.

Le schéma est chargé automatiquement à la première initialisation d’un volume MySQL. Avec un volume déjà existant, Docker conserve la base actuelle et ne relance pas automatiquement le fichier SQL.

## Structure du projet

```text
.
├── database/
│   └── schema.sql
├── docker/
│   ├── compose.yaml
│   └── Dockerfile
├── docs/
│   ├── diagramme-cas-utilisation.md
│   └── diagramme-erd.md
├── src/
│   ├── config/database.php
│   ├── auth.php
│   ├── header.php
│   ├── index.php
│   ├── login.php
│   ├── register.php
│   ├── logout.php
│   ├── categories.php
│   ├── edit_category.php
│   ├── transactions.php
│   └── edit_transaction.php
└── README.md
```

## Sécurité

Les mots de passe sont enregistrés avec `password_hash()` et vérifiés avec `password_verify()`. Les accès SQL utilisent PDO et des requêtes préparées. Les pages privées vérifient la session et les formulaires utilisent un jeton CSRF. Les données affichées sont échappées avant leur insertion dans le HTML.
