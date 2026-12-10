-- Création de la base utilisée par le jeu, avec prise en charge des caractères français.
CREATE DATABASE IF NOT EXISTS cyber_reflex CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cyber_reflex;

-- Un compte est identifié par un pseudo unique ; le mot de passe est stocké sous forme de hash.
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Chaque partie ajoute un score lié à son joueur.
CREATE TABLE scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    score INT NOT NULL,
    played_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    -- La suppression d'un compte entraîne aussi la suppression de ses résultats.
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;