<?php

/**
 * Script de démonstration.
 * Recherche les empreintes des comptes de test dans les fichiers CSV fournis et affiche les résultats.
 * À utiliser uniquement avec les comptes fictifs de l’atelier.
 */

// Import des paramètres de connexion à la base de données
require_once 'config_bd.php';

try
{
    // Connexion à la base de données
    $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupération des utilisateurs et de leurs mots de passe hachés
    $requete = $pdo->prepare('SELECT email, password, salt FROM utilisateurs');
    $requete->execute();
    $utilisateurs = $requete->fetchAll(PDO::FETCH_ASSOC);

    if (empty($utilisateurs))
    {
        echo "<h1>Aucun utilisateur trouvé dans la base de données.</h1>";
        exit;
    }

    // Répertoire contenant les fichiers CSV des tables arc-en-ciel
    $repertoireRainbowTables = __DIR__ . '/rainbow-tables';
    $fichiersCSV = glob($repertoireRainbowTables . '/md5_rainbow_table_part_*.csv');

    if (empty($fichiersCSV))
    {
        echo "<h1>Aucun fichier de table arc-en-ciel trouvé dans : {$repertoireRainbowTables}</h1>";
        exit;
    }

    /**
     * Recherche un mot de passe en clair correspondant à un hachage donné
     * dans les fichiers CSV des tables arc-en-ciel.
     *
     * @param string $hachage Le hachage MD5 à rechercher
     * @param array $fichiersCSV Les fichiers CSV contenant les tables arc-en-ciel
     * @return string|null Le mot de passe en clair ou null si introuvable
     */
    function rechercherMotDePasse(string $hachage, array $fichiersCSV): ?string
    {
        foreach ($fichiersCSV as $fichier)
        {
            if (($handle = fopen($fichier, 'r')) !== false)
            {
                while (($ligne = fgetcsv($handle, 0, "\t")) !== false)
                {
                    [$hash, $motDePasse] = $ligne;

                    if ($hash === $hachage)
                    {
                        fclose($handle);
                        return $motDePasse;
                    }
                }
                fclose($handle);
            }
        }
        return null; // Mot de passe non trouvé
    }

    // Affichage des résultats
    echo "<h1>Résultats de l'analyse</h1>";
    echo "<p>Résultats de la recherche dans les fichiers CSV fournis.</p>";
    echo "<table border='1'>";
    echo "<tr><th>Email</th><th>Mot de passe haché</th><th>Mot de passe en clair</th></tr>";

    foreach ($utilisateurs as $utilisateur)
    {
        $email = htmlspecialchars($utilisateur['email']);
        $hash = $utilisateur['password'];
        $salt = $utilisateur['salt'];

        // Recherche du mot de passe en clair dans les tables arc-en-ciel
        $motDePasseClair = rechercherMotDePasse($hash, $fichiersCSV);

        echo "<tr>";
        echo "<td>{$email}</td>";
        echo "<td>{$hash}</td>";
        echo "<td>" . ($motDePasseClair ? htmlspecialchars($motDePasseClair) : "<em>Introuvable</em>") . "</td>";
        echo "</tr>";
    }

    echo "</table>";
}
catch (PDOException $e)
{
    die("<h1>Erreur de connexion à la base de données :</h1> <p>" . htmlspecialchars($e->getMessage()) . "</p>");
}
catch (Exception $e)
{
    die("<h1>Erreur :</h1> <p>" . htmlspecialchars($e->getMessage()) . "</p>");
}
