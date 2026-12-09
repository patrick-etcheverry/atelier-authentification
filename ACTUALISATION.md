# Atelier : authentification PHP/MySQL

Les versions sont publiées progressivement par l'enseignant sur la branche `master`.
Ce dépôt est destiné à un environnement pédagogique isolé : certaines versions sont volontairement vulnérables. N'utilisez pas de mots de passe réels et ne déployez pas cette application sur Internet.

## Récupérer le code initial

```bash
git clone https://github.com/patrick-etcheverry/atelier-authentification.git
cd atelier-authentification
```

Suivez les indications du README de la version courante pour configurer votre base de données et déployer `bd.sql` via `deployer_bd.php`.

## Récupérer une nouvelle version

```bash
bash actualiser.sh
```

L'actualisation efface les modifications locales des fichiers suivis par Git. Les fichiers de configuration locaux `config_bd.php` et `config_app.php` ne sont pas suivis et sont conservés.

À partir de la version 07, si `config_bd.php` existe et que `config_app.php` n'existe pas, le script crée `config_app.php` en réutilisant les paramètres MySQL du premier fichier et en ajoutant les paramètres applicatifs du modèle. Conservez les deux fichiers. Si vous commencez directement avec une version 07 ou ultérieure, créez `config_app.php` à partir de son modèle.

**La base de données n'est pas réinitialisée automatiquement.** Réexécutez `deployer_bd.php` selon les consignes de l'enseignant : cette opération supprime et recrée la table des utilisateurs.

Le fichier `README.md` décrit la version courante. Vous pouvez consulter les commits publiés avec `git log --oneline`.
