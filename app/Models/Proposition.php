<?php

namespace App\Models;

class Proposition extends BaseModel {
    protected $table = 'propositions';

    /**
     * Créer une proposition d'échange
     */
    public function create($data) {
        // Vérifier qu'il n'existe pas déjà une proposition en attente pour ces objets
        $sql = "SELECT COUNT(*) as count FROM propositions 
                WHERE objet_propose_id = :objet_propose_id 
                AND objet_demande_id = :objet_demande_id 
                AND statut = 'en_attente'";
        
        $result = $this->queryOne($sql, [
            'objet_propose_id' => $data['objet_propose_id'],
            'objet_demande_id' => $data['objet_demande_id']
        ]);
        
        if ($result['count'] > 0) {
            return false; // Proposition déjà existante
        }
        
        return $this->insert($data);
    }

    /**
     * Récupérer les propositions reçues par un utilisateur
     */
    public function getReceivedPropositions($userId) {
        $sql = "SELECT p.*, 
                       o_propose.titre as objet_propose_titre, 
                       o_propose.prix_estimatif as objet_propose_prix,
                       (SELECT chemin_photo FROM photos_objets WHERE objet_id = o_propose.id ORDER BY ordre LIMIT 1) as objet_propose_photo,
                       o_demande.titre as objet_demande_titre,
                       o_demande.prix_estimatif as objet_demande_prix,
                       (SELECT chemin_photo FROM photos_objets WHERE objet_id = o_demande.id ORDER BY ordre LIMIT 1) as objet_demande_photo,
                       u.nom as proposant_nom, u.prenom as proposant_prenom
                FROM propositions p
                JOIN objets o_propose ON p.objet_propose_id = o_propose.id
                JOIN objets o_demande ON p.objet_demande_id = o_demande.id
                JOIN users u ON p.user_proposant_id = u.id
                WHERE p.user_receveur_id = :user_id
                ORDER BY p.date_proposition DESC";
        
        return $this->query($sql, ['user_id' => $userId]);
    }

    /**
     * Récupérer les propositions envoyées par un utilisateur
     */
    public function getSentPropositions($userId) {
        $sql = "SELECT p.*, 
                       o_propose.titre as objet_propose_titre,
                       o_propose.prix_estimatif as objet_propose_prix,
                       (SELECT chemin_photo FROM photos_objets WHERE objet_id = o_propose.id ORDER BY ordre LIMIT 1) as objet_propose_photo,
                       o_demande.titre as objet_demande_titre,
                       o_demande.prix_estimatif as objet_demande_prix,
                       (SELECT chemin_photo FROM photos_objets WHERE objet_id = o_demande.id ORDER BY ordre LIMIT 1) as objet_demande_photo,
                       u.nom as receveur_nom, u.prenom as receveur_prenom
                FROM propositions p
                JOIN objets o_propose ON p.objet_propose_id = o_propose.id
                JOIN objets o_demande ON p.objet_demande_id = o_demande.id
                JOIN users u ON p.user_receveur_id = u.id
                WHERE p.user_proposant_id = :user_id
                ORDER BY p.date_proposition DESC";
        
        return $this->query($sql, ['user_id' => $userId]);
    }

    /**
     * Accepter une proposition et créer l'échange
     */
    public function accepter($propositionId) {
        $this->db->beginTransaction();
        
        try {
            // Récupérer la proposition
            $proposition = $this->find($propositionId);
            
            if (!$proposition || $proposition['statut'] != 'en_attente') {
                throw new \Exception("Proposition invalide");
            }
            
            // Mettre à jour le statut de la proposition
            $this->update($propositionId, [
                'statut' => 'accepte',
                'date_reponse' => date('Y-m-d H:i:s')
            ]);
            
            // Créer l'échange
            $echangeModel = new Echange();
            $echangeId = $echangeModel->insert([
                'proposition_id' => $propositionId,
                'objet1_id' => $proposition['objet_propose_id'],
                'objet2_id' => $proposition['objet_demande_id'],
                'user1_id' => $proposition['user_proposant_id'],
                'user2_id' => $proposition['user_receveur_id']
            ]);
            
            // Mettre à jour le statut des objets
            $objetModel = new Objet();
            $objetModel->updateStatut($proposition['objet_propose_id'], 'echange');
            $objetModel->updateStatut($proposition['objet_demande_id'], 'echange');
            
            // Mettre à jour l'historique des objets
            $historiqueModel = new HistoriqueObjet();
            
            // Fermer l'historique actuel de l'objet 1
            $historiqueModel->closeCurrentOwnership($proposition['objet_propose_id']);
            // Créer le nouvel historique de l'objet 1 (nouveau propriétaire)
            $historiqueModel->insert([
                'objet_id' => $proposition['objet_propose_id'],
                'user_id' => $proposition['user_receveur_id'],
                'echange_id' => $echangeId
            ]);
            
            // Fermer l'historique actuel de l'objet 2
            $historiqueModel->closeCurrentOwnership($proposition['objet_demande_id']);
            // Créer le nouvel historique de l'objet 2 (nouveau propriétaire)
            $historiqueModel->insert([
                'objet_id' => $proposition['objet_demande_id'],
                'user_id' => $proposition['user_proposant_id'],
                'echange_id' => $echangeId
            ]);
            
            // Mettre à jour le user_id des objets
            $objetModel->update($proposition['objet_propose_id'], [
                'user_id' => $proposition['user_receveur_id'],
                'statut' => 'disponible'
            ]);
            $objetModel->update($proposition['objet_demande_id'], [
                'user_id' => $proposition['user_proposant_id'],
                'statut' => 'disponible'
            ]);
            
            // Refuser les autres propositions en attente pour ces objets
            $this->refuserAutresPropositions($proposition['objet_propose_id'], $propositionId);
            $this->refuserAutresPropositions($proposition['objet_demande_id'], $propositionId);
            
            $this->db->commit();
            return true;
            
        } catch (\Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    /**
     * Refuser une proposition
     */
    public function refuser($propositionId) {
        return $this->update($propositionId, [
            'statut' => 'refuse',
            'date_reponse' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Refuser automatiquement les autres propositions pour un objet
     */
    private function refuserAutresPropositions($objetId, $excludePropositionId) {
        $sql = "UPDATE propositions 
                SET statut = 'refuse', date_reponse = NOW()
                WHERE (objet_propose_id = :objet_id OR objet_demande_id = :objet_id)
                AND statut = 'en_attente'
                AND id != :exclude_id";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'objet_id' => $objetId,
            'exclude_id' => $excludePropositionId
        ]);
    }

    /**
     * Compter les propositions en attente pour un utilisateur
     */
    public function countPendingByUser($userId) {
        $sql = "SELECT COUNT(*) as count FROM propositions 
                WHERE user_receveur_id = :user_id AND statut = 'en_attente'";
        $result = $this->queryOne($sql, ['user_id' => $userId]);
        return $result['count'];
    }
}