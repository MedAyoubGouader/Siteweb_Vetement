# Site e-commerce (Projet Universitaire)

Boutique en ligne minimaliste et professionnelle, développée en PHP natif (PDO), MySQL, HTML/CSS/JS, sans framework. 

## Prérequis
- XAMPP (Apache & MySQL)
- PHP 8.0 ou supérieur

## Installation en local (XAMPP)

1. **Cloner / Placer le projet**
   Placez le dossier du projet dans le répertoire `htdocs` de XAMPP (ex: `C:\xampp\htdocs\site-de-vetement`).

2. **Base de données**
   - Ouvrez phpMyAdmin (http://localhost/phpmyadmin).
   - Créez une nouvelle base de données nommée `shop_db`.
   - Importez le fichier `database/schema.sql` dans cette base pour créer les tables et insérer les données par défaut.

3. **Configuration**
   - Le fichier `app/config/db.php` contient les identifiants de connexion. Par défaut : `root` sans mot de passe. Modifiez-les si nécessaire.

4. **Accès au site**
   - Site public : `http://localhost/site-de-vetement/public/`
   - Espace Admin : `http://localhost/site-de-vetement/admin/`

## Comptes de test par défaut

**Administrateur :**
- Email : `admin@shop.local`
- Mot de passe : `Admin123!`