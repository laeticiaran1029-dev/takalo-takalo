-- Sélection de la base
USE takalo_takalo;

-- Création des tables
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    num_etu VARCHAR(50),
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(150) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE objets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    categorie_id INT NOT NULL,
    titre VARCHAR(200) NOT NULL,
    description TEXT,
    prix_estimatif DECIMAL(10,2) NOT NULL,
    statut ENUM('disponible', 'en_echange', 'echange') DEFAULT 'disponible',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (categorie_id) REFERENCES categories(id) ON DELETE RESTRICT
);

CREATE TABLE photos_objets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    objet_id INT NOT NULL,
    chemin_photo VARCHAR(255) NOT NULL,
    ordre INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (objet_id) REFERENCES objets(id) ON DELETE CASCADE
);

CREATE TABLE propositions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    objet_propose_id INT NOT NULL,
    objet_demande_id INT NOT NULL,
    user_proposant_id INT NOT NULL,
    user_receveur_id INT NOT NULL,
    statut ENUM('en_attente','accepte','refuse') DEFAULT 'en_attente',
    message TEXT,
    date_proposition TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_reponse TIMESTAMP NULL,
    FOREIGN KEY (objet_propose_id) REFERENCES objets(id) ON DELETE CASCADE,
    FOREIGN KEY (objet_demande_id) REFERENCES objets(id) ON DELETE CASCADE,
    FOREIGN KEY (user_proposant_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (user_receveur_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE echanges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    proposition_id INT NOT NULL,
    objet1_id INT NOT NULL,
    objet2_id INT NOT NULL,
    user1_id INT NOT NULL,
    user2_id INT NOT NULL,
    date_echange TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (proposition_id) REFERENCES propositions(id),
    FOREIGN KEY (objet1_id) REFERENCES objets(id),
    FOREIGN KEY (objet2_id) REFERENCES objets(id),
    FOREIGN KEY (user1_id) REFERENCES users(id),
    FOREIGN KEY (user2_id) REFERENCES users(id)
);

CREATE TABLE historique_objets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    objet_id INT NOT NULL,
    user_id INT NOT NULL,
    date_debut TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_fin TIMESTAMP NULL,
    echange_id INT NULL,
    FOREIGN KEY (objet_id) REFERENCES objets(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (echange_id) REFERENCES echanges(id) ON DELETE SET NULL
);

-- Insertion des données par défaut
INSERT INTO admins (username, password, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@takalo.mg');

INSERT INTO categories (nom, description) VALUES 
('Vêtements', 'Vêtements et accessoires de mode'),
('Livres', 'Livres, magazines et publications'),
('DVD/Blu-ray', 'Films et séries en format physique'),
('Électronique', 'Appareils électroniques et gadgets'),
('Jeux vidéo', 'Jeux vidéo et consoles'),
('Sport', 'Équipements et accessoires de sport'),
('Mobilier', 'Meubles et décoration'),
('Autres', 'Autres objets divers');

INSERT INTO users (nom, prenom, email, mot_de_passe, num_etu) VALUES 
('Rakoto', 'Jean', 'jean.rakoto@example.mg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ETU001'),
('Rasoa', 'Marie', 'marie.rasoa@example.mg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ETU002'),
('Rabe', 'Paul', 'paul.rabe@example.mg', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ETU003');

INSERT INTO objets (user_id, categorie_id, titre, description, prix_estimatif) VALUES 
(1, 1, 'T-shirt Nike', 'T-shirt Nike taille M, très bon état', 15000),
(1, 2, 'Harry Potter - tome 1', 'Livre en excellent état', 8000),
(2, 3, 'Film Inception DVD', 'DVD en parfait état avec boîtier', 5000),
(2, 4, 'Casque audio Sony', 'Casque bluetooth, bon état', 45000),
(3, 5, 'FIFA 2023 PS4', 'Jeu en excellent état', 35000);
