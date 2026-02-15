<?php

namespace App\Models;

class User extends BaseModel {
    protected $table = 'users';

    /**
     * Vérifier les identifiants de connexion
     */
    public function login($email, $password) {
        $user = $this->findWhere('email', $email);
        
        if ($user && password_verify($password, $user['mot_de_passe'])) {
            return $user;
        }
        
        return false;
    }

    /**
     * Enregistrer un nouvel utilisateur
     */
    public function register($data) {
        // Hasher le mot de passe
        $data['mot_de_passe'] = password_hash($data['mot_de_passe'], PASSWORD_DEFAULT);
        
        return $this->insert($data);
    }

    /**
     * Vérifier si un email existe déjà
     */
    public function emailExists($email, $excludeId = null) {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE email = :email";
        $params = ['email' => $email];
        
        if ($excludeId) {
            $sql .= " AND id != :id";
            $params['id'] = $excludeId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        
        return $result['count'] > 0;
    }

    /**
     * Récupérer les objets d'un utilisateur
     */
    public function getObjets($userId) {
        $sql = "SELECT o.*, c.nom as categorie_nom, 
                       (SELECT chemin_photo FROM photos_objets WHERE objet_id = o.id ORDER BY ordre LIMIT 1) as photo_principale
                FROM objets o
                LEFT JOIN categories c ON o.categorie_id = c.id
                WHERE o.user_id = :user_id
                ORDER BY o.created_at DESC";
        
        return $this->query($sql, ['user_id' => $userId]);
    }

    /**
     * Récupérer les statistiques d'un utilisateur
     */
    public function getStats($userId) {
        $sql = "SELECT 
                (SELECT COUNT(*) FROM objets WHERE user_id = :user_id) as total_objets,
                (SELECT COUNT(*) FROM propositions WHERE user_proposant_id = :user_id OR user_receveur_id = :user_id) as total_propositions,
                (SELECT COUNT(*) FROM echanges WHERE user1_id = :user_id OR user2_id = :user_id) as total_echanges";
        
        return $this->queryOne($sql, ['user_id' => $userId]);
    }
}