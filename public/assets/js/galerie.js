// Galerie d'une mission : agrandit une photo et permet de passer d'une photo à l'autre.
// Sans JavaScript, chaque photo reste un lien vers l'image en grand.
(() => {
    const liens = [...document.querySelectorAll('.galerie-mission a')];
    const fenetre = document.querySelector('.visionneuse');

    if (liens.length === 0 || !fenetre || !fenetre.showModal) {
        return;
    }

    const image = fenetre.querySelector('img');
    const compteur = fenetre.querySelector('.visionneuse-compteur');
    let position = 0;
    let departDoigt = null;

    const afficher = (nouvellePosition) => {
        // Après la dernière photo, on revient à la première
        position = (nouvellePosition + liens.length) % liens.length;
        image.src = liens[position].href;
        image.alt = liens[position].querySelector('img').alt;
        compteur.textContent = `Photo ${position + 1} sur ${liens.length}`;
    };

    liens.forEach((lien, index) => lien.addEventListener('click', (evenement) => {
        // Ctrl, Maj ou Cmd + clic : le navigateur ouvre l'image dans un onglet
        if (evenement.ctrlKey || evenement.metaKey || evenement.shiftKey) {
            return;
        }
        evenement.preventDefault();
        afficher(index);
        fenetre.showModal();
    }));

    fenetre.querySelectorAll('[data-sens]').forEach((fleche) => {
        fleche.hidden = liens.length < 2;
        fleche.addEventListener('click', () => afficher(position + Number(fleche.dataset.sens)));
    });

    fenetre.addEventListener('keydown', (evenement) => {
        if (evenement.key === 'ArrowLeft') {
            afficher(position - 1);
        } else if (evenement.key === 'ArrowRight') {
            afficher(position + 1);
        }
    });

    image.addEventListener('touchstart', (evenement) => {
        // Deux doigts : c'est un zoom, pas un glissement
        departDoigt = evenement.touches.length === 1 ? evenement.touches[0].clientX : null;
    }, { passive: true });
    image.addEventListener('touchend', (evenement) => {
        const distance = departDoigt === null ? 0 : evenement.changedTouches[0].clientX - departDoigt;
        departDoigt = null;
        if (Math.abs(distance) > 50) {
            afficher(position + (distance < 0 ? 1 : -1));
        }
    });

    // Un clic autour de la photo ferme la fenêtre (Échap est géré par le navigateur)
    fenetre.addEventListener('click', (evenement) => {
        if (evenement.target === fenetre) {
            fenetre.close();
        }
    });
    fenetre.querySelector('.visionneuse-fermer').addEventListener('click', () => fenetre.close());
})();
