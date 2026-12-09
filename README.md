# Atelier Authentification - Version 04

## 1. Mise en place

Au signal de l'enseignant, actualisez votre dépôt :

```bash
bash actualiser.sh
```

Réexécutez `deployer_bd.php` depuis votre navigateur pour réinitialiser la table `utilisateurs`.

## 2. Test de l'application

Recréez vos deux comptes fictifs avec le même mot de passe : `secret`.

Testez leur authentification avec un mot de passe correct puis incorrect.

## 3. Observation des données

Dans phpMyAdmin, observez la structure de la table `utilisateurs` et comparez les données enregistrées à celles de la version précédente.

## 4. Analyse du code

Étudiez les méthodes `inscription()` et `authentification()` de la classe `Utilisateur` ainsi que le fichier `bd.sql`.

Identifiez les changements par rapport à la version précédente.

Étudiez le rôle, les paramètres et les valeurs de retour des fonctions `password_hash()` et `password_verify()`.

Au signal de l'enseignant :

- exécutez `generer_hash.php` depuis votre navigateur et actualisez plusieurs fois la page ;
- examinez les résultats obtenus ;
- expérimentez différents facteurs de coût à l'aide du script `generer_hash_avec_cout.php`.

## 5. Bilan

Expliquez les améliorations apportées par cette version.

Notre système d'authentification est-il désormais suffisamment sécurisé ? Identifiez les limites qui subsistent.
