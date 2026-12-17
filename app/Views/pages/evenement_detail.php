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
    <p><a href="<?= site_url('evenements') ?>">← Tous les événements</a></p>
</section>

<?php if (! $ouvert) : ?>
    <section class="container section" aria-labelledby="titre-compte-rendu">
        <?= $this->include('layouts/partials/messages') ?>

        <h2 id="titre-compte-rendu">Compte rendu</h2>
        <p class="multiline"><?= esc($evenement['compte_rendu'] ?: 'Le compte rendu de cet événement sera bientôt publié.') ?></p>

        <?php if ($photos !== []) : ?>
            <h3>En images</h3>
            <div class="galerie-mission">
                <?php foreach ($photos as $position => $photo) : ?>
                    <a href="<?= esc(base_url($photo['chemin']), 'attr') ?>"><span class="sr-only">Agrandir : </span><img class="rounded" src="<?= esc(base_url($photo['chemin']), 'attr') ?>" alt="<?= esc($photo['description'] ?: $evenement['titre'] . ', photo ' . ($position + 1), 'attr') ?>" loading="lazy"></a>
                <?php endforeach ?>
            </div>
        <?php endif ?>

        <p>Cet événement est passé : les inscriptions sont closes.</p>
    </section>
<?php else : ?>
    <section class="container section narrow" aria-labelledby="titre-inscription">
        <h2 id="titre-inscription">S’inscrire</h2>

        <?= $this->include('layouts/partials/messages') ?>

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
    </section>
<?php endif ?>
<?= $this->endSection() ?>
