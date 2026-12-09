# Atelier Authentification - Version 11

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

Déconnectez-vous. Reprenez les deux comptes de test de la version précédente
(ou recréez-les et attribuez le rôle `admin` à l'un d'eux si la table a été réinitialisée).

Essayez d'accéder directement à `journal.php` sans être connecté,
puis avec le compte de rôle `user`, puis avec le compte de rôle `admin`.
Déconnectez-vous entre les essais.

Comparez les résultats avec ceux de la version précédente.

## 3. Analyse du code

Étudiez notamment `admin.php`, `journal.php` et les informations de session
utilisées dans ces pages.

Identifiez les changements par rapport à la version précédente et
expliquez leur rôle.

## 4. Analyse critique

Quelle différence faites-vous entre l'authentification et le contrôle
des autorisations ?
Que faudrait-il prévoir pour protéger d'autres fonctionnalités réservées ?

Justifiez vos réponses à partir de vos tests et de votre analyse du code.

Préparez vos réponses avant la mise en commun.
