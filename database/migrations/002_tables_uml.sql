-- Les accents (é, è, à) sont envoyés en UTF-8 : évite les « aprÃ¨s »
SET NAMES utf8mb4;
-- Migration 002 : tables issues des cas d'utilisation UML.
-- À exécuter UNE fois sur une base déjà créée, APRÈS 001 (phpMyAdmin > onglet SQL).

ALTER TABLE users MODIFY role ENUM('client', 'gardien', 'admin') NOT NULL DEFAULT 'client';

-- Tables issues des cas d'utilisation UML (gérer mes animaux, choisir un gardien,
-- suivre une garde, évaluer un gardien). Créées avant leur écran dans l'application.

-- Espèces acceptées par la plateforme
CREATE TABLE IF NOT EXISTS especes (
    code VARCHAR(20) PRIMARY KEY,
    libelle VARCHAR(50) NOT NULL
);

INSERT INTO especes (code, libelle) VALUES ('chien', 'Chien'), ('chat', 'Chat'), ('lapin', 'Lapin')
ON DUPLICATE KEY UPDATE libelle = VALUES(libelle);

-- Profil gardien : un utilisateur (rôle gardien) a au plus un profil
CREATE TABLE IF NOT EXISTS gardiens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    presentation TEXT NULL,
    actif TINYINT(1) NOT NULL DEFAULT 1,
    CONSTRAINT fk_gardiens_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Association n-n : un gardien accepte une ou plusieurs espèces
CREATE TABLE IF NOT EXISTS gardien_especes (
    gardien_id INT NOT NULL,
    espece_code VARCHAR(20) NOT NULL,
    PRIMARY KEY (gardien_id, espece_code),
    CONSTRAINT fk_ge_gardien FOREIGN KEY (gardien_id) REFERENCES gardiens(id) ON DELETE CASCADE,
    CONSTRAINT fk_ge_espece FOREIGN KEY (espece_code) REFERENCES especes(code)
);

-- Animaux d'un propriétaire
CREATE TABLE IF NOT EXISTS animaux (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    espece_code VARCHAR(20) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    date_naissance DATE NULL,
    besoins TEXT NULL,
    CONSTRAINT fk_animaux_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_animaux_espece FOREIGN KEY (espece_code) REFERENCES especes(code)
);


ALTER TABLE reservations
    ADD COLUMN gardien_id INT NULL AFTER tarif_code,
    ADD CONSTRAINT fk_reservations_gardien FOREIGN KEY (gardien_id) REFERENCES gardiens(id) ON DELETE SET NULL;

-- Association n-n : une réservation concerne un ou plusieurs animaux enregistrés
CREATE TABLE IF NOT EXISTS reservation_animaux (
    reservation_id INT NOT NULL,
    animal_id INT NOT NULL,
    PRIMARY KEY (reservation_id, animal_id),
    CONSTRAINT fk_ra_reservation FOREIGN KEY (reservation_id) REFERENCES reservations(id) ON DELETE CASCADE,
    CONSTRAINT fk_ra_animal FOREIGN KEY (animal_id) REFERENCES animaux(id) ON DELETE CASCADE
);

-- Avis : une réservation terminée donne lieu à au plus un avis (évaluer un gardien)
CREATE TABLE IF NOT EXISTS avis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reservation_id INT NOT NULL UNIQUE,
    note TINYINT NOT NULL,
    commentaire TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_avis_reservation FOREIGN KEY (reservation_id) REFERENCES reservations(id) ON DELETE CASCADE,
    CONSTRAINT chk_avis_note CHECK (note BETWEEN 1 AND 5)
);

-- Nouvelles et photos envoyées par le gardien pendant la garde (suivre une garde)
CREATE TABLE IF NOT EXISTS nouvelles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reservation_id INT NOT NULL,
    message TEXT NOT NULL,
    photo_url VARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_nouvelles_reservation FOREIGN KEY (reservation_id) REFERENCES reservations(id) ON DELETE CASCADE
);
