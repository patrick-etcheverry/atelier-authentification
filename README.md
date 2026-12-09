# Atelier Authentification - Version 12

## 1. Mise en place

Lorsque l'enseignant a publié cette version, actualisez votre dépôt :

```bash
bash actualiser.sh
```

Si vous êtes connecté, déconnectez-vous avant de réinitialiser la table.

Exécutez `deployer_bd.php` depuis votre navigateur pour initialiser
la table `utilisateurs` pour cette version.

Cette opération supprime les comptes de test précédents.
Utilisez exclusivement une base et des comptes dédiés à l'atelier.

## 2. Expérimentation

Créez un compte fictif. Demandez la réinitialisation de son mot de passe.
Dans cet atelier uniquement, l'envoi d'email est simulé : le lien est affiché
à l'écran. N'utilisez que des comptes de test qui vous appartiennent.

Observez le lien généré et les champs correspondants en base avec phpMyAdmin.
Utilisez le lien pour choisir un nouveau mot de passe. Testez d'abord
un mot de passe non conforme, puis un mot de passe conforme.

Essayez de vous connecter avec l'ancien mot de passe, puis avec le nouveau.
Déconnectez-vous et tentez de réutiliser le même lien de réinitialisation.
Observez les valeurs des champs en base à la fin de l'expérimentation.

## 3. Analyse du code

Étudiez notamment :

- Le fichier `bd.sql`.
- Le script `mot_de_passe_oublie.php`.
- Le script `reinitialisation_mot_de_passe.php`.
- Le script `traiter_reinitialisation.php`.
- Les méthodes `genererTokenReinitialisation()` et `estRobuste()` de la classe `Utilisateur`.

Identifiez les changements par rapport à la version précédente.
Comment le lien est-il généré et comment sa validité est-elle vérifiée ?
Comparez la valeur du token dans le lien et celle enregistrée en base.
Que se passe-t-il après une réinitialisation réussie ?

## 4. Analyse critique

Quelles précautions faudrait-il prendre dans une application réelle pour
transmettre le lien de réinitialisation et contrôler son utilisation ?
Quelles autres limites identifiez-vous ?

Justifiez vos réponses à partir de vos tests et de votre analyse du code.

Préparez vos réponses avant la mise en commun.
