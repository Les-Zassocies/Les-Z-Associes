#!/usr/bin/env bash
#
# Sauvegarde du site « Les Z'Associés »
#
# Fait un dump horodaté de la base PostgreSQL et une archive tar des
# fichiers uploadés et des ressources front. Les identifiants de la base
# sont lus depuis le fichier .env du dépôt : aucun secret n'est écrit en dur.
#
# Usage :  ./tools/sauvegarde.sh
#
# Voir docs/sauvegardes-maintenance.md pour la procédure complète.

set -euo pipefail

# --------------------------------------------------------------------
# Emplacements
# --------------------------------------------------------------------

# Racine du dépôt = dossier parent de tools/
RACINE="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
FICHIER_ENV="$RACINE/.env"

# Dossier de destination HORS dépôt (modifiable via la variable DEST).
DEST="${DEST:-$RACINE/../sauvegardes}"

HORODATAGE="$(date +%Y%m%d-%H%M%S)"

# --------------------------------------------------------------------
# Lecture d'une variable depuis .env (lignes « cle = valeur », non commentées)
# --------------------------------------------------------------------

lire_env() {
    local cle="$1"
    # Première ligne non commentée « cle = valeur » ; on retire espaces et guillemets.
    grep -E "^[[:space:]]*${cle//./\\.}[[:space:]]*=" "$FICHIER_ENV" 2>/dev/null \
        | grep -vE "^[[:space:]]*#" \
        | head -n1 \
        | sed -E "s/^[^=]*=[[:space:]]*//; s/[[:space:]]+$//; s/^['\"]//; s/['\"]$//"
}

# --------------------------------------------------------------------
# Vérifications
# --------------------------------------------------------------------

if [ ! -f "$FICHIER_ENV" ]; then
    echo "Erreur : fichier .env introuvable ($FICHIER_ENV)." >&2
    echo "Copiez le modèle 'env' vers '.env' et renseignez la base." >&2
    exit 1
fi

if ! command -v pg_dump >/dev/null 2>&1; then
    echo "Erreur : pg_dump est introuvable. Installez le client PostgreSQL." >&2
    exit 1
fi

# --------------------------------------------------------------------
# Identifiants de la base (lus depuis .env)
# --------------------------------------------------------------------

DB_HOST="$(lire_env 'database.default.hostname')"
DB_NAME="$(lire_env 'database.default.database')"
DB_USER="$(lire_env 'database.default.username')"
DB_PASS="$(lire_env 'database.default.password')"
DB_PORT="$(lire_env 'database.default.port')"

DB_HOST="${DB_HOST:-localhost}"
DB_PORT="${DB_PORT:-5432}"

if [ -z "$DB_NAME" ] || [ -z "$DB_USER" ]; then
    echo "Erreur : database.default.database / database.default.username" >&2
    echo "ne sont pas renseignés (ou sont commentés) dans .env." >&2
    exit 1
fi

# --------------------------------------------------------------------
# Préparation du dossier de destination
# --------------------------------------------------------------------

mkdir -p "$DEST"
echo "Sauvegarde du site « Les Z'Associés »"
echo "  Destination : $DEST"
echo "  Horodatage  : $HORODATAGE"
echo

# --------------------------------------------------------------------
# 1) Dump de la base PostgreSQL
# --------------------------------------------------------------------

DUMP="$DEST/base-${DB_NAME}-${HORODATAGE}.dump"
echo "[1/2] Dump de la base '$DB_NAME' sur $DB_HOST:$DB_PORT ..."

# PGPASSWORD n'est exporté que le temps de la commande pg_dump.
PGPASSWORD="$DB_PASS" pg_dump \
    --host="$DB_HOST" \
    --port="$DB_PORT" \
    --username="$DB_USER" \
    --format=custom \
    --file="$DUMP" \
    "$DB_NAME"

echo "      -> $DUMP ($(du -h "$DUMP" | cut -f1))"
echo

# --------------------------------------------------------------------
# 2) Archive des fichiers uploadés et des ressources
# --------------------------------------------------------------------

ARCHIVE="$DEST/fichiers-${HORODATAGE}.tar.gz"
echo "[2/2] Archive des fichiers uploadés et des ressources ..."

# On archive uniquement les dossiers présents.
A_ARCHIVER=()
[ -d "$RACINE/writable/uploads" ]      && A_ARCHIVER+=("writable/uploads")
[ -d "$RACINE/public/assets/images" ]  && A_ARCHIVER+=("public/assets/images")

if [ "${#A_ARCHIVER[@]}" -eq 0 ]; then
    echo "      Aucun dossier de fichiers à archiver (writable/uploads, public/assets/images)."
else
    tar -czf "$ARCHIVE" -C "$RACINE" "${A_ARCHIVER[@]}"
    echo "      -> $ARCHIVE ($(du -h "$ARCHIVE" | cut -f1))"
fi
echo

# --------------------------------------------------------------------
# Rotation : on ne garde que les 14 sauvegardes les plus récentes de chaque type.
# --------------------------------------------------------------------

RETENTION="${RETENTION:-14}"
rotation() {
    local motif="$1"
    # shellcheck disable=SC2012
    ls -1t "$DEST"/$motif 2>/dev/null | tail -n +"$((RETENTION + 1))" | while read -r vieux; do
        echo "      Rotation : suppression de $(basename "$vieux")"
        rm -f "$vieux"
    done
}
rotation 'base-*.dump'
rotation 'fichiers-*.tar.gz'

echo "Sauvegarde terminée."
