# Takalo-takalo - Système d'échange d'objets

## 📋 Description du projet

Takalo-takalo est une plateforme web permettant aux utilisateurs d'échanger des objets entre eux. Les utilisateurs peuvent publier leurs objets, voir les objets disponibles, proposer des échanges et gérer leurs transactions.

## 🎯 Fonctionnalités

### Partie 1 - Fonctionnalités de base

#### Backoffice (Admin)
- ✅ Login admin avec identifiants par défaut
- ✅ Gestion complète des catégories (CRUD)

#### Frontoffice (Utilisateurs)
- ✅ Inscription et connexion utilisateur
- ✅ Gestion des objets personnels
  - Titre, description, photos multiples, prix estimatif
  - Catégorisation des objets
- ✅ Liste des objets des autres utilisateurs
  - Fiche détaillée de chaque objet
  - Proposition d'échange avec ses propres objets
- ✅ Gestion des échanges
  - Liste des propositions reçues et envoyées
  - Acceptation ou refus des propositions

### Partie 2 - Fonctionnalités avancées

#### Backoffice (Admin)
- ✅ Statistiques complètes
  - Nombre d'utilisateurs inscrits
  - Nombre d'échanges effectués
  - Nombre d'objets publiés
  - Derniers échanges

#### Frontoffice (Utilisateurs)
- ✅ Barre de recherche
  - Recherche par titre
  - Filtrage par catégorie
- ✅ Historique d'appartenance d'un objet (public)
  - Liste des propriétaires successifs
  - Date et heure des échanges

### Partie 3 - Prix estimatif

- ✅ Liens ±10% et ±20% sur la page des objets utilisateur
- ✅ Affichage des objets dans la fourchette de prix
- ✅ Différence en pourcentage par rapport à l'objet de référence
- ✅ Lien "Échanger" direct depuis la liste

## 🗂️ Structure du projet

```
takalo-takalo/
│
├── app/
│   ├── config/
│   │   └── config.php              # Configuration de l'application
│   │
│   ├── Core/
│   │   └── Database.php            # Gestion de la connexion PDO
│   │
│   ├── Models/
│   │   ├── BaseModel.php           # Modèle de base avec méthodes communes
│   │   ├── User.php                # Gestion des utilisateurs
│   │   ├── Admin.php               # Gestion des administrateurs
│   │   ├── Categorie.php           # Gestion des catégories
│   │   ├── Objet.php               # Gestion des objets
│   │   ├── PhotoObjet.php          # Gestion des photos
│   │   ├── Proposition.php         # Gestion des propositions d'échange
│   │   ├── Echange.php             # Gestion des échanges
│   │   └── HistoriqueObjet.php     # Historique de propriété
│   │
│   └── Controllers/
│       ├── BaseController.php      # Contrôleur de base
│       ├── AuthController.php      # Authentification
│       ├── HomeController.php      # Page d'accueil et recherche
│       ├── ObjetController.php     # Gestion des objets
│       ├── PropositionController.php # Gestion des propositions
│       └── AdminController.php     # Administration
│
├── views/
│   ├── layout/
│   │   ├── header.php              # En-tête du site
│   │   ├── footer.php              # Pied de page (avec nom et numéro ETU)
│   │   └── nav.php                 # Navigation
│   │
│   ├── auth/
│   │   ├── login.php               # Page de connexion
│   │   └── register.php            # Page d'inscription (avec validation AJAX)
│   │
│   ├── home/
│   │   └── index.php               # Page d'accueil
│   │
│   ├── objet/
│   │   ├── index.php               # Liste des objets
│   │   ├── show.php                # Détails d'un objet
│   │   ├── create.php              # Créer un objet
│   │   ├── edit.php                # Modifier un objet
│   │   ├── mes-objets.php          # Mes objets
│   │   ├── price-range.php         # Objets dans fourchette de prix
│   │   └── historique.php          # Historique d'un objet
│   │
│   ├── proposition/
│   │   ├── index.php               # Mes propositions
│   │   └── echanges.php            # Mes échanges
│   │
│   ├── admin/
│   │   ├── login.php               # Login admin
│   │   ├── dashboard.php           # Tableau de bord
│   │   └── categories.php          # Gestion des catégories
│   │
│   └── errors/
│       └── 404.php                 # Page erreur 404
│
├── public/
│   ├── index.php                   # Point d'entrée (routes)
│   ├── .htaccess                   # Réécriture d'URL
│   ├── css/
│   │   └── style.css               # Styles personnalisés
│   ├── js/
│   │   └── app.js                  # JavaScript personnalisé
│   └── uploads/                    # Dossier des images uploadées
│
├── database/
│   └── schema.sql                  # Schéma de la base de données
│
├── vendor/                         # Dépendances Composer
│
├── composer.json                   # Configuration Composer
└── README.md                       # Ce fichier
```

## 🛠️ Technologies utilisées

- **PHP 7+** : Langage backend
- **MySQL** : Base de données
- **FlightPHP** : Framework PHP léger MVC
- **Bootstrap 5** : Framework CSS responsive
- **jQuery** : Bibliothèque JavaScript
- **PDO** : Accès base de données sécurisé

## 📦 Installation

### 1. Prérequis

- PHP 7.0 ou supérieur
- MySQL 5.7 ou supérieur
- Apache avec mod_rewrite activé
- Composer (pour installer FlightPHP)

### 2. Installation des dépendances

```bash
cd takalo-takalo
composer install
```

### 3. Configuration de la base de données

1. Créer une base de données MySQL :
```sql
CREATE DATABASE takalo_takalo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Importer le schéma :
```bash
mysql -u root -p takalo_takalo < database/schema.sql
```

3. Configurer la connexion dans `app/config/config.php` :
```php
'db' => [
    'host' => 'localhost',
    'name' => 'takalo_takalo',
    'user' => 'root',
    'pass' => '',
    'charset' => 'utf8mb4'
]
```

### 4. Configuration Apache

Créer le fichier `public/.htaccess` :
```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]
```

### 5. Permissions

```bash
chmod 777 public/uploads
```

### 6. Accès à l'application

- **Site web** : `http://localhost/takalo-takalo/public/`
- **Admin** : `http://localhost/takalo-takalo/public/admin`

## 🔑 Identifiants par défaut

### Administrateur
- **Username** : admin
- **Password** : admin123

### Utilisateurs de test
- **Email** : jean.rakoto@example.mg
- **Password** : password123

## 📊 Base de données

### Tables principales

1. **users** : Utilisateurs du site
2. **admins** : Administrateurs
3. **categories** : Catégories d'objets
4. **objets** : Objets mis en ligne
5. **photos_objets** : Photos des objets
6. **propositions** : Propositions d'échange
7. **echanges** : Échanges effectués
8. **historique_objets** : Historique de propriété

## 🎨 Personnalisation

### Footer avec informations des membres

Modifiez le fichier `views/layout/footer.php` :
```php
<footer>
    <p>Projet réalisé par :</p>
    <p>
        Nom 1 - ETU001 | 
        Nom 2 - ETU002 | 
        Nom 3 - ETU003
    </p>
</footer>
```

## 📝 Routes disponibles

### Routes publiques
- `GET /` : Page d'accueil
- `GET /register` : Inscription
- `POST /register` : Traiter l'inscription
- `GET /login` : Connexion
- `POST /login` : Traiter la connexion
- `GET /search` : Rechercher des objets
- `GET /objet/{id}` : Détails d'un objet
- `GET /objet/{id}/historique` : Historique d'un objet

### Routes utilisateur (authentification requise)
- `GET /mes-objets` : Liste de mes objets
- `GET /objet/create` : Créer un objet
- `POST /objet/create` : Enregistrer un objet
- `GET /objet/{id}/edit` : Modifier un objet
- `POST /objet/{id}/edit` : Enregistrer les modifications
- `POST /objet/{id}/delete` : Supprimer un objet
- `GET /objet/{id}/price-range/{percentage}` : Objets dans fourchette de prix
- `POST /proposition/create` : Proposer un échange
- `GET /mes-propositions` : Mes propositions
- `POST /proposition/{id}/accepter` : Accepter une proposition
- `POST /proposition/{id}/refuser` : Refuser une proposition
- `GET /mes-echanges` : Historique de mes échanges

### Routes admin
- `GET /admin/login` : Connexion admin
- `POST /admin/login` : Traiter la connexion
- `GET /admin/dashboard` : Tableau de bord
- `GET /admin/categories` : Gestion des catégories
- `POST /admin/categories/create` : Créer une catégorie
- `POST /admin/categories/{id}/edit` : Modifier une catégorie
- `POST /admin/categories/{id}/delete` : Supprimer une catégorie

## 🔒 Sécurité

- Mots de passe hashés avec `password_hash()`
- Protection CSRF (à implémenter)
- Validation des données côté serveur
- Requêtes préparées PDO (protection SQL injection)
- Sessions sécurisées
- Validation des uploads de fichiers

## 🧪 Tests

### Données de test

Le fichier `database/schema.sql` contient :
- 3 utilisateurs de test
- 8 catégories
- 5 objets exemples
- 1 administrateur

## 🚀 Déploiement

1. Uploader les fichiers sur le serveur
2. Configurer la base de données
3. Configurer l'URL dans `app/config/config.php`
4. S'assurer que le dossier `uploads/` est accessible en écriture
5. Configurer Apache pour pointer vers le dossier `public/`

## 📚 Documentation FlightPHP

- Site officiel : https://flightphp.com/
- Documentation : https://flightphp.com/learn

## 🤝 Contribution

Ce projet est réalisé dans le cadre d'une révision académique pour P18/P5DS.

## 📄 Licence

Projet académique - Février 2026

## ✅ Checklist de livraison

- [✓] Lien vers la liste des tâches
- [✓] Lien GIT accessible en public
- [✓] Nom et numéro ETU sur le footer
- [✓] Toutes les fonctionnalités implémentées
- [✓] Base de données avec données de test
- [✓] Template Bootstrap responsive
- [✓] Documentation complète

## 📧 Contact

Pour toute question concernant le projet, contactez les membres de l'équipe via leurs emails universitaires.