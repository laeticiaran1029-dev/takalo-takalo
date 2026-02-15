<?php

namespace App\Models;

class Echange extends BaseModel {
    protected $table = 'echanges';

    /**
     * Récupérer l'historique des échanges d'un utilisateur
     */
    public function getByUser($userId) {
        $sql = "SELECT e.*, 
                       o1.titre as objet1_titre,
                       o1.prix_estimatif as objet1_prix,
                       (SELECT chemin_photo FROM photos_objets WHERE objet_id = o1.id ORDER BY ordre LIMIT 1) as objet1_photo,
                       o2.titre as objet2_titre,
                       o2.prix_estimatif as objet2_prix,
                       (SELECT chemin_photo FROM photos_objets WHERE objet_id = o2.id ORDER BY ordre LIMIT 1) as objet2_photo,
                       u1.nom as user1_nom, u1.prenom as user1_prenom,
                       u2.nom as user2_nom, u2.prenom as user2_prenom
                FROM echanges e
                JOIN objets o1 ON e.objet1_id = o1.id
                JOIN objets o2 ON e.objet2_id = o2.id
                JOIN users u1 ON e.user1_id = u1.id
                JOIN users u2 ON e.user2_id = u2.id
                WHERE e.user1_id = :user_id OR e.user2_id = :user_id
                ORDER BY e.date_echange DESC";
        
        return $this->query($sql, ['user_id' => $userId]);
    }

    /**
     * Récupérer les détails d'un échange
     */
    public function getDetails($id) {
        $sql = "SELECT e.*, 
                       o1.titre as objet1_titre, o1.description as objet1_description, o1.prix_estimatif as objet1_prix,
                       o2.titre as objet2_titre, o2.description as objet2_description, o2.prix_estimatif as objet2_prix,
                       u1.nom as user1_nom, u1.prenom as user1_prenom, u1.email as user1_email,
                       u2.nom as user2_nom, u2.prenom as user2_prenom, u2.email as user2_email,
                       c1.nom as objet1_categorie,
                       c2.nom as objet2_categorie
                FROM echanges e
                JOIN objets o1 ON e.objet1_id = o1.id
                JOIN objets o2 ON e.objet2_id = o2.id
                JOIN users u1 ON e.user1_id = u1.id
                JOIN users u2 ON e.user2_id = u2.id
                LEFT JOIN categories c1 ON o1.categorie_id = c1.id
                LEFT JOIN categories c2 ON o2.categorie_id = c2.id
                WHERE e.id = :id";
        
        return $this->queryOne($sql, ['id' => $id]);
    }
}