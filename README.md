# Atelier Authentification - Version 05

## 1. Mise en place

Lorsque l’enseignant a publié cette version, actualisez votre dépôt :

```bash
bash actualiser.sh
```

Exécutez `deployer_bd.php` depuis votre navigateur pour initialiser la table `utilisateurs` pour cette version. Cette opération supprime les comptes de test précédents. Utilisez exclusivement une base et des comptes dédiés à l’atelier.

## 2. Unicité des adresses email

Étudiez les traitements réalisés lors de l’inscription.

## 3. Travail à réaliser

Créez un compte de test puis essayez de créer un second compte avec la même adresse email. Observez les messages et le contenu de la table.

## 4. Analyse du code

Étudiez notamment : `emailExiste()`, `inscription()`, `inscription.php` et la contrainte SQL `UNIQUE`.

Identifiez les changements par rapport à la version précédente et expliquez leur rôle.

Quelles limites identifiez-vous dans cette version ? Justifiez vos observations à partir de vos tests et du code, puis proposez des améliorations. Préparez votre réponse avant la mise en commun.
