<?php
// Importation des dépendances nécessaires
require_once 'utilisateur.class.php';
require_once 'bd.class.php';

// Démarrage de la session (si nécessaire pour conserver des informations utilisateur)
session_start();

// Vérification de la présence du token dans l'URL
if (!isset($_GET['token']))
{
    echo "<h1>Erreur</h1>";
    echo "<p>Token de réinitialisation manquant.</p>";
    exit;
}

// Le token doit être composé de 64 caractères hexadécimaux.
// On vérifie sa forme avant de calculer son empreinte.
$token = $_GET['token'];
if (!is_string($token) || !preg_match('/\A[0-9a-f]{64}\z/', $token))
{
    echo "<h1>Erreur</h1>";
    echo "<p>Token invalide.</p>";
    exit;
}

// Vérification de la validité du token
try
{
    $baseDeDonnees = BD::getInstancePdo();

    // La base contient uniquement son empreinte SHA-256.
    $requete = $baseDeDonnees->prepare(
        'SELECT identifiant, expiration_token FROM utilisateurs WHERE token_reinitialisation = :token'
    );
    $requete->execute(['token' => hash('sha256', $token)]);
    $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);

    if (!$utilisateur)
    {
        echo "<h1>Erreur</h1>";
        echo "<p>Token invalide ou inexistant.</p>";
        exit;
    }

    // Vérification de la date d'expiration du token
    // La date d'expiration est stockée en UTC.
    $expiration = strtotime($utilisateur['expiration_token'] . ' UTC');
    if ($expiration <= time())
    {
        echo "<h1>Erreur</h1>";
        echo "<p>Le token a expiré. Veuillez demander un nouveau lien de réinitialisation.</p>";
        exit;
    }
}
catch (Exception $e)
{
    echo "<h1>Erreur</h1>";
    // Journalisation de l'erreur technique côté serveur
    error_log($e->getMessage());
    echo "<p>Une erreur inattendue s'est produite. Veuillez réessayer plus tard.</p>";
    exit;
}

// Si le token est valide, afficher le formulaire pour définir un nouveau mot de passe
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialisation du mot de passe</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body">
                        <h3 class="card-title text-center mb-4">Réinitialisation du mot de passe</h3>
                        <form action="traiter_reinitialisation.php" method="POST">
                            <div class="mb-3">
                                <label for="password" class="form-label">Nouveau mot de passe</label>
                                <input type="password" class="form-control" id="password" name="password"
                                    pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&amp;])[A-Za-z\d@$!%*?&amp;]{8,}$"
                                    required
                                    title="Le mot de passe doit contenir au moins 8 caractères, une lettre majuscule, une lettre minuscule, un chiffre et un caractère spécial parmi @$!%*?&amp;. Seuls ces caractères, les lettres non accentuées et les chiffres sont autorisés.">
                            </div>
                            <div class="mb-3">
                                <label for="password_confirm" class="form-label">Confirmez le mot de passe</label>
                                <input type="password" class="form-control" id="password_confirm" name="password_confirm"
                                    pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&amp;])[A-Za-z\d@$!%*?&amp;]{8,}$"
                                    required
                                    title="Le mot de passe doit contenir au moins 8 caractères, une lettre majuscule, une lettre minuscule, un chiffre et un caractère spécial parmi @$!%*?&amp;. Seuls ces caractères, les lettres non accentuées et les chiffres sont autorisés.">
                            </div>
                            <!-- Inclusion du token dans le formulaire -->
                            <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Réinitialiser le mot de passe</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
