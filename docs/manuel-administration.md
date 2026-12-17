# Manuel d'utilisation de l'espace d'administration

Site vitrine de l'association **Les Z'Associés** (Le Havre).

Ce manuel s'adresse aux personnes de l'association qui gèrent le contenu du
site au quotidien. Aucune compétence technique n'est nécessaire : il suffit de
savoir utiliser un navigateur web (Firefox, Chrome, Edge…).

Pour l'installation du site et sa mise en ligne, voir le document technique
`installation-deploiement.md`.

---

## 1. Généralités

L'espace d'administration est une partie privée du site, protégée par un
identifiant et un mot de passe. Le public n'y a pas accès.

- **Adresse de connexion** : `https://<adresse-du-site>/admin/connexion`
  (en local, pendant les essais : `http://localhost:8080/admin/connexion`).
- Toute la zone d'administration se trouve sous l'adresse `.../admin`.
- Si vous essayez d'ouvrir une page d'administration sans être connecté, le
  site vous renvoie automatiquement vers la page de connexion.

> Le compte administrateur est créé une seule fois, au moment de l'installation,
> par la personne qui met le site en place (voir `installation-deploiement.md`,
> script `tools/creer-admin.sh`). Conservez l'identifiant et le mot de passe
> dans un endroit sûr (gestionnaire de mots de passe de préférence).

---

## 2. Se connecter et se déconnecter

### Se connecter

1. Ouvrez l'adresse `.../admin/connexion`.
2. Saisissez votre **identifiant** puis votre **mot de passe**.
3. Cliquez sur le bouton de connexion.

Si les informations sont correctes, vous arrivez sur le **tableau de bord**
(`.../admin`). En cas d'erreur, un message s'affiche et le mot de passe n'est
jamais réaffiché ; recommencez la saisie.

### Se déconnecter

Utilisez le lien **Déconnexion** (adresse `.../admin/deconnexion`).
Pensez à vous déconnecter systématiquement sur un ordinateur partagé.

---

## 3. Le tableau de bord

Après connexion, le **tableau de bord** (`.../admin` ou
`.../admin/tableau-de-bord`) regroupe les accès aux différentes rubriques
administrables :

- les **actualités** ;
- les **photos par mission** ;
- les **événements** ;
- les **textes** du site ;
- les **adhésions** et les **abonnés à la newsletter** (consultation/export).

---

## 4. Gérer les actualités

Rubrique : `.../admin/actualites`.

La liste des actualités affiche chaque article avec les actions disponibles.

### Ajouter une actualité

1. Depuis la liste, cliquez sur **Ajouter** (`.../admin/actualites/ajouter`).
2. Remplissez le formulaire (titre, contenu, éventuellement une image, etc.).
3. Validez : l'actualité est enregistrée et vous revenez à la liste avec un
   message de confirmation.

Si un champ obligatoire est manquant ou incorrect, le formulaire se réaffiche
avec vos saisies conservées et les erreurs indiquées. Corrigez puis validez.

### Modifier une actualité

1. Dans la liste, cliquez sur **Modifier** de l'article concerné
   (`.../admin/actualites/<numéro>/modifier`).
2. Ajustez les informations puis validez.

### Supprimer une actualité

1. Dans la liste, cliquez sur **Supprimer**
   (`.../admin/actualites/<numéro>/supprimer`).
2. Une **page de confirmation** s'affiche : la suppression n'est jamais faite
   par un simple clic, il faut confirmer.
3. Confirmez pour supprimer définitivement l'article.

> La suppression est **définitive** : l'article ne peut pas être récupéré
> depuis le site. En cas de doute, préférez la modification.

### Partager une actualité

Dans la liste des actualités, chaque article dispose d'un bouton **Partager**
qui déroule des liens vers **Facebook**, **X (Twitter)** et **LinkedIn**.
Cliquer sur l'un d'eux ouvre le réseau social concerné, pré-rempli pour publier
un lien vers la page publique des actualités du site. C'est un moyen rapide de
relayer une nouvelle sur les réseaux de l'association.

---

## 5. Gérer les photos par mission

Rubrique : `.../admin/missions`.

Les photos sont organisées **par mission (action)**. Vous ne créez pas les
missions depuis cet écran : vous ajoutez des photos aux missions existantes,
qui alimentent la mini-galerie visible sur la page publique de chaque mission.

### Voir et ajouter des photos à une mission

1. Depuis `.../admin/missions`, choisissez une mission : vous arrivez sur la
   page de gestion de ses photos (`.../admin/missions/<numéro>/photos`).
2. Sélectionnez un fichier image et téléversez-le.
3. La photo apparaît dans la galerie de la mission.

Si le fichier n'est pas une image valide (format ou taille non conforme), un
message d'erreur s'affiche et le téléversement est refusé.

### Supprimer une photo

Depuis la page des photos d'une mission, utilisez le bouton **Supprimer** de la
photo concernée, puis confirmez. La photo est retirée de la galerie.

---

## 6. Gérer les événements

Rubrique : `.../admin/evenements`.

Les événements alimentent le calendrier / l'agenda de la rubrique « Actualités
et événements » du site.

### Ajouter un événement

1. Depuis la liste, cliquez sur **Ajouter**
   (`.../admin/evenements/ajouter`).
2. Renseignez le formulaire (intitulé, date(s), description…) puis validez.

### Modifier un événement

Dans la liste, cliquez sur **Modifier**
(`.../admin/evenements/<numéro>/modifier`), ajustez puis validez.

### Supprimer un événement

Cliquez sur **Supprimer** (`.../admin/evenements/<numéro>/supprimer`), puis
**confirmez** sur la page dédiée. La suppression est définitive.

---

## 7. Éditer les textes du site

Rubrique : `.../admin/textes`.

Cette rubrique permet de modifier directement certains **textes affichés sur
les pages publiques** (par exemple les contenus de présentation) sans toucher au
code.

1. Depuis `.../admin/textes`, repérez le texte à mettre à jour.
2. Cliquez sur **Modifier** (`.../admin/textes/<numéro>/modifier`).
3. Modifiez le contenu puis validez : la nouvelle version s'affiche aussitôt
   sur le site public.

> Il s'agit de modifier des textes **existants**. L'ajout ou la suppression de
> blocs de texte relève d'une intervention technique sur le site.

---

## 8. Adhésions et abonnés à la newsletter

Rubriques : `.../admin/adhesions` et `.../admin/newsletter`.

Ces écrans permettent de **consulter** les demandes d'adhésion et la liste des
abonnés à la newsletter envoyées depuis le site public, et de les **exporter**
(`.../admin/adhesions/export`, `.../admin/newsletter/export`) pour les
retravailler dans un tableur.

> Les **messages du formulaire de contact** ne sont **pas** stockés dans
> l'administration : ils sont transmis directement par e-mail à l'association
> (choix du cahier des charges). Vous les retrouvez donc dans votre messagerie,
> pas ici.

---

## 9. Bonnes pratiques

### Protection des données (RGPD)

- Les adhésions et abonnés contiennent des **données personnelles** : ne les
  exportez que lorsque c'est nécessaire, ne les diffusez pas, et supprimez les
  fichiers exportés dès qu'ils ne servent plus.
- Ne communiquez jamais ces listes à des tiers sans base légale.

### Consentement à la diffusion des photos

- Ne publiez une photo où des personnes sont **reconnaissables** que si vous
  disposez de leur **consentement** à la diffusion (et de celui des parents pour
  les mineurs).
- En cas de demande de retrait, supprimez la photo concernée via
  `.../admin/missions/<numéro>/photos` sans délai.

### Qualité et poids des images

- Privilégiez des photos **nettes**, bien cadrées et **horizontales** pour les
  galeries.
- **Réduisez le poids** des images avant de les téléverser (idéalement sous
  ~1 Mo) : une page qui charge trop d'images lourdes devient lente, surtout sur
  mobile.
- Vérifiez que vous avez le **droit d'utiliser** l'image (pas de photo trouvée
  sur Internet sans autorisation).

### Rédaction

- Relisez-vous : titres clairs, dates exactes, pas de fautes.
- Mettez à jour les événements passés pour garder un agenda à jour.

### Sécurité du compte

- Utilisez un **mot de passe long et unique** pour le compte administrateur.
- Déconnectez-vous après chaque session sur un poste partagé.
- Ne partagez pas vos identifiants par e-mail ou messagerie non sécurisée.

---

## 10. Accompagnement et prise en main

Pour que l'association soit **autonome** dans la gestion du site, une session de
passation est organisée avec l'équipe projet. Voici le plan proposé.

### Objectifs

- Rendre l'association autonome sur les tâches courantes (actualités, photos,
  événements, textes).
- S'assurer que les référents savent se connecter, publier et corriger une
  erreur sans assistance.
- Transmettre les bons réflexes RGPD et de qualité de contenu.

### Participants

- 1 à 2 **référents** de l'association (idéalement ceux qui géreront le site).
- 1 ou 2 membres de l'équipe projet.

### Durée

Environ **1 h 30 à 2 h**, en présentiel ou en visio avec partage d'écran.

### Déroulé proposé

1. **Présentation générale** (10 min) : organisation du site, différence entre
   partie publique et espace d'administration.
2. **Connexion / déconnexion** (10 min) : chaque référent se connecte avec son
   mot de passe.
3. **Actualités** (25 min) : ajouter, modifier, supprimer et partager une
   actualité ; chaque référent publie un article de test.
4. **Photos par mission** (20 min) : téléverser et supprimer une photo ; rappel
   du consentement à la diffusion.
5. **Événements** (15 min) : créer et modifier un événement du calendrier.
6. **Textes du site** (10 min) : modifier un texte de présentation.
7. **Adhésions / newsletter** (10 min) : consultation et export, rappels RGPD.
8. **Questions / cas concrets** (15 min) : les référents réalisent une tâche
   réelle de leur choix, en autonomie.

### Points à couvrir impérativement

- Où et comment se connecter, que faire en cas de mot de passe oublié (contacter
  la personne qui a installé le site pour le réinitialiser).
- Le caractère **définitif** des suppressions et le réflexe de confirmation.
- Le **consentement photos** et le droit au retrait.
- Le fait que les **messages de contact arrivent par e-mail** (pas dans
  l'administration).
- Les règles RGPD sur les exports d'adhésions et d'abonnés.

### Livrables remis à l'association

- Le présent **manuel d'administration**.
- Le **guide d'installation et de déploiement** (`installation-deploiement.md`).
- Les identifiants du compte administrateur, transmis de façon sécurisée.
- Un **contact** au sein de l'équipe projet pour les questions ultérieures.

Ces livrables sont cohérents avec le rapport de projet (parties Réalisation,
Checklist fonctionnelle et Manuel).
