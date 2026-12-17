# Guide d'installation et de déploiement

Site vitrine de l'association **Les Z'Associés** (Le Havre), développé avec
**CodeIgniter 4**.

Ce document s'adresse à une personne à l'aise avec la ligne de commande
(installation locale pour le développement, puis mise en production). Pour
l'usage courant de l'interface d'administration, voir `manuel-administration.md`.

---

## 1. Prérequis

- **PHP 8.2 ou supérieur** (contrainte `"php": "^8.2"` dans `composer.json`),
  avec les extensions requises par CodeIgniter 4 :
  `intl`, `mbstring`, `json`, et le pilote de base de données
  (`pgsql` / `pdo_pgsql` pour PostgreSQL). Les extensions `curl` et `gd`
  (traitement d'images) sont recommandées.
- **Composer** (gestionnaire de dépendances PHP).
- **PostgreSQL** (le projet est configuré avec le pilote `Postgre` ;
  voir `app/Config/Database.php`).
- **Git**.

Vérification rapide :

```bash
php -v          # 8.2+
composer -V
psql --version
```

---

## 2. Installation en local (développement)

### 2.1 Récupérer le code

```bash
git clone https://github.com/Les-Zassocies/Les-Z-Associes.git
cd Les-Z-Associes
```

### 2.2 Installer les dépendances

```bash
composer install
```

### 2.3 Créer le fichier d'environnement

CodeIgniter 4 ne lit **que** le fichier `.env` (le fichier `env` fourni n'est
qu'un modèle). Copiez-le :

```bash
cp env .env
```

> Le fichier `.env` n'est **jamais** versionné (il est ignoré par Git). Il
> contient toute la configuration sensible : ne mettez donc **aucun** mot de
> passe ni clé en dur dans le code ou dans un commit.

### 2.4 Configurer la base de données dans `.env`

Décommentez et renseignez les lignes de la section `DATABASE` (adaptez les
valeurs à votre installation PostgreSQL) :

```dotenv
database.default.hostname = localhost
database.default.database = leszassocies
database.default.username = votre_utilisateur
database.default.password = votre_mot_de_passe
database.default.DBDriver = Postgre
database.default.port = 5432
```

Pensez aussi à définir l'URL de base et, de préférence, à générer une clé
d'application (utilisée pour le chiffrement et les sessions) :

```dotenv
app.baseURL = 'http://localhost:8080/'
```

```bash
php spark key:generate
```

### 2.5 Créer les tables et les données de départ

Appliquez les migrations (création du schéma) :

```bash
php spark migrate
```

Chargez les données de démonstration (missions, actualités, événements,
membres, textes…) pour disposer d'un site déjà peuplé :

```bash
php spark db:seed DemoSeeder
```

> Les seeders dédiés (`MissionSeeder`, `EvenementSeeder`, `MembreSeeder`,
> `ContenuSeeder`…) peuvent aussi être lancés individuellement si besoin.

### 2.6 Créer le compte administrateur

Un script est fourni pour créer le compte d'accès à l'espace d'administration.
Il crée `.env` au besoin, enregistre l'identifiant et le mot de passe
(saisie **masquée**, jamais affichée ni committée), applique les migrations et
exécute le seeder du compte admin :

```bash
bash tools/creer-admin.sh
```

Le mot de passe est **haché** (via `password_hash`) par l'application : il n'est
stocké en clair nulle part. L'identifiant et le mot de passe en clair ne
figurent que dans votre `.env` local, le temps de l'initialisation.

> Pour réinitialiser entièrement la base en développement (⚠️ efface toutes les
> données), le script accepte une option : `bash tools/creer-admin.sh --reset`.

### 2.7 Lancer le serveur de développement

```bash
php spark serve
```

Le site est accessible sur **http://localhost:8080** et l'espace
d'administration sur **http://localhost:8080/admin/connexion**.

---

## 3. Déploiement en production

### 3.1 Récupérer le code et les dépendances

```bash
git clone https://github.com/Les-Zassocies/Les-Z-Associes.git
cd Les-Z-Associes
composer install --no-dev --optimize-autoloader
```

L'option `--no-dev` évite d'installer les outils de développement sur le
serveur.

### 3.2 Configurer `.env` pour la production

Créez le `.env` (`cp env .env`) puis renseignez au minimum :

```dotenv
CI_ENVIRONMENT = production

app.baseURL = 'https://www.adresse-du-site.fr/'
app.forceGlobalSecureRequests = true

database.default.hostname = ...
database.default.database = ...
database.default.username = ...
database.default.password = ...
database.default.DBDriver = Postgre
database.default.port = 5432
```

- `CI_ENVIRONMENT = production` masque les messages d'erreur détaillés aux
  visiteurs et active les optimisations.
- `app.baseURL` doit pointer vers l'adresse **publique en HTTPS**.
- `app.forceGlobalSecureRequests = true` **force le HTTPS** : toute requête en
  HTTP est redirigée vers HTTPS (à n'activer qu'une fois le certificat TLS en
  place, sinon le site devient inaccessible).

Générez également une clé d'application :

```bash
php spark key:generate
```

> Toute la configuration sensible (base de données, SMTP pour les e-mails de
> contact, clés) vit dans `.env`. Aucun secret ne doit être écrit dans le code
> ni dans un dépôt Git.

### 3.3 Base de données et compte admin

```bash
php spark migrate
```

Créez ensuite le compte administrateur avec le script fourni (voir § 2.6) :

```bash
bash tools/creer-admin.sh
```

Les données de démonstration (`DemoSeeder`) ne doivent **pas** être chargées en
production : le contenu réel sera saisi via l'espace d'administration.

### 3.4 Serveur web et racine publique

- La racine du serveur web (document root) doit pointer sur le dossier
  **`public/`** et **jamais** sur la racine du projet (pour ne pas exposer
  `.env`, `app/`, `system/`, `writable/`…).
- Configurez Apache (`mod_rewrite` actif) ou Nginx pour servir `public/index.php`.
- Installez un **certificat TLS** (HTTPS) avant d'activer
  `app.forceGlobalSecureRequests`.

### 3.5 Droits sur le dossier `writable/`

Le dossier **`writable/`** (cache, logs, sessions, fichiers téléversés) doit
être **accessible en écriture** par l'utilisateur du serveur web. Exemple :

```bash
chown -R www-data:www-data writable/
chmod -R u+rwX writable/
```

Vérifiez après coup que les logs, le cache et le téléversement des photos de
missions fonctionnent.

### 3.6 Mises à jour ultérieures

À chaque nouvelle version du site :

```bash
git pull
composer install --no-dev --optimize-autoloader
php spark migrate
```

Pensez à sauvegarder la base de données et le dossier `writable/uploads`
(photos) avant toute mise à jour importante.

---

## 4. Points de vérification

- Les pages publiques s'affichent sans erreur.
- La connexion à l'administration fonctionne (`/admin/connexion`).
- L'envoi du formulaire de contact arrive bien par e-mail (configuration SMTP
  dans `.env`).
- Le téléversement d'une photo de mission fonctionne (droits `writable/`).
- En production, l'accès en HTTP redirige bien vers HTTPS.
