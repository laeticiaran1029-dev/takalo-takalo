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