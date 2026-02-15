<?php

namespace App\Controllers;

use App\Models\Objet;
use App\Models\PhotoObjet;
use App\Models\Categorie;

class ObjetController extends BaseController {

    public function store() {
        $this->requireLogin(); // Sécurité : l'utilisateur doit être connecté

        $userId = $_SESSION['user_id'];
        $data = [
            'user_id' => $userId,
            'categorie_id' => $_POST['categorie_id'],
            'titre' => $_POST['titre'],
            'description' => $_POST['description'],
            'prix_estimatif' => $_POST['prix_estimatif'],
            'status' => 'disponible'
        ];

        $objetModel = new Objet();
        $objetId = $objetModel->insert($data); // Supposons que insert() retourne l'ID généré

        if ($objetId) {
            $this->handleUploads($objetId);
            $this->setFlash('success', 'Objet publié avec succès !');
            $this->redirect('/mes-objets');
        } else {
            $this->setFlash('error', 'Erreur lors de la création de l\'objet.');
            $this->redirect('/objet/create');
        }
    }

    public function update($id) {
        $this->requireLogin();
        
        $objetModel = new Objet();
        $objet = $objetModel->find($id);

        // Vérification de propriété
        if ($objet['user_id'] != $_SESSION['user_id']) {
            $this->setFlash('error', 'Action non autorisée.');
            $this->redirect('/mes-objets');
        }

        $data = [
            'categorie_id' => $_POST['categorie_id'],
            'titre' => $_POST['titre'],
            'description' => $_POST['description'],
            'prix_estimatif' => $_POST['prix_estimatif']
        ];

        if ($objetModel->update($id, $data)) {
            // Si de nouvelles photos sont envoyées
            if (!empty($_FILES['photos']['name'][0])) {
                $this->handleUploads($id);
            }
            $this->setFlash('success', 'Mise à jour effectuée.');
        }

        $this->redirect('/mes-objets');
    }

    /**
     * Logique de traitement des fichiers (Upload multiple)
     */
    private function handleUploads($objetId) {
        $files = $_FILES['photos'];
        $uploadDir = 'uploads/objets/';
        
        // Créer le dossier s'il n'existe pas
        if (!is_dir('public/' . $uploadDir)) {
            mkdir('public/' . $uploadDir, 0777, true);
        }

        $photoModel = new PhotoObjet();

        for ($i = 0; $i < count($files['name']); $i++) {
            if ($files['error'][$i] === UPLOAD_ERR_OK) {
                $tmpName = $files['tmp_name'][$i];
                
                // Générer un nom de fichier unique pour éviter les écrasements
                $extension = pathinfo($files['name'][$i], PATHINFO_EXTENSION);
                $newName = 'img_' . $objetId . '_' . time() . '_' . $i . '.' . $extension;
                $destination = 'public/' . $uploadDir . $newName;

                if (move_uploaded_file($tmpName, $destination)) {
                    // Enregistrer le chemin relatif dans la DB
                    $photoModel->insert([
                        'objet_id' => $objetId,
                        'url' => '/' . $uploadDir . $newName
                    ]);
                }
            }
        }
    }
}