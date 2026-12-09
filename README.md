# Atelier Authentification - Version 08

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

Ouvrez directement la nouvelle page `admin.php` dans votre navigateur,
sans vous authentifier. Observez les informations et fonctionnalités
présentées.

Connectez-vous ensuite avec un compte de test, puis ouvrez à nouveau
`admin.php`. Comparez les résultats, y compris dans une fenêtre privée.

## 3. Analyse du code

Étudiez notamment `admin.php` et `authentification.php`.

Identifiez les changements par rapport à la version précédente et
expliquez leur rôle.

## 4. Analyse critique

L'accès à la page d'administration dépend-il de l'authentification ?
Quelles améliorations pourriez-vous proposer ?

Justifiez vos réponses à partir de vos tests et de votre analyse du code.

Préparez vos réponses avant la mise en commun.
