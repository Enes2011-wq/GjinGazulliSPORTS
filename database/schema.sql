CREATE DATABASE IF NOT EXISTS rezervimi_terreneve;
USE rezervimi_terreneve;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user'
);

CREATE TABLE IF NOT EXISTS terrenet (
    id INT AUTO_INCREMENT PRIMARY KEY,
    emri_terrenit VARCHAR(100) NOT NULL UNIQUE,
    lloji_sportit VARCHAR(50) NOT NULL,
    kapaciteti INT NOT NULL CHECK (kapaciteti >= 2 AND kapaciteti <= 24),
    cmimi_per_ore DECIMAL(10,2) NOT NULL CHECK (cmimi_per_ore > 0)
);

CREATE TABLE IF NOT EXISTS terminet (
    id INT AUTO_INCREMENT PRIMARY KEY,
    terreni_id INT NOT NULL,
    data DATE NOT NULL,
    ora TIME NOT NULL,
    statusi VARCHAR(20) NOT NULL DEFAULT 'I lire',
    rezervuesi VARCHAR(100) DEFAULT '',
    FOREIGN KEY (terreni_id) REFERENCES terrenet(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS rezervimet (
    id INT AUTO_INCREMENT PRIMARY KEY,
    termin_id INT NOT NULL UNIQUE,
    user_id INT NOT NULL,
    data_rezervimit TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (termin_id) REFERENCES terminet(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS lojtaret (
    id INT AUTO_INCREMENT PRIMARY KEY,
    termin_id INT NOT NULL,
    ekipi VARCHAR(20) NOT NULL DEFAULT 'Ekipi A',
    emri_lojtarit VARCHAR(100) NOT NULL,
    pozita VARCHAR(50) NOT NULL DEFAULT 'Lojtar',
    FOREIGN KEY (termin_id) REFERENCES terminet(id) ON DELETE CASCADE
);
