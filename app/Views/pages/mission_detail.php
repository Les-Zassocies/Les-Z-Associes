<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container section">
    <p class="eyebrow"><?= esc($categories[$mission['categorie']]['nomComplet'] ?? $mission['categorie']) ?></p>
    <h1><?= esc($mission['titre']) ?></h1>
    <p class="lead"><?= esc($mission['resume']) ?></p>
    <img class="rounded banner" src="<?= base_url($mission['image'] ?: 'assets/img/solidarite.jpg') ?>" alt="">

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

    <p><a href="<?= site_url('actions') ?>">← Toutes les missions</a></p>
</section>
<?= $this->endSection() ?>
