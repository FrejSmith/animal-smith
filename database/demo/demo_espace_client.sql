-- Les accents (é, è, à) sont envoyés en UTF-8 : évite les « aprÃ¨s »
SET NAMES utf8mb4;
-- DÉMONSTRATION de l'espace client (à lancer dans phpMyAdmin > onglet SQL, en local seulement).
-- 1. Créez d'abord votre compte sur http://localhost:5173/inscription
-- 2. Remplacez l'adresse ci-dessous par celle de votre compte, puis exécutez.
-- Résultat : une réservation confirmée et 3 nouvelles avec photo, comme si un gardien les avait publiées.
SET @email = 'votre.adresse@exemple.fr';
SET @client = (SELECT id FROM users WHERE email = @email);

INSERT INTO reservations (user_id, name, email, animal, animal_type, tarif_code, nb_jours, prix_total, status, created_at)
SELECT id, name, email, 'Rex', 'chien', 'standard', 3, 135.00, 'confirmed', NOW() - INTERVAL 2 DAY
FROM users WHERE id = @client;
SET @resa = LAST_INSERT_ID();

INSERT INTO nouvelles (reservation_id, message, photo_url, created_at) VALUES
(@resa, 'Rex a fait une belle promenade ce matin, il a beaucoup couru !', '/assets/galerie/chien-2.jpg', NOW() - INTERVAL 1 DAY),
(@resa, 'Sieste au soleil après le repas. Tout va bien.', '/assets/galerie/chien-1.jpg', NOW() - INTERVAL 20 HOUR),
(@resa, 'Rencontre avec un copain pendant la balade du soir.', '/assets/galerie/chien-3.jpg', NOW() - INTERVAL 3 HOUR);
