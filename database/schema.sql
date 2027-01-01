-- Les accents (é, è, à) sont envoyés en UTF-8 : évite les « aprÃ¨s »
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS animal_smith;
USE animal_smith;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(180) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(30) NULL,
    role ENUM('client', 'gardien', 'admin') NOT NULL DEFAULT 'client',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    last_login_at DATETIME NULL DEFAULT NULL
);

INSERT INTO users (name, email, password, phone, role, is_active)
VALUES (
    'Administrateur',
    'admin@animalsmith.com',
    '$2y$12$SndHsmV9gx36PrDaIPsFZeNeqaei2HDNLi4ZrJUvIvsqW.LDAFqde',
    NULL,
    'admin',
    1
)
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    password = VALUES(password),
    phone = VALUES(phone),
    role = VALUES(role),
    is_active = VALUES(is_active);

CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(180) NOT NULL,
    subject VARCHAR(200) NULL,
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied', 'closed') NOT NULL DEFAULT 'new',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_contacts_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- ---------- Tables issues des cas d'utilisation UML (gérer mes animaux, choisir un gardien,
-- ---------- suivre une garde, évaluer un gardien). Créées avant leur écran dans l'application.

-- Réinitialisation du mot de passe : le jeton n'est stocké que sous forme d'empreinte SHA-256
CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token_hash CHAR(64) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    used_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_resets_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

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


-- Grille tarifaire : source officielle des prix (le serveur recalcule le prix à partir d'ici)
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

CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(180) NOT NULL,
    phone VARCHAR(30) NULL,
    animal VARCHAR(100) NOT NULL,
    animal_type VARCHAR(100) NULL,
    preferred_date DATETIME NULL,
    notes TEXT NULL,
    tarif_code VARCHAR(20) NULL,
    gardien_id INT NULL,
    nb_jours INT NULL,
    prix_total DECIMAL(8,2) NULL,
    status ENUM('pending', 'confirmed', 'cancelled', 'done') NOT NULL DEFAULT 'pending',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_reservations_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    CONSTRAINT fk_reservations_tarif FOREIGN KEY (tarif_code) REFERENCES tarifs(code) ON UPDATE CASCADE,
    CONSTRAINT fk_reservations_gardien FOREIGN KEY (gardien_id) REFERENCES gardiens(id) ON DELETE SET NULL,
    CONSTRAINT chk_reservations_jours CHECK (nb_jours IS NULL OR nb_jours BETWEEN 1 AND 60)
);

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

CREATE TABLE IF NOT EXISTS newsletter_subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(180) NOT NULL UNIQUE,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS page_views (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    path VARCHAR(255) NOT NULL,
    query_string VARCHAR(255) NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    referer TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS site_activity_logs (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    action VARCHAR(100) NOT NULL,
    entity_type VARCHAR(100) NULL,
    entity_id INT NULL,
    details JSON NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_site_activity_user (user_id),
    INDEX idx_site_activity_action (action),
    INDEX idx_site_activity_created (created_at),
    CONSTRAINT fk_site_activity_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS user_sessions (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    session_id VARCHAR(128) NOT NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME NULL,
    INDEX idx_user_sessions_session (session_id),
    CONSTRAINT fk_user_sessions_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS admin_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT NULL,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO admin_settings (setting_key, setting_value)
VALUES
    ('site_name', 'Animal Smith'),
    ('maintenance_mode', '0'),
    ('default_admin_email', 'admin@animalsmith.com')
ON DUPLICATE KEY UPDATE
    setting_value = VALUES(setting_value);

SELECT 'Base Animal Smith initialisée avec toutes les tables principales.' AS status;
