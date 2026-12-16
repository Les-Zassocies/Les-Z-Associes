<?php
/**
 * Bandeau d'information sur les cookies (KAN-46).
 *
 * Le site n'utilise aucun cookie non essentiel ni traceur ; le bandeau est
 * donc informatif. Il reste masqué par défaut et n'est affiché par
 * cookies.js que tant que l'utilisateur n'a pas fait de choix.
 */
?>
<div id="cookies-bandeau" class="cookies-bandeau" role="dialog"
     aria-live="polite" aria-label="Information sur les cookies" hidden>
    <div class="cookies-bandeau__texte">
        <p>
            Ce site n'utilise <strong>aucun cookie de suivi ni publicitaire</strong>.
            Seuls des cookies strictement nécessaires (session, sécurité) et une
            préférence d'affichage (thème clair/sombre, conservée localement dans
            votre navigateur) sont employés. En savoir plus dans notre
            <a href="<?= site_url('politique-confidentialite') ?>">politique de confidentialité</a>.
        </p>
    </div>
    <div class="cookies-bandeau__actions">
        <button type="button" class="cookies-bandeau__btn cookies-bandeau__btn--refuser"
                data-cookies="refuser">Refuser</button>
        <button type="button" class="cookies-bandeau__btn cookies-bandeau__btn--accepter"
                data-cookies="accepter">Accepter</button>
    </div>
</div>
