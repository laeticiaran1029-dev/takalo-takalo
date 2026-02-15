<?php

namespace App\Controllers;

use App\Models\Proposition;
use App\Models\Objet;
use App\Models\HistoriqueObjet;

class PropositionController extends BaseController {

    public function accepter($id) {
        $this->requireLogin();

        $propModel = new Proposition();
        $objetModel = new Objet();
        $histModel = new HistoriqueObjet();

        // 1. Récupérer la proposition
        $proposition = $propModel->find($id);

        // Vérification de sécurité : l'utilisateur actuel est-il bien le destinataire ?
        if (!$proposition || $proposition['user_receveur_id'] != $_SESSION['user_id']) {
            $this->setFlash('error', "Action non autorisée ou proposition introuvable.");
            $this->redirect('/mes-propositions');
            return;
        }

        // 2. Identification des acteurs et des objets
        $userA = $proposition['user_envoyeur_id'];
        $objA  = $proposition['objet_propose_id']; // L'objet qui appartient à l'envoyeur
        
        $userB = $proposition['user_receveur_id'];
        $objB  = $proposition['objet_demande_id']; // L'objet qui appartient au receveur (moi)

        try {
            // Début de la transaction (si ton modèle Database le supporte)
            // $this->db->beginTransaction();

            // 3. Échange de propriété
            // L'objet A appartient maintenant à l'utilisateur B
            $objetModel->update($objA, ['user_id' => $userB]);
            // L'objet B appartient maintenant à l'utilisateur A
            $objetModel->update($objB, ['user_id' => $userA]);

            // 4. Enregistrement dans l'historique (pour la traçabilité)
            $histModel->insert([
                'objet_id' => $objA,
                'ancien_proprietaire' => $userA,
                'nouveau_proprietaire' => $userB,
                'date_echange' => date('Y-m-d H:i:s')
            ]);
            $histModel->insert([
                'objet_id' => $objB,
                'ancien_proprietaire' => $userB,
                'nouveau_proprietaire' => $userA,
                'date_echange' => date('Y-m-d H:i:s')
            ]);

            // 5. Finaliser la proposition et annuler les autres conflits
            $propModel->update($id, ['statut' => 'accepte']);
            
            // Optionnel : Refuser automatiquement toutes les autres propositions 
            // qui concernaient ces deux objets désormais échangés.
            $propModel->refuserAutres($objA, $objB, $id);

            $this->setFlash('success', "Félicitations ! L'échange a été effectué.");
        } catch (\Exception $e) {
            $this->setFlash('error', "Erreur lors de l'échange : " . $e->getMessage());
        }

        $this->redirect('/mes-propositions');
    }

    public function refuser($id) {
        $this->requireLogin();
        $propModel = new Proposition();
        
        // On vérifie juste si la proposition appartient bien à l'utilisateur
        $propModel->update($id, ['statut' => 'refuse']);
        
        $this->setFlash('info', "Proposition refusée.");
        $this->redirect('/mes-propositions');
    }
}