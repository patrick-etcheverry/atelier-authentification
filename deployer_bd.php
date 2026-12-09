<?php

/******************************************************
 * Script deployer_bd.php (version PDO)
 * - Cherche un fichier de config de BD :
 *     1) config_bd.php
 *     2) config_app.php
 * - Charge les paramètres de connexion (DB_HOST, DB_NAME,
 *   DB_USER, DB_PASS)
 * - Exécute le contenu de bd.sql (requête par requête)
 ******************************************************/

// 1) Déterminer quel fichier de config utiliser
$configFile    = null;
$configPathBd  = __DIR__ . '/config_bd.php';
$configPathApp = __DIR__ . '/config_app.php';

if (file_exists($configPathBd)) {
    $configFile = $configPathBd;
} elseif (file_exists($configPathApp)) {
    $configFile = $configPathApp;
} else {
    die(
        "Erreur : aucun fichier de configuration de la BD n'a été trouvé.<br>" .
        "Vous devez :<br>" .
        "- soit renommer <strong>config_bd_template.php</strong> en <strong>config_bd.php</strong>,<br>" .
        "- soit renommer <strong>config_app_template.php</strong> en <strong>config_app.php</strong><br>" .
        "puis adapter les paramètres de connexion."
    );
}

// Afficher le fichier de config utilisé
echo "Utilisation du fichier de configuration : <strong>" .
htmlspecialchars(basename($configFile)) .
"</strong><br><br>";

// 2) Charger la configuration choisie
require_once $configFile;

// 3) Vérifier que les constantes de connexion à la BD existent
foreach (['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASS'] as $const) {
    if (!defined($const)) {
        die(
            "Erreur : la constante <strong>$const</strong> n'est pas définie dans " .
            htmlspecialchars(basename($configFile)) . "."
        );
    }
}

// 4) Tentative de connexion via PDO
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (PDOException $e) {
    die("Erreur de connexion : " . htmlspecialchars($e->getMessage()));
}

// 5) Lecture du script SQL bd.sql
$sqlFile = __DIR__ . '/bd.sql';
$sql = @file_get_contents($sqlFile);

if ($sql === false) {
    die("Erreur : impossible de lire le fichier <strong>bd.sql</strong>.");
}

// 6) Nettoyer les commentaires ligne par ligne
//    (on enlève les lignes qui commencent par --, /* ou #)
$lines      = explode("\n", $sql);
$cleanLines = [];

foreach ($lines as $line) {
    $trim = ltrim($line);

    if ($trim === '') {
        // ligne vide → on garde (pour la lisibilité)
        $cleanLines[] = $line;
        continue;
    }

    if (str_starts_with($trim, '--') ||
        str_starts_with($trim, '/*') ||
        str_starts_with($trim, '#')) {
        // ligne de commentaire → on la supprime
        continue;
        }

        $cleanLines[] = $line;
}

$sqlClean = implode("\n", $cleanLines);

// 7) Découper les requêtes (séparées par ;) et supprimer les vides
$queries = array_filter(
    array_map('trim', explode(';', $sqlClean)),
                        fn($q) => $q !== ''
);

// 8) Exécution des requêtes une par une
try {
    foreach ($queries as $query) {
        $pdo->exec($query);
    }
} catch (PDOException $e) {
    die("Erreur lors de l'exécution d'une requête SQL : " . htmlspecialchars($e->getMessage()));
}

echo "Base déployée avec succès à partir de " . htmlspecialchars(basename($sqlFile)) .
" en utilisant " . htmlspecialchars(basename($configFile)) . ".";
