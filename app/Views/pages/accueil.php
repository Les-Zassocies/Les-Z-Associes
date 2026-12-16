<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container section hero">
    <div>
        <h1>La solidarité,<br>c’est nous.<br>C’est vous.</h1>
        <p class="lead">Les Z’Associés rassemblent celles et ceux qui veulent agir.</p>
        <div class="actions">
            <a class="btn btn-primary" href="<?= site_url('actions') ?>">Découvrir nos actions ↗</a>
            <a class="btn btn-outline" href="<?= site_url('benevole') ?>">Devenir bénévole</a>
        </div>
    </div>
    <img class="rounded hero-image" src="<?= base_url('assets/img/solidarite.jpg') ?>" alt="Des mains réunies en signe de solidarité">
</section>

<section class="band band-yellow">
    <div class="container band-row">
        <div>
            <h2>Rejoignez l’association</h2>
            <p>Un peu de temps, une idée ou un don : votre aide compte.</p>
        </div>
        <a class="btn btn-dark" href="<?= site_url('benevole') ?>">Je deviens bénévole ↗</a>
    </div>
</section>
<?= $this->endSection() ?>
