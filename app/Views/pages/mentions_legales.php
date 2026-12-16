<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $association = config('Association'); ?>
<section class="container section">
    <p class="eyebrow">Informations légales</p>
    <h1>Mentions légales</h1>
    <p class="lead">Conformément à la loi n° 2004-575 du 21 juin 2004 pour la confiance
       dans l’économie numérique (LCEN), voici les informations relatives à l’éditeur
       et à l’hébergeur de ce site.</p>
</section>

<section class="container section">
    <h2>Éditeur du site</h2>
    <p>
        <?= esc($association->nom) ?>, association régie par la loi du 1<sup>er</sup> juillet 1901.<br>
        Siège social : <?= esc($association->adresse) ?>.<br>
        Numéro RNA / SIRET : [À compléter].<br>
        <?php if ($association->email !== '') : ?>
            Contact : <a href="mailto:<?= esc($association->email, 'attr') ?>"><?= esc($association->email) ?></a>.
        <?php else : ?>
            Contact : [adresse e-mail à compléter].
        <?php endif ?>
    </p>

    <h2>Directeur / Directrice de la publication</h2>
    <p>Le ou la président·e de l’association : [À compléter].</p>

    <h2>Hébergeur</h2>
    <p>[Nom de l’hébergeur à compléter], [adresse de l’hébergeur à compléter].</p>

    <h2>Propriété intellectuelle</h2>
    <p>L’ensemble des contenus de ce site (textes, images, logo, mise en forme) est,
       sauf mention contraire, la propriété de <?= esc($association->nom) ?> ou de ses
       partenaires. Toute reproduction ou réutilisation sans autorisation préalable est
       interdite. Les photographies publiées le sont avec l’accord des personnes concernées.</p>

    <h2>Responsabilité</h2>
    <p>L’association s’efforce d’assurer l’exactitude des informations diffusées mais ne
       saurait être tenue responsable des erreurs, omissions ou de l’indisponibilité du site.</p>

    <h2>Données personnelles</h2>
    <p>Le traitement des données personnelles est détaillé dans notre
       <a href="<?= site_url('confidentialite') ?>">politique de confidentialité</a>.</p>
</section>
<?= $this->endSection() ?>
