#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "${BASH_SOURCE[0]}")"

# Récupérer la dernière version, même après un checkout ancien.
git fetch origin
git checkout -f master
git reset --hard origin/master

# À partir de v07, réutiliser les paramètres MySQL déjà saisis.
# Conserver config_bd.php : certaines anciennes versions en ont besoin.
if [[ -f config_app_template.php && -f config_bd.php && ! -e config_app.php && ! -L config_app.php ]]; then
    tmp="$(mktemp .config_app.XXXXXX)"
    trap 'rm -f -- "${tmp}"' EXIT
    {
        printf '%s\n' '<?php' "require_once __DIR__ . '/config_bd.php';" ''
        # Reprendre les paramètres applicatifs du modèle de la version publiée.
        grep -E "^define\('(MAX_CONNEXIONS_ECHOUEES|DELAI_ATTENTE_CONNEXION)'," config_app_template.php
    } > "${tmp}"
    if grep -Fq "define('MAX_CONNEXIONS_ECHOUEES'," "${tmp}" && \
       grep -Fq "define('DELAI_ATTENTE_CONNEXION'," "${tmp}"; then
        # Ne pas écraser un fichier créé entre-temps.
        (set -o noclobber; cat "${tmp}" > config_app.php)
        echo "config_app.php créé en réutilisant config_bd.php."
    else
        echo "Configuration non migrée : créez config_app.php à partir du modèle." >&2
        exit 1
    fi
fi

echo "Le code du TP est à jour."
echo "Si nécessaire, réexécutez deployer_bd.php dans votre navigateur (réinitialisation de la table)."
