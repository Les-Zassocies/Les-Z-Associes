<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container section">
    <p class="eyebrow"><?= esc($categories[$mission['categorie']]['nomComplet'] ?? $mission['categorie']) ?></p>
    <h1><?= esc($mission['titre']) ?></h1>
    <p class="lead"><?= esc($mission['resume']) ?></p>
    <img class="rounded banner" src="<?= base_url($mission['image'] ?: 'assets/img/solidarite.jpg') ?>" alt="">
    <p><a href="<?= site_url('actions') ?>">← Toutes les missions</a></p>
</section>
<?= $this->endSection() ?>
