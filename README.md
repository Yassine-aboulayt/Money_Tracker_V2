# Money Tracker V2

Application de gestion de finances personnelles en PHP et MySQL. Chaque personne connectée peut gérer uniquement ses propres catégories et opérations.

## Démarrer avec Docker

Depuis le dossier `Money_Tracker_V2`, lancez :

```bash
docker compose -f docker/compose.yaml up -d --build
```

Puis ouvrez `http://localhost:8080` et créez un compte. Pour arrêter :

```bash
docker compose -f docker/compose.yaml down
```

La base est créée à partir de `database/schema.sql` lorsque Docker initialise un nouveau volume MySQL. Si la base existe déjà, importez `database/schema.sql` depuis votre outil MySQL pour créer les tables manquantes. Évitez de supprimer le volume si vous souhaitez conserver vos données.

## Arborescence

- `database/schema.sql` : tables MySQL.
- `docker/compose.yaml` et `docker/Dockerfile` : configuration de lancement.
- `docs/` : diagrammes de cas d’utilisation et de base de données.
- `src/config/database.php` : connexion PDO.
- `src/auth.php` : session, CSRF et contrôle d’accès.
- `src/register.php`, `src/login.php`, `src/logout.php` : authentification.
- `src/index.php` : tableau de bord.
- `src/transactions.php`, `src/edit_transaction.php` : opérations financières.
- `src/categories.php`, `src/edit_category.php` : catégories.
- Le style utilise Tailwind CSS directement dans `src/header.php`. Il n'y a pas de fichier CSS séparé.

Les fonctionnalités bonus (cartes bancaires, export PDF/CSV, graphiques, OTP et transferts) ne sont pas incluses.
