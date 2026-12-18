<?= $this->extend('layouts/admin') ?>

<?= $this->section('contenu') ?>
<section class="admin-tableau-bord">
    <h1>Tableau de bord</h1>
    <p>Bienvenue, <?= esc(session()->get('nom')) ?>.</p>

    <div class="admin-cartes">
        <a class="admin-carte" href="<?= site_url('admin/actualites') ?>">
            <h2>Actualités</h2>
            <p>Créer, modifier et supprimer les actualités du site.</p>
        </a>
        <a class="admin-carte" href="<?= site_url('admin/missions') ?>">
            <h2>Photos des missions</h2>
            <p>Téléverser et retirer les photos de chaque mission.</p>
        </a>
        <a class="admin-carte" href="<?= site_url('admin/evenements') ?>">
            <h2>Événements</h2>
            <p>Créer, modifier et supprimer les événements de l’association.</p>
        </a>
        <a class="admin-carte" href="<?= site_url('admin/textes') ?>">
            <h2>Textes du site</h2>
            <p>Modifier les textes des pages publiques.</p>
        </a>
        <a class="admin-carte" href="<?= site_url('admin/coordonnees') ?>">
            <h2>Coordonnées et réseaux</h2>
            <p>E-mail, téléphone, adresse et liens des réseaux sociaux.</p>
        </a>
    </div>

    <ul>
        <li><a href="<?= site_url('admin/adhesions') ?>">Demandes d’adhésion</a></li>
        <li><a href="<?= site_url('admin/newsletter') ?>">Inscrits à la newsletter</a></li>
    </ul>
</section>
<?= $this->endSection() ?>
