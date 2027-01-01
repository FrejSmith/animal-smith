-- Les accents (é, è, à) sont envoyés en UTF-8 : évite les « aprÃ¨s »
SET NAMES utf8mb4;
-- Migration 003 : demandes de réinitialisation du mot de passe (cas d'utilisation « Demander un nouveau mot de passe »).
-- À exécuter UNE fois sur une base déjà créée, APRÈS 001 et 002 (phpMyAdmin > onglet SQL).
-- Le jeton n'est jamais stocké en clair : seulement son empreinte SHA-256.
CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token_hash CHAR(64) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    used_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_resets_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
