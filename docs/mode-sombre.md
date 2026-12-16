# Mode sombre (KAN-42)

**Décision (16/12/2026) : implémenté.**

## Étude
- Les couleurs sont centralisées en variables CSS : chaque rôle a une valeur claire et une valeur sombre via `light-dark()`.
- Sans choix de l'utilisateur, le site suit `prefers-color-scheme`.
- Le bouton ◐ de l'en-tête force un thème, mémorisé dans `localStorage` (pas de cookie).

## Limite
`light-dark()` demande un navigateur de 2024 ou plus récent (Chrome/Edge 123, Firefox 120, Safari 17.5).
