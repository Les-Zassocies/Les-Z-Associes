<?= $this->extend('layouts/admin') ?>

<?= $this->section('contenu') ?>
<?php $erreurs = session()->getFlashdata('errors') ?? []; ?>
<section class="admin-mission-photos">
    <div class="admin-titre-ligne">
        <h1>Photos — <?= esc($mission['titre']) ?></h1>
        <a class="admin-bouton admin-bouton-secondaire" href="<?= site_url('admin/missions') ?>">← Missions</a>
    </div>

    <?php if ($erreurs !== []) : ?>
        <div class="alerte alerte-erreur">
            <ul>
                <?php foreach ($erreurs as $erreur) : ?>
                    <li><?= esc($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?= form_open_multipart(site_url('admin/missions/' . $mission['id'] . '/photos'), ['class' => 'formulaire']) ?>
        <?= csrf_field() ?>
        <div class="champ">
            <label for="photos">Ajouter des photos (JPG, PNG, WEBP — 3 Mo max)</label>
            <input type="file" id="photos" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple required>
        </div>
        <button type="submit" class="admin-bouton admin-bouton-principal">Téléverser</button>
    <?= form_close() ?>

    <h2>Galerie</h2>
    <?php if ($photos === []) : ?>
        <p>Aucune photo pour cette mission.</p>
    <?php else : ?>
        <div class="admin-galerie">
            <?php foreach ($photos as $photo) : ?>
                <figure class="admin-galerie-item">
                    <img src="<?= base_url($photo['chemin']) ?>" alt="<?= esc($photo['nom_original'] ?? 'Photo de la mission') ?>">
                    <?= form_open(site_url('admin/missions/' . $mission['id'] . '/photos/' . $photo['id'] . '/supprimer')) ?>
                        <?= csrf_field() ?>
                        <button type="submit" class="admin-bouton admin-bouton-petit admin-bouton-danger">Supprimer</button>
                    <?= form_close() ?>
                </figure>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
