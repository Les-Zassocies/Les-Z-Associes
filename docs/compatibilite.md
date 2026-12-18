# Compatibilité navigateurs (KAN-17)

Vérification du 18/12/2026, avec Playwright sur les trois moteurs de rendu du marché :
Chromium (Chrome, Edge), Firefox et WebKit (Safari). Site servi par `php spark serve`.

## Moteurs testés

| Moteur | Version testée | Navigateurs concernés | Résultat |
|---|---|---|---|
| Chromium | 161 | Chrome, Edge, Opera… | OK |
| Firefox | 162 | Firefox | OK |
| WebKit | 27.2 (build Playwright) | Safari | OK après correction (voir « Défaut trouvé ») |

## Ce qui a été contrôlé

Sur chaque moteur : 13 pages publiques (accueil, l'association, actions, détail d'une mission,
actualités, événements, contact, bénévole, adhérer, newsletter, mentions légales, confidentialité, cookies),
à 360, 820 et 1440 px, en thème clair et en thème sombre, soit **78 chargements par moteur**.

- Aucune erreur en console ni exception JavaScript, aucun code HTTP anormal.
- Aucun défilement horizontal parasite.
- Les couleurs `light-dark()` s'appliquent : fond et texte différents entre thème clair et sombre.
- Menu burger à 360 px : s'ouvre, se referme avec Échap.
- Bouton de bascule clair / sombre : change bien le fond.
- Bandeau de cookies : visible au premier passage, le refus est mémorisé après rechargement.
- Carrousel de l'accueil : défile, bouton pause, copies bouclées en place.
- Formulaire de contact : un e-mail invalide est bloqué par le navigateur, un message trop court
  renvoie l'erreur serveur.

## Défaut trouvé et corrigé

**Page figée sous WebKit (Safari).** Sur l'accueil et les actualités, le chargement se bloquait
(« page ne répond pas ») : environ 1 fois sur 2 en conditions normales, systématiquement quand le CSS
arrive un peu tard.

Cause : `public/assets/js/carrousel.js` calcule le nombre de copies à ajouter avec
`Math.ceil(largeur / largeurTour())`. Si le script s'exécute avant que le CSS soit appliqué,
les cartes sont empilées, `largeurTour()` vaut 0 et la boucle compte jusqu'à l'infini.
Chromium et Firefox attendent le CSS avant d'exécuter un script différé ; WebKit non.

Correction : le carrousel ne démarre qu'à la fin du chargement de la page, et ne fait rien si la mise
en page n'est pas prête. Après correction : 0 blocage sur 8 essais, avec ou sans CSS retardé,
sur les trois moteurs, et le carrousel fonctionne toujours.

## Non testé

- **Safari et Edge réels** : WebKit et Chromium en sont les moteurs, pas les navigateurs eux-mêmes.
- **Appareils réels** (iPhone, Android) : le toucher du carrousel (`touchstart`, `touchend`) n'a pas été éprouvé.
- **Formulaires bénévole, adhésion, newsletter** : pages chargées sans erreur, mais envoi non exercé
  (cela aurait enregistré des données).
- **Page de don** : pas encore dans `develop` au moment du test, à retester une fois fusionnée.
- Environnement de développement : la barre de debug de CodeIgniter provoque des erreurs de requête
  inter-origines en console ; elle n'existe pas en production et a été ignorée.

## Écarts connus

Le mode sombre et les couleurs utilisent `light-dark()` : il faut Chrome/Edge 123, Firefox 120 ou Safari 17.5
au minimum. Sur un navigateur plus ancien, les couleurs concernées ne s'appliquent pas.
Les trois moteurs testés ci-dessus sont tous au-dessus de ces versions : ce seuil reste donc à
vérifier sur un navigateur ancien si l'association le juge nécessaire.
