<?php

namespace App\Models;

class Admin extends BaseModel {
    protected $table = 'admins';

    /**
     * Vérifier les identifiants de connexion admin
     */
    public function login($username, $password) {
        $admin = $this->findWhere('username', $username);
        
        if ($admin && password_verify($password, $admin['password'])) {
            return $admin;
        }
        
        return false;
    }

    /**
     * Statistiques du site
     */
    public function getStatistics() {
        $sql = "SELECT 
                (SELECT COUNT(*) FROM users) as total_users,
                (SELECT COUNT(*) FROM objets) as total_objets,
                (SELECT COUNT(*) FROM propositions WHERE statut = 'accepte') as total_propositions_acceptees,
                (SELECT COUNT(*) FROM echanges) as total_echanges,
                (SELECT COUNT(*) FROM categories) as total_categories";
        
        return $this->queryOne($sql);
    }

    /**
     * Récupérer les derniers utilisateurs inscrits
     */
    public function getRecentUsers($limit = 10) {
        $sql = "SELECT * FROM users ORDER BY date_inscription DESC LIMIT :limit";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Récupérer les derniers échanges
     */
    public function getRecentExchanges($limit = 10) {
        $sql = "SELECT e.*, 
                       u1.nom as user1_nom, u1.prenom as user1_prenom,
                       u2.nom as user2_nom, u2.prenom as user2_prenom,
                       o1.titre as objet1_titre,
                       o2.titre as objet2_titre
                FROM echanges e
                JOIN users u1 ON e.user1_id = u1.id
                JOIN users u2 ON e.user2_id = u2.id
                JOIN objets o1 ON e.objet1_id = o1.id
                JOIN objets o2 ON e.objet2_id = o2.id
                ORDER BY e.date_echange DESC
                LIMIT :limit";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}