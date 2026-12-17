<?= $this->extend('layouts/admin') ?>

<?= $this->section('contenu') ?>
<section class="admin-evenements">
    <div class="admin-titre-ligne">
        <h1>Événements</h1>
        <a class="admin-bouton admin-bouton-principal" href="<?= site_url('admin/evenements/ajouter') ?>">
            + Nouvel événement
        </a>
    </div>

    <?php if ($evenements === []) : ?>
        <p>Aucun événement pour le moment.</p>
    <?php else : ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Date</th>
                    <th class="admin-table-actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($evenements as $evenement) : ?>
                    <tr>
                        <td><?= esc($evenement['titre']) ?></td>
                        <td><?= esc($evenement['date_evenement']) ?></td>
                        <td class="admin-table-actions">
                            <a class="admin-bouton admin-bouton-petit"
                               href="<?= site_url('admin/evenements/' . $evenement['id'] . '/inscriptions') ?>">Inscriptions</a>
                            <a class="admin-bouton admin-bouton-petit"
                               href="<?= site_url('admin/evenements/' . $evenement['id'] . '/photos') ?>">Photos</a>
                            <a class="admin-bouton admin-bouton-petit"
                               href="<?= site_url('admin/evenements/' . $evenement['id'] . '/modifier') ?>">Modifier</a>
                            <a class="admin-bouton admin-bouton-petit admin-bouton-danger"
                               href="<?= site_url('admin/evenements/' . $evenement['id'] . '/supprimer') ?>">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?= $pager->links() ?>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
