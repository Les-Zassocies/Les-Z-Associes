<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container section">
    <p class="eyebrow">Erreur 404</p>
    <h1>Page introuvable</h1>
    <p class="lead"><?= esc($description) ?></p>
    <div class="actions">
        <a class="btn btn-primary" href="<?= site_url('/') ?>">Retour à l’accueil</a>
        <a class="btn btn-outline" href="<?= site_url('actions') ?>">Voir nos missions</a>
    </div>
</section>
<?= $this->endSection() ?>
