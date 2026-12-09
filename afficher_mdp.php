<?php

/**
 * Script de démonstration.
 * Lit les données des comptes de test et affiche le résultat du décodage.
 * À utiliser uniquement avec les comptes fictifs de l’atelier.
 */

require_once 'config_bd.php';

try
{
    // Connexion à la base de données
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupération des utilisateurs et de leurs mots de passe encodés
    $requete = $pdo->prepare('SELECT email, password FROM utilisateurs');
    $requete->execute();
    $utilisateurs = $requete->fetchAll(PDO::FETCH_ASSOC);

    // Affichage des mots de passe décodés
    echo "<h1>Mots de passe récupérés</h1>";
    echo "<table border='1'>";
    echo "<tr><th>Email</th><th>Mot de passe en clair</th></tr>";
    foreach ($utilisateurs as $utilisateur)
    {
        // base64_decode pour retrouver le mot de passe en clair
        $passwordDecode = base64_decode($utilisateur['password']);
        echo "<tr><td>{$utilisateur['email']}</td><td>{$passwordDecode}</td></tr>";
    }
    echo "</table>";
}
catch (PDOException $e)
{
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
