<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $association = config('Association'); ?>
<section class="container section hero">
    <div>
        <h1>La solidarité,<br>c’est nous.<br>C’est vous.</h1>
        <p class="lead">Les Z’Associés rassemblent celles et ceux qui veulent agir.</p>
        <div class="actions">
            <a class="btn btn-primary" href="<?= site_url('actions') ?>">Découvrir nos actions</a>
            <a class="btn btn-outline" href="<?= site_url('benevole') ?>">Devenir bénévole</a>
        </div>
    </div>
    <img class="rounded hero-image" src="<?= base_url($association->banniere) ?>" alt="<?= esc($association->banniereAlt, 'attr') ?>" width="1200" height="750" fetchpriority="high">
</section>

<section class="container section">
    <div class="section-head">
        <h2>Découvrez nos missions</h2>
        <a class="btn btn-outline" href="<?= site_url('actions') ?>">Toutes nos missions</a>
    </div>

    <?php if ($missions === []) : ?>
        <p>Les missions seront bientôt présentées ici.</p>
    <?php else : ?>
        <div class="carrousel<?= count($missions) === 1 ? ' carrousel-fixe' : '' ?>" data-carrousel>
            <div class="carrousel-cadre">
                <ul class="carrousel-fil">
                    <?php foreach ($missions as $mission) : ?>
                        <li class="mission">
                            <img src="<?= base_url($mission['image'] ?: 'assets/img/solidarite.jpg') ?>" alt="">
                            <div class="mission-body">
                                <h3><?= esc($mission['titre']) ?></h3>
                                <p><?= esc($mission['resume']) ?></p>
                                <a href="<?= site_url('actions/' . $mission['id']) ?>">Découvrir la mission<span class="sr-only"> : <?= esc($mission['titre']) ?></span></a>
                            </div>
                        </li>
                    <?php endforeach ?>
                </ul>
                <button class="carrousel-fleche carrousel-avant" type="button" data-sens="-1" hidden><span class="sr-only">Mission précédente</span><span aria-hidden="true">‹</span></button>
                <button class="carrousel-fleche carrousel-apres" type="button" data-sens="1" hidden><span class="sr-only">Mission suivante</span><span aria-hidden="true">›</span></button>
            </div>
            <button class="carrousel-pause" type="button" hidden>Mettre en pause</button>
        </div>
    <?php endif ?>
</section>

<section class="container section">
    <div class="section-head">
        <h2>Nos actualités</h2>
        <a href="<?= site_url('actualites') ?>">Toutes les actualités</a>
    </div>

    <?php if ($actualites === []) : ?>
        <p>Aucune actualité pour le moment.</p>
    <?php else : ?>
        <ul class="news">
            <?php foreach ($actualites as $actualite) : ?>
                <li>
                    <time datetime="<?= esc($actualite['date_publication'], 'attr') ?>">
                        <?= esc(\CodeIgniter\I18n\Time::parse($actualite['date_publication'], null, 'fr_FR')->toLocalizedString('d MMMM yyyy')) ?>
                    </time>
                    <h3><a href="<?= site_url('actualites') ?>"><?= esc($actualite['titre']) ?></a></h3>
                    <p><?= esc($actualite['extrait']) ?></p>
                </li>
            <?php endforeach ?>
        </ul>
    <?php endif ?>
</section>

<section class="band band-yellow">
    <div class="container band-row">
        <div>
            <h2>Rejoignez l’association</h2>
            <p>Un peu de temps, une idée ou un don : votre aide compte.</p>
        </div>
        <div class="actions">
            <a class="btn btn-dark" href="<?= site_url('don') ?>">Faire un don</a>
            <a class="btn btn-dark" href="<?= site_url('benevole') ?>">Devenir bénévole</a>
        </div>
    </div>
</section>
<script src="<?= base_url('assets/js/carrousel.js') ?>" defer></script>
<?= $this->endSection() ?>
