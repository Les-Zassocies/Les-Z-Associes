<?= $this->extend('layouts/admin') ?>

<?= $this->section('contenu') ?>
<h1>Inscrits à la newsletter</h1>

<?php if ($abonnes === []) : ?>
    <p>Aucun inscrit pour le moment.</p>
<?php else : ?>
    <p><a href="<?= site_url('admin/newsletter/export') ?>">Exporter en CSV</a></p>
    <table class="admin-table">
        <thead>
            <tr><th>Date</th><th>E-mail</th></tr>
        </thead>
        <tbody>
            <?php foreach ($abonnes as $abonne) : ?>
                <tr>
                    <td><?= esc($abonne['created_at']) ?></td>
                    <td><?= esc($abonne['email']) ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
<?php endif ?>
<?= $this->endSection() ?>
