<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container section narrow">
    <p class="eyebrow">RGPD</p>
    <h1>Gérer les cookies</h1>
    <p class="lead">Ce site n’utilise <strong>aucun cookie de suivi ni publicitaire</strong>.
       Vous pouvez néanmoins consulter et modifier ci-dessous votre choix de consentement.</p>
</section>

<section class="container section narrow">
    <h2>Cookies et traceurs utilisés</h2>
    <ul>
        <li><strong>Strictement nécessaires</strong> (toujours actifs) : cookie de session
            et jeton de sécurité (CSRF). Indispensables au fonctionnement du site et à la
            protection des formulaires ; exemptés de consentement.</li>
        <li><strong>Préférence d’affichage</strong> : votre thème clair/sombre, conservé
            localement dans votre navigateur (localStorage). Il ne s’agit pas d’un cookie
            de suivi et aucune donnée n’est transmise à un tiers.</li>
        <li><strong>Mesure d’audience et publicité</strong> : <strong>aucun</strong>. Si un
            tel traceur était ajouté à l’avenir, il ne serait déposé qu’après votre
            consentement explicite.</li>
    </ul>

    <h2>Votre consentement</h2>
    <div id="cookies-preferences" class="cookies-preferences"
         data-cookies-defaut="Aucun choix n’est enregistré pour l’instant.">
        <p class="cookies-preferences__etat" role="status" aria-live="polite"></p>
        <div class="cookies-preferences__actions">
            <button type="button" class="cookies-bandeau__btn" data-cookies-pref="refuser">Refuser les cookies non essentiels</button>
            <button type="button" class="cookies-bandeau__btn cookies-bandeau__btn--accepter" data-cookies-pref="accepter">Accepter les cookies non essentiels</button>
        </div>
        <p class="cookies-preferences__note">
            Votre choix est enregistré dans votre navigateur et modifiable à tout moment sur
            cette page. Pour en savoir plus, consultez la
            <a href="<?= site_url('confidentialite') ?>">politique de confidentialité</a>.
        </p>
    </div>
    <noscript>
        <p>L’activation de JavaScript est nécessaire pour enregistrer votre choix de consentement.
           À défaut, sachez qu’aucun cookie non essentiel n’est déposé.</p>
    </noscript>
</section>
<?= $this->endSection() ?>
