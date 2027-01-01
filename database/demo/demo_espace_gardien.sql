-- Les accents (é, è, à) sont envoyés en UTF-8 : évite les « aprÃ¨s »
SET NAMES utf8mb4;
-- DÉMONSTRATION de l'espace gardien (phpMyAdmin > onglet SQL, en local seulement).
-- 1. Créez 2 comptes sur http://localhost:5173/inscription : un pour le client, un pour le gardien.
-- 2. Remplacez les 2 adresses ci-dessous, puis exécutez.
-- Résultat : le 2e compte devient gardien, et une garde confirmée du client lui est attribuée.
SET @email_client = 'client@exemple.fr';
SET @email_gardien = 'gardien@exemple.fr';

UPDATE users SET role = 'gardien' WHERE email = @email_gardien;
INSERT INTO gardiens (user_id, presentation, actif)
SELECT id, 'Gardienne passionnée, chiens et chats.', 1 FROM users WHERE email = @email_gardien
ON DUPLICATE KEY UPDATE actif = 1;
SET @gardien = (SELECT g.id FROM gardiens g JOIN users u ON u.id = g.user_id WHERE u.email = @email_gardien);

INSERT INTO reservations (user_id, name, email, animal, animal_type, tarif_code, nb_jours, prix_total, status, gardien_id, created_at)
SELECT id, name, email, 'Mistigri', 'chat', 'standard', 4, 180.00, 'confirmed', @gardien, NOW()
FROM users WHERE email = @email_client;
