# Sauvegardes et procédure de maintenance

Ce document décrit comment sauvegarder, restaurer, mettre à jour et surveiller
le site vitrine de l'association **Les Z'Associés** (CodeIgniter 4 +
PostgreSQL). Il répond au besoin du cahier des charges §11 : le site doit
pouvoir évoluer (sauvegardes, mises à jour régulières, maintenance technique).

> Tous les identifiants de la base proviennent du fichier `.env` (à la racine
> du dépôt, non versionné). **Aucun mot de passe ne doit être écrit en dur** ni
> dans un script, ni dans cette documentation.

Variables lues dans `.env` (voir le modèle `env`) :

| Variable | Rôle |
| --- | --- |
| `database.default.hostname` | hôte PostgreSQL |
| `database.default.port` | port (5432 par défaut) |
| `database.default.database` | nom de la base |
| `database.default.username` | utilisateur |
| `database.default.password` | mot de passe |
| `database.default.DBDriver` | pilote (`Postgre` en production) |

---

## 1. Sauvegarde

Deux éléments sont à sauvegarder ensemble :

1. **La base de données** PostgreSQL (actualités, missions, événements,
   candidatures bénévoles, comptes admin, etc.).
2. **Les fichiers déposés et les ressources** :
   - `writable/uploads/` : fichiers uploadés par l'application (photos des
     missions gérées depuis l'espace d'administration).
   - `public/assets/images/` : images front intégrées au site.

> Les logs, caches et sessions de `writable/` (`writable/logs/`,
> `writable/cache/`, `writable/session/`, `writable/debugbar/`) **ne sont pas**
> à sauvegarder : ils sont régénérés automatiquement.

### 1.1 Script fourni

Le script [`tools/sauvegarde.sh`](../tools/sauvegarde.sh) automatise tout :

```bash
./tools/sauvegarde.sh
```

Il lit les identifiants depuis `.env`, puis produit dans le dossier de
destination (par défaut `../sauvegardes/`, **hors dépôt**) :

- un dump horodaté de la base : `base-<nom>-<AAAAMMJJ-HHMMSS>.dump`
  (format `custom`, compressé, restaurable avec `pg_restore`) ;
- une archive des fichiers : `fichiers-<AAAAMMJJ-HHMMSS>.tar.gz`.

Variables d'environnement acceptées par le script :

| Variable | Défaut | Rôle |
| --- | --- | --- |
| `DEST` | `../sauvegardes` | dossier de destination |
| `RETENTION` | `14` | nombre de sauvegardes conservées par type |

```bash
# Exemple : ranger les sauvegardes ailleurs et n'en garder que 30
DEST=/srv/sauvegardes/les-z-associes RETENTION=30 ./tools/sauvegarde.sh
```

### 1.2 Commandes manuelles équivalentes

Si l'on préfère lancer les commandes à la main (les valeurs viennent de
`.env`, ici notées `$DB_*`) :

```bash
# Dump de la base (format custom, recommandé)
PGPASSWORD="$DB_PASS" pg_dump \
    --host="$DB_HOST" --port="$DB_PORT" --username="$DB_USER" \
    --format=custom --file="base-$(date +%Y%m%d-%H%M%S).dump" "$DB_NAME"

# Archive des fichiers déposés et des ressources
tar -czf "fichiers-$(date +%Y%m%d-%H%M%S).tar.gz" \
    writable/uploads public/assets/images
```

### 1.3 Fréquence, rotation et rangement

- **Fréquence conseillée** : une sauvegarde complète **quotidienne**
  (automatisable via `cron`), et systématiquement **avant chaque mise à jour**
  ou migration en production.
- **Rotation / rétention** : conserver au moins **14 sauvegardes** (≈ 2
  semaines). Le script applique cette rotation automatiquement.
- **Rangement** : stocker les dumps **hors du dépôt Git** (ils ne doivent
  jamais être commités) et, idéalement, les copier sur un support distinct du
  serveur (stockage externe) pour se prémunir d'une panne complète.

Exemple de tâche `cron` (sauvegarde chaque nuit à 3 h) :

```cron
0 3 * * * cd /chemin/vers/Les-Z-associes && ./tools/sauvegarde.sh >> ../sauvegardes/sauvegarde.log 2>&1
```

---

## 2. Restauration

### 2.1 Base de données

Pour un dump au format `custom` (celui produit par le script), utiliser
`pg_restore` :

```bash
# Restauration dans une base existante (vidée au préalable)
PGPASSWORD="$DB_PASS" pg_restore \
    --host="$DB_HOST" --port="$DB_PORT" --username="$DB_USER" \
    --clean --if-exists --dbname="$DB_NAME" base-<nom>-<horodatage>.dump
```

Si le dump a été fait en SQL brut (`pg_dump --format=plain`), le rejouer avec
`psql` :

```bash
PGPASSWORD="$DB_PASS" psql \
    --host="$DB_HOST" --port="$DB_PORT" --username="$DB_USER" \
    --dbname="$DB_NAME" --file=base-<nom>-<horodatage>.sql
```

### 2.2 Fichiers déposés et ressources

```bash
# À lancer depuis la racine du dépôt
tar -xzf fichiers-<horodatage>.tar.gz
```

Vérifier ensuite les droits d'écriture sur `writable/` :

```bash
chmod -R ug+rw writable
```

> Toujours tester une restauration sur un environnement de recette avant
> d'intervenir en production.

---

## 3. Mises à jour

Le site doit être mis à jour régulièrement (corrections, dépendances,
sécurité). **Procédure recommandée** : d'abord sur un environnement de
**recette**, puis en production une fois validé.

1. **Sauvegarder** avant toute intervention :
   ```bash
   ./tools/sauvegarde.sh
   ```
2. **Récupérer le code** à jour :
   ```bash
   git pull
   ```
3. **Mettre à jour les dépendances** :
   ```bash
   # Déploiement reproductible (versions figées par composer.lock)
   composer install --no-dev --optimize-autoloader

   # Montée de versions (à faire en recette, puis recommiter composer.lock)
   composer update
   ```
4. **Appliquer les migrations de base** :
   ```bash
   php spark migrate
   ```
5. **Vider les caches** :
   ```bash
   php spark cache:clear
   # au besoin, le cache de configuration/routes :
   php spark optimize
   ```
6. **Vérifier la configuration `.env`** en production :
   - `CI_ENVIRONMENT = production` (désactive l'affichage des erreurs) ;
   - `app.baseURL` correct (en `https://`) ;
   - `app.forceGlobalSecureRequests = true` pour forcer le HTTPS ;
   - identifiants `database.default.*` renseignés (pilote `Postgre`).
7. **Contrôler** le site (parcours visiteur et espace admin) et consulter les
   logs (voir §4).

En cas de problème après mise à jour : restaurer la sauvegarde (§2) et
revenir au commit précédent (`git checkout <commit>`).

---

## 4. Logs et maintenance

### 4.1 Logs applicatifs (CodeIgniter 4)

Les logs de l'application sont écrits dans **`writable/logs/`**, un fichier par
jour (`log-AAAA-MM-JJ.log`).

```bash
# Dernières lignes du log du jour
tail -n 50 writable/logs/log-$(date +%Y-%m-%d).log

# Suivre en direct
tail -f writable/logs/log-$(date +%Y-%m-%d).log
```

Le **niveau de log** se règle dans `.env` via `logger.threshold` :

| Valeur | Contenu journalisé |
| --- | --- |
| `0` | désactivé |
| `1` | erreurs uniquement |
| `4` | jusqu'aux infos |
| `9` | tout (debug) |

En production, un seuil bas (`1` à `4`) est conseillé pour éviter des fichiers
trop volumineux ; penser à purger régulièrement les anciens logs.

### 4.2 Logs du serveur web

Selon le serveur, les erreurs HTTP se consultent dans ses propres journaux,
par exemple :

```bash
# Apache
tail -f /var/log/apache2/error.log
# Nginx
tail -f /var/log/nginx/error.log
```

### 4.3 Logs PostgreSQL

Les erreurs et requêtes lentes côté base sont dans les journaux PostgreSQL
(emplacement selon l'installation) :

```bash
# Exemple Debian/Ubuntu
tail -f /var/log/postgresql/postgresql-*.log
```

### 4.4 Bonnes pratiques de maintenance

- Surveiller la taille de `writable/logs/` et `writable/cache/`.
- Vérifier régulièrement que les sauvegardes se déroulent (lire
  `../sauvegardes/sauvegarde.log` si la tâche `cron` est en place).
- Tester une restauration de temps en temps : une sauvegarde non testée n'est
  pas une sauvegarde fiable.
- Appliquer rapidement les mises à jour de sécurité de CodeIgniter et des
  dépendances (`composer outdated` pour repérer les versions obsolètes).
