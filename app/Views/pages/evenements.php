<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container section">
    <p class="eyebrow">Événements</p>
    <h1>Nos événements</h1>
    <p class="lead">Les prochains rendez-vous, et les comptes rendus de ceux qui sont passés.</p>
</section>

<section class="container section" aria-labelledby="titre-a-venir">
    <h2 id="titre-a-venir">À venir</h2>
    <?php if ($aVenir === []) : ?>
        <p class="empty">Aucun événement à venir pour le moment.</p>
    <?php else : ?>
        <?= view('layouts/partials/evenements', ['evenements' => $aVenir]) ?>
    <?php endif ?>
</section>

<section class="container section" id="liste" aria-labelledby="titre-passes">
    <h2 id="titre-passes">Passés</h2>
    <?php if ($passes === []) : ?>
        <p class="empty">Aucun événement passé pour le moment.</p>
    <?php else : ?>
        <?= view('layouts/partials/evenements', ['evenements' => $passes]) ?>
        <?php if ($pager->getPageCount() > 1) : ?>
            <?= $pager->links('default', 'site') ?>
        <?php endif ?>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
