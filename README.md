# Dabchy - Plateforme E-commerce PHP 🛍️ (Guide Complet de Soutenance)

Bienvenue dans le code source de **Dabchy**, notre plateforme de vente en ligne. Ce fichier README a été spécialement rédigé pour expliquer en profondeur l'utilité absolue de chaque fichier et dossier, et pour vous préparer à toutes les questions pièges d'une soutenance de projet.

---

## 🎯 1. OÙ SONT UTILISÉES LES TECHNOLOGIES REQUISES ? (Réponses pour le jury)

Si votre professeur vous demande "Où avez-vous utilisé telle ou telle technologie dans votre projet ?", voici les réponses exactes :

### 🍪 Les Cookies (Stockage côté navigateur)
* **Où est-ce utilisé ?** Dans `public/produit.php` et `public/index.php`.
* **Pourquoi ?** Lorsque le client visite la page d'un vêtement (`produit.php`), on crée un cookie `last_viewed_product_id` qui expire dans 30 jours. Ensuite, sur la page d'accueil (`index.php`), on va *lire* ce cookie. S'il existe, on affiche la section *"Vous regardiez encore récemment..."* avec la photo du produit. C'est du reciblage marketing (retargeting).

### 🔐 Les Sessions PHP (Stockage protégé côté serveur)
* **Où est-ce utilisé ?** Partout via le démarrage `session_start()`. Spécifiquement dans `public/login.php`, `admin/login.php`, `checkout.php`, et `app/lib/flash.php`.
* **Pourquoi ?** 
  1. Pour garder en mémoire qui est connecté (via l'identifiant `$_SESSION['client_id']` ou `$_SESSION['admin_id']`). Tant que cette session existe, l'utilisateur n'a pas à retaper son mot de passe à chaque page.
  2. Pour stocker temporairement des messages d'alerte (succès ou erreur) d'une page à l'autre grâce aux "Flash messages" (ex: "Produit ajouté avec succès").

### ⚡ L'API Fetch (Asynchrone / AJAX)
* **Où est-ce utilisé ?** Le script JS se trouve dans `public/produit.php` et il interroge le fichier `api/add_to_cart.php`.
* **Pourquoi ?** Au lieu de faire un `<form action="...">` classique qui force la page à devenir blanche et à recharger entièrement, le `fetch()` envoie un fichier JSON en arrière-plan à notre API. L'API ajoute le produit en BDD et renvoie "OK". Le bouton devient alors vert ("✔ Ajouté !") instantanément, offrant une application réactive et moderne.

### 🧩 La Programmation Orientée Objet (POO / Classes)
* **Où est-ce utilisé ?** Partout où on interagit avec la Base de Données, via l'extension **PDO (PHP Data Objects)**.
* **Explication (Piège) :** Le code "métier" que nous avons écrit suit une architecture structurée / procédurale inspirée du MVC, on n'a pas créé de _classes personnalisées_ complexes type `class Product {}`. **Cependant**, nous avons massivement utilisé la POO native de PHP :
  - `new PDO(...)` (Instanciation d'un Objet pour se connecter à MySQL).
  - `$stmt = $pdo->prepare()` et `$stmt->execute()` (Utilisation des méthodes de l'objet PDO).
  - L'utilisation de l'objet natif `Exception` dans nos blocs `try { ... } catch (Exception $e) { ... }` (ex: dans `Order.php`).

---

## 📂 2. EXPLICATION DÉTAILLÉE DE CHAQUE DOSSIER & FICHIER

### 📁 `app/` (Le Cerveau Logique de l'application)
C'est le dossier le plus important. Il rassemble toute la logique métier à l'abri des regards.

#### 📂 `app/config/` (La configuration)
* `db.php` : Fichier vital. Il instancie l'objet **PDO** pour se connecter à la base de données `shop_db`. Il est configuré pour renvoyer des failles sous forme d'exceptions (ERRMODE_EXCEPTION), une vraie preuve de propreté du code.
* `constants.php` : Définit des constantes comme `BASE_URL` ou `UPLOAD_DIR`. Si demain le site change de nom de domaine, on change l'URL **uniquement ici**, et tout le projet s'adapte !

#### 📂 `app/models/` (Les Modèles / L'accès aux données)
**Piège :** Il n'y a AUCUN code HTML ici ! C'est volontaire. C'est l'essence du MVC (Modèle-Vue-Contrôleur).
* `Admin.php / Client.php` : Requêtes SQL liés aux accès utilisateurs (ex: `getAdminByEmail()`).
* `Cart.php` : Gère le panier. Requêtes complexes pour vérifier s'il existe déjà un panier actif pour l'utilisateur.
* `Category.php / Product.php` : Toutes les requêtes (CRUD) liées au catalogue (ex: `getAllProducts()`, `deleteProduct()`).
* `Order.php` : **Fichier très complexe (à maîtriser).** La création d'une commande requiert une **Transaction SQL** (`$pdo->beginTransaction()`). Pourquoi ? Parce que si on valide une commande (étape 1), qu'on ajoute l'adresse (étape 2) mais qu'il y a un plantage serveur avant de vider le panier... on aurait une base de données corrompue ! La transaction assure que c'est "Tout ou Rien". S'il y a une erreur on fait `$pdo->rollBack()`.

#### 📂 `app/lib/` (Les bibliothèques utilitaires)
* `auth_admin.php / auth_client.php` : Petits fichiers contenant des fonctions pour "verrouiller" des pages. S'il n'y a pas de session active, hop, redirection vers la page login.
* `flash.php` : Gères les messages d'alerte. On ajoute un texte en session, on l'affiche sur la page suivante, et aussitôt on le détruit pour qu'il ne s'affiche pas deux fois.
* `uploads.php` : Sécurise l'envoi d'images. Vérifie l'extension (png, jpg), donne un nom unique très bizarre au fichier (avec `uniqid()`) pour que deux images ne s'écrasent pas si elles ont le même nom.
* `validators.php` : Contient `sanitizeInput()`. **Argument sécurité :** Ce fichier utilise `htmlspecialchars()` et `trim()` pour nettoyer ce que l'utilisateur tape et éviter la redoutable faille XSS (injection de JavaScript dans notre base).

---

### 📁 `public/` (L'Espace Client Visible - Le Front-Office)
C'est public, c'est ce qui apparaît dans l'URL du navigateur.
* `index.php` : La page d'accueil (Vitrine, promos, lecture de cookie).
* `catalogue.php` : La liste des produits, gère la recherche (formulaire `GET`) et les filtres par catégorie.
* `produit.php` : Détail d'un produit spécifique (via `$_GET['id']`). Contient le code JavaScript (Fetch).
* `panier.php` : Affiche le contenu actuel du panier du client (l'id du panier provenant de sa session).
* `checkout.php` : Page d'adresse pour valider la commande. Fait appel au modèle Order pour finaliser.
* `login.php / register.php` : Inscription et connexion client. **Argument sécurité** : on utilise `password_hash()` à l'inscription et `password_verify()` à la connexion. Jamais de mot de passe en clair !
* `logout.php` : Fait un `session_destroy()` pour déconnecter le client de son PC.
* 📂 `assets/` (css, js) : Fichiers esthétiques.
* 📂 `uploads/produits/` : C'est là que notre code déplace physiquement (via `move_uploaded_file()`) les images des chemises/pantalons qu'on upload de l'admin. 

---

### 📁 `admin/` (L'Espace de Gestion - Le Back-Office)
Totalement verrouillé. Accessible uniquement par les administrateurs.
* `index.php` : Dashboard récapitulatif.
* `categories_*.php` : Tous les fichiers CRUD liés aux catégories.
* `clients_*.php` : Gestion des clients inscrits.
* `commandes_*.php` : Liste des commandes, avec le fameux `commandes_update_status.php` qui permet à l'admin de passer une commande de "EN_COURS" à "LIVREE".
* `produits_list.php` : Affiche le tableau des vêtements avec stock.
* `produits_add.php / produits_edit.php` : Formulaires complexes capables d'envoyer du texte + des fichiers image (`enctype="multipart/form-data"`), et de gérer les **soldes**.
* `produits_mass_delete.php` : **Piège potentiel**. Ce fichier ne supprime pas juste l'entrée en base. Il utilise la fonction `unlink()` pour supprimer le vrai fichier image `.png/.jpg` du dossier `uploads/` sur le serveur, afin de ne pas saturer le disque dur !
* `admins_*.php` : Pour régaler le professeur, on s'est permis de rajouter une interface pour rajouter d'autres collègues administrateurs.

---

### 📁 `api/` (Le Cœur Asynchrone)
* `add_to_cart.php` : Reçoit les requêtes HTTP *POST* invisibles du public. Lit les instructions JSON envoyées par fetch via `file_get_contents('php://input')`. C'est l'essence du Web moderne qui n'utilise plus de formulaires PHP standard.

---

### 📁 `client/` (Le compte utilisateur privé)
Dossier bloqué uniquement réservé au client authentifié.
* `commandes.php` & `commande_detail.php` : Liste historique de ses propres commandes. C'est la garantie qu'un Client A ne peut pas voir avec sa session les factures du Client B.

---

### 📁 `partials/` (Les Briques HTML réutilisables)
* `header.php`, `footer.php`, `admin_header.php`, `admin_sidebar.php`.
* **Pourquoi on a fait ça ?** (Question de soutenance typique). *"Au lieu de copier/coller notre barre de menu sur nos 30 fichiers, on l'a mis dans un seul fichier qu'on include (`require_once`). C'est le principe 'DRY' (Don't Repeat Yourself). Si je dois rajouter un lien dans mon menu demain, je change un seul fichier."*

---

### 📁 `database/`
* `schema.sql` : Ce n'est pas un fichier lu par PHP. C'est un code SQL de sauvegarde qui dit comment construire toutes nos tables s'il fallait installer le projet sur un nouvel hébergeur. Regardez bien les `FOREIGN KEY` (clés étrangères). On utilise des contraintes `ON DELETE CASCADE` pour qu'on puisse supprimer un panier sans problème, et `ON DELETE RESTRICT` pour ne pas pouvoir supprimer une Catégorie s'il reste des vêtements dedans (ça ferait bugger la liste des vêtements !).

---

🚀 **Conseil final pour la soutenance :** 
Soyez confiant ! Votre projet n'est pas fait avec un code "amateur" spaghetti. Le fait de scinder les Models (BDD), le Front (Affichage), le Back (Admin), et de rajouter de l'Asynchrone (Fetch) et des cookies de Retargeting en fait un projet E-commerce ultra sérieux pour un niveau étudiant !
