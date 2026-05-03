-- Créer la base de données MySQL pour le portail client
CREATE DATABASE IF NOT EXISTS portail_sage_client 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

-- Utiliser la base de données
USE portail_sage_client;

-- Afficher un message de confirmation
SELECT 'Base de données portail_sage_client créée avec succès !' AS message;
