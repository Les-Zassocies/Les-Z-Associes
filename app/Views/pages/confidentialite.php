<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $association = config('Association'); ?>
<section class="container section">
    <p class="eyebrow">RGPD</p>
    <h1>Politique de confidentialité</h1>
    <p class="lead">L’association <?= esc($association->nom) ?> accorde une grande
       importance à la protection de vos données personnelles. Cette page explique
       quelles données sont collectées, pourquoi, et quels sont vos droits.</p>
</section>

<section class="container section">
    <h2>Responsable du traitement</h2>
    <p><?= esc($association->nom) ?>, <?= esc($association->adresse) ?>.
       <?php if ($association->email !== '') : ?>
           Contact : <a href="mailto:<?= esc($association->email, 'attr') ?>"><?= esc($association->email) ?></a>.
       <?php else : ?>
           Contact : [adresse e-mail à compléter].
       <?php endif ?>
    </p>

    <h2>Données collectées et finalités</h2>
    <ul>
        <li><strong>Formulaire de contact</strong> : nom et adresse e-mail, pour répondre
            à votre message. Les messages sont transmis par e-mail et ne sont pas conservés
            dans une base de données du site.</li>
        <li><strong>Candidature bénévole</strong> : identité et coordonnées, pour étudier
            votre candidature et vous recontacter.</li>
        <li><strong>Newsletter</strong> : adresse e-mail, pour vous envoyer les actualités
            de l’association. Désinscription possible à tout moment.</li>
        <li><strong>Inscription à un événement</strong> : nom, prénom et adresse e-mail, pour gérer
            votre participation.</li>
        <li><strong>Adhésion</strong> : informations nécessaires à la gestion de votre adhésion.</li>
    </ul>

    <h2>Base légale</h2>
    <p>Les traitements reposent sur votre <strong>consentement</strong> (newsletter,
       diffusion de photographies) ou sur l’<strong>intérêt légitime</strong> de
       l’association à traiter vos demandes (contact, bénévolat, adhésion).</p>

    <h2>Durée de conservation</h2>
    <p>Vos données sont conservées le temps nécessaire à la finalité poursuivie, puis
       supprimées ou archivées. Durées indicatives : [À compléter selon les pratiques de l’association].</p>

    <h2>Destinataires</h2>
    <p>Les données sont destinées aux seuls membres habilités de l’association et ne sont
       ni vendues ni cédées à des tiers.</p>

    <h2>Vos droits</h2>
    <p>Conformément au RGPD, vous disposez d’un droit d’accès, de rectification,
       d’effacement, de limitation, d’opposition et de portabilité de vos données.
       Pour les exercer, contactez l’association
       <?php if ($association->email !== '') : ?>
           à l’adresse <a href="mailto:<?= esc($association->email, 'attr') ?>"><?= esc($association->email) ?></a>.
       <?php else : ?>
           à l’adresse e-mail indiquée sur le site.
       <?php endif ?>
       Vous pouvez également introduire une réclamation auprès de la CNIL (www.cnil.fr).</p>

    <h2>Cookies</h2>
    <p>Le site n’utilise pas de cookies de suivi publicitaire. La gestion du consentement
       et le détail des cookies sont accessibles via le lien
       « <a href="<?= site_url('cookies') ?>">Gérer les cookies</a> » en bas de page.</p>
</section>
<?= $this->endSection() ?>
