# Adhésion et newsletter

## Adhésion en ligne (KAN-53)

**Périmètre retenu : simple demande, sans paiement.** La cotisation se règle directement avec
l'association ; le paiement en ligne dépend de l'étude Axepta (KAN-50).

- Formulaire : `adherer` (prénom, nom, e-mail, téléphone et message facultatifs, consentement).
- Consultation et export CSV : `admin/adhesions` (connexion admin requise).
- Les champs sont à confirmer avec l'association.
- Aucune purge automatique : la durée de conservation est à définir (RGPD).

## Newsletter (KAN-56)

**Décision : les inscrits sont stockés dans la base du site**, sans outil externe. L'envoi des
newsletters n'est pas inclus : l'association exporte la liste en CSV.

- Inscription : `newsletter` (lien dans le pied de page), avec consentement.
- Désinscription : `newsletter/desinscription` ; l'adresse est supprimée de la base.
- Consultation et export : `admin/newsletter` (connexion admin requise).

Limite : sans envoi de courriel, l'adresse n'est pas vérifiée. Une personne peut inscrire ou
désinscrire l'adresse d'une autre. Si un envoi est mis en place, ajouter une confirmation par lien.
