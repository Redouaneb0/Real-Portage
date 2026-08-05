-- ============================================
-- SEED.SQL - Données de démarrage
-- Real Portage
-- ============================================

-- Paramètres email (Mailpit en local, aucune valeur sensible)
DELETE FROM parametres_mail;
ALTER TABLE parametres_mail AUTO_INCREMENT = 1;

INSERT INTO parametres_mail (cle, valeur) VALUES
('smtp_host', '127.0.0.1'),
('smtp_port', '1025'),
('smtp_user', ''),
('smtp_pass', ''),
('smtp_secure', ''),
('smtp_from_email', 'no-reply@realportage.fr'),
('smtp_from_name', 'Real Portage');

-- users/profils : volontairement vide, création via register.php (mot de passe hashé par le code, jamais en dur ici)
-- apprenants, formations, modules, creneaux, inscriptions : à alimenter via le dashboard admin une fois fonctionnel