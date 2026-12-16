# Inscription aux événements (KAN-55)

- Formulaire sur la page de l'événement (`evenements/{id}`) : prénom, nom, e-mail, consentement.
- Ouvert jusqu'au jour de l'événement inclus. Une adresse ne compte qu'une fois par événement.
- Consultation et export CSV : `admin/evenements/{id}/inscriptions` (connexion admin requise).
- Supprimer un événement supprime ses inscriptions.

À définir avec l'association : nombre de places, informations demandées, e-mail de confirmation
et durée de conservation des données (RGPD).
