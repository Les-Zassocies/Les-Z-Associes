<?= $this->extend('layouts/admin') ?>

<?= $this->section('contenu') ?>
<section class="admin-tableau-bord">
    <h1>Tableau de bord</h1>
    <p>Bienvenue, <?= esc(session()->get('nom')) ?>.</p>
    <p>Les rubriques de gestion (actualités, photos des missions, textes et
       événements) seront accessibles depuis cet espace.</p>

    <ul>
        <li><a href="<?= site_url('admin/adhesions') ?>">Demandes d’adhésion</a></li>
        <li><a href="<?= site_url('admin/newsletter') ?>">Inscrits à la newsletter</a></li>
    </ul>
</section>
<?= $this->endSection() ?>
