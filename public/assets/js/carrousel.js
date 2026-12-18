// Carrousel (événements, missions) : défilement lent en boucle, flèches et bouton pause.
// Sans JavaScript, le fil reste une bande que l'on fait défiler à la main.
const demarrer = (carrousel) => {
    const fil = carrousel.querySelector('.carrousel-fil');
    const originaux = [...fil.children];

    if (originaux.length < 2) {
        return; // une seule carte : elle reste fixe
    }

    // Sans mise en page (CSS pas encore appliqué), les cartes sont empilées et toutes les mesures valent 0 :
    // la boucle de copies ci-dessous ne s'arrêterait jamais et la page se figerait (observé sous WebKit / Safari)
    if (!(originaux[1].offsetLeft - originaux[0].offsetLeft > 0)) {
        return;
    }

    const VITESSE = 40; // pixels par seconde
    const pause = carrousel.querySelector('.carrousel-pause');
    const mouvementReduit = window.matchMedia('(prefers-reduced-motion: reduce)');
    const arrets = new Set();
    let enPause = false;
    let position = 0;
    let dernier = null;
    let reprise;

    // Copies pour boucler sans saut : cliquables, mais ignorées au clavier et par les lecteurs d'écran
    const copier = () => originaux.forEach((original) => {
        const copie = original.cloneNode(true);
        copie.setAttribute('aria-hidden', 'true');
        copie.querySelectorAll('a').forEach((lien) => { lien.tabIndex = -1; });
        fil.append(copie);
    });

    copier();
    const largeurTour = () => fil.children[originaux.length].offsetLeft - originaux[0].offsetLeft;
    for (let i = Math.ceil(fil.clientWidth / largeurTour()); i > 0; i -= 1) {
        copier();
    }

    const placer = (x) => {
        position = x;
        fil.scrollLeft = x;
    };

    // Événements : démarre sur le prochain, la flèche gauche montre celui qui vient de passer
    const depart = Math.max(0, originaux.findIndex((item) => item.dataset.aVenir === '1'));
    placer(originaux[depart].offsetLeft - originaux[0].offsetLeft);

    const avancer = (instant) => {
        const ecoule = dernier === null ? 0 : Math.min(instant - dernier, 100);
        dernier = instant;

        if (!enPause && arrets.size === 0 && !mouvementReduit.matches) {
            placer((position + (VITESSE * ecoule) / 1000) % largeurTour());
        }
        requestAnimationFrame(avancer);
    };
    requestAnimationFrame(avancer);

    // Arrêt momentané au survol, au clavier et au doigt
    const arreter = (raison) => arrets.add(raison);
    const relancer = (raison) => {
        position = fil.scrollLeft;
        arrets.delete(raison);
    };

    carrousel.addEventListener('mouseenter', () => arreter('survol'));
    carrousel.addEventListener('mouseleave', () => relancer('survol'));
    carrousel.addEventListener('focusin', () => arreter('clavier'));
    carrousel.addEventListener('focusout', () => relancer('clavier'));
    fil.addEventListener('touchstart', () => arreter('doigt'), { passive: true });
    fil.addEventListener('touchend', () => setTimeout(() => relancer('doigt'), 2000), { passive: true });

    const sauter = (sens) => {
        const pas = originaux[1].offsetLeft - originaux[0].offsetLeft;
        const tour = largeurTour();

        arreter('fleche');
        // En bout de file, on se replace d'un tour avant de glisser
        if (sens < 0 && fil.scrollLeft < pas - 1) {
            fil.scrollLeft += tour;
        } else if (sens > 0 && fil.scrollLeft >= tour - 1) {
            fil.scrollLeft -= tour;
        }
        const cible = (Math.round(fil.scrollLeft / pas) + sens) * pas;
        fil.scrollTo({ left: cible, behavior: mouvementReduit.matches ? 'auto' : 'smooth' });

        clearTimeout(reprise);
        reprise = setTimeout(() => relancer('fleche'), 2500);
    };

    carrousel.querySelectorAll('[data-sens]').forEach((fleche) => {
        fleche.hidden = false;
        fleche.addEventListener('click', () => sauter(Number(fleche.dataset.sens)));
    });

    if (!mouvementReduit.matches) {
        pause.hidden = false;
        pause.addEventListener('click', () => {
            enPause = !enPause;
            position = fil.scrollLeft;
            pause.textContent = enPause ? 'Reprendre le défilement' : 'Mettre en pause';
        });
    }
};

// WebKit peut exécuter ce script avant que le CSS soit appliqué : on attend la fin du chargement
const lancer = () => document.querySelectorAll('[data-carrousel]').forEach(demarrer);

if (document.readyState === 'complete') {
    lancer();
} else {
    window.addEventListener('load', lancer);
}
