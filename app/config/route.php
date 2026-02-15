<?php

// --- ROUTES PUBLIQUES & ACCUEIL ---
Flight::route('GET /', [$homeController, 'index']);
Flight::route('GET /search', [$homeController, 'search']);

// --- AUTHENTIFICATION ---
Flight::route('GET /login', [$authController, 'loginPage']);
Flight::route('POST /login', [$authController, 'login']);
Flight::route('GET /register', [$authController, 'registerPage']);
Flight::route('POST /register', [$authController, 'register']);
Flight::route('GET /logout', [$authController, 'logout']);

// --- GESTION DES OBJETS ---
Flight::route('GET /mes-objets', [$objetController, 'mine']);
Flight::route('GET /objet/create', [$objetController, 'createPage']);
Flight::route('POST /objet/store', [$objetController, 'store']);
Flight::route('GET /objet/@id', [$objetController, 'show']);
Flight::route('POST /objet/update/@id', [$objetController, 'update']);
Flight::route('GET /objet/delete/@id', [$objetController, 'delete']);

// --- ÉCHANGES ---
Flight::route('GET /mes-propositions', [$propController, 'index']);
Flight::route('POST /proposition/create', [$propController, 'create']);
Flight::route('GET /proposition/accepter/@id', [$propController, 'accepter']);
Flight::route('GET /proposition/refuser/@id', [$propController, 'refuser']);

// --- ADMINISTRATION ---
Flight::route('GET /admin/login', [$adminController, 'loginPage']);
Flight::route('POST /admin/login', [$adminController, 'login']);

// Administration groupée
Flight::group('/admin', function() use ($adminController) {
    Flight::route('GET /dashboard', [$adminController, 'dashboard']);
    Flight::route('GET /categories', [$adminController, 'categories']);
    Flight::route('POST /categories/save', [$adminController, 'saveCategorie']);
    Flight::route('GET /categories/delete/@id', [$adminController, 'deleteCategorie']);
});