<?= $this->extend('layouts/admin') ?>

<?= $this->section('contenu') ?>
<h1>Inscriptions : <?= esc($evenement['titre']) ?></h1>
<p><a href="<?= site_url('admin/evenements') ?>">← Tous les événements</a></p>

<?php if ($inscriptions === []) : ?>
    <p>Aucune inscription pour le moment.</p>
<?php else : ?>
    <p><?= count($inscriptions) ?> inscription(s).
       <a href="<?= site_url('admin/evenements/' . $evenement['id'] . '/inscriptions/export') ?>">Exporter en CSV</a></p>
    <div class="admin-table-defilante">
        <table class="admin-table">
            <thead>
                <tr><th>Date</th><th>Nom</th><th>E-mail</th></tr>
            </thead>
            <tbody>
                <?php foreach ($inscriptions as $inscription) : ?>
                    <tr>
                        <td><?= esc($inscription['created_at']) ?></td>
                        <td><?= esc($inscription['prenom'] . ' ' . $inscription['nom']) ?></td>
                        <td><a href="mailto:<?= esc($inscription['email'], 'attr') ?>"><?= esc($inscription['email']) ?></a></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
<?php endif ?>
<?= $this->endSection() ?>
