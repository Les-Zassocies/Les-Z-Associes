<?= $this->extend('layouts/admin') ?>

<?= $this->section('contenu') ?>
<section class="admin-actualites">
    <div class="admin-titre-ligne">
        <h1>Actualités</h1>
        <a class="admin-bouton admin-bouton-principal" href="<?= site_url('admin/actualites/ajouter') ?>">
            + Nouvelle actualité
        </a>
    </div>

    <?php if ($actualites === []) : ?>
        <p>Aucune actualité pour le moment.</p>
    <?php else : ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Date de publication</th>
                    <th class="admin-table-actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($actualites as $actualite) : ?>
                    <tr>
                        <td><?= esc($actualite['titre']) ?></td>
                        <td><?= esc($actualite['date_publication']) ?></td>
                        <td class="admin-table-actions">
                            <a class="admin-bouton admin-bouton-petit"
                               href="<?= site_url('admin/actualites/' . $actualite['id'] . '/modifier') ?>">Modifier</a>
                            <a class="admin-bouton admin-bouton-petit admin-bouton-danger"
                               href="<?= site_url('admin/actualites/' . $actualite['id'] . '/supprimer') ?>">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?= $pager->links() ?>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
