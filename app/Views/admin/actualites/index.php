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
                    <?php
                    // Partage réservé à l'admin (KAN-39). Aucune URL publique par
                    // actualité n'existe : on partage la page publique des actualités.
                    $urlPublique = site_url('actualites') . '#liste';
                    $u           = rawurlencode($urlPublique);
                    $t           = rawurlencode($actualite['titre']);
                    $liensPartage = [
                        'Facebook' => 'https://www.facebook.com/sharer/sharer.php?u=' . $u,
                        'X'        => 'https://twitter.com/intent/tweet?url=' . $u . '&text=' . $t,
                        'LinkedIn' => 'https://www.linkedin.com/sharing/share-offsite/?url=' . $u,
                        'E-mail'   => 'mailto:?subject=' . $t . '&body=' . $t . '%20' . $u,
                    ];
                    ?>
                    <tr>
                        <td><?= esc($actualite['titre']) ?></td>
                        <td><?= esc($actualite['date_publication']) ?></td>
                        <td class="admin-table-actions">
                            <a class="admin-bouton admin-bouton-petit"
                               href="<?= site_url('admin/actualites/' . $actualite['id'] . '/modifier') ?>">Modifier</a>
                            <a class="admin-bouton admin-bouton-petit admin-bouton-danger"
                               href="<?= site_url('admin/actualites/' . $actualite['id'] . '/supprimer') ?>">Supprimer</a>
                            <details class="admin-partage">
                                <summary class="admin-bouton admin-bouton-petit">Partager</summary>
                                <ul class="admin-partage-liste">
                                    <?php foreach ($liensPartage as $reseau => $lien) : ?>
                                        <li>
                                            <a href="<?= esc($lien, 'attr') ?>"
                                               target="_blank" rel="noopener noreferrer">
                                                <?= esc($reseau) ?><span class="sr-only"> (nouvel onglet)</span>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </details>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?= $pager->links() ?>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
