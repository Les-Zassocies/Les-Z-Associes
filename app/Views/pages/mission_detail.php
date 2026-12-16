<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container section">
    <p class="eyebrow"><?= esc($categories[$mission['categorie']]['nomComplet'] ?? $mission['categorie']) ?></p>
    <h1><?= esc($mission['titre']) ?></h1>
    <p class="lead"><?= esc($mission['resume']) ?></p>
    <img class="rounded banner" src="<?= base_url('assets/img/' . esc($mission['image'] ?? 'solidarite.jpg', 'url')) ?>" alt="">
    <p><a href="<?= site_url('actions') ?>">← Toutes les missions</a></p>
</section>
<?= $this->endSection() ?>
