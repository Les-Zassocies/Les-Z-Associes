<?= $this->extend('layouts/admin') ?>

<?= $this->section('contenu') ?>
<?php $erreurs = session()->getFlashdata('errors') ?? []; ?>
<section class="admin-actualite-form">
    <h1><?= $mode === 'ajout' ? 'Nouvelle actualité' : 'Modifier l\'actualité' ?></h1>

    <?php if ($erreurs !== []) : ?>
        <div class="alerte alerte-erreur">
            <ul>
                <?php foreach ($erreurs as $erreur) : ?>
                    <li><?= esc($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?= form_open($action, ['class' => 'formulaire']) ?>
        <?= csrf_field() ?>

        <div class="champ">
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" maxlength="150" required
                   value="<?= old('titre', $actualite['titre'] ?? '') ?>">
        </div>

        <div class="champ">
            <label for="extrait">Extrait</label>
            <input type="text" id="extrait" name="extrait" maxlength="255" required
                   value="<?= old('extrait', $actualite['extrait'] ?? '') ?>">
        </div>

        <div class="champ">
            <label for="date_publication">Date de publication</label>
            <input type="date" id="date_publication" name="date_publication" required
                   value="<?= old('date_publication', $actualite['date_publication'] ?? '') ?>">
        </div>

        <div class="champ">
            <label for="contenu">Contenu</label>
            <textarea id="contenu" name="contenu" rows="8"><?= old('contenu', $actualite['contenu'] ?? '') ?></textarea>
        </div>

        <div class="admin-form-actions">
            <button type="submit" class="admin-bouton admin-bouton-principal">Enregistrer</button>
            <a class="admin-bouton admin-bouton-secondaire" href="<?= site_url('admin/actualites') ?>">Annuler</a>
        </div>
    <?= form_close() ?>
</section>
<?= $this->endSection() ?>
