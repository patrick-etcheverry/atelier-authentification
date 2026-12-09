<?php

/***********************************
 PARAMETRES DE LA BASE DE DONNEES
 ***********************************/
define('DB_HOST', 'localhost'); // à adapter
define('DB_NAME', 'votre_base'); // à adapter
define('DB_USER', 'votre_identifiant'); // à adapter
define('DB_PASS', 'votre_mot_de_passe'); // à adapter

/***********************************
 PARAMETRES DE L'APPLICATION
 ***********************************/
// Nombre maximum de tentatives échouées avant désactivation du compte
define('MAX_CONNEXIONS_ECHOUEES', 3);

// Délai d'attente après désactivation (en secondes)
define('DELAI_ATTENTE_CONNEXION', 60); // 1 minute pour les tests de l'atelier
