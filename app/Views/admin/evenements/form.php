<?= $this->extend('layouts/admin') ?>

<?= $this->section('contenu') ?>
<?php $erreurs = session()->getFlashdata('errors') ?? []; ?>
<section class="admin-evenement-form">
    <h1><?= $mode === 'ajout' ? 'Nouvel événement' : 'Modifier l\'événement' ?></h1>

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
                   value="<?= esc(old('titre', $evenement['titre'] ?? '', false)) ?>">
        </div>

        <div class="champ">
            <label for="date_evenement">Date</label>
            <input type="date" id="date_evenement" name="date_evenement" required
                   value="<?= esc(old('date_evenement', $evenement['date_evenement'] ?? '', false)) ?>">
        </div>

        <div class="champ">
            <label for="resume">Résumé</label>
            <textarea id="resume" name="resume" rows="4" maxlength="255" required><?= esc(old('resume', $evenement['resume'] ?? '', false)) ?></textarea>
        </div>

        <div class="champ">
            <label for="compte_rendu">Compte rendu (facultatif, affiché une fois l’événement passé)</label>
            <textarea id="compte_rendu" name="compte_rendu" rows="8" maxlength="5000"><?= esc(old('compte_rendu', $evenement['compte_rendu'] ?? '', false)) ?></textarea>
        </div>

        <div class="admin-form-actions">
            <button type="submit" class="admin-bouton admin-bouton-principal">Enregistrer</button>
            <a class="admin-bouton admin-bouton-secondaire" href="<?= site_url('admin/evenements') ?>">Annuler</a>
        </div>
    <?= form_close() ?>
</section>
<?= $this->endSection() ?>
