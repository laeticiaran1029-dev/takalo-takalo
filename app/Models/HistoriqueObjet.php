<?php

namespace App\Models;

class HistoriqueObjet extends BaseModel {
    protected $table = 'historique_objets';

    /**
     * Fermer la propriété actuelle d'un objet
     */
    public function closeCurrentOwnership($objetId) {
        $sql = "UPDATE {$this->table} 
                SET date_fin = NOW() 
                WHERE objet_id = :objet_id AND date_fin IS NULL";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['objet_id' => $objetId]);
    }

    /**
     * Récupérer l'historique complet d'un objet
     */
    public function getHistoryByObjet($objetId) {
        $sql = "SELECT h.*, 
                       u.nom as user_nom, u.prenom as user_prenom,
                       e.date_echange
                FROM {$this->table} h
                JOIN users u ON h.user_id = u.id
                LEFT JOIN echanges e ON h.echange_id = e.id
                WHERE h.objet_id = :objet_id
                ORDER BY h.date_debut DESC";
        
        return $this->query($sql, ['objet_id' => $objetId]);
    }

    /**
     * Récupérer le propriétaire actuel d'un objet
     */
    public function getCurrentOwner($objetId) {
        $sql = "SELECT h.*, u.nom as user_nom, u.prenom as user_prenom
                FROM {$this->table} h
                JOIN users u ON h.user_id = u.id
                WHERE h.objet_id = :objet_id AND h.date_fin IS NULL
                LIMIT 1";
        
        return $this->queryOne($sql, ['objet_id' => $objetId]);
    }
}