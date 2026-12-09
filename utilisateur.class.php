<?php
// Importation de la classe BD pour gérer la connexion à la base de données
require_once 'bd.class.php';

/**
 * Classe Utilisateur
 *
 * Cette classe représente un utilisateur de l'application et fournit des méthodes
 * pour gérer l'inscription et l'authentification. Dans cette version, une limitation
 * des tentatives de connexion est introduite afin de réduire les risques
 * d'attaques par force brute.
 */
class Utilisateur
{
    private ?int $identifiant = null;                  // Identifiant unique de l'utilisateur en BD
    private string $email;                             // Adresse email de l'utilisateur
    private string $password;                          // Mot de passe de l'utilisateur
    private int $tentativesEchouees = 0;                // Nombre de tentatives de connexion échouées
    private ?string $dateDernierEchecConnexion = null; // Date et heure du dernier échec de connexion
    private string $statutCompte = 'actif';             // Statut du compte (actif ou désactivé)
    private string $role = 'user';                     // Rôle de l'utilisateur (admin ou user)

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
            'INSERT INTO utilisateurs (email, password, role) VALUES (:email, :password, :role)'
        );

        // Exécution de la requête avec les données de l'utilisateur
        $requete->execute([
            'email' => $this->email,
            'password' => $passwordHache,
            'role' => $this->role // Par défaut, rôle user
        ]);
    }

    /**
     * Authentifie un utilisateur.
     *
     * Cette méthode tente de récupérer un utilisateur en base à partir de son email
     * et vérifie le mot de passe fourni à l'aide de password_verify().
     *
     * Elle comptabilise également les tentatives de connexion échouées
     * et désactive temporairement le compte si leur nombre atteint
     * le seuil maximal autorisé.
     *
     * @return bool true si l'authentification réussit, false sinon.
     * @throws Exception Si le compte est temporairement désactivé.
     */
    public function authentification(): bool
    {
        // Connexion à la base de données
        $baseDeDonnees = BD::getInstancePdo();

        // Recherche de l'utilisateur correspondant à l'email fourni
        $requete = $baseDeDonnees->prepare(
            'SELECT identifiant, password, tentatives_echouees,
                    date_dernier_echec_connexion, statut_compte, role
             FROM utilisateurs
             WHERE email = :email'
        );

        // Exécution de la requête avec l'email de l'utilisateur
        $requete->execute(['email' => $this->getEmail()]);

        // Récupération des informations de l'utilisateur en base de données
        $donneesUtilisateurEnBase = $requete->fetch(PDO::FETCH_ASSOC);

        // Si l'utilisateur n'existe pas en base, l'authentification échoue
        if (!$donneesUtilisateurEnBase)
        {
            return false;
        }

        // Synchronisation des attributs de l'objet avec les données
        // récupérées en base de données
        $this->identifiant = $donneesUtilisateurEnBase['identifiant'];
        $this->tentativesEchouees = (int) $donneesUtilisateurEnBase['tentatives_echouees'];
        $this->dateDernierEchecConnexion = $donneesUtilisateurEnBase['date_dernier_echec_connexion'];
        $this->statutCompte = $donneesUtilisateurEnBase['statut_compte'];
        $this->role = $donneesUtilisateurEnBase['role'];

        // Vérifie si le compte est temporairement désactivé
        if ($this->statutCompte === 'desactive')
        {
            // Si le délai d'attente n'est pas écoulé, la connexion est refusée
            if (!$this->delaiAttenteEstEcoule())
            {
                throw new Exception("compte_desactive");
            }

            // Si le délai d'attente est écoulé, le compte est réactivé
            $this->reactiverCompte();
        }

        // Vérifie si le mot de passe fourni correspond à celui stocké en base
        if (password_verify($this->password, $donneesUtilisateurEnBase['password']))
        {
            // Réinitialisation des tentatives échouées si nécessaire
            if ($this->tentativesEchouees > 0)
            {
                $this->reinitialiserTentativesConnexions();
            }

            // Dans l'objet représentant l'utilisateur connecté, on réinitialise l'attribut contenant
            // le mot de passe en clair afin de ne pas conserver de données sensibles
            $this->password = '';

            // Authentification réussie
            return true;
        }

        // Le mot de passe est incorrect : gestion de l'échec de connexion
        $this->gererEchecConnexion();

        // Si le nombre maximal de tentatives est atteint, le compte
        // est désactivé et l'utilisateur en est immédiatement informé
        if ($this->statutCompte === 'desactive')
        {
            throw new Exception("compte_desactive");
        }

        return false; // Authentification échouée
    }

    /**
     * Réinitialise les tentatives échouées après une authentification réussie.
     */
    private function reinitialiserTentativesConnexions(): void
    {
        // Réinitialisation des attributs de l'objet utilisateur
        $this->tentativesEchouees = 0;
        $this->dateDernierEchecConnexion = null;

        // Connexion à la base de données
        $baseDeDonnees = BD::getInstancePdo();

        // Répercussion de cette réinitialisation en base de données
        $requete = $baseDeDonnees->prepare(
            'UPDATE utilisateurs
             SET tentatives_echouees = 0,
                 date_dernier_echec_connexion = NULL
             WHERE identifiant = :id'
        );

        $requete->execute(['id' => $this->identifiant]);
    }

    /**
     * Gère un échec d'authentification.
     *
     * Incrémente le nombre de tentatives échouées et désactive
     * temporairement le compte si nécessaire.
     */
    private function gererEchecConnexion(): void
    {
        // Incrémentation du nombre de tentatives échouées
        $this->tentativesEchouees++;

        // Mémorisation de la date et de l'heure du dernier échec en UTC
        $this->dateDernierEchecConnexion = gmdate('Y-m-d H:i:s');

        // Connexion à la base de données
        $baseDeDonnees = BD::getInstancePdo();

        // Vérifie si le nombre maximal de tentatives échouées est atteint
        if ($this->tentativesEchouees >= MAX_CONNEXIONS_ECHOUEES)
        {
            // Désactivation du compte au niveau de l'objet utilisateur
            $this->statutCompte = 'desactive';

            // Préparation de la requête de désactivation du compte
            $requete = $baseDeDonnees->prepare(
                "UPDATE utilisateurs
                 SET tentatives_echouees = :tentatives,
                     date_dernier_echec_connexion = :date_echec,
                     statut_compte = 'desactive'
                 WHERE identifiant = :id"
            );
        }
        else
        {
            // Préparation de la requête de mise à jour des tentatives échouées
            $requete = $baseDeDonnees->prepare(
                'UPDATE utilisateurs
                 SET tentatives_echouees = :tentatives,
                     date_dernier_echec_connexion = :date_echec
                 WHERE identifiant = :id'
            );
        }

        // Exécution de la requête avec les données de l'utilisateur
        $requete->execute([
            'tentatives' => $this->tentativesEchouees,
            'date_echec' => $this->dateDernierEchecConnexion,
            'id' => $this->identifiant
        ]);
    }

    /**
     * Réactive un compte désactivé si le délai d'attente est écoulé.
     */
    private function reactiverCompte(): void
    {
        // Mise à jour des attributs de l'objet utilisateur
        $this->tentativesEchouees = 0;
        $this->dateDernierEchecConnexion = null;
        $this->statutCompte = 'actif';

        // Connexion à la base de données
        $baseDeDonnees = BD::getInstancePdo();

        // Préparation de la requête de réactivation du compte
        $requete = $baseDeDonnees->prepare(
            "UPDATE utilisateurs
             SET tentatives_echouees = 0,
                 date_dernier_echec_connexion = NULL,
                 statut_compte = 'actif'
             WHERE identifiant = :id"
        );

        $requete->execute(['id' => $this->identifiant]);
    }

    /**
     * Vérifie si le délai d'attente est écoulé pour réactiver le compte.
     *
     * @return bool true si le délai est écoulé, false sinon.
     */
    private function delaiAttenteEstEcoule(): bool
    {
        return $this->tempsRestantAvantReactivationCompte() === 0;
    }

    /**
     * Calcule le temps restant avant que le compte soit réactivé.
     *
     * @return int Temps restant en secondes. Retourne 0 si le délai est écoulé.
     */
    public function tempsRestantAvantReactivationCompte(): int
    {
        // Si aucun échec de connexion n'est enregistré,
        // le délai d'attente est considéré comme écoulé
        if (!$this->dateDernierEchecConnexion)
        {
            return 0;
        }

        // Conversion de la date du dernier échec en timestamp Unix.
        // La date a été enregistrée en UTC avec gmdate().
        $dernierEchecTimestamp = strtotime($this->dateDernierEchecConnexion . ' UTC');

        // Calcul du nombre de secondes écoulées depuis le dernier échec
        $tempsEcoule = time() - $dernierEchecTimestamp;

        // Calcul du nombre de secondes restant avant la réactivation du compte
        $tempsRestant = DELAI_ATTENTE_CONNEXION - $tempsEcoule;

        // Retourne 0 si le délai est déjà écoulé
        return $tempsRestant > 0 ? $tempsRestant : 0;
    }

    /**
     * Génère et enregistre un token pour la réinitialisation de mot de passe.
     *
     * Le token est une chaîne aléatoire et unique, accompagnée d'une date d'expiration.
     *
     * 1. Le token est généré à l'aide de `random_bytes` pour garantir un niveau élevé d'aléa et de sécurité.
     * 2. Une date d'expiration est associée au token pour limiter son utilisation dans le temps.
     *
     * Note importante : le token doit être transmis de manière sécurisée (via HTTPS)
     * et utilisé uniquement pour valider une opération de réinitialisation de mot de passe.
     *
     * @return string Le token généré.
     * @throws Exception Si l'utilisateur n'existe pas en base.
     */
    public function genererTokenReinitialisation(): string
    {
        // Connexion à la base de données
        $baseDeDonnees = BD::getInstancePdo();

        // Vérification de l'existence de l'utilisateur
        $requete = $baseDeDonnees->prepare('SELECT identifiant FROM utilisateurs WHERE email = :email');
        $requete->execute(['email' => $this->email]);
        $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);

        if (!$utilisateur)
        {
            throw new Exception("Utilisateur introuvable");
        }

        // random_bytes() génère 32 octets aléatoires difficiles à deviner.
        // bin2hex() les transforme en 64 caractères utilisables dans une URL.
        $token = bin2hex(random_bytes(32));

        // Comme pour les mots de passe, on évite de stocker le secret en clair.
        // Ici SHA-256 suffit : le token est aléatoire, contrairement à un mot
        // de passe choisi par un utilisateur. On ne stocke que son empreinte.
        $tokenHache = hash('sha256', $token);

        // Le token sera valide pendant 1 heure à partir de sa génération :
        $dateExpiration = gmdate('Y-m-d H:i:s', time() + 3600); // UTC

        // Mémorisation de l'empreinte et de la date d'expiration en BD
        $requete = $baseDeDonnees->prepare(
            'UPDATE utilisateurs SET token_reinitialisation = :token, expiration_token = :expiration
             WHERE email = :email'
        );
        $requete->execute([
            'token' => $tokenHache,
            'expiration' => $dateExpiration,
            'email' => $this->email,
        ]);

        // Le token original est transmis dans le lien, pas son empreinte.
        return $token;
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

    /**
     * Getter pour le rôle
     *
     * @return string Rôle de l'utilisateur.
     */
    public function getRole(): string
    {
        return $this->role;
    }

    // Le getter du mot de passe a été supprimé : le reste de l'application
    // n'a pas besoin de récupérer le mot de passe en clair.
    // Lors de l'inscription, password_hash() produit l'empreinte à stocker.
    // Lors de la connexion, password_verify() compare le mot de passe saisi
    // à cette empreinte. Le serveur reçoit donc bien le mot de passe en clair
    // pendant le traitement, mais ne le conserve pas en clair dans la base.
    // La suppression du getter limite les accès accidentels à cet attribut.
}
