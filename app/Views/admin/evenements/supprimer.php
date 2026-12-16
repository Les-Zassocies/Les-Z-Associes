<?= $this->extend('layouts/admin') ?>

<?= $this->section('contenu') ?>
<section class="admin-evenement-suppression">
    <h1>Supprimer l'événement</h1>

    <p>Voulez-vous vraiment supprimer définitivement l'événement
       « <strong><?= esc($evenement['titre']) ?></strong> » prévu le
       <?= esc($evenement['date_evenement']) ?> ? Les inscriptions à cet événement seront aussi supprimées. Cette action est irréversible.</p>

    <?= form_open(site_url('admin/evenements/' . $evenement['id'] . '/supprimer')) ?>
        <?= csrf_field() ?>
        <div class="admin-form-actions">
            <button type="submit" class="admin-bouton admin-bouton-danger">Supprimer définitivement</button>
            <a class="admin-bouton admin-bouton-secondaire" href="<?= site_url('admin/evenements') ?>">Annuler</a>
        </div>
    <?= form_close() ?>
</section>
<?= $this->endSection() ?>
