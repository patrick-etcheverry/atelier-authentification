<?php
// Importation de la classe BD pour gérer la connexion à la base de données
require_once 'bd.class.php';

/**
 * Classe Utilisateur
 *
 * Cette classe représente un utilisateur de l'application et fournit des méthodes
 * pour gérer l'inscription et l'authentification. Dans cette version, un contrôle
 * de la robustesse du mot de passe est introduit à l'inscription.
 */
class Utilisateur
{
    private ?int $identifiant = null; // Identifiant unique de l'utilisateur en BD
    private string $email;           // Adresse email de l'utilisateur
    private string $password;        // Mot de passe de l'utilisateur

    /**
     * Constructeur
     *
     * Le constructeur ne prend en paramètre que l'email et le mot de passe
     * car on construit l'utilisateur au moment de l'authentification (qu'elle
     * soit réussie ou non) et à ce stade on ne dispose que de ces deux
     * informations.
     *
     * @param string $email Adresse email de l'utilisateur
     * @param string $password Mot de passe de l'utilisateur
     */
    public function __construct(string $email, string $password)
    {
        $this->email = $email;
        $this->password = $password;
    }

    /**
     * Vérifie si un email existe déjà en base.
     *
     * Cette méthode est utilisée pour vérifier l'unicité d'un utilisateur lors de l'inscription.
     *
     * @return bool true si l'email existe, false sinon.
     */
    private function emailExiste(): bool
    {
        // Connexion à la base de données
        $baseDeDonnees = BD::getInstancePdo();

        // Préparation de la requête pour vérifier si l'email existe
        $requete = $baseDeDonnees->prepare(
            'SELECT COUNT(*) FROM utilisateurs WHERE email = :email'
        );

        // Exécution de la requête avec l'email de l'utilisateur
        $requete->execute(['email' => $this->email]);

        // Retourne true si au moins un utilisateur avec cet email existe
        return $requete->fetchColumn() > 0;
    }

    /**
     * Vérifie si un mot de passe respecte les critères de robustesse.
     *
     * Le mot de passe doit contenir :
     * - Au moins 8 caractères.
     * - Au moins une lettre majuscule (A-Z).
     * - Au moins une lettre minuscule (a-z).
     * - Au moins un chiffre (0-9).
     * - Au moins un caractère spécial parmi @$!%*?&.
     *
     * Seuls les lettres non accentuées, les chiffres et les caractères
     * spéciaux mentionnés ci-dessus sont autorisés.
     *
     * @param string $password Mot de passe à vérifier.
     * @return bool true si le mot de passe respecte les critères, false sinon.
     */
    public function estRobuste(string $password): bool
    {
        // Expression régulière définissant les critères de robustesse
        $regex = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/D';

        // La fonction preg_match() retourne 1 si le mot de passe
        // correspond à l'expression régulière
        return preg_match($regex, $password) === 1;
    }

    /**
     * Inscription
     *
     * Enregistre un nouvel utilisateur dans la base de données.
     * - Vérifie la robustesse du mot de passe avec la méthode `estRobuste`.
     * - Vérifie que l'email est unique avec la méthode `emailExiste`.
     * - Le mot de passe est haché avec `password_hash` avant insertion.
     *
     * @throws Exception Si le mot de passe est invalide ou si l'email existe déjà en base.
     * @throws PDOException En cas d'erreur lors de l'exécution de la requête.
     */
    public function inscription(): void
    {
        // Vérifie si le mot de passe est suffisamment robuste
        if (!$this->estRobuste($this->password))
        {
            throw new Exception("mdp_faible");
        }

        // Vérifie si l'email existe déjà
        if ($this->emailExiste())
        {
            throw new Exception("compte_existant");
        }

        // Hachage du mot de passe avec password_hash(), qui génère automatiquement un sel aléatoire
        $passwordHache = password_hash($this->password, PASSWORD_BCRYPT);

        // Connexion à la base de données
        $baseDeDonnees = BD::getInstancePdo();

        // Préparation de la requête d'insertion
        $requete = $baseDeDonnees->prepare(
            'INSERT INTO utilisateurs (email, password) VALUES (:email, :password)'
        );

        // Exécution de la requête avec les données de l'utilisateur
        $requete->execute([
            'email' => $this->email,
            'password' => $passwordHache
        ]);
    }

    /**
     * Authentifie un utilisateur.
     *
     * Cette méthode tente de récupérer un utilisateur en base à partir de son email
     * et vérifie le mot de passe fourni à l'aide de password_verify().
     *
     * @return bool true si l'authentification réussit, false sinon.
     */
    public function authentification(): bool
    {
        // Connexion à la base de données
        $baseDeDonnees = BD::getInstancePdo();

        // Recherche de l'utilisateur correspondant à l'email fourni
        $requete = $baseDeDonnees->prepare(
            'SELECT identifiant, password FROM utilisateurs WHERE email = :email'
        );

        // Exécution de la requête avec l'email de l'utilisateur
        $requete->execute(['email' => $this->getEmail()]);

        /* Récupération des informations de l'utilisateur en base de données
           On récupère ici un tableau associatif contenant les champs et valeurs de la BD :
           $donneesUtilisateurEnBase['identifiant'] : l'identifiant unique de l'utilisateur
           $donneesUtilisateurEnBase['password'] : le mot de passe haché et stocké en base */
        $donneesUtilisateurEnBase = $requete->fetch(PDO::FETCH_ASSOC);

        // Vérifie si l'utilisateur en base existe
        if ($donneesUtilisateurEnBase)
        {
            // Vérifie si le mot de passe fourni correspond à celui stocké en base
            if (password_verify($this->password, $donneesUtilisateurEnBase['password']))
            {
                // Synchronise l'identifiant récupéré de la base de données avec l'objet courant.
                // Cette synchronisation permettra d'utiliser l'identifiant dans d'autres fonctionnalités
                // (comme la mémorisation de l'utilisateur connecté en session ou la gestion des droits).
                $this->identifiant = $donneesUtilisateurEnBase['identifiant'];

                // Dans l'objet représentant l'utilisateur connecté, on réinitialise l'attribut contenant
                // le mot de passe en clair afin de ne pas conserver de données sensibles
                $this->password = '';

                // Authentification réussie
                return true;
            }
        }

        return false; // Authentification échouée
    }

    /**
     * Getter pour l'identifiant
     *
     * @return ?int Identifiant de l'utilisateur ou null s'il n'est pas défini.
     */
    public function getIdentifiant(): ?int
    {
        return $this->identifiant;
    }

    /**
     * Getter pour l'email
     *
     * @return string Adresse email de l'utilisateur.
     */
    public function getEmail(): string
    {
        return $this->email;
    }

    // Le getter du mot de passe a été supprimé : le reste de l'application
    // n'a pas besoin de récupérer le mot de passe en clair.
    // Lors de l'inscription, password_hash() produit l'empreinte à stocker.
    // Lors de la connexion, password_verify() compare le mot de passe saisi
    // à cette empreinte. Le serveur reçoit donc bien le mot de passe en clair
    // pendant le traitement, mais ne le conserve pas en clair dans la base.
    // La suppression du getter limite les accès accidentels à cet attribut.
}