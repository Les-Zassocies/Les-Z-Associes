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
<?= $this->endSection() ?>
