# Atelier Authentification - Version 00

## 1. Mise en place

Clonez le dépôt indiqué par l'enseignant dans votre dossier de travail.

Créez votre fichier de configuration personnel :

```bash
cp config_bd_template.php config_bd.php
```

Renseignez vos paramètres MySQL dans `config_bd.php`. Sur Lakartxela, le nom de votre base de données correspond à votre login IUT.

Ce fichier est ignoré par Git.

Exécutez `deployer_bd.php` depuis votre navigateur.

Attention : ce script supprime et recrée la table `utilisateurs`. Utilisez uniquement des comptes fictifs et des mots de passe de test tout au long de l'atelier.

## 2. Test de l'application

- Créez un compte utilisateur fictif.
- Testez l'authentification avec le bon mot de passe, puis avec un mot de passe incorrect.

## 3. Observation des données

Dans phpMyAdmin, examinez la structure de la table `utilisateurs` et les données enregistrées.

## 4. Analyse du code

Étudiez :

- les méthodes `inscription()` et `authentification()` de la classe `Utilisateur` ;
- les scripts `inscription.php` et `authentification.php` ;
- la structure de la table définie dans `bd.sql`.

## 5. Bilan

Identifiez les limites de cette application, justifiez vos observations et proposez des améliorations.

Préparez vos réponses avant la mise en commun.
