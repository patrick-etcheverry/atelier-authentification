-- Réinitialisation de la table utilisateurs pour la version 12
-- Cette version introduit la réinitialisation du mot de passe.

-- Suppression de la table existante si elle existe déjà
DROP TABLE IF EXISTS utilisateurs;

-- Création de la table utilisateurs pour la version 12
CREATE TABLE utilisateurs (
    identifiant INT AUTO_INCREMENT PRIMARY KEY,            -- Identifiant unique de l'utilisateur
    email VARCHAR(255) NOT NULL UNIQUE,                     -- Adresse email unique de l'utilisateur
    password VARCHAR(255) NOT NULL,                         -- Mot de passe haché avec salage automatique
    tentatives_echouees INT DEFAULT 0 NOT NULL,             -- Nombre de tentatives de connexion échouées
    date_dernier_echec_connexion DATETIME DEFAULT NULL,     -- Date et heure du dernier échec de connexion (UTC)
    statut_compte ENUM('actif', 'desactive') DEFAULT 'actif', -- Statut du compte
    role ENUM('admin', 'user') DEFAULT 'user',             -- Rôle de l'utilisateur (user par défaut)
    token_reinitialisation VARCHAR(255) DEFAULT NULL,     -- Empreinte SHA-256 du token de réinitialisation
    expiration_token DATETIME DEFAULT NULL                -- Date d'expiration du token (UTC)
);

-- Historique des modifications pour la version 12 :
-- - Ajout du champ token_reinitialisation pour stocker l'empreinte du token.
-- - Ajout du champ expiration_token pour limiter sa durée de validité.

-- Représentation textuelle des colonnes de la table utilisateurs :
-- +------------------------------+----------------------------+---------------------------------------------+
-- | Colonne                      | Type                       | Description                                 |
-- +------------------------------+----------------------------+---------------------------------------------+
-- | identifiant                  | INT                        | Identifiant unique de l'utilisateur         |
-- | email                        | VARCHAR(255)               | Adresse email unique de l'utilisateur       |
-- | password                     | VARCHAR(255)               | Mot de passe haché avec salage automatique  |
-- | tentatives_echouees           | INT                        | Nombre de tentatives de connexion échouées   |
-- | date_dernier_echec_connexion  | DATETIME                   | Date et heure du dernier échec (UTC)         |
-- | statut_compte                | ENUM('actif', 'desactive')  | Statut du compte                            |
-- | role                         | ENUM('admin', 'user')      | Rôle de l'utilisateur (user par défaut)     |
-- | token_reinitialisation       | VARCHAR(255)               | Empreinte SHA-256 du token de réinitialisation |
-- | expiration_token             | DATETIME                   | Date d'expiration du token (UTC)            |
-- +------------------------------+----------------------------+---------------------------------------------+
