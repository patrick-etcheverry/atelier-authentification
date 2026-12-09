# Atelier Authentification - Version 01

## 1. Mise en place

Au signal de l'enseignant, actualisez votre dépôt :

```bash
bash actualiser.sh
```

Votre fichier `config_bd.php` est conservé.

Réexécutez `deployer_bd.php` depuis votre navigateur pour réinitialiser la table `utilisateurs`.

## 2. Test de l'application

Créez un compte utilisateur fictif et testez son authentification.

## 3. Observation des données

Dans phpMyAdmin, comparez le mot de passe saisi à la valeur enregistrée dans la table `utilisateurs`.

## 4. Analyse du code

Étudiez les méthodes `inscription()` et `authentification()` de la classe `Utilisateur`.

Identifiez les changements par rapport à la version 00 et expliquez le principe de la solution proposée.

Au signal de l'enseignant, exécutez `afficher_mdp.php` depuis votre navigateur et analysez son code.

## 5. Bilan

Quelles améliorations cette version apporte-t-elle ? Quelles limites subsistent ?

Justifiez vos observations et proposez des améliorations.
