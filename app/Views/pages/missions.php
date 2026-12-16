<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="container section">
    <p class="eyebrow">Nos actions &amp; nos missions</p>
    <h1>Découvrez nos missions</h1>
    <p class="lead">Des actions humaines et concrètes, à découvrir.</p>
</section>

<section class="container section" aria-label="Liste des missions">
    <nav class="filters" aria-label="Filtrer les missions par catégorie">
        <a class="filter" href="<?= site_url('actions') ?>"<?= $categorieChoisie === null ? ' aria-current="true"' : '' ?>>Toutes les missions</a>
        <?php foreach ($categories as $codeCategorie => $categorie) : ?>
            <a class="filter" href="<?= site_url('actions?categorie=' . $codeCategorie) ?>"<?= $categorieChoisie === $codeCategorie ? ' aria-current="true"' : '' ?>><?= esc($categorie['nomCourt']) ?></a>
        <?php endforeach ?>
    </nav>

    <?php if ($missions === []) : ?>
        <p class="empty">Aucune mission à afficher pour le moment.</p>
    <?php else : ?>
        <div class="missions">
            <?php foreach ($missions as $mission) : ?>
                <article class="mission-card">
                    <img src="<?= base_url('assets/img/' . esc($mission['image'] ?? 'solidarite.jpg', 'url')) ?>" alt="">
                    <div class="mission-body">
                        <p class="eyebrow"><?= esc($categories[$mission['categorie']]['nomComplet'] ?? $mission['categorie']) ?></p>
                        <h2><a href="<?= site_url('actions/' . $mission['id']) ?>"><?= esc($mission['titre']) ?></a></h2>
                        <p><?= esc($mission['resume']) ?></p>
                        <span class="mission-more" aria-hidden="true">Découvrir la mission ↗</span>
                    </div>
                </article>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
