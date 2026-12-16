# Compatibilité navigateurs (KAN-17)

Vérification du 16/12/2026, pages Accueil et L'association.

| Navigateur | État |
|---|---|
| Firefox (Linux, sans interface) | Affichage à 360, 820 et 1440 px, menu burger, mode sombre : OK, aucune erreur en console |
| Chrome / Chromium | **À vérifier** |
| Edge | **À vérifier** |
| Safari | **À vérifier** si un appareil est disponible |

## Formulaires
Aucun formulaire n'existe encore : à retester quand le contact et le bénévolat seront en place.

## Écarts connus
Le mode sombre et les couleurs utilisent `light-dark()` : il faut Chrome/Edge 123, Firefox 120 ou Safari 17.5 au minimum.
Sur un navigateur plus ancien, les couleurs concernées ne s'appliquent pas.
