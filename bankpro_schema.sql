CREATE DATABASE IF NOT EXISTS bankpro CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bankpro;

CREATE TABLE IF NOT EXISTS utilisateur (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    login VARCHAR(100) NOT NULL UNIQUE,
    motdepasse VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'agent'
);

CREATE TABLE IF NOT EXISTS client (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(30),
    email VARCHAR(150),
    adresse TEXT
);

CREATE TABLE IF NOT EXISTS compte (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(50) NOT NULL UNIQUE,
    type VARCHAR(50) NOT NULL,
    solde DECIMAL(15,2) NOT NULL DEFAULT 0,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_client INT NOT NULL,
    FOREIGN KEY (id_client) REFERENCES client(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    `type` VARCHAR(50) NOT NULL,
    montant DECIMAL(15,2) NOT NULL,
    date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_compte INT NOT NULL,
    FOREIGN KEY (id_compte) REFERENCES compte(id) ON DELETE CASCADE
);

INSERT INTO utilisateur (nom, login, motdepasse, role) VALUES
('Administrateur', 'admin', '$2b$12$NWWlZSdM72/YT1hmxoa4ke/ztHMKht0g6thYUtIHduQtMf3.gWcjC', 'admin'),
('Jean Agent', 'agent', '$2b$12$NWWlZSdM72/YT1hmxoa4ke/ztHMKht0g6thYUtIHduQtMf3.gWcjC', 'agent');
