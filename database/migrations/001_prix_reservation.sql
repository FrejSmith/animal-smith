-- Les accents (é, è, à) sont envoyés en UTF-8 : évite les « aprÃ¨s »
SET NAMES utf8mb4;
-- Migration : à exécuter UNE fois sur une base déjà créée (phpMyAdmin > onglet SQL).
-- Une base neuve n'en a pas besoin : schema.sql contient déjà tout cela.

-- 1. Grille tarifaire en base : source officielle des prix
CREATE TABLE IF NOT EXISTS tarifs (
    code VARCHAR(20) PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prix DECIMAL(8,2) NOT NULL,
    unite VARCHAR(30) NOT NULL,
    forfait TINYINT(1) NOT NULL DEFAULT 0,
    description VARCHAR(255) NULL,
    CONSTRAINT chk_tarifs_prix CHECK (prix >= 0)
);

INSERT INTO tarifs (code, nom, prix, unite, forfait, description) VALUES
    ('visite', 'Visite', 25.00, 'par visite', 0, 'Pour un contrôle, promenade courte et temps de jeu.'),
    ('standard', 'Garde standard', 45.00, 'par jour', 0, 'Pour un séjour de qualité, avec suivi quotidien.'),
    ('weekend', 'Garde week-end', 90.00, 'forfait', 1, 'Pour le week-end complet, avec soins et attention.')
ON DUPLICATE KEY UPDATE nom = VALUES(nom), prix = VALUES(prix), unite = VALUES(unite), forfait = VALUES(forfait), description = VALUES(description);

-- 2. La réservation garde le tarif choisi, le nombre de jours et le prix calculé par le serveur
ALTER TABLE reservations
    ADD COLUMN tarif_code VARCHAR(20) NULL AFTER notes,
    ADD COLUMN nb_jours INT NULL AFTER tarif_code,
    ADD COLUMN prix_total DECIMAL(8,2) NULL AFTER nb_jours,
    ADD CONSTRAINT fk_reservations_tarif FOREIGN KEY (tarif_code) REFERENCES tarifs(code) ON UPDATE CASCADE,
    ADD CONSTRAINT chk_reservations_jours CHECK (nb_jours IS NULL OR nb_jours BETWEEN 1 AND 60);
