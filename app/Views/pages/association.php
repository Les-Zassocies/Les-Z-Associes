<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container section">
    <p class="eyebrow">L’association · <?= esc($association->nom) ?></p>
    <h1><?= esc($association->nom) ?></h1>
    <p class="lead"><?= esc($association->introduction) ?></p>
    <img class="rounded banner" src="<?= base_url('assets/img/solidarite.jpg') ?>" alt="Des mains réunies en signe de solidarité">
</section>

<section class="container section">
    <p class="eyebrow">Nos origines</p>
    <h2 class="multiline"><?= esc($association->titreHistoire) ?></h2>
    <?php foreach ($association->paragraphesHistoire as $paragraphe) : ?>
        <p><?= esc($paragraphe) ?></p>
    <?php endforeach ?>
</section>

<section class="container section">
    <h2>Nos valeurs</h2>
    <div class="values">
        <?php foreach ($association->valeurs as $position => $valeur) : ?>
            <article>
                <p class="eyebrow" aria-hidden="true"><?= sprintf('%02d', $position + 1) ?></p>
                <h3><?= esc($valeur['titre']) ?></h3>
                <p><?= esc($valeur['texte']) ?></p>
            </article>
        <?php endforeach ?>
    </div>
</section>

<section class="band band-dark">
    <div class="container">
        <h2>Nos objectifs</h2>
        <p class="lead"><?= esc($association->introductionObjectifs) ?></p>
        <div class="cards">
            <?php foreach ($association->objectifs as $objectif) : ?>
                <article class="card">
                    <h3><?= esc($objectif['titre']) ?></h3>
                    <p><?= esc($objectif['texte']) ?></p>
                </article>
            <?php endforeach ?>
        </div>
    </div>
</section>

<section class="band band-dark">
    <div class="container">
        <h2>Remerciements</h2>
        <p class="lead"><?= esc($association->introductionRemerciements) ?></p>
        <div class="cards">
            <?php foreach ($association->remerciements as $remerciement) : ?>
                <article class="card">
                    <h3><?= esc($remerciement['titre']) ?></h3>
                    <p><?= esc($remerciement['texte']) ?></p>
                </article>
            <?php endforeach ?>
        </div>
    </div>
</section>

<section class="band band-yellow">
    <div class="container">
        <h2><?= esc($association->titreActions) ?></h2>
        <a class="btn btn-dark" href="<?= site_url('actions') ?>">Découvrir nos actions ↗</a>
    </div>
</section>
<?= $this->endSection() ?>
