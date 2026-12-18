<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $association = config('Association'); ?>
<section class="don-hero">
    <img src="<?= base_url($association->banniere) ?>" alt="" width="1200" height="750" fetchpriority="high">
    <div class="container don-hero-grille">
        <div class="don-hero-contenu">
            <p class="eyebrow">Faire un don</p>
            <h1>Votre don aide l’association à agir au Havre.</h1>
            <p class="lead">Collectes, distributions, actions de solidarité : chaque don soutient nos missions sur le terrain.</p>
            <a class="btn btn-primary don-hero-cta" href="#don-formulaire" data-don-ouvrir>Faire un don</a>
        </div>

        <?= $this->include('pages/don_carte') ?>
    </div>
</section>

<section class="container section">
    <h2>Comment ça se passe ?</h2>
    <ol class="don-etapes-liste">
        <li>
            <span class="don-numero" aria-hidden="true">1</span>
            <h3>Choisissez un montant</h3>
            <p>Un montant proposé, ou le vôtre : à partir de 1 €.</p>
        </li>
        <li>
            <span class="don-numero" aria-hidden="true">2</span>
            <h3>Laissez vos coordonnées</h3>
            <p>Uniquement ce qu’il faut pour que l’association puisse vous répondre.</p>
        </li>
        <li>
            <span class="don-numero" aria-hidden="true">3</span>
            <h3>L’association vous recontacte</h3>
            <p>Le paiement en ligne n’est pas encore ouvert : votre don est enregistré et finalisé avec vous.</p>
        </li>
    </ol>
</section>

<section class="band band-dark">
    <div class="container band-row">
        <div>
            <h2>À quoi servent vos dons ?</h2>
            <p class="lead">À financer les actions de solidarité de l’association. Découvrez-les avant de vous décider.</p>
        </div>
        <a class="btn btn-primary" href="<?= site_url('actions') ?>">Voir nos actions</a>
    </div>
</section>

<section class="container section narrow">
    <h2>Questions fréquentes</h2>
    <details class="don-faq">
        <summary>Mon paiement est-il pris en ligne ?</summary>
        <p>Pas pour le moment. Votre don est enregistré, puis l’association vous contacte pour le finaliser.</p>
    </details>
    <details class="don-faq">
        <summary>Puis-je obtenir un reçu fiscal ?</summary>
        <p>Pour toute question sur un reçu, écrivez-nous depuis la <a href="<?= site_url('contact') ?>">page Contact</a>.</p>
    </details>
    <details class="don-faq">
        <summary>Que devient mon adresse e-mail ?</summary>
        <p>Elle sert uniquement à vous répondre au sujet de votre don. Consultez notre <a href="<?= site_url('confidentialite') ?>">politique de confidentialité</a>.</p>
    </details>
</section>

<script src="<?= base_url('assets/js/don.js') ?>" defer></script>
<?= $this->endSection() ?>
