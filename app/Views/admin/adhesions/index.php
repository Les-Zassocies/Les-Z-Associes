<?= $this->extend('layouts/admin') ?>

<?= $this->section('contenu') ?>
<h1>Demandes d’adhésion</h1>

<?php if ($adhesions === []) : ?>
    <p>Aucune demande pour le moment.</p>
<?php else : ?>
    <p><a href="<?= site_url('admin/adhesions/export') ?>">Exporter en CSV</a></p>
    <div class="admin-table-defilante">
        <table class="admin-table">
            <thead>
                <tr><th>Date</th><th>Nom</th><th>E-mail</th><th>Téléphone</th><th>Message</th></tr>
            </thead>
            <tbody>
                <?php foreach ($adhesions as $adhesion) : ?>
                    <tr>
                        <td><?= esc($adhesion['created_at']) ?></td>
                        <td><?= esc($adhesion['prenom'] . ' ' . $adhesion['nom']) ?></td>
                        <td><a href="mailto:<?= esc($adhesion['email'], 'attr') ?>"><?= esc($adhesion['email']) ?></a></td>
                        <td><?= esc($adhesion['telephone']) ?></td>
                        <td><?= esc($adhesion['message']) ?></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
