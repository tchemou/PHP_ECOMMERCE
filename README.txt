===========================================
APPLICATION E-COMMERCE PHP - MVC
===========================================

INSTALLATION:

1. Copier tous les fichiers dans votre dossier www/htdocs

2. Créer la base de données MySQL:
   - Importer le fichier: database/schema.sql
   - Importer les données de test: database/seed.sql

3. Configuration:
   - Éditer config/database.php avec vos paramètres MySQL

4. Accès:
   - Frontend: http://localhost/PHP_ECOMMERCE/
   - Admin: http://localhost/PHP_ECOMMERCE/admin
   - Login admin par défaut:
     Email: admin@shop.com
     Password: Admin123!

STRUCTURE:

/config          - Configuration (database, constantes)
/app
  /models        - Modèles (Product, Cart, User, Transaction)
  /views         - Vues (templates HTML)
  /controllers   - Contrôleurs (logique métier)
/public
  /css           - Fichiers CSS
  /js            - Fichiers JavaScript
  /uploads       - Images produits
/database        - Scripts SQL

FONCTIONNALITÉS:

✓ Catalogue produits avec recherche/filtres
✓ Gestion du panier (session)
✓ Contact WhatsApp/Messenger avec liste produits
✓ Back-office admin complet
✓ Tracking des transactions
✓ Dashboard KPIs avec graphiques
✓ Sécurité (SQL injection, XSS, CSRF)

REQUIREMENTS:

- PHP 8.0+
- MySQL 5.7+
- Apache avec mod_rewrite
- Extensions PHP: PDO, mbstring, gd
