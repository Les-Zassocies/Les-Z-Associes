<?= $this->extend('layouts/admin') ?>

<?= $this->section('contenu') ?>
<?php $erreurs = session()->getFlashdata('errors') ?? []; ?>
<section class="admin-texte-form">
    <h1>Coordonnées et réseaux sociaux</h1>
    <p class="admin-sous-titre">Ces informations s’affichent dans le pied de page, la page Contact et les pages légales.
        L’adresse e-mail reçoit aussi les messages du formulaire de contact. Laissez un champ vide pour ne rien afficher.</p>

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
        <div class="champ">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" maxlength="254" value="<?= esc(old('email', $association->email, false), 'attr') ?>">
        </div>

        <div class="champ">
            <label for="telephone">Téléphone</label>
            <input type="tel" id="telephone" name="telephone" maxlength="30" value="<?= esc(old('telephone', $association->telephone, false), 'attr') ?>">
        </div>

        <div class="champ">
            <label for="adresse">Adresse</label>
            <input type="text" id="adresse" name="adresse" maxlength="255" value="<?= esc(old('adresse', $association->adresse, false), 'attr') ?>">
        </div>

        <h2>Réseaux sociaux</h2>
        <?php $i = 0; foreach ($association->reseaux as $nom => $url) : ?>
            <div class="champ">
                <label for="reseau_<?= $i ?>"><?= esc($nom) ?> (lien du profil)</label>
                <input type="url" id="reseau_<?= $i ?>" name="reseau_<?= $i ?>" maxlength="255" placeholder="https://" value="<?= esc(old('reseau_' . $i, $url, false), 'attr') ?>">
            </div>
        <?php $i++; endforeach; ?>

        <div class="admin-form-actions">
            <button type="submit" class="admin-bouton admin-bouton-principal">Enregistrer</button>
            <a class="admin-bouton admin-bouton-secondaire" href="<?= site_url('admin') ?>">Annuler</a>
        </div>
    <?= form_close() ?>
</section>
<?= $this->endSection() ?>
