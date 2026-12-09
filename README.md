# Atelier Authentification - Version 09

## 1. Mise en place

Lorsque l'enseignant a publié cette version, actualisez votre dépôt :

```bash
bash actualiser.sh
```

La structure de la table `utilisateurs` est inchangée. Si vous avez
installé la version précédente, vous pouvez conserver vos comptes de test.
Si l'enseignant vous demande de réinitialiser la table, exécutez
`deployer_bd.php` (cette opération supprime les comptes de test).
Utilisez exclusivement une base et des comptes dédiés à l'atelier.

## 2. Expérimentation

Dans une fenêtre privée, essayez d'accéder directement à `admin.php`
avant de vous authentifier.

Connectez-vous avec un compte de test. Observez la page affichée
et les informations relatives à l'utilisateur. Actualisez la page
et observez les cookies à l'aide des outils de développement du navigateur.

Déconnectez-vous, puis essayez d'accéder à nouveau à `admin.php`.
Comparez vos observations avant connexion, après connexion et après déconnexion.

## 3. Analyse du code

Étudiez notamment :

- Le script `authentification.php`.
- La page `admin.php`.
- Le script `deconnexion.php`.

Identifiez les changements par rapport à la version précédente.
Quelles informations sont mémorisées dans `$_SESSION` ?
Quel est le rôle de `session_start()` et de `session_regenerate_id()` ?
Comment la déconnexion est-elle réalisée ?

## 4. Analyse critique

Le mécanisme permet-il de contrôler l'accès à la page d'administration ?
Tous les utilisateurs connectés doivent-ils disposer des mêmes droits ?

Justifiez vos réponses à partir de vos tests et de votre analyse du code.

Préparez vos réponses avant la mise en commun.
