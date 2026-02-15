<?php

namespace App\Models;

class Categorie extends BaseModel {
    protected $table = 'categories';

    /**
     * Récupérer toutes les catégories avec le nombre d'objets
     */
    public function getAllWithCount() {
        $sql = "SELECT c.*, 
                       COUNT(o.id) as total_objets
                FROM categories c
                LEFT JOIN objets o ON c.id = o.categorie_id
                GROUP BY c.id
                ORDER BY c.nom ASC";
        
        return $this->query($sql);
    }

    /**
     * Vérifier si une catégorie est utilisée
     */
    public function isUsed($id) {
        $sql = "SELECT COUNT(*) as count FROM objets WHERE categorie_id = :id";
        $result = $this->queryOne($sql, ['id' => $id]);
        return $result['count'] > 0;
    }

    /**
     * Récupérer une catégorie avec ses objets
     */
    public function getWithObjets($id, $page = 1, $perPage = 12) {
        $offset = ($page - 1) * $perPage;
        
        $sql = "SELECT o.*, u.nom as user_nom, u.prenom as user_prenom,
                       (SELECT chemin_photo FROM photos_objets WHERE objet_id = o.id ORDER BY ordre LIMIT 1) as photo_principale
                FROM objets o
                JOIN users u ON o.user_id = u.id
                WHERE o.categorie_id = :id AND o.statut = 'disponible'
                ORDER BY o.created_at DESC
                LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id, \PDO::PARAM_INT);
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        $objets = $stmt->fetchAll();
        
        $countSql = "SELECT COUNT(*) as total FROM objets WHERE categorie_id = :id AND statut = 'disponible'";
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute(['id' => $id]);
        $total = $countStmt->fetch()['total'];
        
        return [
            'objets' => $objets,
            'total' => $total,
            'pages' => ceil($total / $perPage)
        ];
    }
}