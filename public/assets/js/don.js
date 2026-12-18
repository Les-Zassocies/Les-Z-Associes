// Modale de don en trois étapes (KAN-48, KAN-49).
// Sans JavaScript, ou si <dialog> n'est pas pris en charge, le formulaire reste affiché en entier dans la page.
const modale = document.getElementById('don-formulaire');

if (modale) {
    if (typeof modale.showModal !== 'function') {
        modale.classList.add('don-statique');
    } else {
        initialiser(modale);
    }
}

function initialiser(modale) {
    const formulaire = modale.querySelector('[data-don-form]');
    const panneaux = [...modale.querySelectorAll('[data-don-panneau]')];
    const total = panneaux.length;
    const min = Number(modale.dataset.min);
    const max = Number(modale.dataset.max);
    let etape = Number(modale.dataset.etape) || 1;

    // Ouverture et fermeture
    const ouvrir = () => {
        if (!modale.open) {
            modale.showModal();
        }
        const merci = modale.querySelector('[data-don-merci]');
        (merci ?? modale.querySelector('[data-don-titre]'))?.focus();
    };

    document.querySelectorAll('[data-don-ouvrir]').forEach((lien) => {
        lien.addEventListener('click', (evenement) => {
            evenement.preventDefault();
            ouvrir();
        });
    });

    modale.querySelectorAll('[data-don-fermer]').forEach((bouton) => {
        bouton.addEventListener('click', () => modale.close());
    });

    // Un clic sur le fond (hors de la boîte) ferme la modale
    modale.addEventListener('click', (evenement) => {
        if (evenement.target === modale) {
            modale.close();
        }
    });

    if (!formulaire) {
        if (modale.dataset.ouvrir === '1') {
            ouvrir();
        }
        return;
    }

    const titre = modale.querySelector('[data-don-titre]');
    const progression = modale.querySelector('[data-don-progression]');
    const numero = modale.querySelector('[data-don-numero]');
    const barre = modale.querySelector('[data-don-barre]');
    const precedent = modale.querySelector('[data-don-precedent]');
    const suivant = modale.querySelector('[data-don-suivant]');
    const valider = modale.querySelector('[data-don-valider]');
    const recap = modale.querySelector('[data-don-recap]');
    const libre = modale.querySelector('[data-don-libre]');
    const champLibre = modale.querySelector('#montant_libre');
    const choix = [...modale.querySelectorAll('input[name="montant_choix"]')];

    const formater = (montant) => new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR',
        minimumFractionDigits: Number.isInteger(montant) ? 0 : 2,
    }).format(montant);

    // Montant choisi, en euros (null si la saisie n'est pas un montant valide)
    const montantChoisi = () => {
        const selection = choix.find((radio) => radio.checked);
        if (!selection) {
            return null;
        }
        if (selection.value !== 'libre') {
            return Number(selection.value);
        }
        const saisie = champLibre.value.replace(/[\s\u202f\u00a0€]/g, '').replace(',', '.');
        return /^\d{1,5}(\.\d{1,2})?$/.test(saisie) ? Number(saisie) : null;
    };

    const majLibre = () => {
        const actif = choix.some((radio) => radio.checked && radio.value === 'libre');
        libre.hidden = !actif;
        champLibre.required = actif;
    };

    const verifierMontant = () => {
        champLibre.setCustomValidity('');
        const actif = !libre.hidden;
        if (actif) {
            const montant = montantChoisi();
            if (montant === null || montant < min || montant > max) {
                champLibre.setCustomValidity(`Indiquez un montant entre ${formater(min)} et ${formater(max)}.`);
            }
        }
    };

    const afficher = (numeroEtape, deplacerFocus = true) => {
        etape = Math.min(Math.max(numeroEtape, 1), total);
        panneaux.forEach((panneau, index) => {
            panneau.hidden = index + 1 !== etape;
        });

        numero.textContent = String(etape);
        barre.style.setProperty('--avancement', `${(etape / total) * 100}%`);
        titre.textContent = panneaux[etape - 1].dataset.titre;

        precedent.hidden = etape === 1;
        suivant.hidden = etape === total;
        valider.hidden = etape !== total;

        if (etape === total) {
            const montant = montantChoisi();
            recap.textContent = `Votre don : ${montant === null ? '—' : formater(montant)}`;
            recap.hidden = false;
        }

        if (deplacerFocus) {
            titre.focus();
        }
    };

    // Valide les champs d'une étape ; affiche le message du premier champ invalide
    const etapeValide = (numeroEtape = etape) => {
        verifierMontant();
        const champs = panneaux[numeroEtape - 1].querySelectorAll('input');
        for (const champ of champs) {
            if (!champ.checkValidity()) {
                champ.reportValidity();
                return false;
            }
        }
        return true;
    };

    suivant.addEventListener('click', () => {
        if (etapeValide()) {
            afficher(etape + 1);
        }
    });

    precedent.addEventListener('click', () => afficher(etape - 1));

    // La validation native porterait sur les étapes masquées : on valide étape par étape
    formulaire.noValidate = true;

    // Entrée dans un champ : passe à l'étape suivante au lieu d'envoyer le formulaire trop tôt
    formulaire.addEventListener('submit', (evenement) => {
        if (etape < total) {
            evenement.preventDefault();
            if (etapeValide()) {
                afficher(etape + 1);
            }
            return;
        }

        // Dernière étape : on revérifie tout avant l'envoi, en revenant à la première étape en erreur
        for (let i = 1; i <= total; i += 1) {
            if (i !== etape) {
                afficher(i, false);
            }
            if (!etapeValide(i)) {
                evenement.preventDefault();
                afficher(i, false);
                etapeValide(i);
                return;
            }
        }
        afficher(total, false);
    });

    choix.forEach((radio) => radio.addEventListener('change', () => {
        majLibre();
        if (!libre.hidden) {
            champLibre.focus();
        }
    }));

    // Le tunnel par étapes remplace l'affichage complet
    progression.hidden = false;
    majLibre();
    afficher(etape, false);

    if (modale.dataset.ouvrir === '1') {
        ouvrir();
    }
}
