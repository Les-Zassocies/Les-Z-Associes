<?php

use CodeIgniter\I18n\Time;

?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container section">
    <time class="eyebrow" datetime="<?= esc($evenement['date_evenement'], 'attr') ?>"><?= esc(Time::parse($evenement['date_evenement'], null, 'fr_FR')->toLocalizedString('d MMMM yyyy')) ?></time>
    <h1><?= esc($evenement['titre']) ?></h1>
    <p class="lead"><?= esc($evenement['resume']) ?></p>
    <img class="rounded banner" src="<?= esc(base_url($evenement['image'] ?: 'assets/img/solidarite.jpg'), 'attr') ?>" alt="">
    <p><a href="<?= site_url('actualites') ?>">← Actualités et événements</a></p>
</section>

<section class="container section narrow" aria-labelledby="titre-inscription">
    <h2 id="titre-inscription">S’inscrire</h2>

    <?= $this->include('layouts/partials/messages') ?>

    <?php if (! $ouvert) : ?>
        <p class="empty">Cet événement est passé : les inscriptions sont closes.</p>
    <?php else : ?>
        <?= form_open(site_url('evenements/' . $evenement['id']), ['class' => 'form']) ?>
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" value="<?= esc(old('prenom', '', false), 'attr') ?>" maxlength="100" autocomplete="given-name" required>

            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="<?= esc(old('nom', '', false), 'attr') ?>" maxlength="100" autocomplete="family-name" required>

            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" value="<?= esc(old('email', '', false), 'attr') ?>" maxlength="254" autocomplete="email" required>

            <label class="checkbox">
                <input type="checkbox" name="consentement" value="1" required>
                <span>J’accepte que ces informations soient enregistrées par l’association pour gérer mon inscription.</span>
            </label>

            <button class="btn btn-primary" type="submit">M’inscrire</button>
        <?= form_close() ?>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
