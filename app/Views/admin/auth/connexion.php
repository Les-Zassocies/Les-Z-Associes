<?= $this->extend('layouts/admin') ?>

<?= $this->section('contenu') ?>
<section class="admin-connexion">
    <h1>Connexion à l'administration</h1>

    <?= form_open(site_url('admin/connexion'), ['class' => 'formulaire']) ?>
        <?= csrf_field() ?>

        <div class="champ">
            <label for="identifiant">Identifiant</label>
            <input type="text" id="identifiant" name="identifiant"
                   value="<?= esc(old('identifiant')) ?>" required autofocus>
        </div>

        <div class="champ">
            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>
        </div>

        <button type="submit" class="admin-bouton admin-bouton-principal">Se connecter</button>
    <?= form_close() ?>
</section>
<?= $this->endSection() ?>
