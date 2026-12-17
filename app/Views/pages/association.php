<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container section">
    <p class="eyebrow">L’association · <?= esc($association->nom) ?></p>
    <h1><?= esc($association->nom) ?></h1>
    <p class="lead"><?= esc($textes['association.introduction'] ?? $association->introduction) ?></p>
    <img class="rounded banner" src="<?= base_url('assets/img/solidarite.jpg') ?>" alt="Des mains réunies en signe de solidarité">
</section>

<section class="container section">
    <p class="eyebrow">Nos origines</p>
    <h2 class="multiline"><?= esc($textes['association.titreHistoire'] ?? $association->titreHistoire) ?></h2>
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
        <p class="lead"><?= esc($textes['association.introductionObjectifs'] ?? $association->introductionObjectifs) ?></p>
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

<section class="container section">
    <h2>Nos membres</h2>
    <p class="lead"><?= esc($textes['association.introductionMembres'] ?? $association->introductionMembres) ?></p>
    <?php if ($membres === []) : ?>
        <p>Les membres seront bientôt présentés ici.</p>
    <?php else : ?>
        <ul class="members">
            <?php foreach ($membres as $membre) : ?>
                <li class="member">
                    <?php if ($membre['photo']) : ?>
                        <img class="member-photo" src="<?= esc(base_url($membre['photo']), 'attr') ?>" alt="" loading="lazy">
                    <?php else : ?>
                        <span class="member-photo" aria-hidden="true"><?= esc(mb_strtoupper(mb_substr($membre['prenom'], 0, 1) . mb_substr($membre['nom'], 0, 1))) ?></span>
                    <?php endif ?>
                    <div>
                        <h3><?= esc($membre['prenom'] . ' ' . $membre['nom']) ?></h3>
                        <p><?= esc($membre['role']) ?></p>
                    </div>
                </li>
            <?php endforeach ?>
        </ul>
    <?php endif ?>
</section>

<section class="band band-dark">
    <div class="container">
        <h2>Remerciements</h2>
        <p class="lead"><?= esc($textes['association.introductionRemerciements'] ?? $association->introductionRemerciements) ?></p>
        <div class="cards">
            <?php foreach ($association->remerciements as $cle => $remerciement) : ?>
                <article class="card">
                    <h3><?= esc($remerciement['titre']) ?></h3>
                    <p class="multiline"><?= esc($textes['association.remerciements.' . $cle] ?? $remerciement['texte']) ?></p>
                </article>
            <?php endforeach ?>
        </div>
    </div>
</section>

<section class="band band-yellow">
    <div class="container">
        <h2><?= esc($textes['association.titreActions'] ?? $association->titreActions) ?></h2>
        <a class="btn btn-dark" href="<?= site_url('actions') ?>">Découvrir nos actions</a>
    </div>
</section>
<?= $this->endSection() ?>
