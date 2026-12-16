<?= $this->extend('layouts/admin') ?>

<?= $this->section('contenu') ?>
<section class="admin-missions">
    <h1>Photos des missions</h1>
    <p>Choisissez une mission pour gérer ses photos.</p>

    <?php if ($missions === []) : ?>
        <p>Aucune mission enregistrée pour le moment.</p>
    <?php else : ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mission</th>
                    <th class="admin-table-actions">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($missions as $mission) : ?>
                    <tr>
                        <td><?= esc($mission['titre']) ?></td>
                        <td class="admin-table-actions">
                            <a class="admin-bouton admin-bouton-petit"
                               href="<?= site_url('admin/missions/' . $mission['id'] . '/photos') ?>">
                                Gérer les photos
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
