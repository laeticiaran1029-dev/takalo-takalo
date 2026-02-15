<?php
// Configuration de l'application Takalo-takalo

return [
    // Configuration de la base de données
    'db' => [
        'host' => 'localhost',
        'name' => 'takalo_takalo',
        'user' => 'root',
        'pass' => '',
        'charset' => 'utf8mb4'
    ],
    
    // Configuration de l'application
    'app' => [
        'name' => 'Takalo-takalo',
        'url' => 'http://localhost/takalo-takalo',
        'timezone' => 'Indian/Antananarivo',
        'debug' => true
    ],
    
    // Configuration des uploads
    'upload' => [
        'path' => __DIR__ . '/../public/uploads/',
        'url' => '/uploads/',
        'max_size' => 5242880, // 5MB
        'allowed_types' => ['jpg', 'jpeg', 'png', 'gif'],
        'max_photos_per_object' => 5
    ],
    
    // Configuration de la session
    'session' => [
        'lifetime' => 7200, // 2 heures
        'cookie_name' => 'takalo_session'
    ],
    
    // Configuration de la pagination
    'pagination' => [
        'per_page' => 12
    ],
    
    // Configuration des prix estimatifs
    'price_range' => [
        'low' => 10,  // ±10%
        'high' => 20  // ±20%
    ]
];