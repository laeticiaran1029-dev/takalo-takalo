<?php

namespace App\Controllers;

use App\Models\User;

class AuthController extends BaseController {
    
    /**
     * Page d'inscription
     */
    public function registerPage() {
        if ($this->isLoggedIn()) {
            $this->redirect('/');
        }
        
        $this->render('auth/register', [
            'flash' => $this->getFlash()
        ]);
    }

    /**
     * Traiter l'inscription
     */
    public function register() {
        if ($this->isLoggedIn()) {
            $this->redirect('/');
        }
        
        $data = [
            'nom' => $_POST['nom'] ?? '',
            'prenom' => $_POST['prenom'] ?? '',
            'email' => $_POST['email'] ?? '',
            'mot_de_passe' => $_POST['mot_de_passe'] ?? '',
            'mot_de_passe_confirm' => $_POST['mot_de_passe_confirm'] ?? '',
            'num_etu' => $_POST['num_etu'] ?? ''
        ];
        
        // Validation
        $errors = $this->validate($data, [
            'nom' => 'required|min:2|max:100',
            'prenom' => 'required|min:2|max:100',
            'email' => 'required|email',
            'mot_de_passe' => 'required|min:6',
            'num_etu' => 'required'
        ]);
        
        // Vérifier la confirmation du mot de passe
        if ($data['mot_de_passe'] !== $data['mot_de_passe_confirm']) {
            $errors['mot_de_passe_confirm'] = "Les mots de passe ne correspondent pas.";
        }
        
        // Vérifier si l'email existe déjà
        $userModel = new User();
        if ($userModel->emailExists($data['email'])) {
            $errors['email'] = "Cet email est déjà utilisé.";
        }
        
        if (!empty($errors)) {
            $this->render('auth/register', [
                'errors' => $errors,
                'old' => $data
            ]);
            return;
        }
        
        // Créer l'utilisateur
        unset($data['mot_de_passe_confirm']);
        $userId = $userModel->register($data);
        
        if ($userId) {
            $this->setFlash('success', 'Inscription réussie ! Vous pouvez maintenant vous connecter.');
            $this->redirect('/login');
        } else {
            $this->setFlash('error', 'Une erreur est survenue lors de l\'inscription.');
            $this->redirect('/register');
        }
    }

    /**
     * Page de connexion
     */
    public function loginPage() {
        if ($this->isLoggedIn()) {
            $this->redirect('/');
        }
        
        $this->render('auth/login', [
            'flash' => $this->getFlash()
        ]);
    }

    /**
     * Traiter la connexion
     */
    public function login() {
        if ($this->isLoggedIn()) {
            $this->redirect('/');
        }
        
        $email = $_POST['email'] ?? '';
        $password = $_POST['mot_de_passe'] ?? '';
        
        // Validation
        $errors = $this->validate([
            'email' => $email,
            'mot_de_passe' => $password
        ], [
            'email' => 'required|email',
            'mot_de_passe' => 'required'
        ]);
        
        if (!empty($errors)) {
            $this->render('auth/login', [
                'errors' => $errors,
                'old' => ['email' => $email]
            ]);
            return;
        }
        
        // Vérifier les identifiants
        $userModel = new User();
        $user = $userModel->login($email, $password);
        
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_prenom'] = $user['prenom'];
            $_SESSION['user_email'] = $user['email'];
            
            $this->redirect('/');
        } else {
            $this->render('auth/login', [
                'errors' => ['general' => 'Email ou mot de passe incorrect.'],
                'old' => ['email' => $email]
            ]);
        }
    }

    /**
     * Déconnexion
     */
    public function logout() {
        session_destroy();
        $this->redirect('/login');
    }

    /**
     * Validation AJAX pour l'inscription
     */
    public function validateRegister() {
        $field = $_POST['field'] ?? '';
        $value = $_POST['value'] ?? '';
        
        $errors = [];
        $userModel = new User();
        
        switch ($field) {
            case 'email':
                if (empty($value)) {
                    $errors['email'] = 'L\'email est requis.';
                } elseif (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors['email'] = 'L\'email n\'est pas valide.';
                } elseif ($userModel->emailExists($value)) {
                    $errors['email'] = 'Cet email est déjà utilisé.';
                }
                break;
                
            case 'mot_de_passe':
                if (empty($value)) {
                    $errors['mot_de_passe'] = 'Le mot de passe est requis.';
                } elseif (strlen($value) < 6) {
                    $errors['mot_de_passe'] = 'Le mot de passe doit contenir au moins 6 caractères.';
                }
                break;
        }
        
        $this->json([
            'valid' => empty($errors),
            'errors' => $errors
        ]);
    }

    //validation d'email
// public function validateEmail() {
//     $email = Flight::request()->data->value;
//     $userModel = new User();
//     $exists = $userModel->findByEmail($email);
//     Flight::json(['valid' => !$exists, 'errors' => $exists ? ['email' => 'Email déjà utilisé'] : []]);
// }
}