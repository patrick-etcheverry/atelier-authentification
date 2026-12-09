# Atelier Authentification - Version 07

## 1. Mise en place

Lorsque l'enseignant a publié cette version, actualisez votre dépôt :

```bash
bash actualiser.sh
```

Le script crée `config_app.php` à partir de votre configuration
existante si nécessaire.

Exécutez `deployer_bd.php` depuis votre navigateur pour initialiser
la table `utilisateurs` pour cette version.

Cette opération supprime les comptes de test précédents.
Utilisez exclusivement une base et des comptes dédiés à l'atelier.

## 2. Expérimentation

Créez un compte avec un mot de passe respectant les critères
de robustesse introduits dans la version précédente.

Effectuez les expérimentations suivantes :

- Effectuez plusieurs tentatives de connexion successives avec
  un mot de passe incorrect jusqu'au blocage du compte.
- Essayez de vous connecter avec le bon mot de passe pendant
  la période de blocage.
- Attendez la fin de la période de blocage, puis essayez
  de vous connecter avec le bon mot de passe.
- Effectuez une tentative de connexion avec un mot de passe
  incorrect, puis une tentative avec le bon mot de passe.

Pour chaque tentative, observez :

- Le message affiché par l'application.
- Les valeurs des différents champs de la table `utilisateurs`
  à l'aide de phpMyAdmin.

Déduisez de vos observations les règles de limitation des
tentatives de connexion mises en place dans cette version.

## 3. Analyse du code

Étudiez notamment :

- Le fichier `bd.sql`.
- Le fichier `config_app_template.php`.
- Le script `authentification.php`.
- La méthode `authentification()` de la classe `Utilisateur`.
- Les nouvelles méthodes de la classe `Utilisateur`.

Identifiez les changements par rapport à la version précédente
et expliquez leur rôle.

Comment le nombre de tentatives échouées est-il mémorisé ?
Dans quelles conditions est-il réinitialisé ?

Comment l'application détermine-t-elle si un compte peut
être réactivé ?

## 4. Analyse critique

Contre quel type d'attaque ce mécanisme permet-il de se protéger ?

Ce mécanisme peut-il avoir des conséquences sur un utilisateur
légitime du service ?

Quelles autres limites identifiez-vous dans cette version ?
Quelles améliorations pourriez-vous proposer ?

Justifiez vos réponses à partir de vos tests et de votre
analyse du code.

Préparez vos réponses avant la mise en commun.