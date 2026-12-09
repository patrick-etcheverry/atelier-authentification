# Atelier Authentification - Version 02

## 1. Mise en place

Au signal de l'enseignant, actualisez votre dépôt :

```bash
bash actualiser.sh
```

Réexécutez `deployer_bd.php` depuis votre navigateur pour réinitialiser la table `utilisateurs`.

## 2. Test de l'application

Créez deux comptes fictifs avec le même mot de passe : `secret`.

Testez leur authentification.

## 3. Observation des données

Dans phpMyAdmin, comparez les valeurs enregistrées pour les mots de passe des deux utilisateurs.

## 4. Analyse du code

Étudiez les méthodes `inscription()` et `authentification()` de la classe `Utilisateur`.

Identifiez les changements par rapport à la version précédente et expliquez le principe de la solution proposée.

Au signal de l'enseignant :

- exécutez `afficher_mdp.php` depuis votre navigateur ;
- analysez le code de ce script ;
- examinez le contenu du fichier CSV présent dans le dossier `rainbow-tables`.

Expliquez les résultats obtenus.

## 5. Bilan

Identifiez les améliorations apportées par cette version et les limites de la solution proposée.

Justifiez vos observations.
