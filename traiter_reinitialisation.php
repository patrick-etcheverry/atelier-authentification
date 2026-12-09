<?php
// Importation des dépendances nécessaires
require_once 'utilisateur.class.php';
require_once 'bd.class.php';

// Démarrage de la session (si nécessaire)
session_start();

// Récupération des données du formulaire
$password = $_POST['password'] ?? '';
$passwordConfirm = $_POST['password_confirm'] ?? '';
$token = $_POST['token'] ?? '';

// Validation des champs : une requête peut contenir autre chose que du texte.
if (!is_string($password) || !is_string($passwordConfirm) || !is_string($token)
    || empty($password) || empty($passwordConfirm) || empty($token))
{
    echo "<h1>Erreur</h1>";
    echo "<p>Tous les champs sont requis.</p>";
    echo '<a href="mot_de_passe_oublie.html">Demander un nouveau lien</a>';
    exit;
}

// Le formulaire HTML n'est pas une garantie : on contrôle à nouveau le token
// côté serveur avant de l'utiliser dans une requête.
if (!is_string($token) || !preg_match('/\A[0-9a-f]{64}\z/', $token))
{
    echo "<h1>Erreur</h1>";
    echo "<p>Token invalide.</p>";
    exit;
}
$tokenHache = hash('sha256', $token);

// Vérification de la correspondance des mots de passe
if ($password !== $passwordConfirm)
{
    echo "<h1>Erreur</h1>";
    echo "<p>Les mots de passe ne correspondent pas.</p>";
    echo '<a href="reinitialisation_mot_de_passe.php?token=' . htmlspecialchars($token) . '">Retour au formulaire</a>';
    exit;
}

try
{
    // Connexion à la base de données
    $baseDeDonnees = BD::getInstancePdo();

    // Vérification du token et récupération de l'utilisateur
    $requete = $baseDeDonnees->prepare(
        'SELECT identifiant, expiration_token FROM utilisateurs WHERE token_reinitialisation = :token'
    );
    $requete->execute(['token' => $tokenHache]);
    $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);

    if (!$utilisateur)
    {
        echo "<h1>Erreur</h1>";
        echo "<p>Token invalide ou inexistant.</p>";
        exit;
    }

    // Vérification de la validité temporelle du token
    // La date d'expiration est stockée en UTC.
    $expiration = strtotime($utilisateur['expiration_token'] . ' UTC');
    if ($expiration <= time())
    {
        echo "<h1>Erreur</h1>";
        echo "<p>Le token a expiré. Veuillez demander un nouveau lien de réinitialisation.</p>";
        exit;
    }

    // Création d'une instance utilisateur pour vérifier la robustesse du mot de passe
    $utilisateurInstance = new Utilisateur('', '');
    if (!$utilisateurInstance->estRobuste($password))
    {
        echo "<h1>Erreur</h1>";
        echo '<p>Le mot de passe doit contenir au moins 8 caractères, une lettre majuscule, une lettre minuscule, un chiffre et un caractère spécial parmi @$!%*?&amp;.</p>';
        echo '<p>Seuls les lettres non accentuées, les chiffres et ces caractères spéciaux sont autorisés.</p>';
        echo '<a href="reinitialisation_mot_de_passe.php?token=' . htmlspecialchars($token) . '">Retour au formulaire</a>';
        exit;
    }

    // Hachage du nouveau mot de passe
    $passwordHache = password_hash($password, PASSWORD_BCRYPT);

    // On vérifie encore le token dans la requête de mise à jour.
    // Ainsi, si le lien a déjà été utilisé, a expiré ou a été remplacé
    // depuis la lecture précédente, le mot de passe ne sera pas modifié.
    // La suppression du token et le changement du mot de passe se font ensemble.
    $requete = $baseDeDonnees->prepare(
        'UPDATE utilisateurs
         SET password = :password, token_reinitialisation = NULL, expiration_token = NULL
         WHERE identifiant = :id AND token_reinitialisation = :token
         AND expiration_token > :maintenant'
    );
    $requete->execute([
        'password' => $passwordHache,
        'id' => $utilisateur['identifiant'],
        'token' => $tokenHache,
        'maintenant' => gmdate('Y-m-d H:i:s'),
    ]);

    // rowCount() indique le nombre de lignes réellement modifiées.
    // Si aucune ligne n'a été modifiée, le lien n'est plus valable.
    if ($requete->rowCount() === 0)
    {
        echo "<h1>Erreur</h1>";
        echo "<p>Le lien n'est plus valide. Veuillez en demander un nouveau.</p>";
        exit;
    }

    echo "<h1>Succès</h1>";
    echo "<p>Votre mot de passe a été réinitialisé avec succès.</p>";
    echo '<a href="authentification.html">Retour à la connexion</a>';
}
catch (Exception $e)
{
    // Journalisation de l'erreur technique côté serveur
    error_log($e->getMessage());
    echo "<h1>Erreur</h1>";
    echo "<p>Une erreur inattendue s'est produite. Veuillez réessayer plus tard.</p>";
    exit;
}
