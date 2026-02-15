<?php

namespace App\Controllers;

use Flight;

abstract class BaseController {
    protected $config;

    public function __construct() {
        $this->config = require __DIR__ . '/../config/config.php';
        
        // Démarrer la session si elle n'est pas déjà démarrée
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Rendre une vue
     */
    protected function render($view, $data = []) {
        extract($data);
        $viewFile = __DIR__ . '/../../views/' . $view . '.php';
        
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            die("Vue non trouvée: {$view}");
        }
    }

    /**
     * Rediriger vers une URL
     */
    protected function redirect($url) {
        header("Location: {$url}");
        exit;
    }

    /**
     * Retourner une réponse JSON
     */
    protected function json($data, $statusCode = 200) {
        http_response_code($statusCode);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    /**
     * Vérifier si l'utilisateur est connecté
     */
    protected function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    /**
     * Récupérer l'utilisateur connecté
     */
    protected function getCurrentUser() {
        if ($this->isLoggedIn()) {
            return [
                'id' => $_SESSION['user_id'],
                'nom' => $_SESSION['user_nom'] ?? '',
                'prenom' => $_SESSION['user_prenom'] ?? '',
                'email' => $_SESSION['user_email'] ?? ''
            ];
        }
        return null;
    }

    /**
     * Vérifier l'authentification (middleware)
     */
    protected function requireAuth() {
        if (!$this->isLoggedIn()) {
            $this->redirect('/login');
        }
    }

    /**
     * Vérifier si l'utilisateur est admin
     */
    protected function isAdmin() {
        return isset($_SESSION['admin_id']);
    }

    /**
     * Vérifier l'authentification admin (middleware)
     */
    protected function requireAdmin() {
        if (!$this->isAdmin()) {
            $this->redirect('/admin/login');
        }
    }

    /**
     * Gérer l'upload d'un fichier
     */
    protected function handleFileUpload($file, $destination) {
        $uploadDir = $this->config['upload']['path'];
        $uploadUrl = $this->config['upload']['url'];
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        if (!is_dir($uploadDir . $destination)) {
            mkdir($uploadDir . $destination, 0777, true);
        }
        
        $filename = uniqid() . '_' . basename($file['name']);
        $filepath = $uploadDir . $destination . '/' . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return $uploadUrl . $destination . '/' . $filename;
        }
        
        return false;
    }

    /**
     * Valider les données
     */
    protected function validate($data, $rules) {
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            $ruleArray = explode('|', $rule);
            
            foreach ($ruleArray as $r) {
                if ($r === 'required' && empty($data[$field])) {
                    $errors[$field] = "Le champ {$field} est requis.";
                    break;
                }
                
                if (strpos($r, 'min:') === 0 && isset($data[$field])) {
                    $min = (int) substr($r, 4);
                    if (strlen($data[$field]) < $min) {
                        $errors[$field] = "Le champ {$field} doit contenir au moins {$min} caractères.";
                        break;
                    }
                }
                
                if (strpos($r, 'max:') === 0 && isset($data[$field])) {
                    $max = (int) substr($r, 4);
                    if (strlen($data[$field]) > $max) {
                        $errors[$field] = "Le champ {$field} ne doit pas dépasser {$max} caractères.";
                        break;
                    }
                }
                
                if ($r === 'email' && !empty($data[$field])) {
                    if (!filter_var($data[$field], FILTER_VALIDATE_EMAIL)) {
                        $errors[$field] = "Le champ {$field} doit être une adresse email valide.";
                        break;
                    }
                }
                
                if ($r === 'numeric' && !empty($data[$field])) {
                    if (!is_numeric($data[$field])) {
                        $errors[$field] = "Le champ {$field} doit être numérique.";
                        break;
                    }
                }
            }
        }
        
        return $errors;
    }

    /**
     * Définir un message flash
     */
    protected function setFlash($type, $message) {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message
        ];
    }

    /**
     * Récupérer et supprimer le message flash
     */
    protected function getFlash() {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }
}