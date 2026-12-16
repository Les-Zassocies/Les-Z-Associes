<?php

use CodeIgniter\I18n\Time;

$dates = [];

foreach (array_filter([$mission['date_debut'], $mission['date_fin']]) as $date) {
    $dates[] = Time::parse($date, null, 'fr_FR')->toLocalizedString('d MMMM yyyy');
}
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container section">
    <p><a href="<?= site_url('actions') ?>">← Toutes les missions</a></p>
    <p class="eyebrow"><?= esc($categories[$mission['categorie']]['nomComplet'] ?? $mission['categorie']) ?></p>
    <h1><?= esc($mission['titre']) ?></h1>
    <p class="lead"><?= esc($mission['resume']) ?></p>
    <img class="rounded banner" src="<?= esc(base_url($mission['image'] ?: 'assets/img/solidarite.jpg'), 'attr') ?>" alt="">

    <div class="mission-detail">
        <div>
            <h2>La mission</h2>
            <p class="multiline"><?= esc($mission['description'] ?: 'La description de cette mission sera bientôt ajoutée.') ?></p>

            <?php $photos = $photos ?? []; ?>
            <?php if ($photos !== []) : ?>
                <h2>En images</h2>
                <div class="galerie-mission">
                    <?php foreach ($photos as $photo) : ?>
                        <img class="rounded" src="<?= base_url($photo['chemin']) ?>"
                             alt="<?= esc($photo['nom_original'] ?? $mission['titre']) ?>">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <aside class="mission-info" aria-labelledby="titre-info">
            <h2 id="titre-info">Infos</h2>
            <dl>
                <dt class="eyebrow">Lieux d’intervention</dt>
                <dd><?= esc($mission['lieux'] ?: 'À préciser') ?></dd>

                <dt class="eyebrow">Objectifs</dt>
                <dd class="multiline"><?= esc($mission['objectifs'] ?: 'À préciser') ?></dd>

                <?php if (! empty($mission['resultats'])) : ?>
                    <dt class="eyebrow">Résultats</dt>
                    <dd class="multiline"><?= esc($mission['resultats']) ?></dd>
                <?php endif ?>

                <?php if ($dates !== []) : ?>
                    <dt class="eyebrow">Dates</dt>
                    <dd><?= esc(implode(' – ', $dates)) ?></dd>
                <?php endif ?>
            </dl>
            <a class="btn btn-primary" href="<?= site_url('benevole') ?>">Je souhaite aider</a>
        </aside>
    </div>
</section>

<section class="band band-yellow">
    <div class="container band-row">
        <h2>Envie de nous aider ?</h2>
        <div class="actions">
            <a class="btn btn-dark" href="<?= site_url('benevole') ?>">Devenir bénévole</a>
            <a class="btn btn-dark" href="<?= site_url('contact') ?>">Contacter l’association</a>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
