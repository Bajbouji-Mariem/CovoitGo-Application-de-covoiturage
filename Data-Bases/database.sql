
SHOW DATABASES;

-- Création de la base de données
DROP DATABASE IF EXISTS GovoitGO;
CREATE DATABASE GovoitGO;

USE GovoitGO;

-- Création de la table users
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id_user INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL,
    email VARCHAR(250) NOT NULL,
    password VARCHAR(250) NOT NULL,
    type ENUM('conducteur', 'passager') NOT NULL
);

-- Création de la table trips
DROP TABLE IF EXISTS trips;

CREATE TABLE trips (
    id_trip INT PRIMARY KEY AUTO_INCREMENT,
    id_conducteur INT NOT NULL,
    depart_city VARCHAR(250) NOT NULL,
    arrival_city VARCHAR(250) NOT NULL,
    hour TIME NOT NULL,
    date DATE NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    dispo_seats INT NOT NULL,
    status ENUM('planifié',  'en_cours', 'terminé', 'annulé') NOT NULL ,

    FOREIGN KEY (id_conducteur)
    REFERENCES users(id_user),

    CHECK (price >= 0),
    CHECK (dispo_seats >= 0)
);

-- Création de la table Reservations
DROP TABLE IF EXISTS Reservations;

CREATE TABLE Reservations (
    id_reservation INT PRIMARY KEY AUTO_INCREMENT,
    id_passager INT NOT NULL,
    id_trip INT NOT NULL,
    nombre_seats INT NOT NULL CHECK (nombre_seats > 0),
    date DATE NOT NULL,
    status ENUM('en_attente', 'confirmée',  'refusée','annulée' ) NOT NULL ,

    FOREIGN KEY (id_passager)
    REFERENCES users(id_user),

    FOREIGN KEY (id_trip)
    REFERENCES trips(id_trip)
);

-- Création de la table Reviews
DROP TABLE IF EXISTS Reviews;

CREATE TABLE Reviews (
    id_review INT PRIMARY KEY AUTO_INCREMENT,
    id_reservation INT NOT NULL UNIQUE,
    avis TEXT NOT NULL,
    date DATE NOT NULL,

    FOREIGN KEY (id_reservation)
    REFERENCES Reservations(id_reservation)
);
