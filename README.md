# Atelier Authentification - Version 03

## 1. Mise en place

Au signal de l'enseignant, actualisez votre dépôt :

```bash
bash actualiser.sh
```

Réexécutez `deployer_bd.php` depuis votre navigateur pour réinitialiser la table `utilisateurs`.

## 2. Test de l'application

Recréez vos deux comptes fictifs avec le même mot de passe : `secret`.

Testez leur authentification.

## 3. Observation des données

Dans phpMyAdmin, observez la structure de la table `utilisateurs` et comparez les données enregistrées à celles de la version précédente.

## 4. Analyse du code

Étudiez les méthodes `inscription()` et `authentification()` de la classe `Utilisateur` ainsi que le fichier `bd.sql`.

Recherchez le rôle des fonctions `random_bytes()` et `bin2hex()`.

Exécutez à nouveau `afficher_mdp.php` depuis votre navigateur et expliquez les résultats obtenus.

## 5. Bilan

Expliquez les améliorations apportées par cette version et identifiez ses limites.

Justifiez vos observations à partir de vos tests et du code.
