<?= $this->extend('layouts/admin') ?>

<?= $this->section('contenu') ?>
<section class="admin-textes">
    <div class="admin-titre-ligne">
        <h1>Textes du site</h1>
    </div>

    <p>Modifiez les textes affichés sur les pages publiques. Les changements
       sont visibles immédiatement côté visiteur.</p>

    <?php if ($contenus === []) : ?>
        <p>Aucun texte éditable pour le moment.</p>
    <?php else : ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Emplacement</th>
                    <th>Texte actuel</th>
                    <th class="admin-table-actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contenus as $contenu) : ?>
                    <tr>
                        <td><?= esc($contenu['libelle']) ?></td>
                        <td><?= esc(mb_strimwidth((string) $contenu['valeur'], 0, 90, '…')) ?></td>
                        <td class="admin-table-actions">
                            <a class="admin-bouton admin-bouton-petit"
                               href="<?= site_url('admin/textes/' . $contenu['id'] . '/modifier') ?>">Modifier</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
