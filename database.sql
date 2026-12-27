-- Script reconstitué à partir des requêtes du code
CREATE DATABASE IF NOT EXISTS pharmalivedb CHARACTER SET utf8mb4;
USE pharmalivedb;

CREATE TABLE client (
  email_client VARCHAR(100) PRIMARY KEY,
  password_client VARCHAR(255) NOT NULL,
  nom VARCHAR(60), prenom VARCHAR(60), tel VARCHAR(20), adresse VARCHAR(150)
);
CREATE TABLE produit (
  id INT AUTO_INCREMENT PRIMARY KEY,
  libelleProduit VARCHAR(100) NOT NULL,
  prixProduit DECIMAL(8,2) NOT NULL,
  image VARCHAR(255)
);
CREATE TABLE commande (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100), prix DECIMAL(8,2), quantite INT, total DECIMAL(10,2),
  email_com VARCHAR(100)
);
CREATE TABLE mdpreset (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email_mdpReset VARCHAR(100), selector_mdpReset VARCHAR(64),
  token_mdpReset VARCHAR(255), expires_mdpReset VARCHAR(20)
);
INSERT INTO produit (libelleProduit, prixProduit, image) VALUES
  ('Nuxe huile', 200, '../images/nuxehuile.jpg'),
  ('Nuxe very rose', 148, '../images/nuxerose.jpg'),
  ('Déodorant Vichy', 102, '../images/vichydeo.jpg');
