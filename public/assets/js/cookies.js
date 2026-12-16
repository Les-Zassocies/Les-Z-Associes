/**
 * Bandeau de consentement aux cookies (KAN-46).
 *
 * Le site n'utilise aucun cookie non essentiel ni traceur : uniquement des
 * cookies strictement nécessaires (session, CSRF) et une préférence
 * d'affichage stockée en localStorage. Le bandeau est donc informatif, mais
 * le mécanisme de consentement est en place : tout futur traceur devra être
 * conditionné à window.cookieConsentAccepte().
 */
(function () {
    'use strict';

    var CLE = 'cookie-consent'; // valeurs possibles : 'accepte' | 'refuse'

    function choixEnregistre() {
        try {
            return localStorage.getItem(CLE);
        } catch (e) {
            return null;
        }
    }

    function enregistrerChoix(valeur) {
        try {
            localStorage.setItem(CLE, valeur);
        } catch (e) {
            /* stockage indisponible : on ignore sans bloquer la navigation */
        }
    }

    // Exposé pour conditionner le chargement d'un futur traceur au consentement.
    window.cookieConsentAccepte = function () {
        return choixEnregistre() === 'accepte';
    };

    // Met à jour le libellé d'état du panneau « Gérer les cookies » (page dédiée).
    function majEtatPreferences(panneau) {
        var etat = panneau.querySelector('.cookies-preferences__etat');
        if (!etat) {
            return;
        }
        var choix = choixEnregistre();
        if (choix === 'accepte') {
            etat.textContent = 'Vous avez accepté les cookies non essentiels.';
        } else if (choix === 'refuse') {
            etat.textContent = 'Vous avez refusé les cookies non essentiels.';
        } else {
            etat.textContent = panneau.dataset.cookiesDefaut || 'Aucun choix enregistré pour l’instant.';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        var bandeau = document.getElementById('cookies-bandeau');

        if (bandeau) {
            if (choixEnregistre() === null) {
                bandeau.hidden = false;
            }

            bandeau.addEventListener('click', function (evenement) {
                var bouton = evenement.target.closest('[data-cookies]');
                if (!bouton) {
                    return;
                }
                enregistrerChoix(bouton.dataset.cookies === 'accepter' ? 'accepte' : 'refuse');
                bandeau.hidden = true;
            });
        }

        // Page « Gérer les cookies » : reflète le choix courant et permet de le modifier.
        var preferences = document.getElementById('cookies-preferences');
        if (preferences) {
            majEtatPreferences(preferences);

            preferences.addEventListener('click', function (evenement) {
                var bouton = evenement.target.closest('[data-cookies-pref]');
                if (!bouton) {
                    return;
                }
                enregistrerChoix(bouton.dataset.cookiesPref === 'accepter' ? 'accepte' : 'refuse');
                majEtatPreferences(preferences);
                if (bandeau) {
                    bandeau.hidden = true;
                }
            });
        }
    });
})();
