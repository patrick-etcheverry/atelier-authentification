<?php

/******************************************************
 * Script deployer_bd.php (version PDO)
 * - Vérifie la présence de config_bd.php
 * - Charge les paramètres de connexion
 * - Exécute le contenu de bd.sql (requête par requête)
 ******************************************************/

// Vérification : l'étudiant doit avoir créé config_bd.php
if (!file_exists(__DIR__ . '/config_bd.php'))
{
    die("Erreur : le fichier config_bd.php est introuvable.<br>" .
        "Renommez d'abord <strong>config_bd_template.php</strong> en <strong>config_bd.php</strong><br>" .
        "puis adaptez les paramètres de connexion.");
}

// Charger la configuration
require_once __DIR__ . '/config_bd.php';

// Vérifier que les constantes de connexion à la BD existent
foreach (['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS'] as $const)
{
    if (!defined($const))
    {
        die("Erreur : la constante $const n'est pas définie dans config_bd.php.");
    }
}

// Tentative de connexion à la BD
try
{
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
}
catch (PDOException $e)
{
    die("Erreur de connexion : " . $e->getMessage());
}

// Lecture du script SQL bd.sql
$sqlFile = __DIR__ . '/bd.sql';
$sql = @file_get_contents($sqlFile);

if ($sql === false)
{
    die("Erreur : impossible de lire le fichier bd.sql");
}

// Découper les requêtes (séparées par ;) et supprimer les vides
$queries = array_filter(
    array_map('trim', explode(';', $sql)),
    fn($q) => $q !== ''
);

// Exécution des requêtes une par une
try
{
    foreach ($queries as $query)
    {
        $pdo->exec($query);
    }
}
catch (PDOException $e)
{
    die("Erreur lors de l'exécution d'une requête SQL : " . $e->getMessage());
}

echo "Base déployée avec succès.";
