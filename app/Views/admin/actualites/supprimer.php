<?= $this->extend('layouts/admin') ?>

<?= $this->section('contenu') ?>
<section class="admin-actualite-suppression">
    <h1>Supprimer l'actualité</h1>

    <p>Voulez-vous vraiment supprimer définitivement l'actualité
       « <strong><?= esc($actualite['titre']) ?></strong> » publiée le
       <?= esc($actualite['date_publication']) ?> ? Cette action est irréversible.</p>

    <?= form_open(site_url('admin/actualites/' . $actualite['id'] . '/supprimer')) ?>
        <?= csrf_field() ?>
        <div class="admin-form-actions">
            <button type="submit" class="admin-bouton admin-bouton-danger">Supprimer définitivement</button>
            <a class="admin-bouton admin-bouton-secondaire" href="<?= site_url('admin/actualites') ?>">Annuler</a>
        </div>
    <?= form_close() ?>
</section>
<?= $this->endSection() ?>
