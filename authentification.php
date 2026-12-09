<?php

// Importation de la classe Utilisateur pour gérer l'authentification
require_once 'utilisateur.class.php';

// Démarrage de la session pour gérer l'état de connexion
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    // Récupération des données envoyées par le formulaire
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    try
    {
        // Création de l'utilisateur avec les données saisies
        $utilisateur = new Utilisateur($email, $password);

        // Tentative d'authentification
        if ($utilisateur->authentification())
        {
            // Après une authentification réussie, on attribue un nouvel
            // identifiant à la session pour prévenir la fixation de session.
            session_regenerate_id(true);

            // On mémorise uniquement les informations nécessaires en session,
            // sous forme de tableau associatif, sans conserver le mot de passe.
            $_SESSION['authentifie'] = true;
            $_SESSION['utilisateur'] = [
                'id' => $utilisateur->getIdentifiant(),
                'email' => $utilisateur->getEmail(),
                'role' => $utilisateur->getRole() // Rôle de l'utilisateur
            ];

            // Redirection vers la page d'administration après authentification réussie
            header('Location: admin.php');
            exit;
        }
        else
        {
            // Message d'erreur et lien pour retourner au formulaire d'authentification
            echo "Erreur : Email ou mot de passe incorrect.";
            echo '<br><a href="authentification.html">Retourner au formulaire d\'authentification</a>';
        }
    }
    catch (Exception $e)
    {
        // Gestion de l'exception "compte_desactive"
        if ($e->getMessage() === "compte_desactive")
        {
            // Calcul du temps restant avant la réactivation du compte
            $tempsRestant = $utilisateur->tempsRestantAvantReactivationCompte();
            $minutes = intdiv($tempsRestant, 60);
            $secondes = $tempsRestant % 60;

            // Information de l'utilisateur sur le blocage temporaire de son compte
            echo "<h1>Compte bloqué</h1>";
            echo "<p>Votre compte est temporairement désactivé en raison de plusieurs tentatives échouées.
                  Veuillez réessayer dans {$minutes} min et {$secondes} s.</p>";
            echo '<a href="authentification.html">Retourner au formulaire d\'authentification</a>';
        }
        else
        {
            // Journalisation de l'erreur technique côté serveur
            error_log($e->getMessage());

            // Affichage d'un message générique à l'utilisateur
            echo '<h1>Erreur lors de l\'authentification</h1>';
            echo '<p>Une erreur inattendue est survenue.</p>';
            echo '<a href="authentification.html">Retourner au formulaire d\'authentification</a>';
        }
    }
}
