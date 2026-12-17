#!/usr/bin/env bash
#
# Création / configuration du compte administrateur (KAN-35).
#
# Renseigne admin.default.identifiant et admin.default.password dans .env,
# puis lance les migrations et le seeder AdminSeeder. Le mot de passe est
# saisi de façon masquée et n'est jamais affiché ni committé (.env est ignoré
# par git). Le hachage est réalisé par le modèle (password_hash).
#
# Usage :
#   bash tools/creer-admin.sh            # configuration standard
#   bash tools/creer-admin.sh --reset    # réinitialise la base (DEV, efface tout)
#
set -euo pipefail

# Se placer à la racine du dépôt (dossier parent de tools/).
cd "$(dirname "$0")/.."

RESET=0
if [ "${1:-}" = "--reset" ]; then
    RESET=1
fi

# --- 1. Vérifications de base -------------------------------------------------
if [ ! -f spark ]; then
    echo "Erreur : 'spark' introuvable. Lancez ce script depuis le dépôt CodeIgniter." >&2
    exit 1
fi
if ! command -v php >/dev/null 2>&1; then
    echo "Erreur : PHP est introuvable dans le PATH." >&2
    exit 1
fi

# --- 2. S'assurer que .env existe (CI4 ne lit QUE .env, pas le modèle 'env') --
if [ ! -f .env ]; then
    echo "Aucun fichier .env : création à partir du modèle 'env'…"
    cp env .env
fi

# --- 3. Identifiant -----------------------------------------------------------
read -rp "Identifiant admin [admin] : " IDENT
IDENT="${IDENT:-admin}"
if [ "${#IDENT}" -lt 3 ]; then
    echo "Erreur : l'identifiant doit contenir au moins 3 caractères." >&2
    exit 1
fi

# --- 4. Mot de passe (masqué, confirmé, longueur >= 8) ------------------------
while true; do
    read -rsp "Mot de passe admin (min. 8 caractères) : " PASS; echo
    read -rsp "Confirmez le mot de passe              : " PASS2; echo
    if [ "$PASS" != "$PASS2" ]; then
        echo "  → Les deux saisies diffèrent, recommencez."
        continue
    fi
    if [ "${#PASS}" -lt 8 ]; then
        echo "  → Mot de passe trop court (min. 8 caractères), recommencez."
        continue
    fi
    case "$PASS" in
        \#*|*" ") echo "  → Évitez un '#' en début ou un espace en fin de mot de passe (lecture .env)."; continue ;;
    esac
    break
done

# --- 5. Mise à jour de .env ---------------------------------------------------
# On retire les anciennes lignes admin.default.* (commentées ou non) puis on
# réécrit les valeurs : pas de doublon, le reste du .env est préservé.
TMP="$(mktemp)"
grep -vE '^[[:space:]]*#?[[:space:]]*admin\.default\.(identifiant|password)[[:space:]]*=' .env > "$TMP" || true
{
    echo ""
    echo "# Compte admin (renseigné par tools/creer-admin.sh — KAN-35)"
    echo "admin.default.identifiant = ${IDENT}"
    echo "admin.default.password = ${PASS}"
} >> "$TMP"
mv "$TMP" .env
echo "✓ .env mis à jour (admin.default.identifiant / admin.default.password)."

# --- 6. Migrations (ou réinitialisation en dev) -------------------------------
if [ "$RESET" -eq 1 ]; then
    echo
    read -rp "⚠️  --reset va EFFACER toutes les données (migrate:refresh). Continuer ? [o/N] " OK
    case "$OK" in
        [oO]*) echo "→ Réinitialisation de la base…"; php spark migrate:refresh ;;
        *)     echo "Annulé."; exit 1 ;;
    esac
else
    echo "→ Application des migrations…"
    php spark migrate
fi

# --- 7. Création du compte admin ----------------------------------------------
echo "→ Exécution du seeder AdminSeeder…"
php spark db:seed AdminSeeder

# --- 8. Vérification ----------------------------------------------------------
echo "→ Contenu de la table 'utilisateur' :"
php spark db:table utilisateur || true

cat <<MSG

Terminé ✅
  Connexion : lancez « php spark serve » puis ouvrez
  http://localhost:8080/admin/connexion
  Identifiant : ${IDENT}   (saisissez le mot de passe en clair)

Remarques
  • Le seeder NE met PAS à jour un compte déjà existant. Pour changer le mot de
    passe : relancez avec « bash tools/creer-admin.sh --reset » (DEV, efface les
    données) ou supprimez la ligne de la table 'utilisateur' avant de relancer.
  • Si « AdminSeeder ignoré » s'affiche, c'est que admin.default.password est vide
    dans .env (ou que .env n'est pas lu).
MSG
