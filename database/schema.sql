
DROP DATABASE IF EXISTS espace_member_db;

CREATE DATABASE espace_member_db
CHARACTER SET utf8mb4;

USE espace_member_db;

CREATE TABLE IF NOT EXISTS centres(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    ville VARCHAR(100) NOT NULL,
    admin_id INT NULL
    
);
CREATE TABLE IF NOT EXISTS members(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL ,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    isAdmin BOOLEAN DEFAULT FALSE,
    password VARCHAR(255) NOT NULL
    

);




CREATE TABLE IF NOT EXISTS formations(
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    members_id INT NOT NULL,
    centres_id INT NOT NULL,
    Foreign Key (members_id) REFERENCES members(id),
    Foreign Key (centres_id) REFERENCES centres(id)

);

INSERT INTO formations(nom,centres_id) 
VALUES('Développement web',1),
('Design graphique',1),
('Data',1),
('Cybersécurité',1)


CREATE TABLE IF NOT EXISTS logs(
    id INT AUTO_INCREMENT PRIMARY KEY,
    date_logs DATETIME DEFAULT CURRENT_TIMESTAMP,
    members_id INT NOT NULL,
    Foreign Key (members_id) REFERENCES members(id)
);


