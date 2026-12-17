# Étude de faisabilité du paiement en ligne — Axepta BNP Paribas (KAN-50)

## Contexte et objectif

Le cahier des charges (CDC §4.5) envisage un paiement en ligne sécurisé pour les **dons**,
et la solution **Axepta BNP Paribas** est à étudier. Les dons relèvent de la priorité **P2**
(complémentaire) : cette fiche est un livrable **documentaire** pour le rapport, destiné à
décider s'il faut intégrer un paiement en ligne et, le cas échéant, avec quelle solution.
Aucune ligne de code applicatif n'est produite à ce stade.

Toutes les caractéristiques techniques et tarifaires ci-dessous sont **à confirmer** auprès de
BNP Paribas et de sa documentation officielle : elles servent de cadrage, pas d'engagement.

## Présentation d'Axepta BNP Paribas

Axepta est l'offre d'**encaissement en ligne (PSP, passerelle de paiement)** de BNP Paribas,
destinée aux marchands ayant un contrat d'acceptation de paiement par carte. Le principe
général d'une passerelle de paiement :

- **Page de paiement hébergée** *(à confirmer comme disponible chez Axepta)* : le visiteur est
  redirigé vers une page tenue par la banque pour saisir ses coordonnées de carte. L'association
  ne voit ni ne stocke jamais le numéro de carte. C'est l'option la plus simple et la plus sûre.
- **Intégration par API / champs intégrés** : le formulaire reste sur le site. Cette voie offre
  plus de maîtrise visuelle mais augmente fortement les exigences de sécurité (voir PCI-DSS) et
  la charge de développement. **Déconseillée** pour un site associatif.
- **Retour / callback** : après paiement, l'utilisateur est renvoyé vers une page de retour du
  site (succès / échec / annulation), et la banque notifie le serveur du résultat définitif
  (notification serveur à serveur). Le résultat doit être **vérifié côté serveur** (signature /
  jeton) avant d'être considéré comme valide — *modalités exactes à vérifier dans la doc Axepta*.

## Prérequis

- **Contrat marchand (VAD / e-commerce) auprès de BNP Paribas** et souscription à l'offre Axepta.
  Démarche commerciale et contractuelle, à prévoir en amont (délai à anticiper).
- **Compte bancaire de l'association** pour recevoir les fonds (rattaché au contrat marchand).
- **Statut juridique de l'association** permettant de recevoir des dons en ligne ; selon le cas,
  capacité à émettre des **reçus fiscaux** (point à traiter avec le trésorier — à confirmer).
- **HTTPS / TLS** obligatoire sur le site (déjà prévu, cf. KAN-43).
- **Environnement de test (sandbox)** fourni par Axepta pour valider l'intégration avant la mise
  en production — *disponibilité et modalités à vérifier dans la doc BNP*.
- **PCI-DSS** : la conformité est exigée dès qu'on manipule des données de carte. L'usage d'une
  **page de paiement hébergée** réduit fortement le périmètre à la charge de l'association,
  puisque les numéros de carte ne transitent jamais par notre serveur.

## Complexité d'intégration dans CodeIgniter 4

Avec une page de paiement hébergée, l'intégration reste **modérée** et compatible MVC :

- Une **route de redirection** (ex. `dons/payer`, POST) qui prépare la requête de paiement
  (montant, référence de la transaction, URLs de retour) et redirige vers la page hébergée.
- Une ou plusieurs **routes de retour** (succès / échec / annulation) pour afficher le message
  à l'utilisateur.
- Une **route de notification serveur** recevant la confirmation de la banque, avec
  **vérification de signature / du jeton** avant de valider le don côté serveur.
- **Aucune donnée de carte stockée ni traitée** par l'application.
- **Clés et identifiants marchands exclusivement dans `.env`** (jamais en dur dans le code, la
  doc ou un commit), conformément aux règles du projet.
- Logique d'appel et de vérification isolée dans un **service / `app/Libraries`**, contrôleur
  mince, conformément au MVC.

Points d'attention : format exact des requêtes, méthode de signature et cycle des notifications
sont **spécifiques à Axepta et à vérifier dans sa documentation** avant tout développement.

## Coûts (indicatifs — à obtenir via devis BNP)

> Aucun chiffre précis n'est avancé ici : la tarification bancaire est contractuelle et
> doit être obtenue par **devis auprès de BNP Paribas**.

- **Frais de mise en place / abonnement** : possibles frais d'ouverture et/ou abonnement
  mensuel — *à confirmer au devis*.
- **Commission par transaction** : généralement un pourcentage du montant + part fixe par
  opération — *barème à confirmer au devis*.
- **Coût interne** : temps de développement et de maintenance de l'intégration.

Pour une association, ces frais sont à mettre en regard du **volume de dons attendu** : un
faible volume peut rendre une passerelle bancaire peu rentable face à une solution dédiée.

## Comparatif des alternatives

| Solution | Cible | Mise en place | Coût (indicatif, à confirmer) | Reçus fiscaux | Complexité technique |
|---|---|---|---|---|---|
| **Axepta BNP Paribas** | Marchands (banque) | Contrat marchand BNP requis | Frais + commission (devis) | À gérer par l'asso | Modérée (page hébergée) |
| **HelloAsso** | Associations françaises | Compte asso, sans contrat marchand | **Sans commission** ; pourboire optionnel du donateur | Gérés par la plateforme | Faible (redirection / widget) |
| **Stripe** | Tout e-commerce | Compte Stripe | Commission par transaction (devis) | À gérer par l'asso | Modérée à élevée |
| **PayPal** | Tout e-commerce | Compte PayPal | Commission par transaction | À gérer par l'asso | Faible à modérée |

*HelloAsso est très répandu chez les associations françaises et son modèle sans commission (les
frais reposent sur un pourboire facultatif du donateur) est souvent le plus adapté à une petite
structure. Caractéristiques et conditions exactes **à vérifier** sur le site de chaque solution.*

## Recommandation

**Reporter l'intégration d'Axepta BNP Paribas** pour la première version du site.

Justification :

- Le don est en **P2** : non indispensable à la mise en ligne initiale.
- Axepta suppose un **contrat marchand bancaire** (démarche, délai et coûts) peu proportionné au
  volume de dons attendu pour une petite association à ce stade.
- Une alternative comme **HelloAsso**, pensée pour les associations et sans commission, permet
  d'encaisser des dons plus vite et à moindre coût, avec gestion des reçus fiscaux.

**Piste conseillée** : prévoir d'abord sur la page Dons un renvoi vers une solution dédiée aux
associations (type HelloAsso), et conserver l'intégration Axepta comme option si l'association
dispose déjà d'un contrat BNP ou souhaite un encaissement directement sur son compte bancaire.
Dans tous les cas, confirmer coûts et modalités par devis avant décision définitive.

> Décision à valider avec l'association et l'équipe ; chiffres et spécificités techniques
> **à confirmer** auprès des fournisseurs.
