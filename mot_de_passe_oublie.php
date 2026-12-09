<?php
// Importation de la classe Utilisateur et des fichiers nécessaires
require_once 'utilisateur.class.php';
require_once 'bd.class.php';

// Vérification que le formulaire a été soumis via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    // Récupération de l'email soumis via le formulaire
    $email = $_POST['email'] ?? '';

    // FILTER_SANITIZE_EMAIL retire les caractères non admis par ce filtre.
    // On vérifie ensuite le format de l'adresse avec FILTER_VALIDATE_EMAIL.
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    // Vérifier que la chaîne récupérée a bien la forme d'un email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        echo "<h1>Erreur</h1>";
        echo "<p>Adresse email invalide.</p>";
        echo '<a href="mot_de_passe_oublie.html">Retourner au formulaire</a>';
        exit;
    }

    try
    {
        // Création d'une instance de la classe Utilisateur
        $utilisateur = new Utilisateur($email, '');

        // Génération du token de réinitialisation
        $token = $utilisateur->genererTokenReinitialisation();

        // Pour l'atelier uniquement, on affiche le lien au lieu d'envoyer un email.
        $lienReinitialisation = "reinitialisation_mot_de_passe.php?token=$token";

        echo "<h1>Lien de réinitialisation généré</h1>";
        echo "<p>Voici le lien de réinitialisation qui aurait été envoyé par email :</p>";
        echo "<a href='$lienReinitialisation'>$lienReinitialisation</a>";
        echo '<p><a href="authentification.html">Retour à la connexion</a></p>';
    }
    catch (Exception $e)
    {
        echo "<h1>Erreur</h1>";
        if ($e->getMessage() === "Utilisateur introuvable")
        {
            echo "<p>Utilisateur introuvable.</p>";
        }
        else
        {
            // Journalisation de l'erreur technique côté serveur
            error_log($e->getMessage());
            echo "<p>Une erreur inattendue s'est produite. Veuillez réessayer plus tard.</p>";
        }
        echo '<a href="mot_de_passe_oublie.html">Retourner au formulaire</a>';
    }
}
else
{
    // Si le fichier est accédé directement sans soumission du formulaire
    header('Location: mot_de_passe_oublie.html');
    exit;
}
