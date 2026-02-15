# Guide de création des fichiers manquants

## Fichiers déjà créés ✅

### Configuration et Core
- ✅ app/config/config.php
- ✅ app/Core/Database.php

### Models
- ✅ app/Models/BaseModel.php
- ✅ app/Models/User.php
- ✅ app/Models/Admin.php
- ✅ app/Models/Categorie.php
- ✅ app/Models/Objet.php
- ✅ app/Models/PhotoObjet.php
- ✅ app/Models/Proposition.php
- ✅ app/Models/Echange.php
- ✅ app/Models/HistoriqueObjet.php

### Controllers
- ✅ app/Controllers/BaseController.php
- ✅ app/Controllers/AuthController.php

### Routes
- ✅ public/index.php

### Database
- ✅ database/schema.sql

## Fichiers à créer 📝

### 1. Controllers restants

#### app/Controllers/HomeController.php
```php
<?php

namespace App\Controllers;

use App\Models\Objet;
use App\Models\Categorie;

class HomeController extends BaseController {
    
    public function index() {
        $objetModel = new Objet();
        $categorieModel = new Categorie();
        
        $page = $_GET['page'] ?? 1;
        $categorieId = $_GET['categorie'] ?? null;
        
        $userId = $this->isLoggedIn() ? $_SESSION['user_id'] : null;
        
        $result = $objetModel->search('', $categorieId, $page, 12, $userId);
        $categories = $categorieModel->all('nom');
        
        $this->render('home/index', [
            'objets' => $result['objets'],
            'categories' => $categories,
            'pagination' => [
                'current' => $result['current_page'],
                'total' => $result['pages']
            ],
            'selectedCategorie' => $categorieId,
            'user' => $this->getCurrentUser(),
            'flash' => $this->getFlash()
        ]);
    }
    
    public function search() {
        $objetModel = new Objet();
        $categorieModel = new Categorie();
        
        $keyword = $_GET['q'] ?? '';
        $categorieId = $_GET['categorie'] ?? null;
        $page = $_GET['page'] ?? 1;
        
        $userId = $this->isLoggedIn() ? $_SESSION['user_id'] : null;
        
        $result = $objetModel->search($keyword, $categorieId, $page, 12, $userId);
        $categories = $categorieModel->all('nom');
        
        $this->render('home/index', [
            'objets' => $result['objets'],
            'categories' => $categories,
            'pagination' => [
                'current' => $result['current_page'],
                'total' => $result['pages']
            ],
            'selectedCategorie' => $categorieId,
            'keyword' => $keyword,
            'user' => $this->getCurrentUser(),
            'flash' => $this->getFlash()
        ]);
    }
}
```

#### app/Controllers/ObjetController.php
```php
<?php

namespace App\Controllers;

use App\Models\Objet;
use App\Models\Categorie;
use App\Models\PhotoObjet;
use App\Models\User;

class ObjetController extends BaseController {
    
    public function show($id) {
        $this->requireAuth();
        
        $objetModel = new Objet();
        $objet = $objetModel->getDetails($id);
        
        if (!$objet) {
            $this->redirect('/');
        }
        
        // Récupérer les objets de l'utilisateur actuel pour proposer un échange
        $userModel = new User();
        $mesObjets = [];
        if ($objet['user_id'] != $_SESSION['user_id']) {
            $mesObjets = $userModel->getObjets($_SESSION['user_id']);
        }
        
        $this->render('objet/show', [
            'objet' => $objet,
            'mesObjets' => $mesObjets,
            'user' => $this->getCurrentUser(),
            'flash' => $this->getFlash()
        ]);
    }
    
    public function mesObjets() {
        $this->requireAuth();
        
        $userModel = new User();
        $objets = $userModel->getObjets($_SESSION['user_id']);
        
        $this->render('objet/mes-objets', [
            'objets' => $objets,
            'user' => $this->getCurrentUser(),
            'flash' => $this->getFlash()
        ]);
    }
    
    public function createPage() {
        $this->requireAuth();
        
        $categorieModel = new Categorie();
        $categories = $categorieModel->all('nom');
        
        $this->render('objet/create', [
            'categories' => $categories,
            'user' => $this->getCurrentUser()
        ]);
    }
    
    public function create() {
        $this->requireAuth();
        
        $data = [
            'user_id' => $_SESSION['user_id'],
            'titre' => $_POST['titre'] ?? '',
            'description' => $_POST['description'] ?? '',
            'categorie_id' => $_POST['categorie_id'] ?? '',
            'prix_estimatif' => $_POST['prix_estimatif'] ?? 0
        ];
        
        $errors = $this->validate($data, [
            'titre' => 'required|min:3|max:200',
            'description' => 'required|min:10',
            'categorie_id' => 'required|numeric',
            'prix_estimatif' => 'required|numeric'
        ]);
        
        if (!empty($errors)) {
            $categorieModel = new Categorie();
            $this->render('objet/create', [
                'errors' => $errors,
                'old' => $data,
                'categories' => $categorieModel->all('nom'),
                'user' => $this->getCurrentUser()
            ]);
            return;
        }
        
        // Gérer les uploads de photos
        $photos = [];
        if (isset($_FILES['photos']) && $_FILES['photos']['error'][0] != 4) {
            foreach ($_FILES['photos']['tmp_name'] as $key => $tmp_name) {
                if ($_FILES['photos']['error'][$key] == 0) {
                    $file = [
                        'name' => $_FILES['photos']['name'][$key],
                        'tmp_name' => $tmp_name,
                        'error' => $_FILES['photos']['error'][$key]
                    ];
                    
                    $photoPath = $this->handleFileUpload($file, 'objets');
                    if ($photoPath) {
                        $photos[] = $photoPath;
                    }
                }
            }
        }
        
        $objetModel = new Objet();
        $objetId = $objetModel->createWithPhotos($data, $photos);
        
        if ($objetId) {
            $this->setFlash('success', 'Objet créé avec succès !');
            $this->redirect('/mes-objets');
        } else {
            $this->setFlash('error', 'Erreur lors de la création de l\'objet.');
            $this->redirect('/objet/create');
        }
    }
    
    public function priceRange($id, $percentage) {
        $this->requireAuth();
        
        $objetModel = new Objet();
        $objet = $objetModel->find($id);
        
        if (!$objet || $objet['user_id'] != $_SESSION['user_id']) {
            $this->redirect('/mes-objets');
        }
        
        $objetsProches = $objetModel->getByPriceRange(
            $objet['prix_estimatif'], 
            $percentage, 
            $id, 
            $_SESSION['user_id']
        );
        
        $this->render('objet/price-range', [
            'objet' => $objet,
            'objetsProches' => $objetsProches,
            'percentage' => $percentage,
            'user' => $this->getCurrentUser()
        ]);
    }
    
    public function historique($id) {
        $objetModel = new Objet();
        $objet = $objetModel->getDetails($id);
        
        if (!$objet) {
            $this->redirect('/');
        }
        
        $historique = $objetModel->getHistorique($id);
        
        $this->render('objet/historique', [
            'objet' => $objet,
            'historique' => $historique,
            'user' => $this->getCurrentUser()
        ]);
    }
    
    // Autres méthodes : editPage, edit, delete...
}
```

#### app/Controllers/PropositionController.php
```php
<?php

namespace App\Controllers;

use App\Models\Proposition;
use App\Models\Echange;

class PropositionController extends BaseController {
    
    public function create() {
        $this->requireAuth();
        
        $data = [
            'objet_propose_id' => $_POST['objet_propose_id'] ?? '',
            'objet_demande_id' => $_POST['objet_demande_id'] ?? '',
            'user_proposant_id' => $_SESSION['user_id'],
            'user_receveur_id' => $_POST['user_receveur_id'] ?? '',
            'message' => $_POST['message'] ?? ''
        ];
        
        $propositionModel = new Proposition();
        $result = $propositionModel->create($data);
        
        if ($result) {
            $this->setFlash('success', 'Proposition d\'échange envoyée !');
        } else {
            $this->setFlash('error', 'Une proposition existe déjà pour cet échange.');
        }
        
        $this->redirect('/mes-propositions');
    }
    
    public function mesPropositions() {
        $this->requireAuth();
        
        $propositionModel = new Proposition();
        $recues = $propositionModel->getReceivedPropositions($_SESSION['user_id']);
        $envoyees = $propositionModel->getSentPropositions($_SESSION['user_id']);
        
        $this->render('proposition/index', [
            'recues' => $recues,
            'envoyees' => $envoyees,
            'user' => $this->getCurrentUser(),
            'flash' => $this->getFlash()
        ]);
    }
    
    public function accepter($id) {
        $this->requireAuth();
        
        $propositionModel = new Proposition();
        $proposition = $propositionModel->find($id);
        
        if (!$proposition || $proposition['user_receveur_id'] != $_SESSION['user_id']) {
            $this->setFlash('error', 'Proposition introuvable.');
            $this->redirect('/mes-propositions');
        }
        
        if ($propositionModel->accepter($id)) {
            $this->setFlash('success', 'Échange accepté avec succès !');
        } else {
            $this->setFlash('error', 'Erreur lors de l\'acceptation de l\'échange.');
        }
        
        $this->redirect('/mes-propositions');
    }
    
    public function refuser($id) {
        $this->requireAuth();
        
        $propositionModel = new Proposition();
        $proposition = $propositionModel->find($id);
        
        if (!$proposition || $proposition['user_receveur_id'] != $_SESSION['user_id']) {
            $this->setFlash('error', 'Proposition introuvable.');
            $this->redirect('/mes-propositions');
        }
        
        if ($propositionModel->refuser($id)) {
            $this->setFlash('success', 'Proposition refusée.');
        } else {
            $this->setFlash('error', 'Erreur lors du refus.');
        }
        
        $this->redirect('/mes-propositions');
    }
    
    public function mesEchanges() {
        $this->requireAuth();
        
        $echangeModel = new Echange();
        $echanges = $echangeModel->getByUser($_SESSION['user_id']);
        
        $this->render('proposition/echanges', [
            'echanges' => $echanges,
            'user' => $this->getCurrentUser()
        ]);
    }
}
```

#### app/Controllers/AdminController.php
```php
<?php

namespace App\Controllers;

use App\Models\Admin;
use App\Models\Categorie;

class AdminController extends BaseController {
    
    public function loginPage() {
        if ($this->isAdmin()) {
            $this->redirect('/admin/dashboard');
        }
        
        $this->render('admin/login', [
            'flash' => $this->getFlash()
        ]);
    }
    
    public function login() {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        
        $adminModel = new Admin();
        $admin = $adminModel->login($username, $password);
        
        if ($admin) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];
            $this->redirect('/admin/dashboard');
        } else {
            $this->setFlash('error', 'Identifiants incorrects.');
            $this->redirect('/admin/login');
        }
    }
    
    public function dashboard() {
        $this->requireAdmin();
        
        $adminModel = new Admin();
        $stats = $adminModel->getStatistics();
        $recentUsers = $adminModel->getRecentUsers(10);
        $recentExchanges = $adminModel->getRecentExchanges(10);
        
        $this->render('admin/dashboard', [
            'stats' => $stats,
            'recentUsers' => $recentUsers,
            'recentExchanges' => $recentExchanges,
            'flash' => $this->getFlash()
        ]);
    }
    
    public function categories() {
        $this->requireAdmin();
        
        $categorieModel = new Categorie();
        $categories = $categorieModel->getAllWithCount();
        
        $this->render('admin/categories', [
            'categories' => $categories,
            'flash' => $this->getFlash()
        ]);
    }
    
    public function createCategorie() {
        $this->requireAdmin();
        
        $data = [
            'nom' => $_POST['nom'] ?? '',
            'description' => $_POST['description'] ?? ''
        ];
        
        $categorieModel = new Categorie();
        if ($categorieModel->insert($data)) {
            $this->setFlash('success', 'Catégorie créée avec succès.');
        } else {
            $this->setFlash('error', 'Erreur lors de la création.');
        }
        
        $this->redirect('/admin/categories');
    }
    
    public function editCategorie($id) {
        $this->requireAdmin();
        
        $data = [
            'nom' => $_POST['nom'] ?? '',
            'description' => $_POST['description'] ?? ''
        ];
        
        $categorieModel = new Categorie();
        if ($categorieModel->update($id, $data)) {
            $this->setFlash('success', 'Catégorie modifiée avec succès.');
        } else {
            $this->setFlash('error', 'Erreur lors de la modification.');
        }
        
        $this->redirect('/admin/categories');
    }
    
    public function deleteCategorie($id) {
        $this->requireAdmin();
        
        $categorieModel = new Categorie();
        
        if ($categorieModel->isUsed($id)) {
            $this->setFlash('error', 'Impossible de supprimer : des objets utilisent cette catégorie.');
        } elseif ($categorieModel->delete($id)) {
            $this->setFlash('success', 'Catégorie supprimée.');
        } else {
            $this->setFlash('error', 'Erreur lors de la suppression.');
        }
        
        $this->redirect('/admin/categories');
    }
    
    public function logout() {
        session_destroy();
        $this->redirect('/admin/login');
    }
}
```

### 2. Vues (Views)

Vous devez créer tous les fichiers de vues dans le dossier `views/`. Voici la structure :

```
views/
├── layout/
│   ├── header.php          # En-tête HTML + Bootstrap
│   ├── nav.php             # Menu de navigation
│   └── footer.php          # Pied de page avec nom/ETU
├── auth/
│   ├── login.php           # Formulaire de connexion
│   └── register.php        # Formulaire d'inscription avec AJAX
├── home/
│   └── index.php           # Liste des objets + recherche
├── objet/
│   ├── mes-objets.php      # Liste de mes objets
│   ├── show.php            # Détails d'un objet
│   ├── create.php          # Formulaire création objet
│   ├── edit.php            # Formulaire édition
│   ├── price-range.php     # Objets dans fourchette prix
│   └── historique.php      # Historique d'un objet
├── proposition/
│   ├── index.php           # Liste des propositions
│   └── echanges.php        # Historique des échanges
├── admin/
│   ├── login.php           # Login admin
│   ├── dashboard.php       # Dashboard avec stats
│   └── categories.php      # Gestion catégories (CRUD)
└── errors/
    └── 404.php             # Page erreur
```

### 3. Assets (CSS/JS)

#### public/.htaccess
```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]
```

#### public/css/style.css
```css
/* Styles personnalisés */
body {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

main {
    flex: 1;
}

footer {
    background: #f8f9fa;
    padding: 20px 0;
    margin-top: auto;
}

.objet-card {
    transition: transform 0.2s;
}

.objet-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.badge-disponible {
    background: #28a745;
}

.badge-en-echange {
    background: #ffc107;
}

.badge-echange {
    background: #6c757d;
}
```

#### public/js/app.js
```javascript
// Validation AJAX pour l'inscription
$(document).ready(function() {
    $('#email').on('blur', function() {
        const email = $(this).val();
        
        $.post('/api/validate/register', {
            field: 'email',
            value: email
        }, function(response) {
            if (!response.valid) {
                $('#email').addClass('is-invalid');
                $('#email-error').text(response.errors.email);
            } else {
                $('#email').removeClass('is-invalid');
                $('#email-error').text('');
            }
        });
    });
});
```

## 📝 Structure de base des vues

Chaque vue doit inclure le header et le footer :

```php
<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/nav.php'; ?>

<main class="container my-5">
    <!-- Contenu de la page -->
</main>

<?php include __DIR__ . '/../layout/footer.php'; ?>
```

## ✅ Checklist finale

- [ ] Tous les contrôleurs créés
- [ ] Toutes les vues créées
- [ ] CSS personnalisé ajouté
- [ ] JavaScript pour validation AJAX
- [ ] .htaccess configuré
- [ ] Footer avec nom et numéro ETU
- [ ] Base de données importée
- [ ] Données de test créées
- [ ] Application testée
```