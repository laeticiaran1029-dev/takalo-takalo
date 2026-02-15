<?php

namespace App\Models;

class Objet extends BaseModel {
    protected $table = 'objets';

    /**
     * Récupérer tous les objets disponibles avec pagination et recherche
     */
    public function search($keyword = '', $categorieId = null, $page = 1, $perPage = 12, $excludeUserId = null) {
        $offset = ($page - 1) * $perPage;
        $params = [];
        $where = ["o.statut = 'disponible'"];
        
        if ($excludeUserId) {
            $where[] = "o.user_id != :exclude_user_id";
            $params['exclude_user_id'] = $excludeUserId;
        }
        
        if (!empty($keyword)) {
            $where[] = "(o.titre LIKE :keyword OR o.description LIKE :keyword)";
            $params['keyword'] = "%{$keyword}%";
        }
        
        if ($categorieId) {
            $where[] = "o.categorie_id = :categorie_id";
            $params['categorie_id'] = $categorieId;
        }
        
        $whereClause = implode(' AND ', $where);
        
        $sql = "SELECT o.*, c.nom as categorie_nom, 
                       u.nom as user_nom, u.prenom as user_prenom,
                       (SELECT chemin_photo FROM photos_objets WHERE objet_id = o.id ORDER BY ordre LIMIT 1) as photo_principale
                FROM objets o
                LEFT JOIN categories c ON o.categorie_id = c.id
                LEFT JOIN users u ON o.user_id = u.id
                WHERE {$whereClause}
                ORDER BY o.created_at DESC
                LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(":{$key}", $value);
        }
        $stmt->bindValue(':limit', $perPage, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
        $stmt->execute();
        $objets = $stmt->fetchAll();
        
        $countSql = "SELECT COUNT(*) as total FROM objets o WHERE {$whereClause}";
        $countStmt = $this->db->prepare($countSql);
        foreach ($params as $key => $value) {
            $countStmt->bindValue(":{$key}", $value);
        }
        $countStmt->execute();
        $total = $countStmt->fetch()['total'];
        
        return [
            'objets' => $objets,
            'total' => $total,
            'pages' => ceil($total / $perPage),
            'current_page' => $page
        ];
    }

    /**
     * Récupérer un objet avec tous ses détails
     */
    public function getDetails($id) {
        $sql = "SELECT o.*, c.nom as categorie_nom,
                       u.id as user_id, u.nom as user_nom, u.prenom as user_prenom
                FROM objets o
                LEFT JOIN categories c ON o.categorie_id = c.id
                LEFT JOIN users u ON o.user_id = u.id
                WHERE o.id = :id";
        
        $objet = $this->queryOne($sql, ['id' => $id]);
        
        if ($objet) {
            // Récupérer les photos
            $photosSql = "SELECT * FROM photos_objets WHERE objet_id = :objet_id ORDER BY ordre";
            $objet['photos'] = $this->query($photosSql, ['objet_id' => $id]);
        }
        
        return $objet;
    }

    /**
     * Créer un objet avec photos
     */
    public function createWithPhotos($objetData, $photos = []) {
        $objetId = $this->insert($objetData);
        
        if ($objetId && !empty($photos)) {
            $photoModel = new PhotoObjet();
            foreach ($photos as $index => $photo) {
                $photoModel->insert([
                    'objet_id' => $objetId,
                    'chemin_photo' => $photo,
                    'ordre' => $index
                ]);
            }
        }
        
        // Créer l'historique initial
        if ($objetId) {
            $historiqueModel = new HistoriqueObjet();
            $historiqueModel->insert([
                'objet_id' => $objetId,
                'user_id' => $objetData['user_id']
            ]);
        }
        
        return $objetId;
    }

    /**
     * Récupérer les objets dans une fourchette de prix
     */
    public function getByPriceRange($basePrice, $percentage, $excludeObjetId = null, $excludeUserId = null) {
        $minPrice = $basePrice - ($basePrice * $percentage / 100);
        $maxPrice = $basePrice + ($basePrice * $percentage / 100);
        
        $where = ["o.statut = 'disponible'", "o.prix_estimatif BETWEEN :min_price AND :max_price"];
        $params = ['min_price' => $minPrice, 'max_price' => $maxPrice];
        
        if ($excludeObjetId) {
            $where[] = "o.id != :exclude_objet_id";
            $params['exclude_objet_id'] = $excludeObjetId;
        }
        
        if ($excludeUserId) {
            $where[] = "o.user_id != :exclude_user_id";
            $params['exclude_user_id'] = $excludeUserId;
        }
        
        $whereClause = implode(' AND ', $where);
        
        $sql = "SELECT o.*, c.nom as categorie_nom,
                       u.nom as user_nom, u.prenom as user_prenom,
                       (SELECT chemin_photo FROM photos_objets WHERE objet_id = o.id ORDER BY ordre LIMIT 1) as photo_principale,
                       ROUND(((o.prix_estimatif - :base_price) / :base_price) * 100, 2) as difference_pourcentage
                FROM objets o
                LEFT JOIN categories c ON o.categorie_id = c.id
                LEFT JOIN users u ON o.user_id = u.id
                WHERE {$whereClause}
                ORDER BY ABS(o.prix_estimatif - :base_price)";
        
        $params['base_price'] = $basePrice;
        
        return $this->query($sql, $params);
    }

    /**
     * Changer le statut d'un objet
     */
    public function updateStatut($id, $statut) {
        return $this->update($id, ['statut' => $statut]);
    }

    /**
     * Récupérer l'historique d'un objet
     */
    public function getHistorique($id) {
        $sql = "SELECT h.*, u.nom as user_nom, u.prenom as user_prenom,
                       e.date_echange
                FROM historique_objets h
                JOIN users u ON h.user_id = u.id
                LEFT JOIN echanges e ON h.echange_id = e.id
                WHERE h.objet_id = :objet_id
                ORDER BY h.date_debut DESC";
        
        return $this->query($sql, ['objet_id' => $id]);
    }
}