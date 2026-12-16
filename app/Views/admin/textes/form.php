<?= $this->extend('layouts/admin') ?>

<?= $this->section('contenu') ?>
<?php $erreurs = session()->getFlashdata('errors') ?? []; ?>
<section class="admin-texte-form">
    <h1>Modifier un texte</h1>
    <p class="admin-sous-titre"><?= esc($contenu['libelle']) ?></p>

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
            <label for="valeur">Texte</label>
            <textarea id="valeur" name="valeur" rows="6" required><?= esc(old('valeur', $contenu['valeur'] ?? '', false)) ?></textarea>
        </div>

        <div class="admin-form-actions">
            <button type="submit" class="admin-bouton admin-bouton-principal">Enregistrer</button>
            <a class="admin-bouton admin-bouton-secondaire" href="<?= site_url('admin/textes') ?>">Annuler</a>
        </div>
    <?= form_close() ?>
</section>
<?= $this->endSection() ?>
