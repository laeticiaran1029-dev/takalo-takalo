<?php

namespace App\Controllers;

use App\Models\Admin;
use App\Models\Categorie;
use Flight; // Importation de Flight si nécessaire pour certaines redirections

class AdminController extends BaseController {
    
    // ... tes méthodes login et dashboard sont parfaites ...

    public function categories() {
        $this->requireAdmin();
        
        $categorieModel = new Categorie();
        // Utilisation de getAll() ou getAllWithCount()
        $categories = $categorieModel->getAll(); 
        
        $this->render('admin/categories', [
            'categories' => $categories,
            'flash' => $this->getFlash()
        ]);
    }

    /**
     * Méthode unique pour Sauvegarder (Créer ou Modifier)
     */
    public function saveCategorie() {
        $this->requireAdmin();
        
        $id = $_POST['id'] ?? null;
        $data = [
            'nom' => $_POST['nom'] ?? '',
            'description' => $_POST['description'] ?? '' // Optionnel selon ton schéma
        ];

        $categorieModel = new Categorie();

        if (!empty($id)) {
            // Modification
            $success = $categorieModel->update($id, $data);
            $message = "Catégorie mise à jour.";
        } else {
            // Création
            $success = $categorieModel->insert($data);
            $message = "Nouvelle catégorie ajoutée.";
        }

        if ($success) {
            $this->setFlash('success', $message);
        } else {
            $this->setFlash('error', "Une erreur est survenue lors de l'enregistrement.");
        }
        
        $this->redirect('/admin/categories');
    }

    public function deleteCategorie($id) {
        $this->requireAdmin();
        
        $categorieModel = new Categorie();
        
        // Sécurité : on vérifie si la catégorie n'est pas liée à des objets
        // avant de supprimer (important pour l'intégrité de la DB)
        if (method_exists($categorieModel, 'isUsed') && $categorieModel->isUsed($id)) {
            $this->setFlash('error', 'Impossible de supprimer : des objets appartiennent à cette catégorie.');
        } else {
            if ($categorieModel->delete($id)) {
                $this->setFlash('success', 'Catégorie supprimée avec succès.');
            } else {
                $this->setFlash('error', 'Erreur lors de la suppression.');
            }
        }
        
        $this->redirect('/admin/categories');
    }
}