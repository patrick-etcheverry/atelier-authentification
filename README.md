# Atelier Authentification - Version 10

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

Créez deux comptes fictifs avec des adresses email différentes.
Dans phpMyAdmin, attribuez le rôle `admin` à l'un des comptes.
Conservez le rôle `user` pour l'autre compte.

Connectez-vous successivement avec les deux comptes en vous déconnectant
entre chaque essai. Comparez les informations affichées et les fonctionnalités
proposées par le tableau de bord.

Ouvrez le journal des connexions avec le compte administrateur.
Notez l'adresse de cette page et comparez son comportement avec celui
obtenu lorsque vous êtes connecté avec le compte de rôle `user`.

## 3. Analyse du code

Étudiez notamment :

- Le fichier `bd.sql`.
- La classe `Utilisateur`.
- Le script `authentification.php`.
- Les pages `admin.php` et `journal.php`.

Identifiez les changements par rapport à la version précédente.
Comment le rôle est-il attribué, mémorisé et utilisé ?

## 4. Analyse critique

L'affichage conditionnel d'une fonctionnalité suffit-il à en contrôler l'accès ?
Quelles améliorations pourriez-vous proposer ?

Justifiez vos réponses à partir de vos tests et de votre analyse du code.

Préparez vos réponses avant la mise en commun.
