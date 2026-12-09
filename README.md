# Atelier Authentification - Version 06

## 1. Mise en place

Lorsque l'enseignant a publié cette version, actualisez votre dépôt :

```bash
bash actualiser.sh
```

Exécutez `deployer_bd.php` depuis votre navigateur pour initialiser
la table `utilisateurs` pour cette version.

Cette opération supprime les comptes de test précédents.
Utilisez exclusivement une base et des comptes dédiés à l'atelier.

## 2. Expérimentation

Essayez de créer un compte avec chacun des mots de passe fictifs suivants :

- `Abc!1`
- `Abcdefgh!`
- `Abcd1234`
- `abcd1234!`
- `ABCD1234!`
- `Abcd1234#`
- `Abcd1234!`

Utilisez une adresse email qui n'est pas encore enregistrée afin que
le contrôle d'unicité ne perturbe pas vos expérimentations.

Pour chaque tentative, notez le résultat obtenu.

Déduisez de vos observations les critères de robustesse imposés
par cette version de l'application.

## 3. Analyse du code

Étudiez notamment :

- Le formulaire `inscription.html`.
- Le script `inscription.php`.
- La méthode `estRobuste()` de la classe `Utilisateur`.
- La méthode `inscription()` de la classe `Utilisateur`.

Identifiez les changements par rapport à la version précédente
et expliquez leur rôle.

Où les contrôles de robustesse du mot de passe sont-ils réalisés ?
Comment les erreurs sont-elles signalées à l'utilisateur ?

## 4. Analyse critique

Le contrôle de robustesse réalisé par le navigateur suffit-il
à empêcher l'inscription avec un mot de passe non conforme ?

Justifiez votre réponse à partir de vos tests et de votre analyse du code.

Quelles autres limites identifiez-vous dans cette version ?
Quelles améliorations pourriez-vous proposer ?

Préparez vos réponses avant la mise en commun.